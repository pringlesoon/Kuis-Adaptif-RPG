@extends('layouts.app')

@section('konten')
<div class="row-between" style="margin-bottom:14px;">
    <div>
        <p class="greet">Halo, {{ $karakter->nama }}!</p>
        <p class="greet-sub">Lanjutkan petualangan belajarmu hari ini.</p>
    </div>
    <span class="streak-chip">@include('partials.ikon', ['nama' => 'api', 'ukuran' => 17]) Streak {{ $progres->streak }} hari</span>
</div>

<a href="{{ route('profil.index') }}" style="text-decoration:none;color:inherit;display:block;">
    <div class="kartu char-card">
        <div class="char-avatar" style="background:var(--bg-soft)">@include('partials.avatar-orang', ['varian' => $karakter->avatar, 'warna' => $karakter->warna_pakaian, 'kelas' => $karakter->kelas, 'ukuran' => 84])</div>
        <div style="flex:1;min-width:0;">
            <div class="char-name">{{ $karakter->nama }} <span class="lvl-badge">Level {{ $level['level'] }}</span></div>
            <p class="char-class">{{ $karakter->namaKelas() }} · {{ $progres->total_xp }} XP</p>
            <div class="xpbar">
                <div class="bar-track"><div class="bar-fill xp" style="width:{{ $level['persen'] }}%"></div></div>
                <div class="bar-label"><span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP menuju Level {{ $level['level'] + 1 }}</span><span>{{ $level['persen'] }}%</span></div>
            </div>
        </div>
    </div>
</a>

<div class="stack" style="margin-top:16px;">
    @if ($jumlahUlang > 0)
        <div class="kartu reminder-card">
            <div class="reminder-ic">@include('partials.ikon', ['nama' => 'ulang', 'ukuran' => 26])</div>
            <div style="flex:1; min-width:200px;">
                <h3>Ada soal untuk diulang</h3>
                <p style="color:var(--gray);font-size:14px;">{{ $jumlahUlang }} soal menunggumu. Jawab benar untuk menghapusnya dari daftar.</p>
            </div>
            <a class="btn btn-auto" href="{{ route('pengulangan.index') }}">Ulangi sekarang</a>
        </div>
    @endif

    <div class="shortcut-grid">
        <a class="shortcut" href="{{ route('topik.index') }}">
            <span class="ic-box" style="background:var(--teal-soft); color:var(--teal);">@include('partials.ikon', ['nama' => 'topik', 'ukuran' => 24])</span>
            <span><h3>Pilih Topik</h3><p>8 topik struktur data</p></span>
        </a>
        <a class="shortcut" href="{{ route('ujian.index') }}">
            <span class="ic-box" style="background:#FFEDD5; color:var(--orange-dark);">@include('partials.ikon', ['nama' => 'ujian', 'ukuran' => 24])</span>
            <span><h3>Ujian Berwaktu</h3><p>10 soal, 10 menit</p></span>
        </a>
        <a class="shortcut" href="{{ route('kemajuan.index') }}">
            <span class="ic-box" style="background:var(--blue-soft); color:var(--blue);">@include('partials.ikon', ['nama' => 'kemajuan', 'ukuran' => 24])</span>
            <span><h3>Kemajuan</h3><p>Lihat topik terlemahmu</p></span>
        </a>
        <a class="shortcut" href="{{ route('profil.index') }}">
            <span class="ic-box" style="background:#FAE8FF; color:var(--purple);">@include('partials.ikon', ['nama' => 'profil', 'ukuran' => 24])</span>
            <span><h3>Profil</h3><p>Karakter, lencana, akun</p></span>
        </a>
    </div>

    <div class="stat-grid">
        <div class="kartu stat">
            <div class="angka">{{ $jumlahUlang }}</div>
            <div class="label">Soal untuk diulang</div>
            <a class="link" href="{{ route('pengulangan.index') }}">Lihat daftar →</a>
        </div>
        <div class="kartu stat">
            <div class="angka">{{ $lencana }} / {{ $totalLencana }}</div>
            <div class="label">Lencana</div>
            <a class="link" href="{{ route('kemajuan.index') }}">Lihat kemajuan →</a>
        </div>
        <div class="kartu stat">
            <div class="angka" style="font-size:28px;">@include('partials.ikon', ['nama' => 'ujian', 'ukuran' => 30])</div>
            <div class="label">Ujian berwaktu</div>
            <a class="link" href="{{ route('ujian.index') }}">Mulai ujian →</a>
        </div>
    </div>
</div>

<h2 class="section-title">Pilih Topik</h2>
<div class="topic-grid">
    @foreach ($topik as $t)
        <div class="kartu topic-card">
            <div class="topic-top">
                <span class="topic-ic" style="background:{{ $t->latar }}; color:{{ $t->warna }};">@include('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 26])</span>
            </div>
            <h3>{{ $t->nama }}</h3>
            <p class="desc">{{ $t->deskripsi }}</p>
            <p style="color:var(--gray);font-size:13.5px;">{{ $t->questions_count }} soal</p>
            <a class="btn btn-topic" href="{{ route('topik.tampil', $t) }}">Buka Topik</a>
        </div>
    @endforeach
</div>
@endsection
