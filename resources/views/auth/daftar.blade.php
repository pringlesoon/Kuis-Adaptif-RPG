@extends('layouts.app')

@section('tanpa_nav', 'ya')

@section('konten')
<div class="auth-wrap">
    <div class="auth-grid">
        <div class="auth-illus" aria-hidden="true">@include('partials.ilustrasi-auth')</div>
        <div class="kartu auth-card">
            <h1>Buat akun</h1>
            <p class="auth-sub">Satu akun untuk semua latihan struktur data dan karakter RPG-mu.</p>
            <form method="POST" action="{{ route('daftar') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" placeholder="Nama kamu" value="{{ old('name') }}" required autofocus>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" placeholder="Buat kata sandi" required>
                    <p class="hint-text">Minimal 8 karakter. Pakai yang mudah kamu ingat.</p>
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>
                <button class="btn" type="submit" style="width:100%;">Daftar</button>
            </form>
            <p class="auth-foot">Sudah punya akun? <a class="link" href="{{ route('masuk') }}">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
