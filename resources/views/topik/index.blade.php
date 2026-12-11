@extends('layouts.app')

@section('title', 'Pilih Topik')

@section('content')
    <h1>Pilih Topik</h1>
    <p class="sub">Delapan topik struktur data. Tiap topik punya 3 misi — misi berikut terbuka setelah misi sebelumnya selesai.</p>

    <div class="grid grid-2">
        @foreach($topics as $topic)
            <div class="card topik-card">
                <div class="topik-head">
                    <div class="topik-ikon">{{ $topic->ikon }}</div>
                    <div>
                        <h3 style="margin: 0;">{{ $topic->nama }}</h3>
                        <span class="muted small">{{ $topic->questions_count }} soal · {{ count($topic->misi_selesai) }}/3 misi selesai</span>
                    </div>
                </div>
                <p class="muted small" style="margin: 0;">{{ $topic->deskripsi }}</p>
                <div class="bar-track"><div class="bar-fill teal" style="width: {{ $topic->persen }}%"></div></div>
                <div class="bar-label"><span>{{ $topic->persen }}% dikuasai</span></div>
                <a class="btn btn-primary btn-block" href="{{ route('topik.tampil', $topic) }}">Buka Topik</a>
            </div>
        @endforeach
    </div>
@endsection
