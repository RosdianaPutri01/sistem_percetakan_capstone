<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header" style="margin-bottom:20px;">
    <div>
        <h2>Dashboard</h2>
        <p>Selamat datang, <strong><?php echo e(ucfirst(auth()->user()->name)); ?></strong> — <?php echo e(now()->locale('id')->translatedFormat('l, d F Y')); ?></p>
    </div>
    <a href="<?php echo e(route('pesanan.create')); ?>" class="btn btn-primary">+ Pesanan Baru</a>
</div>


<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:24px;">

    
    <div style="background:linear-gradient(135deg,#1e3a5f,#2d6a9f); border-radius:12px; padding:20px 22px; color:#fff; position:relative; overflow:hidden;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Pesanan Hari Ini</div>
        <div style="font-size:2rem; font-weight:800; line-height:1;"><?php echo e($pesananHariIni); ?></div>
    </div>

    
    <div style="background:linear-gradient(135deg,#276749,#38a169); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Omzet Bulan Ini</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp <?php echo e(number_format($totalPenjualanBulanIni, 0, ',', '.')); ?></div>
    </div>

    
    <div style="background:linear-gradient(135deg,#2b6cb0,#4299e1); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Pembayaran Diterima Bulan Ini</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp <?php echo e(number_format($totalPenerimaanBulanIni, 0, ',', '.')); ?></div>
    </div>

    
    <div style="background:linear-gradient(135deg,#c53030,#e53e3e); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Total Sisa Tagihan</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp <?php echo e(number_format($totalSisaTagihan, 0, ',', '.')); ?></div>
    </div>

</div>


<div class="table-box">
    <div style="padding:16px 20px; border-bottom:1px solid #dde1e7; display:flex; align-items:center; justify-content:space-between;">
        <div style="font-size:.95rem; font-weight:700; color:#1e3a5f;">5 Pesanan Tenggat Terdekat</div>
        <a href="<?php echo e(route('belum-lunas')); ?>" class="btn btn-outline btn-sm">Lihat semua</a>
    </div>

    <?php if($pesananTenggat->isEmpty()): ?>
        <div style="text-align:center; padding:40px 20px; color:#888;">
            <div style="font-size:.9rem;">Tidak ada pesanan yang belum lunas.</div>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Tenggat</th>
                        <th class="text-right">Sisa Tagihan (Rp)</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pesananTenggat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $selisih = (int) today()->diffInDays($p->tenggat, false); ?>
                    <tr>
                        <td style="font-weight:600; color:#1e3a5f;"><?php echo e($p->no_nota); ?></td>
                        <td>
                            <div style="font-weight:500;"><?php echo e($p->nama_pelanggan); ?></div>
                            <?php if($p->no_telepon): ?><div class="text-muted" style="font-size:.78rem;"><?php echo e($p->no_telepon); ?></div><?php endif; ?>
                        </td>
                        <td><?php echo e($p->produk); ?></td>
                        <td>
                            <?php if($selisih < 0): ?>
                                <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fed7d7; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    Terlambat <?php echo e(abs($selisih)); ?>h
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;"><?php echo e($p->tenggat->format('d M Y')); ?></div>
                            <?php elseif($selisih == 0): ?>
                                <span style="display:inline-block; background:#fffbeb; color:#d69e2e; border:1px solid #faf089; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    Hari Ini
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;"><?php echo e($p->tenggat->format('d M Y')); ?></div>
                            <?php elseif($selisih <= 2): ?>
                                <span style="display:inline-block; background:#fffbeb; color:#d69e2e; border:1px solid #faf089; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    <?php echo e($selisih); ?>h lagi
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;"><?php echo e($p->tenggat->format('d M Y')); ?></div>
                            <?php else: ?>
                                <div style="font-weight:500;"><?php echo e($p->tenggat->format('d M Y')); ?></div>
                                <div class="text-muted" style="font-size:.75rem;"><?php echo e($selisih); ?> hari lagi</div>
                            <?php endif; ?>
                        </td>
                        <td class="text-right" style="color:#c53030; font-weight:700;">
                            <?php echo e(number_format($p->sisa_tagihan, 0, ',', '.')); ?>

                        </td>
                        <td style="text-align:center;">
                            <a href="<?php echo e(route('pesanan.show', $p)); ?>" class="btn btn-outline btn-sm">Lihat</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
@media (max-width: 900px) {
    .cards-grid { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 600px) {
    .cards-grid { grid-template-columns: 1fr !important; }
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/dashboard.blade.php ENDPATH**/ ?>