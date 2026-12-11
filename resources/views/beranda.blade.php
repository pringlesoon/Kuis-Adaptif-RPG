@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="hero">
        <div class="card hero-main">
            <p class="muted" style="margin: 0;">{{ $tanggal }}</p>
            <h1>{{ $sapaan }}, {{ explode(' ', $user->name)[0] }}! 👋</h1>
            <p class="sub">Ruang petualanganmu — lanjutkan belajarmu hari ini.</p>

            <div class="char-card">
                <div class="avatar-box" style="background: {{ $karakter->warna_pakaian }}22;">{{ $karakter->avatar }}</div>
                <div style="flex: 1; min-width: 0;">
                    <div class="char-name">{{ $karakter->nama }} <span class="lvl-badge">Level {{ $level['level'] }}</span></div>
                    <div class="char-class">{{ $karakter->namaKelas() }}</div>
                    <div class="bar-track"><div class="bar-fill xp" style="width: {{ $level['persen'] }}%"></div></div>
                    <div class="bar-label"><span>{{ $level['sisa'] }} / {{ $level['perlu'] }} XP</span><span>menuju Level {{ $level['level'] + 1 }}</span></div>
                </div>
            </div>

            <div style="margin-top: 16px; display: flex; gap: 10px; flex-wrap: wrap;">
                <span class="streak-chip">🔥 {{ $progres->streak }} hari beruntun</span>
                <span class="streak-chip" style="background: var(--teal-soft); color: #5eead4;">⭐ {{ $progres->total_xp }} total XP</span>
                @if($progres->bank_waktu_menit > 0)
                    <span class="streak-chip" style="background: var(--blue-soft); color: #7dd3fc;">⏱️ +{{ $progres->bank_waktu_menit }} menit bank waktu ujian</span>
                @endif
            </div>
        </div>

        <div class="hero-side">
            @if($due > 0)
                <div class="card">
                    <h3>🔁 Ada {{ $due }} soal untuk diulang</h3>
                    <p class="muted small">Soal yang pernah salah muncul lagi di sini. Jawab dengan benar supaya materinya benar-benar nempel.</p>
                    <a class="btn btn-teal btn-block" href="{{ route('pengulangan.index') }}">Ulangi Sekarang</a>
                </div>
            @endif

            <div class="card">
                <h3>🧭 Lanjutkan</h3>
                @if($lanjutTopik)
                    <p class="muted small">{{ $lanjutTopik->nama }} — lanjutkan latihanmu di topik ini.</p>
                    <a class="btn btn-primary btn-block" href="{{ route('topik.tampil', $lanjutTopik) }}">Lanjutkan</a>
                @else
                    <p class="muted small">Mulai dari Array — topik pertama struktur data.</p>
                    <a class="btn btn-primary btn-block" href="{{ route('topik.index') }}">Mulai Belajar</a>
                @endif
            </div>
        </div>
    </div>

    <h2 class="mt">Delapan Topik</h2>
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
                <div class="bar-track"><div class="bar-fill teal" style="width: {{ $topic->persen }}%"></div></div>
                <div class="bar-label"><span>{{ $topic->persen }}% dikuasai</span></div>
                <a class="btn btn-block" href="{{ route('topik.tampil', $topic) }}">Buka Topik</a>
            </div>
        @endforeach
    </div>
@endsection
