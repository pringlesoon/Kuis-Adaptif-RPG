<?php $__env->startSection('konten'); ?>
<h1 style="font-size:24px; font-weight:800; margin-bottom:16px;">Profil</h1>

<div class="kartu">
    <div class="profile-card">
        <div class="char-avatar" style="background:var(--bg-soft)"><?php echo $__env->make('partials.avatar-orang', ['varian' => $karakter->avatar, 'warna' => $karakter->warna_pakaian, 'kelas' => $karakter->kelas, 'ukuran' => 84], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <div style="flex:1;min-width:0;">
            <div class="char-name"><?php echo e($karakter->nama); ?> <span class="lvl-badge">Level <?php echo e($level['level']); ?></span></div>
            <p class="char-class"><?php echo e($karakter->namaKelas()); ?> · <?php echo e($progres->total_xp); ?> XP · 🔥 Streak <?php echo e($progres->streak); ?> hari</p>
            <div class="xpbar">
                <div class="bar-track"><div class="bar-fill xp" style="width:<?php echo e($level['persen']); ?>%"></div></div>
                <div class="bar-label"><span><?php echo e($level['sisa']); ?> / <?php echo e($level['perlu']); ?> XP menuju Level <?php echo e($level['level'] + 1); ?></span><span><?php echo e($level['persen']); ?>%</span></div>
            </div>
        </div>
    </div>
    <p style="margin-top:16px">
        <a class="btn btn-secondary" href="<?php echo e(route('karakter.ubah')); ?>"><?php echo $__env->make('partials.ikon', ['nama' => 'pensil', 'ukuran' => 18], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Ubah Karakter</a>
    </p>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:6px;">Akun</h2>
    <div class="settings-row">
        <span class="t">Nama</span>
        <span class="s"><?php echo e($pengguna->name); ?></span>
    </div>
    <div class="settings-row">
        <span class="t">Email</span>
        <span class="s"><?php echo e($pengguna->email); ?></span>
    </div>
    <div class="settings-row">
        <span class="t">Bergabung sejak</span>
        <span class="s"><?php echo e($pengguna->created_at->translatedFormat('d F Y')); ?></span>
    </div>
    <div class="settings-row">
        <span class="t">Lencana</span>
        <span class="s"><?php echo e($dimiliki); ?> / <?php echo e($totalLencana); ?></span>
    </div>
    <form method="POST" action="<?php echo e(route('keluar')); ?>" style="margin-top:16px;">
        <?php echo csrf_field(); ?>
        <button class="btn merah" type="submit"><?php echo $__env->make('partials.ikon', ['nama' => 'keluar', 'ukuran' => 18], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Keluar</button>
    </form>
</div>

<p style="margin-top:16px;color:var(--gray);">Untuk statistik belajar, penguasaan topik, dan soal yang perlu diulang, buka halaman <a href="<?php echo e(route('kemajuan.index')); ?>">Kemajuan</a>.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/profil/index.blade.php ENDPATH**/ ?>