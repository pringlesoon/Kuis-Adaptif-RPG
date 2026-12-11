@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <h2>Buat Akun</h2>
    <p class="sub">Daftar sekali, lalu buat karaktermu dan mulai berlatih.</p>

    <form method="POST" action="{{ route('daftar') }}">
        @csrf

        <div class="field">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" required>
            <div class="hint">Minimal 8 karakter.</div>
        </div>

        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <p class="mt" style="text-align: center;">
        Sudah punya akun? <a href="{{ route('masuk') }}">Masuk</a>
    </p>
@endsection
