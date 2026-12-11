<?php
$deskripsiKelas = [
    'ksatria' => 'Tangguh dan teratur, seperti elemen array yang rapi berurutan.',
    'penyihir' => 'Lihai menunjuk alamat memori dan menghubungkan node.',
    'penjaga' => 'Tenang menjaga akar dan cabang sampai ke daun terakhir.',
];
$ikonKelas = ['ksatria' => 'pedang', 'penyihir' => 'tongkat', 'penjaga' => 'daun'];
$warnaKelas = ['ksatria' => ['#F97316', '#FFEDD5'], 'penyihir' => ['#A855F7', '#F3E8FF'], 'penjaga' => ['#0E7C7B', '#E6F6F5']];
?>

<div class="field">
    <label for="nama">Nama karakter</label>
    <input id="nama" type="text" name="nama" value="<?php echo e(old('nama', $karakter->nama ?? '')); ?>" maxlength="50" placeholder="Misalnya: Bima" required>
    <p class="hint-text">Nama masih bisa diubah lagi di Profil.</p>
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Pilih avatar</h3>
<div class="pick-grid" style="margin-bottom:16px;">
    <?php $__currentLoopData = $avatar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="pick-card" data-varian="<?php echo e($i); ?>">
            <input type="radio" name="avatar" value="<?php echo e($a); ?>"
                <?php echo e(old('avatar', $karakter->avatar ?? '⚔️') === $a ? 'checked' : ''); ?> required>
            <span class="pick-svg"><?php echo $__env->make('partials.avatar-orang', ['varian' => $i, 'warna' => old('warna_pakaian', $karakter->warna_pakaian ?? '#F97316'), 'kelas' => old('kelas', $karakter->kelas ?? 'ksatria'), 'ukuran' => 74], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
        </label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Pilih kelas karakter</h3>
<div class="class-grid" style="margin-bottom:16px;">
    <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kode => $namaKelas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="class-card">
            <input type="radio" name="kelas" value="<?php echo e($kode); ?>"
                <?php echo e(old('kelas', $karakter->kelas ?? 'ksatria') === $kode ? 'checked' : ''); ?> required>
            <span class="class-ic" style="background:<?php echo e($warnaKelas[$kode][1] ?? '#FFEDD5'); ?>; color:<?php echo e($warnaKelas[$kode][0] ?? '#F97316'); ?>;"><?php echo $__env->make('partials.ikon', ['nama' => $ikonKelas[$kode] ?? 'pedang', 'ukuran' => 24], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <h3><?php echo e($namaKelas); ?></h3>
            <p><?php echo e($deskripsiKelas[$kode] ?? ''); ?></p>
        </label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<h3 style="font-size:15px; margin-bottom:10px;">Warna pakaian</h3>
<div class="chips" style="margin-bottom:16px;">
    <?php $__currentLoopData = $warna; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kode => $namaWarna): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label class="chip">
            <input type="radio" name="warna_pakaian" value="<?php echo e($kode); ?>"
                <?php echo e(old('warna_pakaian', $karakter->warna_pakaian ?? '#F97316') === $kode ? 'checked' : ''); ?> required>
            <span class="dot" style="background:<?php echo e($kode); ?>"></span>
            <?php echo e($namaWarna); ?>

        </label>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<script>
(function () {
    // Port fungsi avatarSVG() prototipe: gambar orang datar (6 varian) sebagai SVG.
    var AVATAR_BASE = [
        { kulit: '#F1C27D', rambut: '#26221F', gaya: 'pendek' },
        { kulit: '#FFDFC4', rambut: '#7C4A21', gaya: 'panjang' },
        { kulit: '#8D5524', rambut: '#17130F', gaya: 'keriting' },
        { kulit: '#FFDBAC', rambut: '#0E7C7B', gaya: 'hijab' },
        { kulit: '#E0AC69', rambut: '#3B2A20', gaya: 'kacamata' },
        { kulit: '#FFDFC4', rambut: '#7C3AED', gaya: 'kuncir' }
    ];
    function avatarSVG(baseIdx, warna, kelasId, size) {
        var b = AVATAR_BASE[baseIdx] || AVATAR_BASE[0];
        size = size || 120;
        var rambut = '';
        if (b.gaya === 'panjang') rambut = '<rect x="26" y="26" width="68" height="66" rx="26" fill="' + b.rambut + '"/>';
        if (b.gaya === 'hijab') rambut = '<path d="M60 12c24 0 36 16 36 38 0 16-6 26-12 32H36C30 76 24 66 24 50c0-22 12-38 36-38Z" fill="' + b.rambut + '"/>';
        var atas = '';
        if (b.gaya === 'pendek' || b.gaya === 'kacamata') atas = '<path d="M32 52c0-20 12-32 28-32s28 12 28 32c0 3-2 4-4 2-4-8-6-14-10-16-10 4-24 4-32-2-3 4-4 10-6 16-1 3-4 3-4 0Z" fill="' + b.rambut + '"/>';
        if (b.gaya === 'panjang') atas = '<path d="M30 54c-2-22 12-36 30-36s32 14 30 36c-1 4-5 4-7 0-3-8-5-13-9-16-9 5-25 5-34-1-3 4-5 9-6 15-1 5-4 6-4 2Z" fill="' + b.rambut + '"/>';
        if (b.gaya === 'keriting') atas = '<g fill="' + b.rambut + '"><circle cx="38" cy="36" r="10"/><circle cx="52" cy="27" r="11"/><circle cx="68" cy="27" r="11"/><circle cx="82" cy="36" r="10"/><circle cx="31" cy="48" r="8"/><circle cx="89" cy="48" r="8"/></g>';
        if (b.gaya === 'kuncir') atas = '<path d="M34 50c0-19 11-30 26-30s26 11 26 30c0 3-2 4-4 1-3-7-5-12-9-14-9 4-23 4-30-1-3 3-4 8-5 13-1 4-4 4-4 1Z" fill="' + b.rambut + '"/><circle cx="26" cy="62" r="9" fill="' + b.rambut + '"/><path d="M24 70c-2 10 1 18 6 24l6-4c-4-6-6-12-5-18Z" fill="' + b.rambut + '"/>';
        var ekstra = '';
        if (b.gaya === 'kacamata') ekstra = '<g stroke="#2B2B2B" stroke-width="2.6" fill="none"><circle cx="48" cy="58" r="8"/><circle cx="73" cy="58" r="8"/><path d="M56 58h9"/></g>';
        var aksesoris = '';
        if (kelasId === 'ksatria') aksesoris = '<g transform="rotate(24 100 92)"><rect x="96" y="58" width="7" height="34" rx="3" fill="#C7CEDA"/><rect x="90" y="90" width="19" height="6" rx="3" fill="#B45309"/><rect x="96.5" y="96" width="6" height="14" rx="3" fill="#92400E"/></g>';
        if (kelasId === 'penyihir') aksesoris = '<rect x="97" y="66" width="5" height="40" rx="2.5" transform="rotate(18 100 86)" fill="#92400E"/><path d="M104 44l2.4 5.4 5.4 2.4-5.4 2.4L104 59.6l-2.4-5.4-5.4-2.4 5.4-2.4Z" fill="#FACC15"/>';
        if (kelasId === 'penjaga') aksesoris = '<rect x="14" y="62" width="5" height="48" rx="2.5" transform="rotate(-14 16 86)" fill="#92400E"/><path d="M10 34c10-2 18 2 20 12-8 4-16 0-20-12Z" fill="#16A34A"/><path d="M12 44C16 38 22 34 28 32" stroke="#15803D" stroke-width="2" fill="none"/>';
        return '<svg width="' + size + '" height="' + size + '" viewBox="0 0 120 120" role="img" aria-label="Avatar karakter">'
            + rambut
            + '<path d="M18 120c2-22 18-34 42-34s40 12 42 34Z" fill="' + warna + '"/>'
            + '<rect x="50" y="76" width="20" height="16" rx="6" fill="' + b.kulit + '"/>'
            + '<circle cx="60" cy="56" r="27" fill="' + b.kulit + '"/>'
            + atas
            + '<circle cx="49" cy="57" r="3" fill="#2B2B2B"/><circle cx="71" cy="57" r="3" fill="#2B2B2B"/>'
            + '<path d="M52 69c3 3 13 3 16 0" stroke="#2B2B2B" stroke-width="2.6" fill="none" stroke-linecap="round"/>'
            + '<circle cx="40" cy="66" r="4" fill="#F9A8A8" opacity=".65"/><circle cx="80" cy="66" r="4" fill="#F9A8A8" opacity=".65"/>'
            + ekstra + aksesoris + '</svg>';
    }

    var namaInput = document.getElementById('nama');
    var prevNama = document.getElementById('preview-nama');
    var prevKelas = document.getElementById('preview-kelas');
    var prevAvatar = document.getElementById('preview-avatar');
    if (!prevNama) return;
    var avatarRadios = Array.prototype.slice.call(document.querySelectorAll('input[name="avatar"]'));
    var kelasRadios = Array.prototype.slice.call(document.querySelectorAll('input[name="kelas"]'));
    var warnaRadios = Array.prototype.slice.call(document.querySelectorAll('input[name="warna_pakaian"]'));
    function terpilih(list) {
        var r = list.filter(function (x) { return x.checked; })[0];
        return r ? r.value : null;
    }
    function renderPreview() {
        var idx = Math.max(0, avatarRadios.indexOf(avatarRadios.filter(function (x) { return x.checked; })[0]));
        var warna = terpilih(warnaRadios) || '#F97316';
        var kelas = terpilih(kelasRadios) || 'ksatria';
        if (prevAvatar) prevAvatar.innerHTML = avatarSVG(idx, warna, kelas, 120);
        document.querySelectorAll('.pick-card').forEach(function (card) {
            var svgBox = card.querySelector('.pick-svg');
            var v = parseInt(card.getAttribute('data-varian') || '0', 10);
            if (svgBox) svgBox.innerHTML = avatarSVG(v, warna, kelas, 74);
        });
    }
    if (namaInput) namaInput.addEventListener('input', function () {
        prevNama.textContent = namaInput.value.trim() || 'Karakter Kamu';
    });
    kelasRadios.forEach(function (r) {
        r.addEventListener('change', function () {
            var h3 = r.closest('label').querySelector('h3');
            if (h3 && prevKelas) prevKelas.textContent = h3.textContent;
            renderPreview();
        });
    });
    avatarRadios.forEach(function (r) { r.addEventListener('change', renderPreview); });
    warnaRadios.forEach(function (r) { r.addEventListener('change', renderPreview); });
})();
<?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/karakter/_form.blade.php ENDPATH**/ ?>