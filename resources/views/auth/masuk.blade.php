@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2>Masuk</h2>
    <p class="sub">Selamat datang kembali. Lanjutkan petualanganmu.</p>

    @if($errors->any())
        <div class="alert alert-galat">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('masuk') }}" novalidate>
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="ingat" value="1"> Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk →</button>
    </form>

    <p class="mt" style="text-align: center;">
        Belum punya akun? <a href="{{ route('daftar') }}">Buat akun</a>
    </p>
@endsection
