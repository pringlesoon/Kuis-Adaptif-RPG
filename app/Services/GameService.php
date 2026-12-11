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
     * Tambahkan XP dan perbarui level tersimpan.
     *
     * @return array{level_lama:int, level_baru:int, naik_level:bool}
     */
    public static function tambahXp(User $user, int $xp): array
    {
        $progres = self::pastikanProgres($user);
        $levelLama = self::levelUntukXp($progres->total_xp)['level'];

        $progres->total_xp += $xp;
        $progres->level = self::levelUntukXp($progres->total_xp)['level'];
        $progres->save();

        $levelBaru = $progres->level;

        return [
            'level_lama' => $levelLama,
            'level_baru' => $levelBaru,
            'naik_level' => $levelBaru > $levelLama,
        ];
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

    /** Persen penguasaan topik (soal dikuasai / total soal). */
    public static function persenTopik(User $user, Topic $topic): int
    {
        $total = $topic->questions()->count();

        if ($total === 0) {
            return 0;
        }

        $dikuasai = count(self::progresTopik($user, $topic)['mastered'] ?? []);

        return (int) round($dikuasai / $total * 100);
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
        $beri('level-3', self::levelUntukXp(self::pastikanProgres($user)->total_xp)['level'] >= 3);

        // Streak 7: belajar 7 hari beruntun.
        $beri('streak-7', self::pastikanProgres($user)->streak >= 7);

        return $baru;
    }
}
