<?php

namespace App\Services;

use App\Models\Attempt;
use App\Models\Badge;
use App\Models\Topic;
use App\Models\User;
use App\Models\UserProgress;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Aturan main Kuis Adaptif RPG.
 *
 * Sumber aturan: Proposal Mini Zhambov Group (BAB III–IV) + logika
 * prototipe HTML (Kuis Adaptif RPG.html).
 *
 * - XP per tingkat kesulitan: mudah 10, sedang 15, susah 20.
 *   Bila nyawa dipakai di soal itu, XP dibagi dua (dibulatkan ke atas).
 * - Naik level: Level 1 ke 2 butuh 200 XP, lalu +50 XP tiap level
 *   berikutnya (200, 250, 300, ...). Ini perbaikan dari prototipe
 *   yang memakai 100 XP untuk naik ke Level 2.
 * - Lencana (8): Langkah Pertama, Penjelajah, Sempurna, Topik Tuntas,
 *   Lulus Ujian, Pengulangan Bersih, Naik Level 3, Streak 7.
 */
class GameService
{
    /** XP per tingkat kesulitan (1 mudah, 2 sedang, 3 susah). */
    public const XP_TINGKAT = [1 => 10, 2 => 15, 3 => 20];

    /** XP yang dibutuhkan untuk naik dari Level 1 ke Level 2. */
    public const LEVEL_AWAL_XP = 200;

    /** Tambahan XP tiap level setelahnya. */
    public const LEVEL_TAMBAH_XP = 50;

    /** Nilai ujian minimal untuk lulus (persen). */
    public const NILAI_LULUS_UJIAN = 70;

    /** Jumlah topik yang dicoba untuk lencana Penjelajah. */
    public const TOPIK_PENJELAJAH = 4;

    /**
     * Hitung level dari total XP.
     *
     * @return array{level:int, sisa:int, perlu:int, persen:int}
     */
    public static function levelUntukXp(int $totalXp): array
    {
        $level = 1;
        $sisa = $totalXp;
        $perlu = self::LEVEL_AWAL_XP;

        while ($sisa >= $perlu) {
            $sisa -= $perlu;
            $level++;
            $perlu += self::LEVEL_TAMBAH_XP;
        }

        return [
            'level' => $level,
            'sisa' => $sisa,
            'perlu' => $perlu,
            'persen' => (int) round($sisa / $perlu * 100),
        ];
    }

    /** XP untuk satu soal berdasarkan tingkat kesulitannya. */
    public static function xpUntukSoal(int $tingkat, bool $pakaiNyawa = false): int
    {
        $xp = self::XP_TINGKAT[$tingkat] ?? 10;

        return $pakaiNyawa ? (int) ceil($xp / 2) : $xp;
    }

    /** Ambil (atau buat) baris progres pengguna. */
    public static function pastikanProgres(User $user): UserProgress
    {
        return UserProgress::firstOrCreate(
            ['user_id' => $user->id],
            ['topics' => []]
        );
    }

    /**
     * Total XP pengguna — SATU sumber kebenaran: jumlah xp_earned
     * dari semua sesi yang sudah selesai. Kolom total_xp di
     * user_progress hanya salinan (cache) yang disinkronkan dari
     * angka ini, jadi beranda, kemajuan, dan hasil tidak bisa
     * berbeda angka lagi.
     */
    public static function totalXp(User $user): int
    {
        return (int) Attempt::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->sum('xp_earned');
    }

    /**
     * Sinkronkan total XP + level tersimpan dari totalXp().
     * Dipanggil setelah sesi selesai (attempt sudah tersimpan
     * berstatus selesai, jadi XP sesi ini ikut terhitung).
     *
     * @return array{level_lama:int, level_baru:int, naik_level:bool}
     */
    public static function tambahXp(User $user, int $xp): array
    {
        $totalBaru = self::totalXp($user);
        $levelLama = self::levelUntukXp(max(0, $totalBaru - $xp))['level'];

        $progres = self::pastikanProgres($user);
        $progres->total_xp = $totalBaru;
        $progres->level = self::levelUntukXp($totalBaru)['level'];
        $progres->save();

        $levelBaru = $progres->level;

        return [
            'level_lama' => $levelLama,
            'level_baru' => $levelBaru,
            'naik_level' => $levelBaru > $levelLama,
        ];
    }

    /**
     * Render teks soal/opsi/penjelasan menjadi HTML aman.
     *
     * Data soal menyimpan potongan kode sebagai <code>...</code>.
     * Semua teks di-escape dulu (anti XSS), lalu hanya pasangan
     * tag code itu yang dihidupkan kembali sebagai elemen <code>
     * monospace. Entitas di data (&amp;, -&gt;) dinormalkan dulu
     * supaya tampil sebagai karakter aslinya (& dan ->).
     *
     * $limit membatasi panjang teks polos (untuk daftar ringkas)
     * tanpa memotong di tengah tag/entitas.
     */
    public static function teksSoalHtml(?string $teks, ?int $limit = null): string
    {
        $teks = html_entity_decode((string) $teks, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if ($limit !== null) {
            $teks = self::potongTeksSoal($teks, $limit);
        }

        $aman = e($teks);

        return (string) preg_replace(
            '/&lt;code&gt;(.*?)&lt;\/code&gt;/s',
            '<code class="kode-inline">$1</code>',
            $aman
        );
    }

    /** Potong teks soal per segmen agar tag <code> tidak terpotong. */
    private static function potongTeksSoal(string $teks, int $limit): string
    {
        $polos = strip_tags($teks);

        if (mb_strlen($polos) <= $limit) {
            return $teks;
        }

        $sisa = $limit;
        $hasil = '';
        $segmen = preg_split('/(<code>.*?<\/code>)/s', $teks, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($segmen as $bagian) {
            if ($sisa <= 0) {
                break;
            }

            if (str_starts_with($bagian, '<code>')) {
                $isi = strip_tags($bagian);
                $hasil .= '<code>'.mb_substr($isi, 0, $sisa).'</code>';
                $sisa -= mb_strlen($isi);
            } else {
                $hasil .= mb_substr($bagian, 0, $sisa);
                $sisa -= mb_strlen($bagian);
            }
        }

        return rtrim($hasil).'…';
    }

    /** Perbarui streak harian (beruntun bila kemarin juga aktif). */
    public static function catatAktivitas(User $user): void
    {
        $progres = self::pastikanProgres($user);
        $hariIni = Carbon::today();
        $terakhir = $progres->last_activity_date
            ? Carbon::parse($progres->last_activity_date)->startOfDay()
            : null;

        if ($terakhir && $terakhir->equalTo($hariIni)) {
            return;
        }

        if ($terakhir && $terakhir->copy()->addDay()->equalTo($hariIni)) {
            $progres->streak += 1;
        } else {
            $progres->streak = 1;
        }

        $progres->last_activity_date = $hariIni;
        $progres->save();
    }

    /**
     * Data progres satu topik untuk pengguna.
     *
     * @return array{mastered:array, misi_selesai:array, skor_terbaik:int}
     */
    public static function progresTopik(User $user, Topic $topic): array
    {
        $progres = self::pastikanProgres($user);
        $semua = $progres->topics ?? [];

        return $semua[$topic->slug] ?? [
            'mastered' => [],
            'misi_selesai' => [],
            'skor_terbaik' => 0,
        ];
    }

    /** Simpan data progres satu topik. */
    public static function simpanProgresTopik(User $user, Topic $topic, array $data): void
    {
        $progres = self::pastikanProgres($user);
        $semua = $progres->topics ?? [];
        $semua[$topic->slug] = $data;
        $progres->topics = $semua;
        $progres->save();
    }

    /** Tandai soal sebagai dikuasai (benar) atau belum (salah). */
    public static function tandaiDikuasai(User $user, int $topicId, int $questionId, bool $dikuasai): void
    {
        $topic = Topic::find($topicId);

        if (! $topic) {
            return;
        }

        $data = self::progresTopik($user, $topic);
        $mastered = $data['mastered'] ?? [];

        if ($dikuasai) {
            if (! in_array($questionId, $mastered, true)) {
                $mastered[] = $questionId;
            }
        } else {
            $mastered = array_values(array_diff($mastered, [$questionId]));
        }

        $data['mastered'] = $mastered;
        self::simpanProgresTopik($user, $topic, $data);
    }

    /** Tandai satu misi selesai untuk topik. */
    public static function tandaiMisiSelesai(User $user, Topic $topic, int $nomorMisi): void
    {
        $data = self::progresTopik($user, $topic);
        $selesai = $data['misi_selesai'] ?? [];

        if (! in_array($nomorMisi, $selesai, true)) {
            $selesai[] = $nomorMisi;
            sort($selesai);
        }

        $data['misi_selesai'] = $selesai;
        self::simpanProgresTopik($user, $topic, $data);
    }

    /** Apakah misi boleh dibuka (misi 1 selalu terbuka). */
    public static function misiTerbuka(User $user, Topic $topic, int $nomorMisi): bool
    {
        if ($nomorMisi <= 1) {
            return true;
        }

        $data = self::progresTopik($user, $topic);

        return in_array($nomorMisi - 1, $data['misi_selesai'] ?? [], true);
    }

    /**
     * Persen penguasaan topik: 50% dari penyelesaian misi
     * (misi_selesai / 3) + 50% dari soal unik yang dikuasai
     * (mastered / total soal unik di bank topik ini).
     *
     * Soal dihitung unik berdasarkan teks pertanyaan, jadi
     * duplikat hasil seeder yang dijalankan dua kali tidak
     * mengecilkan persen. Mastered hanya berisi soal yang
     * benar-benar pernah dijawab benar (lihat tandaiDikuasai),
     * jadi topik yang belum pernah dijawab tetap 0%.
     *
     * Contoh: misi 1 selesai dengan 8 dari 10 soal benar
     * = 50% x 1/3 + 50% x 8/30 = 17% + 13% = 30%.
     */
    public static function persenTopik(User $user, Topic $topic): int
    {
        $data = self::progresTopik($user, $topic);
        $misiSelesai = min(3, count(array_unique($data['misi_selesai'] ?? [])));
        $komponenMisi = $misiSelesai / 3 * 50;

        $soalTopik = $topic->questions()->get(['id', 'pertanyaan']);
        $totalUnik = $soalTopik->unique('pertanyaan')->count();

        if ($totalUnik === 0) {
            return (int) round($komponenMisi);
        }

        $masteredIds = array_map('intval', $data['mastered'] ?? []);
        $dikuasaiUnik = $soalTopik
            ->whereIn('id', $masteredIds)
            ->unique('pertanyaan')
            ->count();

        $komponenSoal = $dikuasaiUnik / $totalUnik * 50;

        return min(100, (int) round($komponenMisi + $komponenSoal));
    }

    /** Jumlah topik yang pernah dicoba pengguna (punya attempt). */
    public static function jumlahTopikDicoba(User $user): int
    {
        return Attempt::where('user_id', $user->id)
            ->whereNotNull('mission_id')
            ->join('missions', 'attempts.mission_id', '=', 'missions.id')
            ->distinct('missions.topic_id')
            ->count('missions.topic_id');
    }

    /**
     * Periksa dan berikan lencana baru. Kembalikan lencana yang baru dibuka.
     *
     * @param  array{sesi_sempurna?:bool, lulus_ujian?:bool, pengulangan_bersih?:bool}  $konteks
     * @return Collection<int, Badge>
     */
    public static function periksaLencana(User $user, array $konteks = []): Collection
    {
        $baru = collect();
        $dimiliki = $user->badges()->pluck('badges.slug')->all();

        $beri = function (string $slug, bool $syarat) use ($user, &$baru, $dimiliki) {
            if (! $syarat || in_array($slug, $dimiliki, true)) {
                return;
            }

            $badge = Badge::where('slug', $slug)->first();

            if (! $badge) {
                return;
            }

            $user->badges()->attach($badge->id);
            $baru->push($badge);
            $dimiliki[] = $slug;
        };

        // Langkah Pertama: menyelesaikan satu sesi latihan.
        $beri('langkah-pertama', Attempt::where('user_id', $user->id)
            ->where('type', 'latihan')->where('status', 'selesai')->exists());

        // Penjelajah: mencoba minimal 4 topik.
        $beri('penjelajah', self::jumlahTopikDicoba($user) >= self::TOPIK_PENJELAJAH);

        // Sempurna: satu sesi latihan tanpa satu pun jawaban salah.
        $beri('sempurna', (bool) ($konteks['sesi_sempurna'] ?? false));

        // Topik Tuntas: menyelesaikan 3 misi dalam satu topik.
        $topikTuntas = false;
        foreach (Topic::all() as $topic) {
            if (count(self::progresTopik($user, $topic)['misi_selesai'] ?? []) >= 3) {
                $topikTuntas = true;
                break;
            }
        }
        $beri('topik-tuntas', $topikTuntas);

        // Lulus Ujian: nilai ujian minimal 70.
        $beri('lulus-ujian', (bool) ($konteks['lulus_ujian'] ?? false));

        // Pengulangan Bersih: sesi pengulangan selesai tanpa jawaban salah.
        $beri('pengulangan-bersih', (bool) ($konteks['pengulangan_bersih'] ?? false));

        // Naik Level 3: mencapai Level 3.
        $beri('level-3', self::levelUntukXp(self::totalXp($user))['level'] >= 3);

        // Streak 7: belajar 7 hari beruntun.
        $beri('streak-7', self::pastikanProgres($user)->streak >= 7);

        return $baru;
    }
}
