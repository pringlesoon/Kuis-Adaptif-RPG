<?php $__env->startSection('konten'); ?>
<h1 style="font-size:24px; font-weight:800; margin-bottom:4px;">Kemajuan</h1>
<p style="color:var(--gray); margin-bottom:16px;">Lihat seberapa jauh progres belajarmu. Untuk kartu karakter dan akun, buka halaman <a href="<?php echo e(route('profil.index')); ?>">Profil</a>.</p>

<div class="stat-grid">
    <div class="kartu stat-box">
        <div class="num"><?php echo e($progres->total_xp); ?> XP</div>
        <div class="lbl">Total XP · Level <?php echo e($level['level']); ?></div>
    </div>
    <div class="kartu stat-box">
        <div class="num"><?php echo e($jumlahSesi); ?></div>
        <div class="lbl">Total Sesi Selesai</div>
    </div>
    <div class="kartu stat-box">
        <div class="num"><?php echo e($ketepatan); ?>%</div>
        <div class="lbl">Ketepatan (<?php echo e($totalJawaban); ?> jawaban)</div>
    </div>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Penguasaan Topik</h2>
    <?php $__currentLoopData = $topik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="prog-row">
            <div class="pr-head">
                <span class="pr-name"><span class="topic-ic" style="width:34px;height:34px;border-radius:10px;background:<?php echo e($t->latar); ?>;color:<?php echo e($t->warna); ?>;"><?php echo $__env->make('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 18], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span> <?php echo e($t->nama); ?></span>
                <span class="pr-pct"><?php echo e($t->persen); ?>%</span>
            </div>
            <div class="bar teal"><div style="width:<?php echo e($t->persen); ?>%"></div></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Soal untuk Diulang (<?php echo e($antrean->count()); ?>)</h2>
    <?php if($antrean->isEmpty()): ?>
        <div class="empty-state">
            <p>Tidak ada soal yang perlu diulang.</p>
        </div>
    <?php else: ?>
        <?php $__currentLoopData = $antrean; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="wrong-item">
                <div>
                    <p class="t"><?php echo e($a->question->pertanyaan); ?></p>
                    <p class="s"><?php echo e($a->question->topic->nama); ?> · salah <?php echo e($a->jumlah_salah); ?>x</p>
                </div>
                <span class="tag"><?php echo e($a->question->topic->nama); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a class="btn" href="<?php echo e(route('pengulangan.index')); ?>" style="margin-top:12px;">Mulai Pengulangan</a>
    <?php endif; ?>
</div>

<div class="kartu" style="margin-top:16px;">
    <h2 style="font-size:17px;margin-bottom:8px;">Lencana Pencapaian (<?php echo e($lencana->count()); ?> / <?php echo e($totalLencana); ?>)</h2>
    <?php if($lencana->isEmpty()): ?>
        <div class="empty-state">
            <p>Belum ada lencana. Selesaikan satu sesi latihan untuk membuka lencana pertama!</p>
        </div>
    <?php else: ?>
        <div class="badge-grid">
            <?php $__currentLoopData = $lencana; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="badge-item">
                    <div class="b-ic"><?php echo e($b->ikon); ?></div>
                    <div class="b-name"><?php echo e($b->nama); ?></div>
                    <div class="b-req"><?php echo e($b->deskripsi); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/kemajuan/index.blade.php ENDPATH**/ ?>