<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /** Daftar soal yang perlu diulang (spaced repetition). */
    public function index(): View
    {
        $user = Auth::user();

        $antrean = $user->reviewQueue()->with('question.topic')->get();

        return view('pengulangan.index', [
            'antrean' => $antrean,
            'jumlah' => $antrean->count(),
        ]);
    }

    /**
     * Mulai sesi pengulangan: maksimal 8 soal yang pernah salah,
     * diacak. Aturannya sama dengan latihan (skill, penjelasan).
     */
    public function mulai(): RedirectResponse
    {
        $user = Auth::user();

        $berlangsung = Attempt::where('user_id', $user->id)
            ->where('type', 'pengulangan')
            ->where('status', 'berlangsung')
            ->first();

        if ($berlangsung) {
            return redirect()->route('latihan.tampil', $berlangsung);
        }

        $daftar = $user->reviewQueue()->inRandomOrder()->limit(8)->pluck('question_id')->all();

        // Soal pertama tingkat sedang, sama seperti latihan misi.
        $tingkatDaftar = Question::whereIn('id', $daftar)->pluck('tingkat', 'id');
        usort($daftar, fn ($a, $b) => abs(($tingkatDaftar[$a] ?? 2) - 2) <=> abs(($tingkatDaftar[$b] ?? 2) - 2));

        if (empty($daftar)) {
            return redirect()->route('pengulangan.index')
                ->with('sukses', 'Tidak ada soal yang perlu diulang saat ini. Kerja bagus!');
        }

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'mission_id' => null,
            'type' => 'pengulangan',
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
}
