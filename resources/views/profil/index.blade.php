@extends('layouts.app')

@section('konten')
<h1 style="font-size:24px; font-weight:800; margin-bottom:16px;">Profil</h1>

<div class="kartu">
    <div class="profile-card">
        <div class="char-avatar" style="background:var(--bg-soft)">@include('partials.avatar-orang', ['varian' => $karakter->avatar, 'warna' => $karakter->warna_pakaian, 'kelas' => $karakter->kelas, 'ukuran' => 84])</div>
        <div style="flex:1;min-width:0;">
            <div class="char-name">{{ $karakter->nama }} <span class="lvl-badge">Level {{ $level['level'] }}</span></div>
            <p class="char-class">{{ $karakter->namaKelas() }} · {{ $progres->total_xp }} XP · 🔥 Streak {{ $progres->streak }} hari</p>
            <div class="xpbar">
                <div class="bar-track"><div class="bar-fill xp" style="width:{{ $level['persen'] }}%"></div></div>
                <div class="bar-label"><span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP menuju Level {{ $level['level'] + 1 }}</span><span>{{ $level['persen'] }}%</span></div>
            </div>
        </div>
    </div>
    <p style="margin-top:16px">
        <a class="btn btn-secondary" href="{{ route('karakter.ubah') }}">@include('partials.ikon', ['nama' => 'pensil', 'ukuran' => 18]) Ubah Karakter</a>
    </p>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:6px;">Akun</h2>
    <div class="settings-row">
        <span class="t">Nama</span>
        <span class="s">{{ $pengguna->name }}</span>
    </div>
    <div class="settings-row">
        <span class="t">Email</span>
        <span class="s">{{ $pengguna->email }}</span>
    </div>
    <div class="settings-row">
        <span class="t">Bergabung sejak</span>
        <span class="s">{{ $pengguna->created_at->translatedFormat('d F Y') }}</span>
    </div>
    <div class="settings-row">
        <span class="t">Lencana</span>
        <span class="s">{{ $dimiliki }} / {{ $totalLencana }}</span>
    </div>
    <form method="POST" action="{{ route('keluar') }}" style="margin-top:16px;">
        @csrf
        <button class="btn merah" type="submit">@include('partials.ikon', ['nama' => 'keluar', 'ukuran' => 18]) Keluar</button>
    </form>
</div>

<p style="margin-top:16px;color:var(--gray);">Untuk statistik belajar, penguasaan topik, dan soal yang perlu diulang, buka halaman <a href="{{ route('kemajuan.index') }}">Kemajuan</a>.</p>
@endsection
