@php
$deskripsiKelas = [
    'ksatria' => 'Tangguh dan teratur, seperti elemen array yang rapi berurutan.',
    'penyihir' => 'Lihai menunjuk alamat memori dan menghubungkan node.',
    'penjaga' => 'Tenang menjaga akar dan cabang sampai ke daun terakhir.',
];
$ikonKelas = ['ksatria' => 'pedang', 'penyihir' => 'tongkat', 'penjaga' => 'daun'];
$warnaKelas = ['ksatria' => ['#F97316', '#FFEDD5'], 'penyihir' => ['#A855F7', '#F3E8FF'], 'penjaga' => ['#0E7C7B', '#E6F6F5']];
@endphp

<div class="field">
    <label for="nama">Nama karakter</label>
    <input id="nama" type="text" name="nama" value="{{ old('nama', $karakter->nama ?? '') }}" maxlength="50" placeholder="Misalnya: Bima" required>
    <p class="hint-text">Nama masih bisa diubah lagi di Profil.</p>
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Pilih avatar</h3>
<div class="pick-grid" style="margin-bottom:16px;">
    @foreach ($avatar as $a)
        <label class="pick-card">
            <input type="radio" name="avatar" value="{{ $a }}"
                {{ old('avatar', $karakter->avatar ?? '⚔️') === $a ? 'checked' : '' }} required>
            <span>{{ $a }}</span>
        </label>
    @endforeach
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Pilih kelas karakter</h3>
<div class="class-grid" style="margin-bottom:16px;">
    @foreach ($kelas as $kode => $namaKelas)
        <label class="class-card">
            <input type="radio" name="kelas" value="{{ $kode }}"
                {{ old('kelas', $karakter->kelas ?? 'ksatria') === $kode ? 'checked' : '' }} required>
            <span class="class-ic" style="background:{{ $warnaKelas[$kode][1] ?? '#FFEDD5' }}; color:{{ $warnaKelas[$kode][0] ?? '#F97316' }};">@include('partials.ikon', ['nama' => $ikonKelas[$kode] ?? 'pedang', 'ukuran' => 24])</span>
            <h3>{{ $namaKelas }}</h3>
            <p>{{ $deskripsiKelas[$kode] ?? '' }}</p>
        </label>
    @endforeach
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Warna pakaian</h3>
<div class="chips" style="margin-bottom:16px;">
    @foreach ($warna as $kode => $namaWarna)
        <label class="chip">
            <input type="radio" name="warna_pakaian" value="{{ $kode }}"
                {{ old('warna_pakaian', $karakter->warna_pakaian ?? '#F97316') === $kode ? 'checked' : '' }} required>
            <span class="dot" style="background:{{ $kode }}"></span>
            {{ $namaWarna }}
        </label>
    @endforeach
</div>

<script>
(function () {
    var namaInput = document.getElementById('nama');
    var prevNama = document.getElementById('preview-nama');
    var prevKelas = document.getElementById('preview-kelas');
    var prevAvatar = document.getElementById('preview-avatar');
    var prevBox = document.getElementById('preview-avatar-box');
    if (!prevNama) return;
    if (namaInput) namaInput.addEventListener('input', function () {
        prevNama.textContent = namaInput.value.trim() || 'Karakter Kamu';
    });
    document.querySelectorAll('input[name="kelas"]').forEach(function (r) {
        r.addEventListener('change', function () {
            var h3 = r.closest('label').querySelector('h3');
            if (h3 && prevKelas) prevKelas.textContent = h3.textContent;
        });
    });
    document.querySelectorAll('input[name="avatar"]').forEach(function (r) {
        r.addEventListener('change', function () { if (prevAvatar) prevAvatar.textContent = r.value; });
    });
    document.querySelectorAll('input[name="warna_pakaian"]').forEach(function (r) {
        r.addEventListener('change', function () { if (prevBox) prevBox.style.background = r.value; });
    });
})();
</script>
