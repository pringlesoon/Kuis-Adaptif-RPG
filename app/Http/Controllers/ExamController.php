<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use App\Services\GameService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    /** Jumlah soal ujian dan batas waktunya (sesuai prototipe). */
    public const SOAL_UJIAN = 10;
    public const MENIT_UJIAN = 10;

    public function index(): View
    {
        $user = auth()->user();

        return view('ujian.index', [
            'jumlahSoal' => self::SOAL_UJIAN,
            'menit' => self::MENIT_UJIAN,
            'riwayat' => $user->attempts()
                ->where('type', 'ujian')->where('status', 'selesai')
                ->latest()->limit(5)->get(),
        ]);
    }

    /** Mulai ujian: 10 soal acak dari semua topik, batas 10 menit. */
    public function mulai(): RedirectResponse
    {
        $user = auth()->user();

        $soal = Question::inRandomOrder()->limit(self::SOAL_UJIAN)->get();

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'topic_id' => null,
            'type' => 'ujian',
            'status' => 'berjalan',
            'question_ids' => $soal->pluck('id')->all(),
            'current_index' => 0,
            'tingkat_saat_ini' => 2,
            'total_soal' => $soal->count(),
            'started_at' => now(),
            'deadline' => now()->addMinutes(self::MENIT_UJIAN),
        ]);

        return redirect()->route('ujian.tampil', $attempt);
    }

    public function tampil(Attempt $attempt): View|RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->type !== 'ujian') {
            abort(404);
        }

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        if ($attempt->deadline && now()->greaterThan($attempt->deadline)) {
            return $this->kumpulkan($attempt);
        }

        $soal = $attempt->soalSekarang();

        if (! $soal) {
            return $this->kumpulkan($attempt);
        }

        return view('ujian.tampil', [
            'attempt' => $attempt,
            'soal' => $soal,
            'nomor' => $attempt->current_index + 1,
            'sisaDetik' => now()->diffInSeconds($attempt->deadline, false),
            'dijawab' => $attempt->answers()->pluck('question_id')->all(),
        ]);
    }

    /** Jawab satu soal ujian (tanpa pembahasan sampai selesai). */
    public function jawab(Request $request, Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        if ($attempt->deadline && now()->greaterThan($attempt->deadline)) {
            return $this->kumpulkan($attempt);
        }

        $soal = $attempt->soalSekarang();

        if (! $soal) {
            return $this->kumpulkan($attempt);
        }

        $data = $request->validate([
            'option_id' => ['required', 'integer', 'exists:question_options,id'],
        ]);

        $opsi = $soal->options()->findOrFail($data['option_id']);
        $benar = (bool) $opsi->benar;

        $attempt->answers()->updateOrCreate(
            ['question_id' => $soal->id],
            [
                'question_option_id' => $opsi->id,
                'benar' => $benar,
                'xp' => $benar ? GameService::xpUntukSoal($soal->tingkat) : 0,
            ]
        );

        $attempt->current_index += 1;
        $attempt->save();

        if ($attempt->current_index >= count($attempt->question_ids ?? [])) {
            return $this->kumpulkan($attempt);
        }

        return redirect()->route('ujian.tampil', $attempt);
    }

    /** Kumpulkan ujian: hitung skor, XP, lencana, lalu ke halaman hasil. */
    public function kumpulkan(Attempt $attempt): RedirectResponse
    {
        $this->pastikanMilikSendiri($attempt);

        if ($attempt->status === 'selesai') {
            return redirect()->route('hasil.tampil', $attempt);
        }

        $benar = $attempt->answers()->where('benar', true)->count();
        $xp = (int) $attempt->answers()->sum('xp');

        $attempt->benar = $benar;
        $attempt->xp_earned = $xp;
        $attempt->skor = $attempt->total_soal > 0
            ? (int) round($benar / $attempt->total_soal * 100)
            : 0;
        $attempt->status = 'selesai';
        $attempt->finished_at = now();
        $attempt->save();

        $user = auth()->user();
        GameService::catatAktivitas($user);
        $infoLevel = GameService::tambahXp($user, $xp);

        $lencana = GameService::periksaLencana($user, [
            'lulus_ujian' => $attempt->skor >= GameService::NILAI_LULUS_UJIAN,
        ]);

        return redirect()->route('hasil.tampil', $attempt)->with([
            'lencana_baru' => $lencana->pluck('nama')->all(),
            'naik_level' => $infoLevel['naik_level'],
        ]);
    }

    private function pastikanMilikSendiri(Attempt $attempt): void
    {
        abort_unless($attempt->user_id === auth()->id(), 403);
    }
}
