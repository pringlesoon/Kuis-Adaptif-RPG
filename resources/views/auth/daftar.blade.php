@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h2>Buat akun</h2>
    <p class="sub">Daftar dulu untuk memulai petualangan belajarmu.</p>

    <form method="POST" action="{{ route('daftar') }}" novalidate>
        @csrf

        <div class="field">
            <label for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkapmu" required autofocus>
            @error('name')<div class="hint" style="color: var(--red);">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
            @error('email')<div class="hint" style="color: var(--red);">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
            <div class="hint">Minimal 8 karakter.</div>
            @error('password')<div class="hint" style="color: var(--red);">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar →</button>
    </form>

    <p class="mt" style="text-align: center;">
        Sudah punya akun? <a href="{{ route('masuk') }}">Masuk</a>
    </p>
@endsection
