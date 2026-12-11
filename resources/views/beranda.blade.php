@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $targetTopik = $lanjutTopik ?? $topics->first();
        $tuntas = $topics->filter(fn($t) => count($t->misi_selesai ?? []) >= 3)->count();
    @endphp

    <div class="hero-head">
        <div>
            <p class="eyebrow">Ruang petualanganmu</p>
            <h1>Halo, {{ $karakter->nama }}! 👋</h1>
            <p class="sub">Siap menambah pemahaman Struktur Data hari ini?</p>
        </div>
        <div class="streak-card">
            <b>🔥 {{ $progres->streak }} hari</b>
            <span>Streak belajar</span>
        </div>
    </div>

    <div class="card mt">
        <div class="char-card">
            <div class="avatar-box" style="background: {{ $karakter->warna_pakaian }}22;">{{ $karakter->avatar }}</div>
            <div style="flex: 1; min-width: 0;">
                <div class="char-name">{{ $karakter->nama }}<span class="lvl-badge">⭐ Level {{ $level['level'] }}</span></div>
                <div class="char-class">@include('partials.nama-kelas', ['kode' => $karakter->kelas]) · Petualang Struktur Data</div>
                <div class="bar-track" style="margin-top: 10px;"><div class="bar-fill xp" style="width: {{ $level['persen'] }}%"></div></div>
                <div class="bar-label"><span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP menuju level berikutnya</span><span>{{ $totalXp }} total XP</span></div>
            </div>
        </div>
    </div>

    <div class="grid grid-2 mt">
        <div class="card">
            <p class="eyebrow">Mulai petualangan</p>
            <div style="display: flex; gap: 14px; align-items: flex-start;">
                <div style="flex: 1; min-width: 0;">
                    <h2>{{ $lanjutTopik ? 'Lanjutkan ' . $targetTopik->nama : 'Mulai dari ' . $targetTopik->nama }}</h2>
                    <p class="sub" style="margin: 0;">{{ $targetTopik->deskripsi }}</p>
                </div>
                <div class="mini-card-ikon" style="background: var(--orange-soft);">{{ $targetTopik->ikon }}</div>
            </div>
            <div style="border-top: 1px solid var(--track); margin-top: 18px; padding-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                @if($targetTopik->urutan === 1 && $targetTopik->persen == 0)
                    <span class="pill pill-teal">🧩 Topik pertama</span>
                @else
                    <span class="pill pill-teal">{{ count($targetTopik->misi_selesai ?? []) }}/3 misi selesai</span>
                @endif
                <a class="btn btn-primary btn-sm" href="{{ route('topik.tampil', $targetTopik) }}">Mulai latihan →</a>
            </div>
        </div>

        <div class="card">
            <p class="eyebrow">Target berikutnya</p>
            <h2>Pilih topik belajar</h2>
            <p class="sub" style="margin: 0;">Ada delapan topik yang bisa kamu pelajari secara bertahap.</p>
            <div style="border-top: 1px solid var(--track); margin-top: 18px; padding-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                <span class="pill pill-blue">{{ $tuntas }} / 8 topik tuntas</span>
                <a class="btn btn-outline btn-sm" href="{{ route('topik.index') }}">Lihat topik →</a>
            </div>
        </div>
    </div>

    <div class="grid grid-3 mt">
        <div class="card mini-card">
            <div class="mini-card-ikon">⏱️</div>
            <div>
                <h3>Ujian berwaktu</h3>
                <p>Uji pemahamanmu dengan batas waktu.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="{{ route('ujian.index') }}">Buka</a>
        </div>
        <div class="card mini-card">
            <div class="mini-card-ikon">📈</div>
            <div>
                <h3>Kemajuan belajar</h3>
                <p>Lihat statistik dan topik yang perlu ditingkatkan.</p>
            </div>
            <a class="btn btn-outline btn-sm" href="{{ route('kemajuan.index') }}">Lihat</a>
        </div>
        <div class="card mini-card">
            <div class="mini-card-ikon">🔁</div>
            <div>
                <h3>Pengulangan soal</h3>
                <p>{{ $due > 0 ? $due . ' soal menunggu diulang.' : 'Tidak ada soal yang perlu diulang.' }}</p>
            </div>
            <a class="btn btn-outline btn-sm" href="{{ route('pengulangan.index') }}">Buka</a>
        </div>
    </div>
@endsection
