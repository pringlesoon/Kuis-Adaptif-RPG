<?php $__env->startSection('konten'); ?>
<h1 style="font-size:24px; font-weight:800; margin-bottom:4px;">Pengulangan</h1>
<p style="color:var(--gray); margin-bottom:16px;">Soal-soal yang pernah kamu jawab salah. Jawab benar di sini untuk menghapusnya dari daftar.</p>

<?php if($antrean->isEmpty()): ?>
    <div class="kartu empty-state">
        <p>Belum ada soal untuk diulang.</p>
        <a class="btn" href="<?php echo e(route('topik.index')); ?>">Mulai Latihan</a>
    </div>
<?php else: ?>
    <div class="kartu">
        <p><strong><?php echo e($antrean->count()); ?> soal</strong> menunggu diulang.</p>
        <form method="POST" action="<?php echo e(route('pengulangan.mulai')); ?>" style="margin-top:12px;">
            <?php echo csrf_field(); ?>
            <button class="btn" type="submit" style="width:100%;">Mulai Pengulangan (maks. 5 soal)</button>
        </form>
    </div>
    <?php $__currentLoopData = $antrean; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="kartu" style="margin-top:12px;">
            <p style="margin-bottom:8px;">
                <span class="tag"><?php echo e($a->question->topic->nama); ?></span>
                <span class="tag <?php echo e(strtolower($a->question->namaTingkat())); ?>"><?php echo e($a->question->namaTingkat()); ?></span>
            </p>
            <p style="font-weight:600;"><?php echo e($a->question->pertanyaan); ?></p>
            <p style="color:var(--gray);font-size:13.5px;">Salah <?php echo e($a->jumlah_salah); ?>x · terakhir <?php echo e($a->last_wrong_at?->format('d M Y H:i')); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/pengulangan/index.blade.php ENDPATH**/ ?>