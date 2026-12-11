<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Services\GameService;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** F8 — Profil saja (tanpa statistik kemajuan). */
    public function index(): View
    {
        $user = auth()->user();
        $progres = GameService::pastikanProgres($user);

        return view('profil.index', [
            'pengguna' => $user,
            'karakter' => $user->character,
            'progres' => $progres,
            'level' => GameService::levelUntukXp($progres->total_xp),
            'dimiliki' => $user->badges()->count(),
            'totalLencana' => Badge::count(),
        ]);
    }
}
