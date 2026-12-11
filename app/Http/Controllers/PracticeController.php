<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Mission;
use App\Models\Question;
use App\Models\ReviewQueue;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $user = auth()->user();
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

        return view('latihan.tampil', [
            'attempt' => $attempt,
            'soal' => $soal,
            'state' => $state,
            'topic' => $topic,
            'nomor' => $state['idx'] + 1,
            'total' => count($state['question_ids']),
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

        if ($benar) {
            $state['benar']++;
            $state['xp'] += $xp;
            $state['target'] = min(3, $state['target'] + 1);
            GameService::tandaiDikuasai(auth()->user(), $soal->topic_id, $soal->id, true);
            ReviewQueue::where('user_id', auth()->id())->where('question_id', $soal->id)->delete();
        } else {
            if (! in_array($soal->id, $state['salah_ids'], true)) {
                $state['salah_ids'][] = $soal->id;
            }
            $state['target'] = max(1, $state['target'] - 1);
            GameService::tandaiDikuasai(auth()->user(), $soal->topic_id, $soal->id, false);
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

        // Pilih soal berikut yang tingkatnya paling dekat dengan target
        // adaptif; utamakan soal yang belum dikuasai (seperti prototipe).
        $user = auth()->user();
        $mastered = [];
        if ($attempt->mission) {
            $mastered = GameService::progresTopik($user, $attempt->mission->topic)['mastered'] ?? [];
        }

        $sisa = array_slice($state['question_ids'], $state['idx']);
        $terbaik = $sisa[0];
        $skorTerbaik = 99;

        foreach ($sisa as $qid) {
            $q = Question::find($qid);
            if (! $q) {
                continue;
            }
            $skor = abs($q->tingkat - $state['target']) + (in_array($qid, $mastered, true) ? 0.5 : 0);
            if ($skor < $skorTerbaik) {
                $skorTerbaik = $skor;
                $terbaik = $qid;
            }
        }

        // Tukar posisi soal terbaik ke posisi sekarang.
        $pos = array_search($terbaik, $state['question_ids']);
        $tmp = $state['question_ids'][$state['idx']];
        $state['question_ids'][$state['idx']] = $terbaik;
        $state['question_ids'][$pos] = $tmp;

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

            $progres = GameService::pastikanProgres(auth()->user());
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

        return view('hasil.tampil', [
            'attempt' => $attempt,
            'salah' => $salah,
            'lencanaBaru' => $lencanaBaru,
        ]);
    }

    /** Selesaikan sesi: hitung skor, beri XP, lencana, dan tandai misi. */
    private function selesaikan(Attempt $attempt, array $state): RedirectResponse
    {
        $user = auth()->user();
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

            $konteks['sesi_sempurna'] = empty($state['salah_ids']);
        }

        if ($attempt->type === 'pengulangan') {
            $konteks['pengulangan_bersih'] = empty($state['salah_ids']);
        }

        $lencanaBaru = GameService::periksaLencana($user, $konteks);

        return redirect()->route('hasil.tampil', $attempt)
            ->with('lencana_baru', $lencanaBaru->pluck('id')->all())
            ->with('naik_level', $naik['naik_level'] ? $naik['level_baru'] : null);
    }

    /** Pastikan attempt milik pengguna yang sedang masuk. */
    private function pastikanMilikSendiri(Attempt $attempt): void
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Sesi ini bukan milikmu.');
        }
    }
}
