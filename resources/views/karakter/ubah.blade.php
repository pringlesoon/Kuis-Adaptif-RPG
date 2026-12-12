@extends('layouts.app')

@section('konten')
@php
    // Subtitle preview awal mengikuti format prototipe: "Ksatria Array • Level 2".
    // Level dihitung dari total XP pengguna via GameService (aturan XP/level tidak diubah).
    $levelPreview = \App\Services\GameService::levelUntukXp((int) ($karakter->user->progress->total_xp ?? 0))['level'];
    $namaKelasLengkap = ['ksatria' => 'Ksatria Array', 'penyihir' => 'Penyihir Pointer', 'penjaga' => 'Penjaga Tree'];
    $kelasTerpilih = old('kelas', $karakter->kelas);
    $subjudulPreview = isset($namaKelasLengkap[$kelasTerpilih])
        ? $namaKelasLengkap[$kelasTerpilih] . ' • Level ' . $levelPreview
        : 'Pilih kelas dulu yuk';
@endphp
<div style="max-width:1020px;">
    <h1 style="font-size:26px; font-weight:800; color:var(--teal);">Ubah karakter</h1>
    <p style="color:var(--gray); margin:4px 0 20px;">Perbarui nama, kelas, avatar, atau warna karaktermu.</p>
    <div class="char-layout">
        <div class="preview-box kartu">
            <div id="preview-avatar-box" style="border-radius:22px; width:120px; height:120px; display:flex; align-items:flex-end; justify-content:center; overflow:hidden;">
                <div id="preview-avatar">@include('partials.avatar-orang', ['varian' => old('avatar', $karakter->avatar), 'warna' => old('warna_pakaian', $karakter->warna_pakaian), 'kelas' => old('kelas', $karakter->kelas), 'ukuran' => 120])</div>
            </div>
            <div class="preview-name" id="preview-nama">{{ old('nama', $karakter->nama) }}</div>
            <div class="preview-class" id="preview-kelas">{{ $subjudulPreview }}</div>
        </div>
        <form method="POST" action="{{ route('karakter.perbarui') }}">
            @csrf
            @method('PUT')
            <div class="stack">
                <div class="kartu">
                    @include('karakter._form', ['karakter' => $karakter, 'level' => $levelPreview])
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="btn" type="submit" style="flex:1;">Simpan Perubahan</button>
                    <a href="{{ route('profil.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
