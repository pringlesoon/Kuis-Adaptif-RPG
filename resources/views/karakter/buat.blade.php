@extends('layouts.app')

@section('konten')
<div style="max-width:1020px;">
    <h1 style="font-size:26px; font-weight:800; color:var(--teal);">Buat karaktermu</h1>
    <p style="color:var(--gray); margin:4px 0 20px;">Karakter dibuat sekali saja di awal. Nanti dia yang naik level setiap kamu belajar. Nama dan gaya masih bisa diubah lagi di Profil.</p>
    <div class="char-layout">
        <div class="preview-box kartu">
            <div id="preview-avatar-box" style="border-radius:22px; width:120px; height:120px; display:flex; align-items:flex-end; justify-content:center; overflow:hidden;">
                <div id="preview-avatar">@include('partials.avatar-orang', ['varian' => old('avatar', '⚔️'), 'warna' => old('warna_pakaian', '#F97316'), 'kelas' => old('kelas', 'ksatria'), 'ukuran' => 120])</div>
            </div>
            <div class="preview-name" id="preview-nama">{{ old('nama', 'Karakter Kamu') }}</div>
            <div class="preview-class" id="preview-kelas">{{ $kelas[old('kelas', 'ksatria')] ?? 'Pilih kelas dulu yuk' }}</div>
        </div>
        <form method="POST" action="{{ route('karakter.simpan') }}">
            @csrf
            <div class="stack">
                <div class="kartu">
                    @include('karakter._form', ['karakter' => null])
                </div>
                <button class="btn" type="submit">Simpan dan mulai</button>
            </div>
        </form>
    </div>
</div>
@endsection
