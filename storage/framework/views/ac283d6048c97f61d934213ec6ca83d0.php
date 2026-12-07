<?php $__env->startSection('title', 'Daftar Tenggat'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <div>
        <h2>Daftar Tenggat Pesanan</h2>
        <p>Kelola tenggat berdasarkan periode dan status pembayaran</p>
    </div>
    <?php if(!$pesanan->isEmpty()): ?>
        <div style="background:#fff8e1; border:1px solid #f6c026; border-radius:8px; padding:10px 18px; font-size:.88rem; color:#7d5a00;">
            Total Sisa: <strong style="font-size:1rem;">Rp <?php echo e(number_format($totalSisa, 0, ',', '.')); ?></strong>
        </div>
    <?php endif; ?>
</div>


<div class="filter-box">
    <form method="GET" action="<?php echo e(route('tenggat')); ?>" style="display:flex; gap:12px; align-items:flex-end;">
        <div class="form-group" style="margin:0; flex:1;">
            <label style="font-size:.85rem; font-weight:600; color:#555; margin-bottom:6px; display:block;">Periode Tenggat</label>
            <select name="periode" class="form-control" onchange="this.form.submit()">
                <option value="hari_ini" <?php echo e($periode === 'hari_ini' ? 'selected' : ''); ?>>Hari ini</option>
                <option value="7_hari" <?php echo e($periode === '7_hari' ? 'selected' : ''); ?>>7 hari ke depan</option>
                <option value="bulan_ini" <?php echo e($periode === 'bulan_ini' ? 'selected' : ''); ?>>Bulan ini</option>
                <option value="lewat_tenggat" <?php echo e($periode === 'lewat_tenggat' ? 'selected' : ''); ?>>Sudah lewat tenggat</option>
                <option value="semua" <?php echo e($periode === 'semua' ? 'selected' : ''); ?>>Semua</option>
            </select>
        </div>
        <div class="form-group" style="margin:0; flex:1;">
            <label style="font-size:.85rem; font-weight:600; color:#555; margin-bottom:6px; display:block;">Status Pembayaran</label>
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="semua" <?php echo e($status === 'semua' ? 'selected' : ''); ?>>Semua</option>
                <option value="belum_lunas" <?php echo e($status === 'belum_lunas' ? 'selected' : ''); ?>>Belum lunas</option>
                <option value="lunas" <?php echo e($status === 'lunas' ? 'selected' : ''); ?>>Sudah lunas</option>
            </select>
        </div>
    </form>
</div>

<?php if($pesanan->isEmpty()): ?>
    <div style="background:#fff; border:1px solid #dde1e7; border-radius:8px; padding:60px 20px; text-align:center;">
        <div style="font-size:1rem; font-weight:600; color:#666; margin-bottom:6px;">Tidak ada pesanan pada pilihan ini.</div>
        <div style="color:#999; font-size:.85rem;">Coba ubah filter periode atau status pembayaran.</div>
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
                        <th>Status</th>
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

                                    <div style="font-size:.75rem; font-weight:600; background:#fff5f5; color:#c53030; padding:2px 7px; border-radius:4px; display:inline-block; margin-top:3px;">Lewat tenggat</div>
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
                        <td>
                            <?php if($p->status === 'lunas'): ?>
                                <span style="display:inline-block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">Lunas</span>
                            <?php else: ?>
                                <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">Belum Lunas</span>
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
                        <td colspan="8" style="text-align:right; font-weight:700; padding:13px 16px; font-size:.88rem;">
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/tenggat.blade.php ENDPATH**/ ?>