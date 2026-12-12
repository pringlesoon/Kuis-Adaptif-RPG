<?php $__env->startSection('konten'); ?>
<h1 style="font-size:24px; font-weight:800;">Ujian berwaktu</h1>
<p style="color:var(--gray); margin:4px 0 18px;">Uji pemahamanmu tanpa bantuan, seperti ujian sungguhan.</p>

<div class="kartu">
    <div class="stack" style="gap:10px;">
        <p><strong><?php echo e($jumlahSoal); ?> soal</strong> acak dari semua topik.</p>
        <p>Waktu <strong><?php echo e($menit); ?> menit</strong>. Jawaban benar mendapat XP sesuai tingkat kesulitan (Mudah 10, Sedang 15, Susah 20).</p>
        <p>Nilai minimal lulus: <strong>70</strong>.</p>
    </div>
    <div style="border-top:1.5px solid #F7E9D7; margin-top:16px; padding-top:16px;">
        <h3 style="font-size:15.5px; margin-bottom:8px;">Aturan singkat</h3>
        <ul style="margin:0; padding-left:20px; color:var(--gray); font-size:14.5px; display:grid; gap:5px;">
            <li>Tidak ada penjelasan dan tidak ada petunjuk selama ujian berlangsung.</li>
            <li>Jawaban masih bisa diganti selama waktu belum habis dan belum dikumpulkan.</li>
            <li>Kalau waktu habis, jawaban terkumpul otomatis.</li>
        </ul>
    </div>
    <form method="POST" action="<?php echo e(route('ujian.mulai')); ?>" style="margin-top:20px;">
        <?php echo csrf_field(); ?>
        <button class="btn" type="submit" style="width:100%;">Mulai ujian</button>
    </form>
</div>

<?php if($riwayat->isNotEmpty()): ?>
    <div class="kartu">
        <h3 style="font-size:17px;margin-bottom:6px;">Riwayat Ujian</h3>
        <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="wrong-item">
                <div>
                    <p class="t"><?php echo e($r->finished_at?->format('d M Y H:i')); ?></p>
                    <p class="s">Benar <?php echo e($r->benar); ?>/<?php echo e($r->total_soal); ?> · Nilai <?php echo e($r->skor); ?>% · +<?php echo e($r->xp_earned); ?> XP</p>
                </div>
                <span style="flex:none;font-weight:800;color:<?php echo e($r->skor >= 70 ? 'var(--teal)' : 'var(--red)'); ?>;"><?php echo e($r->skor >= 70 ? '✓ Lulus' : '✗ Belum lulus'); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG-Laravel\resources\views/ujian/index.blade.php ENDPATH**/ ?>