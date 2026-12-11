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
<main>
    <div class="container-narrow">
        <div class="auth-wrap">
            <div class="auth-card">
                <div class="auth-logo">
                    <div class="brand-logo">⚔️</div>
                    <div>
                        <div class="brand-name">Kuis Adaptif RPG</div>
                        <div class="brand-sub">Petualangan belajar Struktur Data</div>
                    </div>
                </div>

                @if(session('sukses'))
                    <div class="alert alert-sukses">{{ session('sukses') }}</div>
                @endif
                @if(session('galat'))
                    <div class="alert alert-galat">{{ session('galat') }}</div>
                @endif

                @yield('content')
            </div>

            <aside class="auth-side">
                <span class="deco" style="width: 180px; height: 180px; top: -70px; right: -60px;"></span>
                <span class="deco" style="width: 120px; height: 120px; bottom: -50px; left: -40px;"></span>
                <div class="sparkles">✦&nbsp;&nbsp;✧&nbsp;&nbsp;✦</div>
                <div class="auth-side-emoji">🧑🏻‍💻</div>
                <span class="auth-side-chip">{ data: RPG }</span>
                <h3>Belajar sambil naik level!</h3>
                <p>Jawab soal, kumpulkan XP, dan taklukkan delapan topik Struktur Data.</p>
            </aside>
        </div>
    </div>
</main>
</body>
</html>
