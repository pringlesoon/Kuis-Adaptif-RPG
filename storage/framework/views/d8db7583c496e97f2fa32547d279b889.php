<?php $__env->startSection('konten'); ?>
<div style="max-width:1020px;">
    <h1 style="font-size:26px; font-weight:800; color:var(--teal);">Ubah karakter</h1>
    <p style="color:var(--gray); margin:4px 0 20px;">Perbarui nama, kelas, avatar, atau warna karaktermu.</p>
    <div class="char-layout">
        <div class="preview-box kartu">
            <div id="preview-avatar-box" style="border-radius:22px; width:120px; height:120px; display:flex; align-items:flex-end; justify-content:center; overflow:hidden;">
                <div id="preview-avatar"><?php echo $__env->make('partials.avatar-orang', ['varian' => old('avatar', $karakter->avatar), 'warna' => old('warna_pakaian', $karakter->warna_pakaian), 'kelas' => old('kelas', $karakter->kelas), 'ukuran' => 120], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            </div>
            <div class="preview-name" id="preview-nama"><?php echo e(old('nama', $karakter->nama)); ?></div>
            <div class="preview-class" id="preview-kelas"><?php echo e($kelas[old('kelas', $karakter->kelas)] ?? ''); ?></div>
        </div>
        <form method="POST" action="<?php echo e(route('karakter.perbarui')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="stack">
                <div class="kartu">
                    <?php echo $__env->make('karakter._form', ['karakter' => $karakter], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="btn" type="submit" style="flex:1;">Simpan Perubahan</button>
                    <a href="<?php echo e(route('profil.index')); ?>" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/karakter/ubah.blade.php ENDPATH**/ ?>