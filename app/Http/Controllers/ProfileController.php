<?php

namespace App\Http\Controllers;

use App\Services\GameService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** Profil: identitas akun + karakter, level, XP, streak. */
    public function index(): View
    {
        $user = Auth::user();
        $progres = GameService::pastikanProgres($user);
        $totalXp = GameService::totalXp($user);
        $level = GameService::levelUntukXp($totalXp);
        $dimiliki = $user->badges()->count();
        $totalLencana = \App\Models\Badge::count();

        return view('profil.index', [
            'user' => $user,
            'karakter' => $user->character,
            'progres' => $progres,
            'totalXp' => $totalXp,
            'level' => $level,
            'dimiliki' => $dimiliki,
            'totalLencana' => $totalLencana,
        ]);
    }
}
