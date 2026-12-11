<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Mission;
use App\Models\Question;
use App\Models\ReviewQueue;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PracticeController extends Controller
{
    /**
     * F5 — Mulai latihan satu misi (10 soal; utamakan soal yang
     * belum dikuasai, lalu yang sudah dikuasai — seperti prototipe).
     * Bank soal: 30 soal per topik (10 per tingkat kesulitan),
     * jadi tiap misi 10 soal jalan tanpa pengulangan.
     */
    public function mulai(Mission $mission): RedirectResponse
    {
        $user = Auth::user();
        $mission->load('topic');

        if (! GameService::misiTerbuka($user, $mission->topic, $mission->nomor)) {
            return redirect()->route('topik.tampil', $mission->topic)
                ->with('galat', 'Misi ini masih terkunci. Selesaikan misi sebelumnya dulu ya.');
        }

        $berlangsung = Attempt::where('user_id', $user->id)
            ->where('mission_id', $mission->id)
            ->where('type', 'latihan')
            ->where('status', 'berlangsung')
            ->first();

        if ($berlangsung) {
            return redirect()->route('latihan.tampil', $berlangsung);
        }

        $pool = $mission->topic->questions()->pluck('id')->all();
        $mastered = GameService::progresTopik($user, $mission->topic)['mastered'] ?? [];

        $belum = array_values(array_diff($pool, $mastered));
        $sudah = array_values(array_intersect($pool, $mastered));
        shuffle($belum);
        shuffle($sudah);

        $daftar = array_slice(array_merge($belum, $sudah), 0, 10);

        // Soal pertama harus tingkat sedang (target adaptif awal = 2),
        // supaya kesulitan bergerak bertahap dari titik tengah.
        $tingkatDaftar = Question::whereIn('id', $daftar)->pluck('tingkat', 'id');
        usort($daftar, fn ($a, $b) => abs(($tingkatDaftar[$a] ?? 2) - 2) <=> abs(($tingkatDaftar[$b] ?? 2) - 2));

        if (empty($daftar)) {
            return redirect()->route('topik.tampil', $mission->topic)
                ->with('galat', 'Topik ini belum punya soal.');
        }

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'mission_id' => $mission->id,
            'type' => 'latihan',
            'status' => 'berlangsung',
            'total_count' => count($daftar),
            'started_at' => now(),
            'state' => [
                'question_ids' => $daftar,
                'idx' => 0,
                'target' => 2,
                'nyawa' => 3,
                'petunjuk' => 3,
                'waktu' => 2,
                'xp' => 0,
                'benar' => 0,
                'salah_ids' => [],
                'pernah_salah' => false,
                'tingkat_terakhir' => null,
                'jawaban' => [],
                'feedback' => null,
                'nyawa_dipakai_soal_ini' => false,
                'petunjuk_ditampilkan' => false,
                'opsi_dinonaktifkan' => [],
            ],
        ]);

        return redirect()->route('latihan.tampil', $attempt);
    }

    /** Tampilkan soal latihan yang sedang berjalan. */
    public function tampil(Attempt $attempt): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $state = $attempt->state;
        $soal = Question::with('options')->findOrFail($state['question_ids'][$state['idx']]);
        $topic = $attempt->mission?->topic;

        $totalXp = GameService::totalXp(Auth::user());

        return view('latihan.tampil', [
            'attempt' => $attempt,
            'soal' => $soal,
            'state' => $state,
            'topic' => $topic,
            'nomor' => $state['idx'] + 1,
            'total' => count($state['question_ids']),
            'totalXp' => $totalXp,
            'levelSidebar' => GameService::levelUntukXp($totalXp),
        ]);
    }

    /**
     * Jawab satu soal latihan. Penjelasan langsung ditampilkan
     * (umpan balik segera), soal salah masuk daftar pengulangan.
     */
    public function jawab(Request $request, Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $state = $attempt->state;

        // Sudah dijawab dan menunggu tombol Lanjut.
        if (! empty($state['feedback'])) {
            return redirect()->route('latihan.tampil', $attempt);
        }

        $data = $request->validate([
            'pilihan' => ['required', 'integer', 'min:0', 'max:3'],
        ]);

        $soal = Question::with('options')->findOrFail($state['question_ids'][$state['idx']]);
        $pilihan = $soal->options->values()->get($data['pilihan']);

        if (! $pilihan) {
            return redirect()->route('latihan.tampil', $attempt);
        }

        $benar = (bool) $pilihan->benar;
        $nyawaDipakai = (bool) $state['nyawa_dipakai_soal_ini'];
        $xp = $benar ? GameService::xpUntukSoal($soal->tingkat, $nyawaDipakai) : 0;

        $state['jawaban'][$soal->id] = [
            'pilihan' => $data['pilihan'],
            'benar' => $benar,
            'xp' => $xp,
        ];

        $state['tingkat_terakhir'] = $soal->tingkat;

        if ($benar) {
            $state['benar']++;
            $state['xp'] += $xp;
            // Naik satu tingkat per jawaban benar. Bila ini coba ulang
            // setelah salah, kenaikan ini mengembalikan target ke
            // posisi semula (turun saat salah, naik saat akhirnya benar).
            $state['target'] = min(3, $state['target'] + 1);
            // Soal yang akhirnya benar tidak lagi dihitung perlu
            // diulang, supaya hitungan di hasil sama dengan antrean.
            $state['salah_ids'] = array_values(array_diff($state['salah_ids'], [$soal->id]));
            GameService::tandaiDikuasai(Auth::user(), $soal->topic_id, $soal->id, true);
            ReviewQueue::where('user_id', auth()->id())->where('question_id', $soal->id)->delete();
        } else {
            $state['pernah_salah'] = true;
            if (! in_array($soal->id, $state['salah_ids'], true)) {
                $state['salah_ids'][] = $soal->id;
            }
            // Turun satu tingkat hanya pada kesalahan pertama di soal
            // ini; salah lagi saat coba ulang tidak menurunkan lagi.
            if (! $nyawaDipakai) {
                $state['target'] = max(1, $state['target'] - 1);
            }
            GameService::tandaiDikuasai(Auth::user(), $soal->topic_id, $soal->id, false);
            ReviewQueue::firstOrCreate([
                'user_id' => auth()->id(),
                'question_id' => $soal->id,
            ]);
        }

        $state['feedback'] = [
            'qid' => $soal->id,
            'benar' => $benar,
            'penjelasan' => $soal->penjelasan,
            'xp' => $xp,
            'boleh_nyawa' => ! $benar && $state['nyawa'] > 0 && ! $nyawaDipakai,
        ];

        $attempt->state = $state;
        $attempt->save();

        return redirect()->route('latihan.tampil', $attempt);
    }

    /** Lanjut ke soal berikutnya (pilih adaptif sesuai target). */
    public function lanjut(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $state = $attempt->state;

        if (empty($state['feedback'])) {
            return redirect()->route('latihan.tampil', $attempt);
        }

        $state['feedback'] = null;
        $state['nyawa_dipakai_soal_ini'] = false;
        $state['petunjuk_ditampilkan'] = false;
        $state['opsi_dinonaktifkan'] = [];

        $state['idx']++;

        if ($state['idx'] >= count($state['question_ids'])) {
            return $this->selesaikan($attempt, $state);
        }

        // Pilih soal berikut secara bertahap: tingkatnya paling
        // dekat dengan target adaptif DAN tidak melompat lebih dari
        // satu tingkat dari soal yang baru dijawab.
        $this->pilihSoalBerikutnya($attempt, $state);

        $attempt->state = $state;
        $attempt->save();

        return redirect()->route('latihan.tampil', $attempt);
    }

    /**
     * Skill Petunjuk: tampilkan petunjuk soal ini (3 kali per sesi).
     * Hanya bisa dipakai sebelum menjawab.
     */
    public function petunjuk(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $state = $attempt->state;

        if ($attempt->status === 'berlangsung' && empty($state['feedback']) && $state['petunjuk'] > 0) {
            $state['petunjuk']--;
            $state['petunjuk_ditampilkan'] = true;
            $attempt->state = $state;
            $attempt->save();
        }

        return redirect()->route('latihan.tampil', $attempt);
    }

    /**
     * Skill Nyawa Tambahan: coba lagi soal yang baru dijawab salah.
     * Pilihan yang tadi salah ditutup; XP soal ini jadi setengah.
     */
    public function nyawa(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $state = $attempt->state;

        $feedback = $state['feedback'] ?? null;

        if (
            $attempt->status === 'berlangsung'
            && $feedback
            && ! $feedback['benar']
            && $state['nyawa'] > 0
            && empty($state['nyawa_dipakai_soal_ini'])
        ) {
            $state['nyawa']--;
            $state['nyawa_dipakai_soal_ini'] = true;
            $state['feedback'] = null;
            $qid = $feedback['qid'];
            $pilihanSalah = $state['jawaban'][$qid]['pilihan'] ?? null;
            if ($pilihanSalah !== null) {
                $state['opsi_dinonaktifkan'][] = $pilihanSalah;
            }
            unset($state['jawaban'][$qid]);
            $attempt->state = $state;
            $attempt->save();
        }

        return redirect()->route('latihan.tampil', $attempt);
    }

    /**
     * Skill Waktu Ekstra: simpan +1 menit untuk ujian berikutnya
     * (2 kali per sesi, seperti prototipe).
     */
    public function waktu(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $state = $attempt->state;

        if ($attempt->status === 'berlangsung' && $state['waktu'] > 0) {
            $state['waktu']--;
            $attempt->state = $state;
            $attempt->save();

            $progres = GameService::pastikanProgres(Auth::user());
            $progres->bank_waktu_menit += 1;
            $progres->save();
        }

        return redirect()->route('latihan.tampil', $attempt);
    }

    /** Keluar dari sesi (sesi ditandai dibatalkan). */
    public function keluar(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'berlangsung') {
            $attempt->status = 'dibatalkan';
            $attempt->save();
        }

        if ($attempt->mission) {
            return redirect()->route('topik.tampil', $attempt->mission->topic);
        }

        if ($attempt->type === 'pengulangan') {
            return redirect()->route('pengulangan.index');
        }

        return redirect()->route('beranda');
    }

    /** F7 — Tampilkan hasil sesi yang sudah selesai. */
    public function hasil(Attempt $attempt): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'berlangsung') {
            return $attempt->type === 'ujian'
                ? redirect()->route('ujian.tampil', $attempt)
                : redirect()->route('latihan.tampil', $attempt);
        }

        $state = $attempt->state ?? [];
        $salah = Question::with('topic')->whereIn('id', $state['salah_ids'] ?? [])->get();
        $lencanaBaru = \App\Models\Badge::whereIn('id', session('lencana_baru', []))->get();

        $totalXp = GameService::totalXp(Auth::user());

        return view('hasil.tampil', [
            'attempt' => $attempt,
            'salah' => $salah,
            'lencanaBaru' => $lencanaBaru,
            'totalXp' => $totalXp,
            'levelHasil' => GameService::levelUntukXp($totalXp),
        ]);
    }

    /** Selesaikan sesi: hitung skor, beri XP, lencana, dan tandai misi. */
    private function selesaikan(Attempt $attempt, array $state): RedirectResponse
    {
        $user = Auth::user();
        $total = count($state['question_ids']);
        $benar = $state['benar'] ?? 0;

        $attempt->status = 'selesai';
        $attempt->finished_at = now();
        $attempt->score = $total > 0 ? (int) round($benar / $total * 100) : 0;
        $attempt->xp_earned = $state['xp'] ?? 0;
        $attempt->correct_count = $benar;
        $attempt->total_count = $total;
        $attempt->state = $state;
        $attempt->save();

        $naik = GameService::tambahXp($user, $attempt->xp_earned);
        GameService::catatAktivitas($user);

        $konteks = [];
        if ($attempt->type === 'latihan' && $attempt->mission) {
            GameService::tandaiMisiSelesai($user, $attempt->mission->topic, $attempt->mission->nomor);

            $data = GameService::progresTopik($user, $attempt->mission->topic);
            $data['skor_terbaik'] = max($data['skor_terbaik'] ?? 0, $attempt->score);
            GameService::simpanProgresTopik($user, $attempt->mission->topic, $data);

            $konteks['sesi_sempurna'] = ! ($state['pernah_salah'] ?? ! empty($state['salah_ids']));
        }

        if ($attempt->type === 'pengulangan') {
            $konteks['pengulangan_bersih'] = ! ($state['pernah_salah'] ?? ! empty($state['salah_ids']));
        }

        $lencanaBaru = GameService::periksaLencana($user, $konteks);

        return redirect()->route('hasil.tampil', $attempt)
            ->with('lencana_baru', $lencanaBaru->pluck('id')->all())
            ->with('naik_level', $naik['naik_level'] ? $naik['level_baru'] : null);
    }

    /**
     * Susun soal berikutnya di posisi idx saat ini.
     *
     * Aturan bertahap: tingkat soal berikut tidak boleh berbeda
     * lebih dari satu tingkat dari soal terakhir yang dijawab,
     * dan sedekat mungkin dengan target adaptif. Bila sisa soal
     * sesi tidak ada yang memenuhi, stok diisi ulang dari bank
     * soal topik (latihan) atau antrean pengulangan yang belum
     * masuk sesi (pengulangan), menggantikan soal sisa yang
     * tingkatnya paling jauh. Bila stok pengganti juga habis,
     * dipakai soal sisa yang paling dekat dengan target.
     */
    private function pilihSoalBerikutnya(Attempt $attempt, array &$state): void
    {
        $user = Auth::user();
        $mastered = [];
        if ($attempt->mission) {
            $mastered = GameService::progresTopik($user, $attempt->mission->topic)['mastered'] ?? [];
        }

        $target = $state['target'] ?? 2;
        $terakhir = $state['tingkat_terakhir'] ?? $target;
        $posisiSisa = range($state['idx'], count($state['question_ids']) - 1);
        $soalSisa = Question::whereIn('id', array_slice($state['question_ids'], $state['idx']))
            ->get()->keyBy('id');

        $skor = function (Question $q) use ($target, $terakhir, $mastered) {
            $lompat = abs($q->tingkat - $terakhir);

            return ($lompat > 1 ? 100 : 0)
                + abs($q->tingkat - $target) * 2
                + $lompat
                + (in_array($q->id, $mastered, true) ? 0.5 : 0);
        };

        $terbaikPos = null;
        $skorTerbaik = null;
        foreach ($posisiSisa as $pos) {
            $q = $soalSisa->get($state['question_ids'][$pos]);
            if (! $q) {
                continue;
            }
            $nilai = $skor($q);
            if ($skorTerbaik === null || $nilai < $skorTerbaik) {
                $skorTerbaik = $nilai;
                $terbaikPos = $pos;
            }
        }

        // Stok sisa melompat terlalu jauh: cari pengganti di luar sesi.
        if ($skorTerbaik === null || $skorTerbaik >= 100) {
            $pengganti = $this->cariSoalPengganti($attempt, $state, $target, $terakhir, $mastered);

            if ($pengganti) {
                // Gantikan soal sisa yang tingkatnya paling jauh.
                $posGanti = $posisiSisa[0];
                $jarakTerjauh = -1;
                foreach ($posisiSisa as $pos) {
                    $q = $soalSisa->get($state['question_ids'][$pos]);
                    $jarak = $q ? abs($q->tingkat - $terakhir) : 99;
                    if ($jarak > $jarakTerjauh) {
                        $jarakTerjauh = $jarak;
                        $posGanti = $pos;
                    }
                }
                $state['question_ids'][$posGanti] = $pengganti->id;
                $terbaikPos = $posGanti;
            }
        }

        if ($terbaikPos !== null && $terbaikPos !== $state['idx']) {
            $tmp = $state['question_ids'][$state['idx']];
            $state['question_ids'][$state['idx']] = $state['question_ids'][$terbaikPos];
            $state['question_ids'][$terbaikPos] = $tmp;
        }
    }

    /** Cari soal di luar sesi yang tingkatnya bertahap dari soal terakhir. */
    private function cariSoalPengganti(Attempt $attempt, array $state, int $target, int $terakhir, array $mastered): ?Question
    {
        $sudahDiSesi = $state['question_ids'];

        if ($attempt->mission) {
            $kandidat = $attempt->mission->topic->questions()
                ->whereNotIn('id', $sudahDiSesi)
                ->get();
        } elseif ($attempt->type === 'pengulangan') {
            $kandidat = Question::whereIn('id', Auth::user()->reviewQueue()->pluck('question_id'))
                ->whereNotIn('id', $sudahDiSesi)
                ->get();
        } else {
            return null;
        }

        return $kandidat
            ->filter(fn (Question $q) => abs($q->tingkat - $terakhir) <= 1)
            ->sortBy(fn (Question $q) => abs($q->tingkat - $target) * 2
                + abs($q->tingkat - $terakhir)
                + (in_array($q->id, $mastered, true) ? 0.5 : 0))
            ->first();
    }

    /** Pastikan attempt milik pengguna yang sedang masuk. */
    private function pastikanMilikSendiri(Attempt $attempt): void
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Sesi ini bukan milikmu.');
        }
    }
}
