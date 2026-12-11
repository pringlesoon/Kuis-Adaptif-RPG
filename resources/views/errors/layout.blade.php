<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan') — Kuis Adaptif RPG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main>
    <div class="container">
        <div class="error-wrap">
            <div class="card error-card">
                <div style="font-size: 52px; line-height: 1.2;">⚔️</div>
                <div class="error-kode">@yield('kode')</div>
                <h1>@yield('judul')</h1>
                <p class="sub">@yield('pesan')</p>
                <div class="mt" style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                    <a class="btn btn-primary" href="{{ route('beranda') }}">Kembali ke beranda</a>
                    <a class="btn btn-outline" href="javascript:history.back()">Halaman sebelumnya</a>
                </div>
            </div>
        </div>
    </div>
</main>
<footer class="footer">
    Kuis Adaptif Berbasis RPG untuk Pembelajaran Struktur Data — Zhambov Group
</footer>
</body>
</html>
