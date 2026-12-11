@extends('layouts.app')

@section('konten')
<h1 style="font-size:24px; font-weight:800;">Pilih topik untuk mulai latihan</h1>
<p style="color:var(--gray); margin:4px 0 18px;">8 topik struktur data. Setiap latihan berisi 5 soal dengan tingkat kesulitan yang menyesuaikan jawabanmu.</p>
<div class="topic-grid">
    @foreach ($topik as $t)
        <div class="kartu topic-card">
            <div class="topic-top">
                <span class="topic-ic" style="background:{{ $t->latar }}; color:{{ $t->warna }};">@include('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 26])</span>
                @if ($t->persen >= 100)
                    <span class="badge-tuntas">@include('partials.ikon', ['nama' => 'centang', 'ukuran' => 14]) Tuntas</span>
                @endif
            </div>
            <h3>{{ $t->nama }}</h3>
            <p class="desc">{{ $t->deskripsi }}</p>
            <p style="color:var(--gray);font-size:13.5px;">{{ $t->questions_count }} soal · Penguasaan {{ $t->persen }}%</p>
            <div class="bar teal"><div style="width:{{ $t->persen }}%"></div></div>
            <a class="btn btn-topic" href="{{ route('topik.tampil', $t) }}" style="margin-top:4px;">Buka Topik</a>
        </div>
    @endforeach
</div>
@endsection
