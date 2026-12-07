<?php $__env->startSection('title', 'Detail Pesanan'); ?>

<?php $__env->startSection('content'); ?>


<div class="page-header">
    <div>
        <h2>Detail Pesanan</h2>
        <p style="color:#888; font-size:.85rem;"><?php echo e($pesanan->no_nota); ?> &middot; Dibuat <?php echo e($pesanan->created_at->format('d M Y, H:i')); ?></p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="<?php echo e(route('pesanan.index')); ?>" class="btn btn-secondary btn-sm">← Kembali</a>
        <a href="<?php echo e(route('pesanan.nota', $pesanan)); ?>" class="btn btn-primary btn-sm" target="_blank">Cetak Nota</a>
        <?php if($pesanan->sisa_tagihan > 0): ?>
            <button onclick="document.getElementById('modal-bayar').classList.add('open')" class="btn btn-success btn-sm">
                Catat Pelunasan
            </button>
        <?php endif; ?>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 320px; gap:20px; align-items:start;">

    
    <div style="display:flex; flex-direction:column; gap:16px;">

        
        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Informasi Pesanan</span>
            </div>
            <div style="padding:4px 0;">
                <?php
                    $rows = [
                        'Nama Pelanggan' => $pesanan->nama_pelanggan,
                        'No. Telepon'    => $pesanan->no_telepon ?: '-',
                        'Produk'         => $pesanan->produk,
                        'Ukuran / Keterangan' => $pesanan->ukuran_keterangan ?: '-',
                        'Jumlah'         => $pesanan->jumlah . ' pcs',
                        'Harga Satuan'   => 'Rp ' . number_format($pesanan->harga_satuan, 0, ',', '.'),
                    ];
                ?>
                <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="display:flex; padding:10px 20px; border-bottom:1px solid #f7f8fa;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;"><?php echo e($label); ?></div>
                    <div style="font-size:.88rem; color:#1a1a1a;"><?php echo e($value); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                
                <div style="display:flex; padding:10px 20px; border-bottom:1px solid #f7f8fa;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;">Tenggat</div>
                    <div style="font-size:.88rem;">
                        <?php $sel = (int) today()->diffInDays($pesanan->tenggat, false); ?>
                        <span style="font-weight:600; color:<?php echo e($sel < 0 && $pesanan->status === 'belum_lunas' ? '#c53030' : '#1a1a1a'); ?>">
                            <?php echo e($pesanan->tenggat->format('d M Y')); ?>

                        </span>
                        <?php if($pesanan->status === 'belum_lunas'): ?>
                            <?php if($sel < 0): ?>
                                <span style="margin-left:8px; font-size:.78rem; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:4px; padding:2px 7px;">Terlambat <?php echo e(abs($sel)); ?> hari</span>
                            <?php elseif($sel === 0): ?>
                                <span style="margin-left:8px; font-size:.78rem; background:#fffbeb; color:#d69e2e; border:1px solid #fef08a; border-radius:4px; padding:2px 7px;">Hari ini</span>
                            <?php else: ?>
                                <span style="margin-left:8px; font-size:.78rem; color:#888;"><?php echo e($sel); ?> hari lagi</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if($pesanan->catatan): ?>
                <div style="display:flex; padding:10px 20px;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;">Catatan</div>
                    <div style="font-size:.88rem; color:#1a1a1a;"><?php echo e($pesanan->catatan); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Riwayat Pembayaran</span>
            </div>
            <?php if($pesanan->pembayaran->isEmpty()): ?>
                <div style="padding:28px 20px; color:#aaa; font-size:.88rem;">Belum ada pembayaran tercatat.</div>
            <?php else: ?>
                <table style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="background:#fafbfc; padding:9px 20px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">#</th>
                            <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Tanggal</th>
                            <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Jenis</th>
                            <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Metode</th>
                            <th style="background:#fafbfc; padding:9px 20px; text-align:right; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Nominal (Rp)</th>
                            <th style="background:#fafbfc; padding:9px 16px; text-align:center; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $pesanan->pembayaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr style="<?php echo e($b->dibatalkan ? 'opacity:0.5; text-decoration:line-through;' : ''); ?>">
                            <td style="padding:10px 20px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;"><?php echo e($i + 1); ?></td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;"><?php echo e($b->tanggal->format('d M Y')); ?></td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                                <span style="display:inline-block; padding:2px 9px; border-radius:999px; font-size:.74rem; font-weight:700; <?php echo e($b->dibatalkan ? 'background:#fee2e2;color:#991b1b;' : ($b->jenis === 'dp' ? 'background:#dbeafe;color:#1e40af;' : 'background:#dcfce7;color:#166534;')); ?>">
                                    <?php echo e($b->dibatalkan ? 'DIBATALKAN' : strtoupper($b->jenis)); ?>

                                </span>
                            </td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                                <?php echo e(ucfirst($b->metode)); ?>

                                <?php if($b->dibatalkan && $b->alasan_batal): ?>
                                    <div style="font-size:.75rem; color:#991b1b; margin-top:4px;">Alasan: <?php echo e($b->alasan_batal); ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="padding:10px 20px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;"><?php echo e(number_format($b->nominal, 0, ',', '.')); ?></td>
                            <td style="padding:10px 16px; text-align:center; border-bottom:1px solid #f3f4f6;">
                                <?php if(!$b->dibatalkan): ?>
                                    <button onclick="editPembayaran(<?php echo e($b->id); ?>, '<?php echo e($b->tanggal->format('Y-m-d')); ?>', '<?php echo e($b->jenis); ?>', '<?php echo e($b->metode); ?>', <?php echo e((int)$b->nominal); ?>)"
                                            style="color:#1e3a5f; font-size:.8rem; cursor:pointer; border:none; background:none; text-decoration:underline;">Edit</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:#fafbfc;">
                            <td colspan="5" style="padding:10px 16px; text-align:right; font-weight:700; font-size:.84rem; color:#555;">Total Dibayar</td>
                            <td style="padding:10px 20px; text-align:right; font-weight:800; font-size:.9rem; color:#276749;"><?php echo e(number_format($pesanan->total_dibayar, 0, ',', '.')); ?></td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        </div>

    </div>

    
    <div style="display:flex; flex-direction:column; gap:16px;">

        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Ringkasan Tagihan</span>
            </div>
            <div style="padding:16px 20px; display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; justify-content:space-between; font-size:.88rem;">
                    <span style="color:#666;">Total Pesanan</span>
                    <span style="font-weight:600;">Rp <?php echo e(number_format($pesanan->total, 0, ',', '.')); ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.88rem;">
                    <span style="color:#666;">Sudah Dibayar</span>
                    <span style="font-weight:600; color:#276749;">Rp <?php echo e(number_format($pesanan->total_dibayar, 0, ',', '.')); ?></span>
                </div>
                <div style="border-top:1px solid #f0f1f3; padding-top:12px; display:flex; justify-content:space-between;">
                    <span style="font-weight:700; font-size:.9rem;">Sisa Tagihan</span>
                    <span style="font-weight:800; font-size:1rem; color:<?php echo e($pesanan->sisa_tagihan > 0 ? '#c53030' : '#276749'); ?>;">
                        Rp <?php echo e(number_format($pesanan->sisa_tagihan, 0, ',', '.')); ?>

                    </span>
                </div>
                <div>
                    <?php if($pesanan->status === 'lunas'): ?>
                        <span style="display:inline-block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; border-radius:6px; padding:4px 12px; font-size:.8rem; font-weight:700;">Lunas</span>
                    <?php else: ?>
                        <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:6px; padding:4px 12px; font-size:.8rem; font-weight:700;">Belum Lunas</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if($pesanan->sisa_tagihan > 0): ?>
        <button onclick="document.getElementById('modal-bayar').classList.add('open')"
                style="width:100%; padding:11px; background:#276749; color:#fff; border:none; border-radius:8px; font-size:.9rem; font-weight:600; cursor:pointer;">
            Catat Pelunasan
        </button>
        <?php endif; ?>

    </div>
</div>


<?php if($pesanan->sisa_tagihan > 0): ?>
<div class="modal-overlay" id="modal-bayar" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <div class="modal-title">Catat Pelunasan</div>
        <form method="POST" action="<?php echo e(route('pembayaran.store', $pesanan)); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_from_payment" value="1">
            <input type="hidden" name="jenis" value="pelunasan">
            <div style="background:#fafbfc; border:1px solid #e2e8f0; border-radius:7px; padding:10px 14px; margin-bottom:16px; font-size:.88rem; color:#555;">
                Sisa tagihan: <strong style="color:#c53030;">Rp <?php echo e(number_format($pesanan->sisa_tagihan, 0, ',', '.')); ?></strong>
            </div>
            <?php if($errors->any() && old('_from_payment')): ?>
                <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>" required>
                </div>
                <div class="form-group">
                    <label>Metode</label>
                    <select name="metode" class="form-control" required>
                        <option value="tunai"    <?php echo e(old('metode') === 'tunai'    ? 'selected' : ''); ?>>Tunai</option>
                        <option value="transfer" <?php echo e(old('metode') === 'transfer' ? 'selected' : ''); ?>>Transfer</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" id="inp_nominal" class="form-control"
                       value="<?php echo e(old('nominal', (int)$pesanan->sisa_tagihan)); ?>"
                       min="1" step="1" required oninput="hitungSisaSetelah()">
                <?php $__errorArgs = ['nominal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div style="background:#fafbfc; border:1px solid #e2e8f0; border-radius:7px; padding:10px 14px; margin-bottom:18px; font-size:.85rem; color:#555;">
                Sisa setelah bayar: <strong id="sisa_setelah" style="color:#c53030;">Rp 0</strong>
            </div>
            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-success">Simpan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-bayar').classList.remove('open')">Batal</button>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
var sisaTagihan = <?php echo e((int)$pesanan->sisa_tagihan); ?>;
function hitungSisaSetelah() {
    var nominal = parseFloat(document.getElementById('inp_nominal').value) || 0;
    var sisa = Math.max(0, sisaTagihan - nominal);
    document.getElementById('sisa_setelah').textContent = 'Rp ' + sisa.toLocaleString('id-ID');
}
hitungSisaSetelah();
<?php if($errors->any() && old('_from_payment')): ?>
document.getElementById('modal-bayar').classList.add('open');
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php endif; ?>


<?php if($pesanan->logs->isNotEmpty()): ?>
<div style="margin-top:20px;">
    <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
        <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
            <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Riwayat Perubahan</span>
        </div>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="background:#fafbfc; padding:9px 20px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Waktu</th>
                    <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Field</th>
                    <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Sebelum</th>
                    <th style="background:#fafbfc; padding:9px 16px; text-align:left; font-size:.78rem; color:#666; font-weight:700; border-bottom:1px solid #dde1e7;">Sesudah</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $pesanan->logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="padding:10px 20px; font-size:.82rem; color:#888; border-bottom:1px solid #f3f4f6; white-space:nowrap;"><?php echo e($log->created_at->format('d M Y, H:i')); ?></td>
                    <td style="padding:10px 16px; font-size:.84rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;"><?php echo e($log->field); ?></td>
                    <td style="padding:10px 16px; font-size:.84rem; color:#c53030; border-bottom:1px solid #f3f4f6;"><?php echo e($log->old_value ?: '-'); ?></td>
                    <td style="padding:10px 16px; font-size:.84rem; color:#276749; border-bottom:1px solid #f3f4f6;"><?php echo e($log->new_value ?: '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>


<div class="modal-overlay" id="modal-edit-bayar" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal" style="width:520px;">
        
        <div style="display:flex; gap:0; border-bottom:2px solid #e2e8f0; margin-bottom:18px;">
            <button type="button" id="tab-bayar" onclick="switchTab('bayar')"
                style="padding:8px 20px; border:none; background:none; font-size:.88rem; font-weight:600; cursor:pointer; border-bottom:2px solid #1e3a5f; margin-bottom:-2px; color:#1e3a5f;">
                Pembayaran
            </button>
            <?php if($pesanan->status !== 'lunas'): ?>
            <button type="button" id="tab-pesanan" onclick="switchTab('pesanan')"
                style="padding:8px 20px; border:none; background:none; font-size:.88rem; font-weight:600; cursor:pointer; border-bottom:2px solid transparent; margin-bottom:-2px; color:#888;">
                Pesanan
            </button>
            <?php endif; ?>
        </div>

        
        <div id="panel-bayar">
            <form method="POST" id="form-edit-bayar" action="">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" id="edit_tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis</label>
                        <select name="jenis" id="edit_jenis" class="form-control" required>
                            <option value="dp">DP</option>
                            <option value="pelunasan">Pelunasan</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Metode</label>
                        <select name="metode" id="edit_metode" class="form-control" required>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nominal (Rp)</label>
                        <input type="number" name="nominal" id="edit_nominal" class="form-control" min="1" step="1" required>
                    </div>
                </div>
                <?php if($errors->has('nominal') && old('_from_edit_bayar')): ?>
                    <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                        <?php echo e($errors->first('nominal')); ?>

                    </div>
                <?php endif; ?>
                <div style="display:flex; gap:8px; margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-edit-bayar').classList.remove('open')">Batal</button>
                </div>
            </form>
        </div>

        
        <?php if($pesanan->status !== 'lunas'): ?>
        <div id="panel-pesanan" style="display:none;">
            <form method="POST" action="<?php echo e(route('pesanan.update', $pesanan)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Pelanggan <span style="color:#c53030">*</span></label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="<?php echo e(old('nama_pelanggan', $pesanan->nama_pelanggan)); ?>" required>
                        <?php $__errorArgs = ['nama_pelanggan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="<?php echo e(old('no_telepon', $pesanan->no_telepon)); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Produk <span style="color:#c53030">*</span></label>
                        <input type="text" name="produk" class="form-control" value="<?php echo e(old('produk', $pesanan->produk)); ?>" required>
                        <?php $__errorArgs = ['produk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label>Tenggat <span style="color:#c53030">*</span></label>
                        <input type="date" name="tenggat" class="form-control" value="<?php echo e(old('tenggat', $pesanan->tenggat->format('Y-m-d'))); ?>" required>
                        <?php $__errorArgs = ['tenggat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Ukuran / Keterangan</label>
                    <input type="text" name="ukuran_keterangan" class="form-control" value="<?php echo e(old('ukuran_keterangan', $pesanan->ukuran_keterangan)); ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah <span style="color:#c53030">*</span></label>
                        <input type="number" name="jumlah" class="form-control" value="<?php echo e(old('jumlah', $pesanan->jumlah)); ?>" min="1" step="1" required>
                        <?php $__errorArgs = ['jumlah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp) <span style="color:#c53030">*</span></label>
                        <input type="number" name="harga_satuan" class="form-control" value="<?php echo e(old('harga_satuan', $pesanan->harga_satuan)); ?>" min="1" step="1" required>
                        <?php $__errorArgs = ['harga_satuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error-msg"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <?php if($errors->has('jumlah') || $errors->has('harga_satuan')): ?>
                    <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                        <?php echo e($errors->first('jumlah') ?: $errors->first('harga_satuan')); ?>

                    </div>
                <?php endif; ?>
                <div style="background:#fef3c7; border:1px solid #f59e0b; border-radius:7px; padding:9px 14px; font-size:.82rem; color:#92400e; margin-bottom:14px;">
                    Total baru tidak boleh lebih kecil dari pembayaran yang sudah masuk
                    (Rp <?php echo e(number_format($pesanan->total_dibayar, 0, ',', '.')); ?>).
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2"><?php echo e(old('catatan', $pesanan->catatan)); ?></textarea>
                </div>
                <div style="display:flex; gap:8px; margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-edit-bayar').classList.remove('open')">Batal</button>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function switchTab(tab) {
    document.getElementById('panel-bayar').style.display   = tab === 'bayar'   ? '' : 'none';
    var pp = document.getElementById('panel-pesanan');
    if (pp) pp.style.display = tab === 'pesanan' ? '' : 'none';
    document.getElementById('tab-bayar').style.borderBottomColor   = tab === 'bayar'   ? '#1e3a5f' : 'transparent';
    document.getElementById('tab-bayar').style.color               = tab === 'bayar'   ? '#1e3a5f' : '#888';
    var tp = document.getElementById('tab-pesanan');
    if (tp) {
        tp.style.borderBottomColor = tab === 'pesanan' ? '#1e3a5f' : 'transparent';
        tp.style.color             = tab === 'pesanan' ? '#1e3a5f' : '#888';
    }
}

function editPembayaran(id, tanggal, jenis, metode, nominal) {
    document.getElementById('form-edit-bayar').action = '/pembayaran/' + id;
    document.getElementById('edit_tanggal').value  = tanggal;
    document.getElementById('edit_jenis').value    = jenis;
    document.getElementById('edit_metode').value   = metode;
    document.getElementById('edit_nominal').value  = nominal;
    switchTab('bayar');
    document.getElementById('modal-edit-bayar').classList.add('open');
}

<?php if($errors->has('nominal') && old('_from_edit_bayar')): ?>
document.getElementById('modal-edit-bayar').classList.add('open');
switchTab('bayar');
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-percertakan\resources\views/pesanan/show.blade.php ENDPATH**/ ?>