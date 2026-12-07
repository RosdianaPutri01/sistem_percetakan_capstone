<?php $__env->startSection('title', 'Belum Lunas'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <div>
        <h2>Pesanan Belum Lunas</h2>
        <p>Daftar pesanan yang masih memiliki sisa tagihan</p>
    </div>
    <?php if(!$pesanan->isEmpty()): ?>
        <div style="background:#fff8e1; border:1px solid #f6c026; border-radius:8px; padding:10px 18px; font-size:.88rem; color:#7d5a00;">
            Total Sisa: <strong style="font-size:1rem;">Rp <?php echo e(number_format($totalSisa, 0, ',', '.')); ?></strong>
        </div>
    <?php endif; ?>
</div>

<?php if($pesanan->isEmpty()): ?>
    <div style="background:#fff; border:1px solid #dde1e7; border-radius:8px; padding:60px 20px; text-align:center;">
        <div style="font-size:1rem; font-weight:600; color:#276749; margin-bottom:6px;">Semua pesanan sudah lunas.</div>
        <div style="color:#999; font-size:.85rem; margin-bottom:20px;">Tidak ada tagihan yang tertunggak saat ini.</div>
        <a href="<?php echo e(route('pesanan.index')); ?>" class="btn btn-primary" style="display:inline-flex;">Lihat Semua Pesanan</a>
    </div>
<?php else: ?>
    <div class="table-box">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Tenggat</th>
                        <th class="text-right">Total (Rp)</th>
                        <th class="text-right">Dibayar (Rp)</th>
                        <th class="text-right">Sisa Tagihan (Rp)</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $sel = (int) today()->diffInDays($p->tenggat, false); ?>
                    <tr>
                        <td class="text-muted"><?php echo e($i + 1); ?></td>
                        <td style="font-weight:600; color:#1e3a5f;"><?php echo e($p->no_nota); ?></td>
                        <td>
                            <div style="font-weight:500;"><?php echo e($p->nama_pelanggan); ?></div>
                            <?php if($p->no_telepon): ?>
                                <div class="text-muted" style="font-size:.78rem;"><?php echo e($p->no_telepon); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo e($p->produk); ?>

                            <?php if($p->ukuran_keterangan): ?>
                                <div class="text-muted" style="font-size:.78rem;"><?php echo e($p->ukuran_keterangan); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($sel < 0): ?>
                                <span style="color:#c53030; font-weight:600;">
                                    <?php echo e($p->tenggat->format('d M Y')); ?>

                                    <div style="font-size:.75rem; font-weight:400;">Terlambat <?php echo e(abs($sel)); ?> hari</div>
                                </span>
                            <?php elseif($sel == 0): ?>
                                <span style="color:#d69e2e; font-weight:600;">
                                    Hari Ini
                                    <div style="font-size:.75rem; font-weight:400;"><?php echo e($p->tenggat->format('d M Y')); ?></div>
                                </span>
                            <?php elseif($sel <= 2): ?>
                                <span style="color:#d69e2e; font-weight:600;">
                                    <?php echo e($p->tenggat->format('d M Y')); ?>

                                    <div style="font-size:.75rem; font-weight:400;"><?php echo e($sel); ?> hari lagi</div>
                                </span>
                            <?php else: ?>
                                <span>
                                    <?php echo e($p->tenggat->format('d M Y')); ?>

                                    <div class="text-muted" style="font-size:.75rem;"><?php echo e($sel); ?> hari lagi</div>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-right"><?php echo e(number_format($p->total, 0, ',', '.')); ?></td>
                        <td class="text-right" style="color:#276749;"><?php echo e(number_format($p->total_dibayar, 0, ',', '.')); ?></td>
                        <td class="text-right" style="color:#c53030; font-weight:700;"><?php echo e(number_format($p->sisa_tagihan, 0, ',', '.')); ?></td>
                        <td style="text-align:center;">
                            <a href="<?php echo e(route('pesanan.show', $p)); ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr style="background:#fff8e1;">
                        <td colspan="7" style="text-align:right; font-weight:700; padding:13px 16px; font-size:.88rem;">
                            Total Keseluruhan Sisa Tagihan
                        </td>
                        <td class="text-right" style="font-weight:700; font-size:1rem; color:#c53030; padding:13px 16px;">
                            <?php echo e(number_format($totalSisa, 0, ',', '.')); ?>

                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/belum-lunas.blade.php ENDPATH**/ ?>