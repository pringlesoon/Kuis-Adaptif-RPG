@extends('layouts.app')

@section('title', $topic->nama)

@section('content')
    <a class="back-link" href="{{ route('topik.index') }}">← Semua topik</a>

    <div class="card">
        <div class="topik-head">
            <div class="topik-ikon" style="background: var(--orange-soft);">{{ $topic->ikon }}</div>
            <div>
                <h1 style="margin: 0;">{{ $topic->nama }}</h1>
                <p class="sub" style="margin: 0;">{{ $topic->deskripsi }}</p>
            </div>
        </div>
        <div class="bar-track" style="margin-top: 16px;"><div class="bar-fill" style="width: {{ $topic->persen }}%"></div></div>
        <div class="bar-label"><span>{{ $topic->persen }}% dikuasai</span><span>{{ $topic->questions->count() }} soal di bank</span></div>
    </div>

    <h2 class="mt-lg">Misi</h2>
    <p class="sub">Tiap misi berisi 10 soal latihan adaptif dengan 3 nyawa dan 3 skill.</p>

    <div class="grid">
        @foreach($misi as $mission)
            <div class="misi-row {{ $mission->terbuka ? '' : 'locked' }}">
                <div>
                    <strong>{{ $mission->judul }}</strong>
                    @if($mission->selesai)
                        <span class="tag done">✅ Selesai</span>
                    @elseif($mission->terbuka)
                        <span class="tag open">Terbuka</span>
                    @else
                        <span class="tag">🔒 Terkunci</span>
                    @endif
                    <div class="muted small" style="margin-top: 4px;">{{ $mission->deskripsi }}</div>
                </div>
                @if($mission->terbuka)
                    <form method="POST" action="{{ route('misi.mulai', $mission) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">{{ $mission->selesai ? 'Main Lagi' : 'Mulai Misi' }}</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    <div class="card mt">
        <h3>📝 Tentang latihan adaptif</h3>
        <p class="muted" style="margin: 0;">
            Soal dimulai dari tingkat sedang. Jawaban benar membuat soal berikutnya lebih susah,
            jawaban salah membuatnya lebih mudah. Setiap jawaban langsung diberi penjelasan,
            dan soal yang salah ditandai untuk diulang nanti.
        </p>
    </div>
@endsection
