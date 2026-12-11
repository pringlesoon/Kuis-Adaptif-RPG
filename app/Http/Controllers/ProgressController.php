<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Topic;
use App\Services\GameService;
use Illuminate\View\View;

class ProgressController extends Controller
{
    /** F8 — Kemajuan saja (tanpa kartu karakter/profil). */
    public function index(): View
    {
        $user = auth()->user();
        $progres = GameService::pastikanProgres($user);

        $topik = Topic::withCount('questions')->orderBy('id')->get()->map(function (Topic $t) use ($user) {
            $t->persen = GameService::persenTopik($user, $t);

            return $t;
        });

        $sesi = $user->attempts()->where('status', 'selesai')->get();
        $totalJawaban = $user->attempts()
            ->where('status', 'selesai')->withCount('answers')->get()->sum('answers_count');
        $totalBenar = $user->attempts()->where('status', 'selesai')->sum('benar');

        return view('kemajuan.index', [
            'progres' => $progres,
            'level' => GameService::levelUntukXp($progres->total_xp),
            'topik' => $topik,
            'jumlahSesi' => $sesi->count(),
            'totalJawaban' => $totalJawaban,
            'ketepatan' => $totalJawaban > 0 ? (int) round($totalBenar / $totalJawaban * 100) : 0,
            'antrean' => $user->reviewQueue()->with('question.topic')->latest('last_wrong_at')->get(),
            'lencana' => $user->badges()->orderBy('badge_user.earned_at')->get(),
            'totalLencana' => Badge::count(),
        ]);
    }
}
