<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kuis Adaptif RPG') — Kuis Adaptif RPG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ route('beranda') }}">
            <span class="brand-logo">⚔️</span>
            <span>Kuis Adaptif RPG<small>Struktur Data</small></span>
        </a>
        <nav class="nav">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">🏠 Beranda</a>
            <a href="{{ route('topik.index') }}" class="{{ request()->routeIs('topik.*') ? 'active' : '' }}">🧩 Topik</a>
            <a href="{{ route('ujian.index') }}" class="{{ request()->routeIs('ujian.*') ? 'active' : '' }}">⏱️ Ujian</a>
            <a href="{{ route('kemajuan.index') }}" class="{{ request()->routeIs('kemajuan.*') ? 'active' : '' }}">📈 Kemajuan</a>
        </nav>
        @auth
            @php
                $pengguna = auth()->user();
                $progresChip = $pengguna->progress;
                $levelChip = $progresChip ? \App\Services\GameService::levelUntukXp($progresChip->total_xp) : null;
            @endphp
            <span class="user-chip">
                @if($pengguna->character)
                    <span class="avatar-mini" style="background: {{ $pengguna->character->warna_pakaian }}">{{ $pengguna->character->avatar }}</span>
                    <span>{{ $pengguna->character->nama }}</span>
                @else
                    <span>{{ $pengguna->name }}</span>
                @endif
                @if($levelChip)
                    <span class="xp-mini">⭐ Lv {{ $levelChip['level'] }} · {{ $progresChip->total_xp }} XP</span>
                @endif
            </span>
        @endauth
    </div>
</header>

<main>
    <div class="container">
        @if(session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
        @endif
        @if(session('galat'))
            <div class="alert alert-galat">{{ session('galat') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-galat">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="footer">
    Kuis Adaptif Berbasis RPG untuk Pembelajaran Struktur Data — Zhambov Group, Teknik Informatika Universitas YARSI
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
