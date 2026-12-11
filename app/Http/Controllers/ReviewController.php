<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /** Daftar soal yang pernah dijawab salah, siap diulang. */
    public function index(): View
    {
        $user = auth()->user();

        $antrean = $user->reviewQueue()
            ->with('question.topic')
            ->latest('last_wrong_at')
            ->get();

        return view('pengulangan.index', ['antrean' => $antrean]);
    }

    /** Mulai sesi pengulangan dari daftar soal yang salah. */
    public function mulai(): RedirectResponse
    {
        $user = auth()->user();

        $ids = $user->reviewQueue()->orderBy('last_wrong_at')
            ->limit(PracticeController::SOAL_PER_SESI)
            ->pluck('question_id')->all();

        if (empty($ids)) {
            return redirect()->route('pengulangan.index')
                ->with('info', 'Belum ada soal untuk diulang. Jawab salah dulu di latihan!');
        }

        $soal = Question::whereIn('id', $ids)->get();

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'topic_id' => $soal->first()->topic_id,
            'type' => 'pengulangan',
            'status' => 'berjalan',
            'question_ids' => $ids,
            'current_index' => 0,
            'tingkat_saat_ini' => 2,
            'total_soal' => count($ids),
            'started_at' => now(),
        ]);

        return redirect()->route('latihan.tampil', $attempt);
    }
}
