<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Services\GameService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** F3 — Beranda: sapaan, level & XP, progres 8 topik, streak. */
    public function index(): View
    {
        $user = Auth::user();
        $progres = GameService::pastikanProgres($user);
        $totalXp = GameService::totalXp($user);
        $level = GameService::levelUntukXp($totalXp);

        $topics = Topic::withCount('questions')->orderBy('urutan')->get()->map(function (Topic $topic) use ($user) {
            $topic->persen = GameService::persenTopik($user, $topic);
            $topic->misi_selesai = GameService::progresTopik($user, $topic)['misi_selesai'] ?? [];

            return $topic;
        });

        $jam = (int) now()->format('H');
        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));

        $due = $user->reviewQueue()->count();

        $terakhir = $user->attempts()
            ->where('type', 'latihan')
            ->whereNotNull('mission_id')
            ->latest()
            ->first();

        $lanjutTopik = $topics->firstWhere('id', $terakhir?->mission?->topic_id);

        return view('beranda', [
            'user' => $user,
            'karakter' => $user->character,
            'progres' => $progres,
            'totalXp' => $totalXp,
            'level' => $level,
            'sapaan' => $sapaan,
            'tanggal' => now()->locale('id')->isoFormat('dddd, D MMMM YYYY'),
            'topics' => $topics,
            'due' => $due,
            'lanjutTopik' => $lanjutTopik,
        ]);
    }
}
