<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Services\GameService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $progres = GameService::pastikanProgres($user);
        $level = GameService::levelUntukXp($progres->total_xp);

        return view('beranda', [
            'karakter' => $user->character,
            'progres' => $progres,
            'level' => $level,
            'topik' => Topic::withCount('questions')->orderBy('id')->get(),
            'jumlahUlang' => $user->reviewQueue()->count(),
            'lencana' => $user->badges()->count(),
            'totalLencana' => \App\Models\Badge::count(),
        ]);
    }
}
