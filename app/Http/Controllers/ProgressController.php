<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Topic;
use App\Services\GameService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProgressController extends Controller
{
    /** F8 — Kemajuan & profil: statistik per topik, lencana, streak. */
    public function index(): View
    {
        $user = Auth::user();
        $progres = GameService::pastikanProgres($user);
        $totalXp = GameService::totalXp($user);
        $level = GameService::levelUntukXp($totalXp);

        $topics = Topic::withCount('questions')->orderBy('urutan')->get()->map(function (Topic $topic) use ($user) {
            $data = GameService::progresTopik($user, $topic);
            $topic->persen = GameService::persenTopik($user, $topic);
            $topic->misi_selesai = $data['misi_selesai'] ?? [];
            $topic->dikuasai = count($data['mastered'] ?? []);
            $topic->skor_terbaik = $data['skor_terbaik'] ?? 0;

            return $topic;
        });

        $semuaLencana = Badge::orderBy('id')->get();
        $dimiliki = $user->badges()->pluck('badges.slug')->all();

        $totalLatihan = $user->attempts()->where('type', 'latihan')->where('status', 'selesai')->count();
        $totalUjian = $user->attempts()->where('type', 'ujian')->where('status', 'selesai')->count();
        $totalBenar = $user->attempts()->where('status', 'selesai')->sum('correct_count');
        $totalJawab = $user->attempts()->where('status', 'selesai')->sum('total_count');

        return view('kemajuan.index', [
            'user' => $user,
            'karakter' => $user->character,
            'progres' => $progres,
            'totalXp' => $totalXp,
            'level' => $level,
            'topics' => $topics,
            'semuaLencana' => $semuaLencana,
            'dimiliki' => $dimiliki,
            'totalLatihan' => $totalLatihan,
            'totalUjian' => $totalUjian,
            'totalBenar' => $totalBenar,
            'totalJawab' => $totalJawab,
        ]);
    }
}
