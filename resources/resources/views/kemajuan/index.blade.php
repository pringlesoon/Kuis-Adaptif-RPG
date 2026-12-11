@extends('layouts.app')

@section('konten')
<h1 style="font-size:24px; font-weight:800; margin-bottom:4px;">Kemajuan</h1>
<p style="color:var(--gray); margin-bottom:16px;">Lihat seberapa jauh progres belajarmu. Untuk kartu karakter dan akun, buka halaman <a href="{{ route('profil.index') }}">Profil</a>.</p>

<div class="stat-grid">
    <div class="kartu stat-box">
        <div class="num">{{ $progres->total_xp }} XP</div>
        <div class="lbl">Total XP · Level {{ $level['level'] }}</div>
    </div>
    <div class="kartu stat-box">
        <div class="num">{{ $jumlahSesi }}</div>
        <div class="lbl">Total Sesi Selesai</div>
    </div>
    <div class="kartu stat-box">
        <div class="num">{{ $ketepatan }}%</div>
        <div class="lbl">Ketepatan ({{ $totalJawaban }} jawaban)</div>
    </div>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Penguasaan Topik</h2>
    @foreach ($topik as $t)
        <div class="prog-row">
            <div class="pr-head">
                <span class="pr-name"><span class="topic-ic" style="width:34px;height:34px;border-radius:10px;background:{{ $t->latar }};color:{{ $t->warna }};">@include('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 18])</span> {{ $t->nama }}</span>
                <span class="pr-pct">{{ $t->persen }}%</span>
            </div>
            <div class="bar teal"><div style="width:{{ $t->persen }}%"></div></div>
        </div>
    @endforeach
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Soal untuk Diulang ({{ $antrean->count() }})</h2>
    @if ($antrean->isEmpty())
        <div class="empty-state">
            <p>Tidak ada soal yang perlu diulang.</p>
        </div>
    @else
        @foreach ($antrean as $a)
            <div class="wrong-item">
                <div>
                    <p class="t">{{ $a->question->pertanyaan }}</p>
                    <p class="s">{{ $a->question->topic->nama }} · salah {{ $a->jumlah_salah }}x</p>
                </div>
                <span class="tag">{{ $a->question->topic->nama }}</span>
            </div>
        @endforeach
        <a class="btn" href="{{ route('pengulangan.index') }}" style="margin-top:12px;">Mulai Pengulangan</a>
    @endif
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Lencana Pencapaian ({{ $lencana->count() }} / {{ $totalLencana }})</h2>
    @if ($lencana->isEmpty())
        <div class="empty-state">
            <p>Belum ada lencana. Selesaikan satu sesi latihan untuk membuka lencana pertama!</p>
        </div>
    @else
        <div class="badge-grid">
            @foreach ($lencana as $b)
                <div class="badge-item">
                    <div class="b-ic">{{ $b->ikon }}</div>
                    <div class="b-name">{{ $b->nama }}</div>
                    <div class="b-req">{{ $b->deskripsi }}</div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
