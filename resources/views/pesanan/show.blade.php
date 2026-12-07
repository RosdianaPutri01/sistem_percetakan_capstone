@extends('layouts.app')
@section('title', 'Detail Pesanan')

@section('content')

{{-- Header --}}
<div class="page-header">
    <div>
        <h2>Detail Pesanan</h2>
        <p style="color:#888; font-size:.85rem;">{{ $pesanan->no_nota }} &middot; Dibuat {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
    </div>
    <div style="display:flex; gap:8px;">
        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
        <a href="{{ route('pesanan.nota', $pesanan) }}" class="btn btn-primary btn-sm" target="_blank">Cetak Nota</a>
        @if($pesanan->sisa_tagihan > 0)
            <button onclick="document.getElementById('modal-bayar').classList.add('open')" class="btn btn-success btn-sm">
                Catat Pelunasan
            </button>
        @endif
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 320px; gap:20px; align-items:start;">

    {{-- Kiri: Info Pesanan --}}
    <div style="display:flex; flex-direction:column; gap:16px;">

        {{-- Data Pelanggan & Pesanan --}}
        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Informasi Pesanan</span>
            </div>
            <div style="padding:4px 0;">
                @php
                    $rows = [
                        'Nama Pelanggan' => $pesanan->nama_pelanggan,
                        'No. Telepon'    => $pesanan->no_telepon ?: '-',
                        'Produk'         => $pesanan->produk,
                        'Ukuran / Keterangan' => $pesanan->ukuran_keterangan ?: '-',
                        'Jumlah'         => $pesanan->jumlah . ' pcs',
                        'Harga Satuan'   => 'Rp ' . number_format($pesanan->harga_satuan, 0, ',', '.'),
                    ];
                @endphp
                @foreach($rows as $label => $value)
                <div style="display:flex; padding:10px 20px; border-bottom:1px solid #f7f8fa;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;">{{ $label }}</div>
                    <div style="font-size:.88rem; color:#1a1a1a;">{{ $value }}</div>
                </div>
                @endforeach                {{-- Tenggat --}}
                <div style="display:flex; padding:10px 20px; border-bottom:1px solid #f7f8fa;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;">Tenggat</div>
                    <div style="font-size:.88rem;">
                        @php $sel = (int) today()->diffInDays($pesanan->tenggat, false); @endphp
                        <span style="font-weight:600; color:{{ $sel < 0 && $pesanan->status === 'belum_lunas' ? '#c53030' : '#1a1a1a' }}">
                            {{ $pesanan->tenggat->format('d M Y') }}
                        </span>
                        @if($pesanan->status === 'belum_lunas')
                            @if($sel < 0)
                                <span style="margin-left:8px; font-size:.78rem; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:4px; padding:2px 7px;">Terlambat {{ abs($sel) }} hari</span>
                            @elseif($sel === 0)
                                <span style="margin-left:8px; font-size:.78rem; background:#fffbeb; color:#d69e2e; border:1px solid #fef08a; border-radius:4px; padding:2px 7px;">Hari ini</span>
                            @else
                                <span style="margin-left:8px; font-size:.78rem; color:#888;">{{ $sel }} hari lagi</span>
                            @endif
                        @endif
                    </div>
                </div>

                @if($pesanan->catatan)
                <div style="display:flex; padding:10px 20px;">
                    <div style="width:180px; font-size:.84rem; color:#888; flex-shrink:0;">Catatan</div>
                    <div style="font-size:.88rem; color:#1a1a1a;">{{ $pesanan->catatan }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Riwayat Pembayaran --}}
        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Riwayat Pembayaran</span>
            </div>
            @if($pesanan->pembayaran->isEmpty())
                <div style="padding:28px 20px; color:#aaa; font-size:.88rem;">Belum ada pembayaran tercatat.</div>
            @else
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
                        @foreach($pesanan->pembayaran as $i => $b)
                        <tr style="{{ $b->dibatalkan ? 'opacity:0.5; text-decoration:line-through;' : '' }}">
                            <td style="padding:10px 20px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;">{{ $i + 1 }}</td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $b->tanggal->format('d M Y') }}</td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                                <span style="display:inline-block; padding:2px 9px; border-radius:999px; font-size:.74rem; font-weight:700; {{ $b->dibatalkan ? 'background:#fee2e2;color:#991b1b;' : ($b->jenis === 'dp' ? 'background:#dbeafe;color:#1e40af;' : 'background:#dcfce7;color:#166534;') }}">
                                    {{ $b->dibatalkan ? 'DIBATALKAN' : strtoupper($b->jenis) }}
                                </span>
                            </td>
                            <td style="padding:10px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                                {{ ucfirst($b->metode) }}
                                @if($b->dibatalkan && $b->alasan_batal)
                                    <div style="font-size:.75rem; color:#991b1b; margin-top:4px;">Alasan: {{ $b->alasan_batal }}</div>
                                @endif
                            </td>
                            <td style="padding:10px 20px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;">{{ number_format($b->nominal, 0, ',', '.') }}</td>
                            <td style="padding:10px 16px; text-align:center; border-bottom:1px solid #f3f4f6;">
                                @if(!$b->dibatalkan)
                                    <button onclick="editPembayaran({{ $b->id }}, '{{ $b->tanggal->format('Y-m-d') }}', '{{ $b->jenis }}', '{{ $b->metode }}', {{ (int)$b->nominal }})"
                                            style="color:#1e3a5f; font-size:.8rem; cursor:pointer; border:none; background:none; text-decoration:underline;">Edit</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#fafbfc;">
                            <td colspan="5" style="padding:10px 16px; text-align:right; font-weight:700; font-size:.84rem; color:#555;">Total Dibayar</td>
                            <td style="padding:10px 20px; text-align:right; font-weight:800; font-size:.9rem; color:#276749;">{{ number_format($pesanan->total_dibayar, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>

    </div>

    {{-- Kanan: Ringkasan Tagihan --}}
    <div style="display:flex; flex-direction:column; gap:16px;">

        <div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;">
            <div style="padding:14px 20px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
                <span style="font-size:.85rem; font-weight:700; color:#1e3a5f;">Ringkasan Tagihan</span>
            </div>
            <div style="padding:16px 20px; display:flex; flex-direction:column; gap:12px;">
                <div style="display:flex; justify-content:space-between; font-size:.88rem;">
                    <span style="color:#666;">Total Pesanan</span>
                    <span style="font-weight:600;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; font-size:.88rem;">
                    <span style="color:#666;">Sudah Dibayar</span>
                    <span style="font-weight:600; color:#276749;">Rp {{ number_format($pesanan->total_dibayar, 0, ',', '.') }}</span>
                </div>
                <div style="border-top:1px solid #f0f1f3; padding-top:12px; display:flex; justify-content:space-between;">
                    <span style="font-weight:700; font-size:.9rem;">Sisa Tagihan</span>
                    <span style="font-weight:800; font-size:1rem; color:{{ $pesanan->sisa_tagihan > 0 ? '#c53030' : '#276749' }};">
                        Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}
                    </span>
                </div>
                <div>
                    @if($pesanan->status === 'lunas')
                        <span style="display:inline-block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; border-radius:6px; padding:4px 12px; font-size:.8rem; font-weight:700;">Lunas</span>
                    @else
                        <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:6px; padding:4px 12px; font-size:.8rem; font-weight:700;">Belum Lunas</span>
                    @endif
                </div>
            </div>
        </div>

        @if($pesanan->sisa_tagihan > 0)
        <button onclick="document.getElementById('modal-bayar').classList.add('open')"
                style="width:100%; padding:11px; background:#276749; color:#fff; border:none; border-radius:8px; font-size:.9rem; font-weight:600; cursor:pointer;">
            Catat Pelunasan
        </button>
        @endif

    </div>
</div>

{{-- Modal --}}
@if($pesanan->sisa_tagihan > 0)
<div class="modal-overlay" id="modal-bayar" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <div class="modal-title">Catat Pelunasan</div>
        <form method="POST" action="{{ route('pembayaran.store', $pesanan) }}">
            @csrf
            <input type="hidden" name="_from_payment" value="1">
            <input type="hidden" name="jenis" value="pelunasan">
            <div style="background:#fafbfc; border:1px solid #e2e8f0; border-radius:7px; padding:10px 14px; margin-bottom:16px; font-size:.88rem; color:#555;">
                Sisa tagihan: <strong style="color:#c53030;">Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}</strong>
            </div>
            @if($errors->any() && old('_from_payment'))
                <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                    {{ $errors->first() }}
                </div>
            @endif
            <div class="form-row">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label>Metode</label>
                    <select name="metode" class="form-control" required>
                        <option value="tunai"    {{ old('metode') === 'tunai'    ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ old('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" id="inp_nominal" class="form-control"
                       value="{{ old('nominal', (int)$pesanan->sisa_tagihan) }}"
                       min="1" step="1" required oninput="hitungSisaSetelah()">
                @error('nominal')<div class="error-msg">{{ $message }}</div>@enderror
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

@push('scripts')
<script>
var sisaTagihan = {{ (int)$pesanan->sisa_tagihan }};
function hitungSisaSetelah() {
    var nominal = parseFloat(document.getElementById('inp_nominal').value) || 0;
    var sisa = Math.max(0, sisaTagihan - nominal);
    document.getElementById('sisa_setelah').textContent = 'Rp ' + sisa.toLocaleString('id-ID');
}
hitungSisaSetelah();
@if($errors->any() && old('_from_payment'))
document.getElementById('modal-bayar').classList.add('open');
@endif
</script>
@endpush
@endif

{{-- Riwayat Perubahan --}}
@if($pesanan->logs->isNotEmpty())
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
                @foreach($pesanan->logs as $log)
                <tr>
                    <td style="padding:10px 20px; font-size:.82rem; color:#888; border-bottom:1px solid #f3f4f6; white-space:nowrap;">{{ $log->created_at->format('d M Y, H:i') }}</td>
                    <td style="padding:10px 16px; font-size:.84rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;">{{ $log->field }}</td>
                    <td style="padding:10px 16px; font-size:.84rem; color:#c53030; border-bottom:1px solid #f3f4f6;">{{ $log->old_value ?: '-' }}</td>
                    <td style="padding:10px 16px; font-size:.84rem; color:#276749; border-bottom:1px solid #f3f4f6;">{{ $log->new_value ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Modal Edit (Pembayaran + Pesanan) --}}
<div class="modal-overlay" id="modal-edit-bayar" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal" style="width:520px;">
        {{-- Tab --}}
        <div style="display:flex; gap:0; border-bottom:2px solid #e2e8f0; margin-bottom:18px;">
            <button type="button" id="tab-bayar" onclick="switchTab('bayar')"
                style="padding:8px 20px; border:none; background:none; font-size:.88rem; font-weight:600; cursor:pointer; border-bottom:2px solid #1e3a5f; margin-bottom:-2px; color:#1e3a5f;">
                Pembayaran
            </button>
            @if($pesanan->status !== 'lunas')
            <button type="button" id="tab-pesanan" onclick="switchTab('pesanan')"
                style="padding:8px 20px; border:none; background:none; font-size:.88rem; font-weight:600; cursor:pointer; border-bottom:2px solid transparent; margin-bottom:-2px; color:#888;">
                Pesanan
            </button>
            @endif
        </div>

        {{-- Form Edit Pembayaran --}}
        <div id="panel-bayar">
            <form method="POST" id="form-edit-bayar" action="">
                @csrf
                @method('PUT')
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
                @if($errors->has('nominal') && old('_from_edit_bayar'))
                    <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                        {{ $errors->first('nominal') }}
                    </div>
                @endif
                <div style="display:flex; gap:8px; margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-edit-bayar').classList.remove('open')">Batal</button>
                </div>
            </form>
        </div>

        {{-- Form Edit Pesanan --}}
        @if($pesanan->status !== 'lunas')
        <div id="panel-pesanan" style="display:none;">
            <form method="POST" action="{{ route('pesanan.update', $pesanan) }}">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Pelanggan <span style="color:#c53030">*</span></label>
                        <input type="text" name="nama_pelanggan" class="form-control" value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}" required>
                        @error('nama_pelanggan')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="{{ old('no_telepon', $pesanan->no_telepon) }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Produk <span style="color:#c53030">*</span></label>
                        <input type="text" name="produk" class="form-control" value="{{ old('produk', $pesanan->produk) }}" required>
                        @error('produk')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tenggat <span style="color:#c53030">*</span></label>
                        <input type="date" name="tenggat" class="form-control" value="{{ old('tenggat', $pesanan->tenggat->format('Y-m-d')) }}" required>
                        @error('tenggat')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Ukuran / Keterangan</label>
                    <input type="text" name="ukuran_keterangan" class="form-control" value="{{ old('ukuran_keterangan', $pesanan->ukuran_keterangan) }}">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah <span style="color:#c53030">*</span></label>
                        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" step="1" required>
                        @error('jumlah')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp) <span style="color:#c53030">*</span></label>
                        <input type="number" name="harga_satuan" class="form-control" value="{{ old('harga_satuan', $pesanan->harga_satuan) }}" min="1" step="1" required>
                        @error('harga_satuan')<div class="error-msg">{{ $message }}</div>@enderror
                    </div>
                </div>
                @if($errors->has('jumlah') || $errors->has('harga_satuan'))
                    <div style="background:#fff5f5; color:#c53030; border:1px solid #fecaca; padding:10px 14px; border-radius:7px; font-size:.85rem; margin-bottom:14px;">
                        {{ $errors->first('jumlah') ?: $errors->first('harga_satuan') }}
                    </div>
                @endif
                <div style="background:#fef3c7; border:1px solid #f59e0b; border-radius:7px; padding:9px 14px; font-size:.82rem; color:#92400e; margin-bottom:14px;">
                    Total baru tidak boleh lebih kecil dari pembayaran yang sudah masuk
                    (Rp {{ number_format($pesanan->total_dibayar, 0, ',', '.') }}).
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $pesanan->catatan) }}</textarea>
                </div>
                <div style="display:flex; gap:8px; margin-top:4px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('modal-edit-bayar').classList.remove('open')">Batal</button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>

@push('scripts')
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

@if($errors->has('nominal') && old('_from_edit_bayar'))
document.getElementById('modal-edit-bayar').classList.add('open');
switchTab('bayar');
@endif
</script>
@endpush

@endsection
