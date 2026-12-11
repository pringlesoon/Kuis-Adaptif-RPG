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
 * Aturan main Kuis Adaptif RPG (ditulis ulang dari prototipe HTML).
 *
 * - XP per tingkat kesulitan: mudah 10, sedang 15, susah 20.
 * - Naik level: Level 1 ke 2 butuh 200 XP, lalu +50 XP tiap level
 *   berikutnya (200, 250, 300, ...).
 * - Latihan adaptif: mulai dari tingkat sedang; jawaban benar menaikkan
 *   tingkat soal berikutnya, jawaban salah menurunkannya.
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

    /** Jumlah topik yang pernah dicoba untuk lencana Penjelajah. */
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
    public static function xpUntukSoal(int $tingkat): int
    {
        return self::XP_TINGKAT[$tingkat] ?? 10;
    }

    /** Ambil (atau buat) baris progres pengguna. */
    public static function pastikanProgres(User $user): UserProgress
    {
        // Nilai awal ditulis eksplisit: bila hanya mengandalkan default
        // kolom database, model yang baru dibuat akan membaca total_xp
        // sebagai null (nilai default tidak masuk ke atribut model).
        return UserProgress::firstOrCreate(
            ['user_id' => $user->id],
            ['topics' => [], 'total_xp' => 0, 'level' => 1, 'streak' => 0]
        );
    }

    /** Total XP pengguna — jumlah xp_earned dari semua sesi yang selesai. */
    public static function totalXp(User $user): int
    {
        return (int) Attempt::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->sum('xp_earned');
    }

    /**
     * Sinkronkan total XP + level tersimpan dari totalXp().
     * Dipanggil setelah sesi selesai.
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

    /** Data progres satu topik untuk pengguna. */
    public static function progresTopik(User $user, Topic $topic): array
    {
        $progres = self::pastikanProgres($user);
        $semua = $progres->topics ?? [];

        return $semua[$topic->slug] ?? ['mastered' => []];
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

    /** Persen penguasaan topik: soal unik yang dikuasai / total soal topik. */
    public static function persenTopik(User $user, Topic $topic): int
    {
        $data = self::progresTopik($user, $topic);
        $total = $topic->questions()->count();

        if ($total === 0) {
            return 0;
        }

        $dikuasai = count(array_unique($data['mastered'] ?? []));

        return min(100, (int) round($dikuasai / $total * 100));
    }

    /** Jumlah topik yang pernah dicoba pengguna (punya attempt latihan). */
    public static function jumlahTopikDicoba(User $user): int
    {
        return Attempt::where('user_id', $user->id)
            ->where('type', 'latihan')
            ->whereNotNull('topic_id')
            ->distinct('topic_id')
            ->count('topic_id');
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

            $user->badges()->attach($badge->id, ['earned_at' => now()]);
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

        // Topik Tuntas: menguasai semua soal dalam satu topik.
        $topikTuntas = false;
        foreach (Topic::all() as $topic) {
            if (self::persenTopik($user, $topic) >= 100) {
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
