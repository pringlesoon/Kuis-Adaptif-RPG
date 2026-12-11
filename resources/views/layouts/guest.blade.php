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
                    <h1 style="margin-bottom: 0;">Kuis Adaptif RPG</h1>
                    <p class="muted" style="margin: 4px 0 0;">Belajar struktur data sambil berpetualang</p>
                </div>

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

                <div class="card">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
