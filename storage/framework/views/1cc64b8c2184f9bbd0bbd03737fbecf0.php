<?php $__env->startSection('title', 'Pesanan'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header">
    <div>
        <h2>Daftar Pesanan</h2>
        <p>Kelola seluruh data pesanan masuk, status pembayaran, dan tenggat waktu</p>
    </div>
    <a href="<?php echo e(route('pesanan.create')); ?>" class="btn btn-primary">+ Pesanan Baru</a>
</div>


<form method="GET" action="<?php echo e(route('pesanan.index')); ?>" id="filter-form">
    <div class="filter-bar">
        
        <div class="filter-pills">
            <?php $aktif = request('filter', 'semua'); ?>
            <a href="<?php echo e(request()->fullUrlWithQuery(['filter' => 'semua', 'page' => 1])); ?>"
               class="pill <?php echo e($aktif === 'semua' ? 'active' : ''); ?>">Semua</a>
            <a href="<?php echo e(request()->fullUrlWithQuery(['filter' => 'belum_lunas', 'page' => 1])); ?>"
               class="pill <?php echo e($aktif === 'belum_lunas' ? 'active' : ''); ?>">Belum Lunas</a>
            <a href="<?php echo e(request()->fullUrlWithQuery(['filter' => 'lunas', 'page' => 1])); ?>"
               class="pill <?php echo e($aktif === 'lunas' ? 'active' : ''); ?>">Lunas</a>
        </div>

        
        <div class="sort-wrap">
            <span>Urutkan:</span>
            <select name="sort" onchange="document.getElementById('filter-form').submit()">
                <option value="tenggat"        <?php echo e(request('sort','tenggat') === 'tenggat'        ? 'selected':''); ?>>Tenggat Terdekat</option>
                <option value="created_at_desc" <?php echo e(request('sort') === 'created_at_desc' ? 'selected':''); ?>>Terbaru</option>
                <option value="nama_pelanggan"  <?php echo e(request('sort') === 'nama_pelanggan'  ? 'selected':''); ?>>Nama Pelanggan</option>
                <option value="total_desc"      <?php echo e(request('sort') === 'total_desc'      ? 'selected':''); ?>>Total Terbesar</option>
                <option value="sisa_desc"       <?php echo e(request('sort') === 'sisa_desc'       ? 'selected':''); ?>>Sisa Tagihan Terbesar</option>
            </select>
        </div>
    </div>
</form>


<div class="table-box">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Nama Pelanggan</th>
                    <th>Produk</th>
                    <th>Tenggat</th>
                    <th class="text-right">Total (Rp)</th>
                    <th class="text-right">Sisa Tagihan (Rp)</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $pesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="font-weight:600; color:#1e3a5f;"><?php echo e($p->no_nota); ?></td>
                    <td>
                        <div style="font-weight:500;"><?php echo e($p->nama_pelanggan); ?></div>
                        <?php if($p->no_telepon): ?>
                            <div class="text-muted" style="font-size:.78rem;"><?php echo e($p->no_telepon); ?></div>
                        <?php endif; ?>
                        <?php if($p->pembayaran->where('dibatalkan', true)->isNotEmpty()): ?>
                            <div style="margin-top:4px;">
                                <span style="font-size:.72rem; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:4px; padding:2px 7px; font-weight:600;">Ada pembayaran dibatalkan</span>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($p->produk); ?>

                        <?php if($p->ukuran_keterangan): ?>
                            <div class="text-muted" style="font-size:.78rem;"><?php echo e($p->ukuran_keterangan); ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php $sel = (int) today()->diffInDays($p->tenggat, false); ?>
                        <?php if($p->status === 'belum_lunas' && $sel === 0): ?>
                            <span style="color:#c53030; font-weight:600;">Hari Ini</span>
                        <?php elseif($p->status === 'belum_lunas' && $sel === 1): ?>
                            <span style="color:#d69e2e; font-weight:600;">Besok</span>
                        <?php elseif($p->status === 'belum_lunas' && $sel < 0): ?>
                            <span style="color:#c53030; font-weight:600;">
                                <?php echo e($p->tenggat->format('d M Y')); ?>

                            </span>
                        <?php else: ?>
                            <span style="color:#333;"><?php echo e($p->tenggat->format('d M Y')); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="text-right"><?php echo e(number_format($p->total, 0, ',', '.')); ?></td>
                    <td class="text-right">
                        <?php if($p->sisa_tagihan > 0): ?>
                            <span style="color:#c53030; font-weight:700;"><?php echo e(number_format($p->sisa_tagihan, 0, ',', '.')); ?></span>
                        <?php else: ?>
                            <span style="color:#276749; font-weight:600;">0 (Lunas)</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center;">
                        <a href="<?php echo e(route('pesanan.show', $p)); ?>" class="btn btn-outline btn-sm">Lihat Detail</a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:40px; color:#aaa;">
                        Tidak ada pesanan ditemukan.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <?php echo e($pesanan->links()); ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/pesanan/index.blade.php ENDPATH**/ ?>