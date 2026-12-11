@extends('layouts.app')

@section('title', 'Ubah Karakter')

@section('content')
    <h1>Ubah Karakter</h1>
    <p class="sub">Nama dan gayamu bisa diubah kapan saja. Level, XP, dan lencana tetap tersimpan.</p>

    <form method="POST" action="{{ route('karakter.perbarui') }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label>Pilih avatar</label>
            <div class="pilih-grid">
                @foreach($avatar as $a)
                    <label class="pilih-kartu">
                        <input type="radio" name="avatar" value="{{ $a }}" {{ old('avatar', $karakter->avatar) === $a ? 'checked' : '' }} required hidden>
                        <div class="pilih-ikon">{{ $a }}</div>
                        <div class="pilih-nama">Avatar</div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="field">
            <label>Pilih kelas</label>
            <div class="pilih-grid">
                @foreach($kelas as $kode => $namaKelas)
                    <label class="pilih-kartu">
                        <input type="radio" name="kelas" value="{{ $kode }}" {{ old('kelas', $karakter->kelas) === $kode ? 'checked' : '' }} required hidden>
                        <div class="pilih-ikon">{{ $kode === 'ksatria' ? '⚔️' : ($kode === 'penyihir' ? '🪄' : '🛡️') }}</div>
                        <div class="pilih-nama">{{ $namaKelas }}</div>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="field">
            <label for="nama">Nama karakter</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $karakter->nama) }}" maxlength="12" required>
            <div class="hint">Maksimal 12 huruf.</div>
        </div>

        <div class="field">
            <label>Warna pakaian</label>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                @foreach($warna as $kode => $namaWarna)
                    <label title="{{ $namaWarna }}">
                        <input type="radio" name="warna_pakaian" value="{{ $kode }}" {{ old('warna_pakaian', $karakter->warna_pakaian) === $kode ? 'checked' : '' }} required hidden>
                        <span class="warna-chip" style="background: {{ $kode }}; display: inline-block;"></span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Simpan Perubahan</button>
    </form>
@endsection
