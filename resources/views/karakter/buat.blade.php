@extends('layouts.app')

@section('title', 'Buat Karakter')

@section('content')
    <h1>Buat Karaktermu</h1>
    <p class="sub">Karakter dibuat sekali di awal. Nama dan gayanya masih bisa diubah lagi nanti.</p>

    <form method="POST" action="{{ route('karakter.simpan') }}">
        @csrf

        <div class="field">
            <label>Pilih avatar</label>
            <div class="pilih-grid">
                @foreach($avatar as $a)
                    <label class="pilih-kartu">
                        <input type="radio" name="avatar" value="{{ $a }}" {{ old('avatar') === $a ? 'checked' : '' }} required hidden>
                        <div class="pilih-ikon">{{ $a }}</div>
                        <div class="pilih-nama">Avatar</div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="field">
            <label>Pilih kelas</label>
            <div class="pilih-grid">
                <label class="pilih-kartu">
                    <input type="radio" name="kelas" value="ksatria" {{ old('kelas') === 'ksatria' ? 'checked' : '' }} required hidden>
                    <div class="pilih-ikon">⚔️</div>
                    <div class="pilih-nama">Ksatria</div>
                    <div class="pilih-desc">Seimbang dan tahan banting.</div>
                </label>
                <label class="pilih-kartu">
                    <input type="radio" name="kelas" value="penyihir" {{ old('kelas') === 'penyihir' ? 'checked' : '' }} required hidden>
                    <div class="pilih-ikon">🪄</div>
                    <div class="pilih-nama">Penyihir</div>
                    <div class="pilih-desc">Pintar dan cepat memahami.</div>
                </label>
                <label class="pilih-kartu">
                    <input type="radio" name="kelas" value="penjaga" {{ old('kelas') === 'penjaga' ? 'checked' : '' }} required hidden>
                    <div class="pilih-ikon">🛡️</div>
                    <div class="pilih-nama">Penjaga</div>
                    <div class="pilih-desc">Tekun dan tidak mudah menyerah.</div>
                </label>
            </div>
        </div>

        <div class="field">
            <label for="nama">Nama karakter</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" maxlength="12" required>
            <div class="hint">Maksimal 12 huruf.</div>
        </div>

        <div class="field">
            <label>Warna pakaian</label>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                @foreach($warna as $kode => $namaWarna)
                    <label title="{{ $namaWarna }}">
                        <input type="radio" name="warna_pakaian" value="{{ $kode }}" {{ old('warna_pakaian') === $kode ? 'checked' : '' }} required hidden>
                        <span class="warna-chip" style="background: {{ $kode }}; display: inline-block;"></span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Simpan Karakter</button>
    </form>
@endsection
