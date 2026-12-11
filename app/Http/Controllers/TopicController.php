<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Services\GameService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TopicController extends Controller
{
    /** F4 — Daftar 8 topik beserta progresnya. */
    public function index(): View
    {
        $user = Auth::user();

        $topics = Topic::withCount('questions')->orderBy('urutan')->get()->map(function (Topic $topic) use ($user) {
            $topic->persen = GameService::persenTopik($user, $topic);
            $topic->misi_selesai = GameService::progresTopik($user, $topic)['misi_selesai'] ?? [];

            return $topic;
        });

        return view('topik.index', ['topics' => $topics]);
    }

    /** F4 — Detail satu topik: 3 misi dengan status terkunci/terbuka. */
    public function tampil(Topic $topic): View
    {
        $user = Auth::user();
        $topic->load(['missions', 'questions']);
        $topic->persen = GameService::persenTopik($user, $topic);

        $misi = $topic->missions->map(function ($mission) use ($user, $topic) {
            $mission->terbuka = GameService::misiTerbuka($user, $topic, $mission->nomor);
            $mission->selesai = in_array($mission->nomor, GameService::progresTopik($user, $topic)['misi_selesai'] ?? [], true);

            return $mission;
        });

        return view('topik.tampil', [
            'topic' => $topic,
            'misi' => $misi,
        ]);
    }
}
