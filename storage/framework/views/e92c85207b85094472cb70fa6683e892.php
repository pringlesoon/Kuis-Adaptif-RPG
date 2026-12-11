<?php $__env->startSection('konten'); ?>
<h1 style="font-size:24px; font-weight:800;">Pilih topik untuk mulai latihan</h1>
<p style="color:var(--gray); margin:4px 0 18px;">8 topik struktur data. Setiap latihan berisi 5 soal dengan tingkat kesulitan yang menyesuaikan jawabanmu.</p>
<div class="topic-grid">
    <?php $__currentLoopData = $topik; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="kartu topic-card">
            <div class="topic-top">
                <span class="topic-ic" style="background:<?php echo e($t->latar); ?>; color:<?php echo e($t->warna); ?>;"><?php echo $__env->make('partials.ikon', ['nama' => $t->ikon ?? 'topik', 'ukuran' => 26], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></span>
                <?php if($t->persen >= 100): ?>
                    <span class="badge-tuntas"><?php echo $__env->make('partials.ikon', ['nama' => 'centang', 'ukuran' => 14], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Tuntas</span>
                <?php endif; ?>
            </div>
            <h3><?php echo e($t->nama); ?></h3>
            <p class="desc"><?php echo e($t->deskripsi); ?></p>
            <p style="color:var(--gray);font-size:13.5px;"><?php echo e($t->questions_count); ?> soal · Penguasaan <?php echo e($t->persen); ?>%</p>
            <div class="bar teal"><div style="width:<?php echo e($t->persen); ?>%"></div></div>
            <a class="btn btn-topic" href="<?php echo e(route('topik.tampil', $t)); ?>" style="margin-top:4px;">Buka Topik</a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/topik/index.blade.php ENDPATH**/ ?>