<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Models\ReviewQueue;
use App\Models\Topic;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExamController extends Controller
{
    /** F6 — Halaman pengantar ujian berwaktu. */
    public function index(): View
    {
        $user = Auth::user();
        $progres = GameService::pastikanProgres($user);

        $berlangsung = Attempt::where('user_id', $user->id)
            ->where('type', 'ujian')
            ->where('status', 'berlangsung')
            ->first();

        // Attempt lama yang komposisinya tidak satu soal per topik
        // tidak ditawarkan untuk dilanjutkan; mulai() akan
        // membatalkannya dan membuat ujian baru yang benar.
        if ($berlangsung && ! $this->komposisiValid($berlangsung)) {
            $berlangsung = null;
        }

        return view('ujian.index', [
            'bank_waktu' => $progres->bank_waktu_menit,
            'berlangsung' => $berlangsung,
        ]);
    }

    /**
     * F6 — Mulai ujian: 8 soal (1 soal acak dari tiap topik),
     * hitung mundur 8 menit + bank waktu yang tersimpan.
     */
    public function mulai(): RedirectResponse
    {
        $user = Auth::user();

        $berlangsung = Attempt::where('user_id', $user->id)
            ->where('type', 'ujian')
            ->where('status', 'berlangsung')
            ->first();

        if ($berlangsung && $this->komposisiValid($berlangsung)) {
            return redirect()->route('ujian.tampil', $berlangsung);
        }

        if ($berlangsung) {
            $berlangsung->status = 'dibatalkan';
            $berlangsung->save();
        }

        // Tepat satu soal acak dari tiap topik (8 topik unik
        // berdasarkan slug, 8 soal). Topik duplikat di database
        // tidak ikut terhitung dua kali.
        $daftar = [];
        $topikUnik = Topic::orderBy('urutan')->get()->unique('slug')->take(8);
        foreach ($topikUnik as $topic) {
            $qid = $topic->questions()->inRandomOrder()->value('id');
            if ($qid) {
                $daftar[] = $qid;
            }
        }
        $daftar = array_values(array_unique($daftar));
        shuffle($daftar);

        if (count($daftar) !== 8) {
            return redirect()->route('ujian.index')
                ->with('galat', 'Bank soal belum lengkap untuk ujian (butuh 1 soal dari tiap topik).');
        }

        $progres = GameService::pastikanProgres($user);
        $bank = $progres->bank_waktu_menit;
        $progres->bank_waktu_menit = 0;
        $progres->save();

        $durasiMenit = 8 + $bank;

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'mission_id' => null,
            'type' => 'ujian',
            'status' => 'berlangsung',
            'total_count' => count($daftar),
            'started_at' => now(),
            'state' => [
                'question_ids' => $daftar,
                'idx' => 0,
                'jawaban' => [],
                'deadline' => now()->addMinutes($durasiMenit)->toIso8601String(),
                'durasi_menit' => $durasiMenit,
                'bank_dipakai' => $bank,
            ],
        ]);

        return redirect()->route('ujian.tampil', $attempt);
    }

    /** Tampilkan soal ujian yang sedang berjalan. */
    public function tampil(Attempt $attempt): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $this->pastikanUjian($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        if ($attempt->sisaDetikUjian() <= 0) {
            return $this->selesaikan($attempt, true);
        }

        $state = $attempt->state;
        $soal = Question::with('options')->findOrFail($state['question_ids'][$state['idx']]);

        return view('ujian.tampil', [
            'attempt' => $attempt,
            'soal' => $soal,
            'state' => $state,
            'nomor' => $state['idx'] + 1,
            'total' => count($state['question_ids']),
            'sisa_detik' => $attempt->sisaDetikUjian(),
        ]);
    }

    /** Jawab satu soal ujian (tanpa penjelasan, tanpa skill). */
    public function jawab(Request $request, Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $this->pastikanUjian($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        if ($attempt->sisaDetikUjian() <= 0) {
            return $this->selesaikan($attempt, true);
        }

        $data = $request->validate([
            'pilihan' => ['required', 'integer', 'min:0', 'max:3'],
        ]);

        $state = $attempt->state;
        $qid = $state['question_ids'][$state['idx']];
        $state['jawaban'][$qid] = $data['pilihan'];
        $state['idx']++;

        $attempt->state = $state;
        $attempt->save();

        if ($state['idx'] >= count($state['question_ids'])) {
            return $this->selesaikan($attempt, false);
        }

        return redirect()->route('ujian.tampil', $attempt);
    }

    /** Kumpulkan ujian sebelum waktu habis. */
    public function kumpulkan(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);
        $this->pastikanUjian($attempt);

        if ($attempt->status !== 'berlangsung') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        return $this->selesaikan($attempt, false);
    }

    /** Nilai ujian, beri XP, dan periksa lencana Lulus Ujian. */
    private function selesaikan(Attempt $attempt, bool $waktuHabis): RedirectResponse
    {
        $user = Auth::user();
        $state = $attempt->state;
        $benar = 0;
        $xp = 0;
        $salahIds = [];

        foreach ($state['question_ids'] as $qid) {
            $soal = Question::with('options')->find($qid);

            if (! $soal) {
                continue;
            }

            $pilihanIdx = $state['jawaban'][$qid] ?? null;
            $pilihan = $pilihanIdx !== null ? $soal->options->values()->get($pilihanIdx) : null;

            if ($pilihan && $pilihan->benar) {
                $benar++;
                $xp += GameService::xpUntukSoal($soal->tingkat);
                GameService::tandaiDikuasai($user, $soal->topic_id, $soal->id, true);
                ReviewQueue::where('user_id', $user->id)->where('question_id', $soal->id)->delete();
            } else {
                $salahIds[] = $qid;
                // Hanya jawaban salah yang tercatat yang menghapus
                // penguasaan; soal kosong tidak mengubahnya, tetapi
                // tetap masuk antrean pengulangan.
                if ($pilihanIdx !== null) {
                    GameService::tandaiDikuasai($user, $soal->topic_id, $soal->id, false);
                }
                ReviewQueue::firstOrCreate([
                    'user_id' => $user->id,
                    'question_id' => $soal->id,
                ]);
            }
        }

        $total = count($state['question_ids']);
        $nilai = $total > 0 ? (int) round($benar / $total * 100) : 0;

        $state['salah_ids'] = $salahIds;
        $state['waktu_habis'] = $waktuHabis;

        $attempt->status = 'selesai';
        $attempt->finished_at = now();
        $attempt->score = $nilai;
        $attempt->xp_earned = $xp;
        $attempt->correct_count = $benar;
        $attempt->total_count = $total;
        $attempt->state = $state;
        $attempt->save();

        $naik = GameService::tambahXp($user, $xp);
        GameService::catatAktivitas($user);

        $lencanaBaru = GameService::periksaLencana($user, [
            'lulus_ujian' => $nilai >= GameService::NILAI_LULUS_UJIAN,
        ]);

        return redirect()->route('hasil.tampil', $attempt)
            ->with('lencana_baru', $lencanaBaru->pluck('id')->all())
            ->with('naik_level', $naik['naik_level'] ? $naik['level_baru'] : null);
    }

    /** Komposisi ujian valid: 8 soal dari 8 topik berbeda. */
    private function komposisiValid(Attempt $attempt): bool
    {
        $ids = $attempt->state['question_ids'] ?? [];

        if (count($ids) !== 8 || count(array_unique($ids)) !== 8) {
            return false;
        }

        return Question::whereIn('id', $ids)->distinct()->count('topic_id') === 8;
    }

    private function pastikanMilikSendiri(Attempt $attempt): void
    {
        if ($attempt->user_id !== auth()->id()) {
            abort(403, 'Sesi ini bukan milikmu.');
        }
    }

    private function pastikanUjian(Attempt $attempt): void
    {
        if ($attempt->type !== 'ujian') {
            abort(404);
        }
    }
}
