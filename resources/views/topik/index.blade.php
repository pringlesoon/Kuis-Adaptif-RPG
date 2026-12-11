@extends('layouts.app')

@section('title', 'Pilih Topik')

@section('content')
    @php
        $tuntas = $topics->filter(fn($t) => count($t->misi_selesai) >= 3)->count();
        $pastel = ['#ffedd5', '#d9f2ed', '#dbeafe', '#f3e8ff', '#fce7f3', '#fef3c7', '#dcfce7', '#e0e7ff'];
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Peta pembelajaran</p>
            <h1>Pilih topik</h1>
            <p class="sub">Pelajari materi secara bertahap. Tiap topik punya 3 misi — misi berikut terbuka setelah misi sebelumnya selesai.</p>
        </div>
        <span class="pill pill-teal" style="margin-top: 8px;">{{ $tuntas }} dari 8 topik tuntas</span>
    </div>

    <div class="topik-grid">
        @foreach($topics as $topic)
            @php
                $selesai = count($topic->misi_selesai);
                $status = $topic->persen >= 100 || $selesai >= 3 ? 'Selesai' : ($topic->persen > 0 || $selesai > 0 ? 'Berlangsung' : 'Belum mulai');
                $pill = $status === 'Selesai' ? 'pill-green' : ($status === 'Berlangsung' ? 'pill-teal' : '');
                $aksen = $pastel[$loop->index % count($pastel)];
            @endphp
            <div class="card topik-card">
                <div class="topik-deco" style="background: {{ $aksen }};"></div>
                <div class="topik-top">
                    <div class="topik-ikon" style="background: {{ $aksen }};">{{ $topic->ikon }}</div>
                    <span class="pill {{ $pill }}">{{ $status }}</span>
                </div>
                <h3 class="topik-nama">{{ $topic->nama }}</h3>
                <p class="topik-desc">{{ $topic->deskripsi }}</p>
                <div class="topik-bar-wrap">
                    <div class="bar-track"><div class="bar-fill" style="width: {{ $topic->persen }}%"></div></div>
                    <div class="bar-label"><span>{{ $topic->persen }}% dikuasai</span><span>{{ $selesai }}/3</span></div>
                </div>
                <a class="btn btn-primary btn-sm topik-cta" href="{{ route('topik.tampil', $topic) }}">{{ $status === 'Belum mulai' ? 'Mulai →' : ($status === 'Selesai' ? 'Ulangi →' : 'Lanjutkan →') }}</a>
            </div>
        @endforeach
    </div>
@endsection
