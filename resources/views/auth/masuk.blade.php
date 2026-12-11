@extends('layouts.app')

@section('tanpa_nav', 'ya')

@section('konten')
<div class="auth-wrap">
    <div class="auth-grid">
        <div class="auth-illus" aria-hidden="true">@include('partials.ilustrasi-auth')</div>
        <div class="kartu auth-card">
            <h1>Masuk</h1>
            <p class="auth-sub">Selamat datang kembali. Lanjutkan petualangan belajarmu.</p>
            <form method="POST" action="{{ route('masuk') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="field">
                    <div class="pw-row">
                        <label for="password">Kata Sandi</label>
                    </div>
                    <input id="password" type="password" name="password" placeholder="Kata sandi kamu" required>
                </div>
                <div class="field">
                    <label style="font-weight:400">
                        <input type="checkbox" name="ingat" value="1"> Ingat saya
                    </label>
                </div>
                <button class="btn" type="submit" style="width:100%;">Masuk</button>
            </form>
            <p class="auth-foot">Belum punya akun? <a class="link" href="{{ route('daftar') }}">Daftar</a></p>
        </div>
    </div>
</div>
@endsection
