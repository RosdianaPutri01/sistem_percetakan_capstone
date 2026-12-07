<?php $__env->startSection('title', 'Laporan'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <div>
        <h2>Laporan</h2>
        <p>Laporan penjualan dan penerimaan pembayaran</p>
    </div>
</div>


<div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden; margin-bottom:24px;">

    <div style="padding:14px 22px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
        <span style="font-size:.88rem; font-weight:700; color:#1e3a5f;">Filter Laporan</span>
    </div>

    <form method="POST" action="<?php echo e(route('laporan.tampilkan')); ?>" id="form-laporan" style="padding:20px 22px;">
        <?php echo csrf_field(); ?>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Jenis Laporan</label>
                <select name="jenis" class="form-control" required>
                    <option value="penjualan"  <?php echo e(($jenis ?? old('jenis','penjualan')) === 'penjualan'  ? 'selected':''); ?>>Penjualan (nilai pesanan)</option>
                    <option value="penerimaan" <?php echo e(($jenis ?? old('jenis')) === 'penerimaan' ? 'selected':''); ?>>Penerimaan Pembayaran</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Periode</label>
                <select name="periode" id="sel-periode" class="form-control" required onchange="ubahPeriode()">
                    <option value="hari"    <?php echo e(($periode ?? old('periode','bulan')) === 'hari'    ? 'selected':''); ?>>Hari</option>
                    <option value="bulan"   <?php echo e(($periode ?? old('periode','bulan')) === 'bulan'   ? 'selected':''); ?>>Bulan</option>
                    <option value="rentang" <?php echo e(($periode ?? old('periode')) === 'rentang' ? 'selected':''); ?>>Rentang Tanggal</option>
                </select>
            </div>
        </div>

        
        <div id="periode-hari" style="display:none; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0; max-width:280px;">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?php echo e($tanggal ?? old('tanggal', date('Y-m-d'))); ?>">
                <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div id="periode-bulan" style="display:none; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0; max-width:280px;">
                <label>Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?php echo e($bulan ?? old('bulan', date('Y-m'))); ?>">
                <?php $__errorArgs = ['bulan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div id="periode-rentang" style="display:none; margin-bottom:16px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="<?php echo e(old('tanggal_dari')); ?>">
                    <?php $__errorArgs = ['tanggal_dari'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="<?php echo e(old('tanggal_sampai')); ?>">
                    <?php $__errorArgs = ['tanggal_sampai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
    </form>
</div>


<?php if(isset($data)): ?>
<div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;" id="hasil-laporan">

    
    <div style="padding:14px 22px; border-bottom:1px solid #f0f1f3; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <div>
            <span style="font-size:.88rem; font-weight:700; color:#1e3a5f;">
                Laporan <?php echo e($jenis === 'penjualan' ? 'Penjualan' : 'Penerimaan Pembayaran'); ?>

            </span>
            <span style="margin-left:10px; font-size:.82rem; color:#888;">
                <?php if($periode === 'hari'): ?> <?php echo e($dari->format('d F Y')); ?>

                <?php elseif($periode === 'bulan'): ?> <?php echo e($dari->translatedFormat('F Y')); ?>

                <?php else: ?> <?php echo e($dari->format('d/m/Y')); ?> — <?php echo e($sampai->format('d/m/Y')); ?>

                <?php endif; ?>
            </span>
        </div>
        <?php if(!$data->isEmpty()): ?>
        <div style="background:<?php echo e($jenis === 'penjualan' ? '#f0fdf4' : '#eff6ff'); ?>; border:1px solid <?php echo e($jenis === 'penjualan' ? '#bbf7d0' : '#bfdbfe'); ?>; border-radius:7px; padding:7px 16px; font-size:.88rem; color:<?php echo e($jenis === 'penjualan' ? '#276749' : '#1e40af'); ?>;">
            Total: <strong>Rp <?php echo e(number_format($total, 0, ',', '.')); ?></strong>
        </div>
        <?php endif; ?>
    </div>

    <?php if($data->isEmpty()): ?>
        <div style="text-align:center; padding:50px 20px; color:#aaa;">
            <div style="font-size:2rem; margin-bottom:10px;">📭</div>
            <div style="font-size:.9rem;">Tidak ada data pada periode ini.</div>
        </div>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <?php if($jenis === 'penjualan'): ?>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">#</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Tanggal</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">No. Nota</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Pelanggan</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Produk</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:right; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Jml</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:right; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="<?php echo e($i % 2 === 1 ? 'background:#fafbfc;' : ''); ?>">
                        <td style="padding:11px 16px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;"><?php echo e($i + 1); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['tanggal']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;"><?php echo e($row['no_nota']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['pelanggan']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['produk']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; border-bottom:1px solid #f3f4f6;"><?php echo e($row['jumlah']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;"><?php echo e(number_format($row['total'], 0, ',', '.')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f0fdf4;">
                        <td colspan="6" style="padding:12px 16px; text-align:right; font-weight:700; font-size:.88rem; color:#276749;">Total Penjualan</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:800; font-size:.95rem; color:#276749;"><?php echo e(number_format($total, 0, ',', '.')); ?></td>
                    </tr>
                </tfoot>
            </table>
            <?php else: ?>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">#</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Tanggal</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">No. Nota</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Pelanggan</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Jenis</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Metode</th>
                        <th style="background:#fafbfc; padding:10px 16px; text-align:right; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Nominal (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr style="<?php echo e($i % 2 === 1 ? 'background:#fafbfc;' : ''); ?>">
                        <td style="padding:11px 16px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;"><?php echo e($i + 1); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['tanggal']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;"><?php echo e($row['no_nota']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['pelanggan']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                            <span style="display:inline-block; padding:2px 10px; border-radius:999px; font-size:.75rem; font-weight:600; <?php echo e($row['jenis'] === 'Dp' ? 'background:#dbeafe;color:#1e40af;' : 'background:#dcfce7;color:#166534;'); ?>">
                                <?php echo e(strtoupper($row['jenis'])); ?>

                            </span>
                        </td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($row['metode']); ?></td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;"><?php echo e(number_format($row['nominal'], 0, ',', '.')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot>
                    <tr style="background:#eff6ff;">
                        <td colspan="6" style="padding:12px 16px; text-align:right; font-weight:700; font-size:.88rem; color:#1e40af;">Total Penerimaan</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:800; font-size:.95rem; color:#1e40af;"><?php echo e(number_format($total, 0, ',', '.')); ?></td>
                    </tr>
                </tfoot>
            </table>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script>
function ubahPeriode() {
    var p = document.getElementById('sel-periode').value;
    document.getElementById('periode-hari').style.display    = p === 'hari'    ? 'block' : 'none';
    document.getElementById('periode-bulan').style.display   = p === 'bulan'   ? 'block' : 'none';
    document.getElementById('periode-rentang').style.display = p === 'rentang' ? 'block' : 'none';
}
ubahPeriode();

<?php if(isset($data)): ?>
var el = document.getElementById('hasil-laporan');
if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/laporan/index.blade.php ENDPATH**/ ?>