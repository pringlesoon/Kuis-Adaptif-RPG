@extends('layouts.app')

@section('title', 'Ubah Karakter')

@section('content')
    @php
        $kelasFigma = [
            'ksatria' => ['ikon' => '⚔️', 'nama' => 'Ksatria Array', 'deskripsi' => 'Tangguh dan teratur dalam menyusun data.'],
            'penyihir' => ['ikon' => '🪄', 'nama' => 'Penyihir Pointer', 'deskripsi' => 'Lincah memahami alamat dan hubungan data.'],
            'penjaga' => ['ikon' => '🛡️', 'nama' => 'Penjaga Tree', 'deskripsi' => 'Teliti membaca struktur yang bertingkat.'],
        ];
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Profil karakter</p>
            <h1>Ubah karakter</h1>
            <p class="sub">Nama dan gayamu bisa diubah kapan saja. Level, XP, dan lencana tetap tersimpan.</p>
        </div>
        <span class="mode-chip" style="margin-top: 8px;">🎮 RPG Mode</span>
    </div>

    <div class="karakter-wrap">
        <div class="preview-panel">
            <p class="preview-label">PRATINJAU KARAKTER</p>
            <div class="preview-avatar" id="preview-avatar" style="border-color: {{ $karakter->warna_pakaian }};">{{ $karakter->avatar }}</div>
            <div class="preview-nama" id="preview-nama">{{ $karakter->nama }}</div>
            <div class="preview-kelas" id="preview-kelas">{{ $kelasFigma[$karakter->kelas]['ikon'] ?? '🛡️' }} {{ $kelasFigma[$karakter->kelas]['nama'] ?? $karakter->namaKelas() }}</div>
            <p class="preview-note">Level, XP, dan lencana tetap tersimpan.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('karakter.perbarui') }}" id="form-karakter" novalidate>
                @csrf
                @method('PUT')

                <div class="form-section">
                    <h3>1. Pilih avatar</h3>
                    <p class="desc">Pilih satu avatar untuk karakter RPG-mu.</p>
                    <div class="pilih-grid">
                        @foreach($avatar as $a)
                            <label class="pilih-kartu">
                                <input type="radio" name="avatar" value="{{ $a }}" {{ old('avatar', $karakter->avatar) === $a ? 'checked' : '' }} required hidden>
                                <div class="pilih-ikon">{{ $a }}</div>
                                <div class="pilih-nama">Avatar {{ $loop->iteration }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-section">
                    <h3>2. Pilih kelas karakter</h3>
                    <div class="pilih-grid">
                        @foreach($kelas as $kode => $namaKelas)
                            <label class="pilih-kartu">
                                <input type="radio" name="kelas" value="{{ $kode }}" {{ old('kelas', $karakter->kelas) === $kode ? 'checked' : '' }} required hidden>
                                <div class="pilih-ikon">{{ $kelasFigma[$kode]['ikon'] ?? '⚔️' }}</div>
                                <div class="pilih-nama">{{ $kelasFigma[$kode]['nama'] ?? $namaKelas }}</div>
                                <div class="pilih-desc">{{ $kelasFigma[$kode]['deskripsi'] ?? '' }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-section">
                    <h3>3. Beri nama karakter</h3>
                    <div class="field" style="margin-bottom: 0;">
                        <label for="nama">Nama karakter</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $karakter->nama) }}" maxlength="12" required>
                        <div class="hint">Maksimal 12 huruf. <span id="hitung-nama">{{ mb_strlen(old('nama', $karakter->nama)) }}/12</span></div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>4. Pilih warna pakaian</h3>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        @foreach($warna as $kode => $namaWarna)
                            <label class="warna-label" title="{{ $namaWarna }}">
                                <input type="radio" name="warna_pakaian" value="{{ $kode }}" {{ old('warna_pakaian', $karakter->warna_pakaian) === $kode ? 'checked' : '' }} required hidden>
                                <span class="warna-pill"><span class="warna-dot" style="background: {{ $kode }};"></span>{{ $namaWarna }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 20px;">Simpan perubahan</button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var form = document.getElementById('form-karakter');
        if (!form) return;
        var previewAvatar = document.getElementById('preview-avatar');
        var previewNama = document.getElementById('preview-nama');
        var previewKelas = document.getElementById('preview-kelas');
        var hitung = document.getElementById('hitung-nama');
        var inputNama = document.getElementById('nama');
        function segarkan() {
            var avatar = form.querySelector('input[name="avatar"]:checked');
            if (avatar) previewAvatar.textContent = avatar.value;
            var kelas = form.querySelector('input[name="kelas"]:checked');
            if (kelas) {
                var kartu = kelas.closest('.pilih-kartu');
                var ikon = kartu ? kartu.querySelector('.pilih-ikon').textContent : '';
                var nama = kartu ? kartu.querySelector('.pilih-nama').textContent : '';
                previewKelas.textContent = ikon + ' ' + nama;
            }
            var warna = form.querySelector('input[name="warna_pakaian"]:checked');
            if (warna) previewAvatar.style.borderColor = warna.value;
            if (inputNama) {
                previewNama.textContent = inputNama.value.trim() || 'Karaktermu';
                if (hitung) hitung.textContent = inputNama.value.length + '/12';
            }
            form.querySelectorAll('.pilih-kartu, .warna-label').forEach(function (el) {
                var input = el.querySelector('input');
                el.classList.toggle('terpilih', !!(input && input.checked));
            });
        }
        form.addEventListener('change', segarkan);
        if (inputNama) inputNama.addEventListener('input', segarkan);
        segarkan();
    })();
    </script>
    @endpush
@endsection
