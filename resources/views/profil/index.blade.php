@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Identitas petualang</p>
            <h1>Profil</h1>
            <p class="sub">Akun dan karakter kamu. Penguasaan materi dan lencana ada di halaman Kemajuan.</p>
        </div>
        <a class="btn btn-outline btn-sm" href="{{ route('karakter.ubah') }}" style="margin-top: 8px;">✏️ Ubah karakter</a>
    </div>

    <div class="card">
        <div class="char-card">
            <div class="avatar-box" style="background: {{ $karakter->warna_pakaian }}22;">{{ $karakter->avatar }}</div>
            <div style="flex: 1; min-width: 0;">
                <div class="char-name">{{ $karakter->nama }}</div>
                <div class="char-class">{{ $karakter->nama }} · @include('partials.nama-kelas', ['kode' => $karakter->kelas])</div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px;">
                    <span class="pill pill-yellow">⭐ Level {{ $level['level'] }}</span>
                    <span class="pill pill-orange">{{ $totalXp }} XP</span>
                    <span class="pill">🔥 {{ $progres->streak }} hari streak</span>
                </div>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <div style="display: flex; justify-content: space-between; gap: 12px;" class="small muted">
                <span>Menuju Level {{ $level['level'] + 1 }}</span>
                <span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP</span>
            </div>
            <span class="bar-track" style="margin-top: 6px;"><span class="bar-fill" style="display: block; width: {{ $level['persen'] }}%;"></span></span>
        </div>
    </div>

    <div class="grid grid-2 mt">
        <div class="card">
            <h3 style="margin: 0 0 12px;">Akun</h3>
            <div style="display: grid; gap: 10px;">
                <div><div class="small muted">Nama</div><div style="font-weight: 800;">{{ $user->name }}</div></div>
                <div><div class="small muted">Email</div><div style="font-weight: 800;">{{ $user->email }}</div></div>
                <div><div class="small muted">Bergabung sejak</div><div style="font-weight: 800;">{{ $user->created_at->translatedFormat('d F Y') }}</div></div>
            </div>
        </div>
        <div class="card">
            <h3 style="margin: 0 0 12px;">Ringkasan</h3>
            <div style="display: grid; gap: 10px;">
                <div><div class="small muted">Lencana dibuka</div><div style="font-weight: 800;">{{ $dimiliki }} / {{ $totalLencana }}</div></div>
                <div><div class="small muted">Lihat detail penguasaan dan lencana</div><a class="btn btn-outline btn-sm" href="{{ route('kemajuan.index') }}" style="margin-top: 6px;">📈 Buka Kemajuan</a></div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('keluar') }}" class="mt">
        @csrf
        <button type="submit" class="btn btn-danger-text btn-sm">Keluar dari akun</button>
    </form>
@endsection
