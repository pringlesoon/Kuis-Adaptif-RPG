<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Services\GameService;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $topik = Topic::withCount('questions')->orderBy('id')->get()->map(function (Topic $t) use ($user) {
            $t->persen = GameService::persenTopik($user, $t);

            return $t;
        });

        return view('topik.index', ['topik' => $topik]);
    }

    public function tampil(Topic $topic): View
    {
        $user = auth()->user();

        return view('topik.tampil', [
            'topic' => $topic->loadCount('questions'),
            'persen' => GameService::persenTopik($user, $topic),
            'jumlahUlang' => $user->reviewQueue()
                ->whereHas('question', fn ($q) => $q->where('topic_id', $topic->id))
                ->count(),
        ]);
    }
}
