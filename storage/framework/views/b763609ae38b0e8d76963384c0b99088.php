<?php $__env->startSection('konten'); ?>
<div class="row-between" style="margin-bottom:14px;">
    <div>
        <p class="greet">Halo, <?php echo e($karakter->nama); ?>!</p>
        <p class="greet-sub">Lanjutkan petualangan belajarmu hari ini.</p>
    </div>
    <span class="streak-chip"><?php echo $__env->make('partials.ikon', ['nama' => 'api', 'ukuran' => 17], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Streak <?php echo e($progres->streak); ?> hari</span>
</div>

<a href="<?php echo e(route('profil.index')); ?>" style="text-decoration:none;color:inherit;display:block;">
    <div class="kartu char-card">
        <div class="char-avatar" style="background:var(--bg-soft)"><?php echo $__env->make('partials.avatar-orang', ['varian' => $karakter->avatar, 'warna' => $karakter->warna_pakaian, 'kelas' => $karakter->kelas, 'ukuran' => 84], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <div style="flex:1;min-width:0;">
            <div class="char-name"><?php echo e($karakter->nama); ?> <span class="lvl-badge">Level <?php echo e($level['level']); ?></span></div>
            <p class="char-class"><?php echo e($karakter->namaKelas()); ?> · <?php echo e($progres->total_xp); ?> XP</p>
            <div class="xpbar">
                <div class="bar-track"><div class="bar-fill xp" style="width:<?php echo e($level['persen']); ?>%"></div></div>
                <div class="bar-label"><span><?php echo e($level['sisa']); ?> / <?php echo e($level['perlu']); ?> XP menuju Level <?php echo e($level['level'] + 1); ?></span><span><?php echo e($level['persen']); ?>%</span></div>
            </div>
        </div>
    </div>
</a>

<div class="stack" style="margin-top:16px;">
    <?php if($jumlahUlang > 0): ?>
        <div class="kartu reminder-card">
            <div class="reminder-ic"><?php echo $__env->make('partials.ikon', ['nama' => 'ulang', 'ukuran' => 26], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div style="flex:1; min-width:200px;">
                <h3>Ada soal untuk diulang</h3>
                <p style="color:var(--gray);font-size:14px;"><?php echo e($jumlahUlang); ?> soal menunggumu. Jawab benar untuk menghapusnya dari daftar.</p>
            </div>
            <a class="btn btn-auto" href="<?php echo e(route('pengulangan.index')); ?>">Ulangi sekarang</a>
        </div>
    <?php endif; ?>

    <div class="shortcut-grid">
        <a class="shortcut" href="<?php echo e(route('topik.index')); ?>">
            <span class="ic-box" style="background:var(--teal-soft); color:var(--teal);"><?php echo $__env->make('partials.ikon', ['nama' => 'topik', 'ukuran' => 24], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <span><h3>Pilih Topik</h3><p>8 topik struktur data</p></span>
        </a>
        <a class="shortcut" href="<?php echo e(route('ujian.index')); ?>">
            <span class="ic-box" style="background:#FFEDD5; color:var(--orange-dark);"><?php echo $__env->make('partials.ikon', ['nama' => 'ujian', 'ukuran' => 24], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <span><h3>Ujian Berwaktu</h3><p>10 soal, 10 menit</p></span>
        </a>
        <a class="shortcut" href="<?php echo e(route('kemajuan.index')); ?>">
            <span class="ic-box" style="background:var(--blue-soft); color:var(--blue);"><?php echo $__env->make('partials.ikon', ['nama' => 'kemajuan', 'ukuran' => 24], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <span><h3>Kemajuan</h3><p>Lihat topik terlemahmu</p></span>
        </a>
        <a class="shortcut" href="<?php echo e(route('profil.index')); ?>">
            <span class="ic-box" style="background:#FAE8FF; color:var(--purple);"><?php echo $__env->make('partials.ikon', ['nama' => 'profil', 'ukuran' => 24], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            <span><h3>Profil</h3><p>Karakter, lencana, akun</p></span>
        </a>
    </div>

    <div class="stat-grid">
        <div class="kartu stat">
            <div class="angka"><?php echo e($jumlahUlang); ?></div>
            <div class="label">Soal untuk diulang</div>
            <a class="link" href="<?php echo e(route('pengulangan.index')); ?>">Lihat daftar →</a>
        </div>
        <div class="kartu stat">
            <div class="angka"><?php echo e($lencana); ?> / <?php echo e($totalLencana); ?></div>
            <div class="label">Lencana</div>
            <a class="link" href="<?php echo e(route('kemajuan.index')); ?>">Lihat kemajuan →</a>
        </div>
        <div class="kartu stat">
            <div class="angka" style="font-size:28px;"><?php echo $__env->make('partials.ikon', ['nama' => 'ujian', 'ukuran' => 30], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="label">Ujian berwaktu</div>
            <a class="link" href="<?php echo e(route('ujian.index')); ?>">Mulai ujian →</a>
        </div>
    </div>
</div>

<h2 class="section-title">Pilih Topik</h2>
<div class="topic-grid">
    <?php $__currentLoopData = $topik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="kartu topic-card">
            <div class="topic-top">
                <span class="topic-ic" style="background:<?php echo e($t->latar); ?>; color:<?php echo e($t->warna); ?>;"><?php echo $__env->make('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 26], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
            </div>
            <h3><?php echo e($t->nama); ?></h3>
            <p class="desc"><?php echo e($t->deskripsi); ?></p>
            <p style="color:var(--gray);font-size:13.5px;"><?php echo e($t->questions_count); ?> soal</p>
            <a class="btn btn-topic" href="<?php echo e(route('topik.tampil', $t)); ?>">Buka Topik</a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/beranda.blade.php ENDPATH**/ ?>