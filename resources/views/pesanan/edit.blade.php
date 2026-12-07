@extends('layouts.app')
@section('title', 'Edit Pesanan')

@section('content')
<a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

<div class="alert alert-warning mb-3" style="background:#fef3c7; border:1px solid #f59e0b; color:#92400e; padding:12px; border-radius:8px;">
    <strong>Perhatian:</strong> Hanya pesanan yang belum lunas yang dapat diedit. Pastikan total baru tidak lebih kecil dari pembayaran yang sudah masuk.
</div>

<form method="POST" action="{{ route('pesanan.update', $pesanan) }}">
@csrf
@method('PUT')

{{-- Data Pelanggan --}}
<div class="box">
    <div class="box-title">Data Pelanggan</div>
    <div class="form-row">
        <div class="form-group">
            <label for="nama_pelanggan">Nama Pelanggan <span style="color:#c53030">*</span></label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control"
                   value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}" placeholder="Nama lengkap pelanggan" required>
            @error('nama_pelanggan')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="no_telepon">Nomor Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" class="form-control"
                   value="{{ old('no_telepon', $pesanan->no_telepon) }}" placeholder="Contoh: 081234567890">
        </div>
    </div>
</div>

{{-- Detail Pesanan --}}
<div class="box">
    <div class="box-title">Detail Pesanan</div>
    <div class="form-row">
        <div class="form-group">
            <label>Produk <span style="color:#c53030">*</span></label>
            <select id="produk_select" class="form-control" onchange="toggleProduk(this)">
                <option value="">— Pilih produk —</option>
                @foreach(['Spanduk','Banner','Stiker','Pamflet','Undangan','Kartu Nama','Lainnya'] as $prod)
                <option value="{{ $prod }}"
                    {{ (old('produk', $pesanan->produk) === $prod || (old('produk', $pesanan->produk) && !in_array(old('produk', $pesanan->produk), ['Spanduk','Banner','Stiker','Pamflet','Undangan','Kartu Nama','Lainnya']) && $prod === 'Lainnya')) ? 'selected' : '' }}>
                    {{ $prod }}
                </option>
                @endforeach
            </select>
            <input type="text" id="produk" name="produk"
                   class="form-control" style="margin-top:8px;"
                   placeholder="Tulis nama produk..."
                   value="{{ old('produk', $pesanan->produk) }}" required>
            @error('produk')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="tenggat">Tenggat Pengerjaan <span style="color:#c53030">*</span></label>
            <input type="date" id="tenggat" name="tenggat" class="form-control"
                   value="{{ old('tenggat', $pesanan->tenggat->format('Y-m-d')) }}" required>
            @error('tenggat')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="form-group">
        <label for="ukuran_keterangan">Ukuran / Keterangan</label>
        <textarea id="ukuran_keterangan" name="ukuran_keterangan" class="form-control" rows="2"
                  placeholder="Contoh: 3x1 meter, full color, laminasi glossy">{{ old('ukuran_keterangan', $pesanan->ukuran_keterangan) }}</textarea>
    </div>
    <div class="form-row-3">
        <div class="form-group">
            <label for="jumlah">Jumlah <span style="color:#c53030">*</span></label>
            <input type="number" id="jumlah" name="jumlah" class="form-control"
                   value="{{ old('jumlah', $pesanan->jumlah) }}" min="1" required oninput="hitungTotal()">
            @error('jumlah')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="harga_satuan">Harga Satuan (Rp) <span style="color:#c53030">*</span></label>
            <input type="number" id="harga_satuan" name="harga_satuan" class="form-control"
                   value="{{ old('harga_satuan', $pesanan->harga_satuan) }}" min="1" step="1" required oninput="hitungTotal()">
            @error('harga_satuan')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Total (Rp)</label>
            <input type="text" id="total_display" class="form-control" readonly
                   style="background:#f7f8fa; font-weight:700; color:#1e3a5f;">
        </div>
    </div>
    <div class="form-group">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" class="form-control" rows="2"
                  placeholder="Catatan tambahan (opsional)">{{ old('catatan', $pesanan->catatan) }}</textarea>
    </div>
</div>

<div style="background:#fef3c7; padding:12px 16px; border-radius:8px; font-size:.9rem; border:1px solid #f59e0b; color:#92400e; margin-bottom:16px;">
    <strong>Pembayaran Sudah Masuk:</strong> Rp {{ number_format($pesanan->total_dibayar, 0, ',', '.') }}<br>
    <small>Total baru tidak boleh lebih kecil dari jumlah ini.</small>
</div>

<div class="flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-secondary">Batal</a>
</div>

</form>

@push('scripts')
<script>
function toggleProduk(sel) {
    var inp = document.getElementById('produk');
    if (sel.value === '' || sel.value === 'Lainnya') {
        inp.value = '';
        inp.readOnly = false;
        inp.focus();
    } else {
        inp.value = sel.value;
        inp.readOnly = true;
    }
}

function fmt(n) {
    return 'Rp ' + Number(n).toLocaleString('id-ID');
}

function hitungTotal() {
    var jml   = parseFloat(document.getElementById('jumlah').value) || 0;
    var harga = parseFloat(document.getElementById('harga_satuan').value) || 0;
    var total = jml * harga;
    document.getElementById('total_display').value = fmt(total);
}

// Inisialisasi saat halaman load
(function() {
    var sel    = document.getElementById('produk_select');
    var inp    = document.getElementById('produk');
    var oldVal = inp.value;
    var preset = ['Spanduk','Banner','Stiker','Pamflet','Undangan','Kartu Nama'];
    if (oldVal && preset.indexOf(oldVal) > -1) {
        sel.value    = oldVal;
        inp.readOnly = true;
    } else if (oldVal) {
        sel.value    = 'Lainnya';
        inp.readOnly = false;
    }
    hitungTotal();
})();
</script>
@endpush
@endsection
