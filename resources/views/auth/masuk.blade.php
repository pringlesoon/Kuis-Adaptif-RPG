@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <h2>Masuk</h2>
    <p class="sub">Lanjutkan petualanganmu dari tempat terakhir.</p>

    <form method="POST" action="{{ route('masuk') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" required>
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="ingat" value="1"> Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <p class="mt" style="text-align: center;">
        Belum punya akun? <a href="{{ route('daftar') }}">Daftar dulu</a>
    </p>
@endsection
