@extends('layouts.app')

@section('konten')
<div class="kartu">
    <div style="display:flex;gap:16px;align-items:flex-start;">
        <span class="topic-ic" style="background:{{ $topic->latar }}; color:{{ $topic->warna }};">@include('partials.ikon', ['nama' => $topic->ikon ?? 'topik', 'ukuran' => 26])</span>
        <div style="flex:1;min-width:0;">
            <h1 style="font-size:24px;font-weight:800;">{{ $topic->nama }}</h1>
            <p style="color:var(--gray);">{{ $topic->deskripsi }}</p>
        </div>
    </div>
    <p style="margin-top:14px;">{{ $topic->questions_count }} soal · Penguasaan kamu {{ $persen }}%</p>
    <div class="bar teal"><div style="width:{{ $persen }}%"></div></div>
    @if ($jumlahUlang > 0)
        <p class="notice-info" style="margin-top:14px;margin-bottom:0;">Ada {{ $jumlahUlang }} soal dari topik ini yang perlu diulang.</p>
    @endif
    <form method="POST" action="{{ route('latihan.mulai', $topic) }}" style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;">
        @csrf
        <button class="btn" type="submit" style="flex:1;">Mulai Latihan (5 soal)</button>
        <a class="btn btn-ghost" href="{{ route('topik.index') }}">Kembali</a>
    </form>
</div>

<div class="kartu">
    <h3 style="font-size:17px;margin-bottom:10px;">Aturan latihan adaptif</h3>
    <ul style="margin:0; padding-left:20px; color:var(--gray); font-size:14.5px; display:grid; gap:5px;">
        <li>Soal pertama tingkat <strong>Sedang</strong>.</li>
        <li>Jawaban benar → soal berikutnya lebih sulit. Jawaban salah → lebih mudah.</li>
        <li>XP per soal: Mudah 10, Sedang 15, Susah 20.</li>
        <li>Soal yang salah masuk ke daftar <a href="{{ route('pengulangan.index') }}">Pengulangan</a>.</li>
    </ul>
</div>
@endsection
