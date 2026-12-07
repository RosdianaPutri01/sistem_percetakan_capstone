@extends('layouts.app')
@section('title', 'Pesanan Baru')

@section('content')
<a href="{{ route('pesanan.index') }}" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

<form method="POST" action="{{ route('pesanan.store') }}">
@csrf

{{-- Data Pelanggan --}}
<div class="box">
    <div class="box-title">Data Pelanggan</div>
    <div class="form-row">
        <div class="form-group">
            <label for="nama_pelanggan">Nama Pelanggan <span style="color:#c53030">*</span></label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control"
                   value="{{ old('nama_pelanggan') }}" placeholder="Nama lengkap pelanggan" required>
            @error('nama_pelanggan')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="no_telepon">Nomor Telepon</label>
            <input type="text" id="no_telepon" name="no_telepon" class="form-control"
                   value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890">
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
                    {{ (old('produk') === $prod || (old('produk') && !in_array(old('produk'), ['Spanduk','Banner','Stiker','Pamflet','Undangan','Kartu Nama','Lainnya']) && $prod === 'Lainnya')) ? 'selected' : '' }}>
                    {{ $prod }}
                </option>
                @endforeach
            </select>
            <input type="text" id="produk" name="produk"
                   class="form-control" style="margin-top:8px;"
                   placeholder="Tulis nama produk..."
                   value="{{ old('produk') }}" required>
            @error('produk')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="tenggat">Tenggat Pengerjaan <span style="color:#c53030">*</span></label>
            <input type="date" id="tenggat" name="tenggat" class="form-control"
                   value="{{ old('tenggat', date('Y-m-d')) }}" required>
            @error('tenggat')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="form-group">
        <label for="ukuran_keterangan">Ukuran / Keterangan</label>
        <textarea id="ukuran_keterangan" name="ukuran_keterangan" class="form-control" rows="2"
                  placeholder="Contoh: 3x1 meter, full color, laminasi glossy">{{ old('ukuran_keterangan') }}</textarea>
    </div>
    <div class="form-row-3">
        <div class="form-group">
            <label for="jumlah">Jumlah <span style="color:#c53030">*</span></label>
            <input type="number" id="jumlah" name="jumlah" class="form-control"
                   value="{{ old('jumlah', 1) }}" min="1" required oninput="hitungTotal()">
            @error('jumlah')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="harga_satuan">Harga Satuan (Rp) <span style="color:#c53030">*</span></label>
            <input type="number" id="harga_satuan" name="harga_satuan" class="form-control"
                   value="{{ old('harga_satuan', 0) }}" min="1" step="1" required oninput="hitungTotal()">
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
                  placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
    </div>
</div>

{{-- DP --}}
<div class="box">
    <div class="box-title">Down Payment / DP <span class="text-muted" style="font-size:.8rem;">(opsional)</span></div>
    <div class="form-row">
        <div class="form-group">
            <label for="dp_nominal">Nominal DP (Rp)</label>
            <input type="number" id="dp_nominal" name="dp_nominal" class="form-control"
                   value="{{ old('dp_nominal', 0) }}" min="0" step="1" oninput="hitungSisa()">
            @error('dp_nominal')<div class="error-msg">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="dp_metode">Metode Bayar</label>
            <select id="dp_metode" name="dp_metode" class="form-control">
                <option value="tunai"    {{ old('dp_metode') === 'tunai'    ? 'selected' : '' }}>Tunai</option>
                <option value="transfer" {{ old('dp_metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
        </div>
    </div>
    <div style="background:#f7f8fa; padding:12px 16px; border-radius:8px; font-size:.9rem; display:flex; gap:24px;">
        <span>Total: <strong id="info_total">Rp 0</strong></span>
        <span>DP: <strong id="info_dp">Rp 0</strong></span>
        <span>Sisa: <strong id="info_sisa" style="color:#c53030;">Rp 0</strong></span>
    </div>
</div>

<div class="flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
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
    hitungSisa();
}

function hitungSisa() {
    var jml   = parseFloat(document.getElementById('jumlah').value) || 0;
    var harga = parseFloat(document.getElementById('harga_satuan').value) || 0;
    var total = jml * harga;
    var dp    = parseFloat(document.getElementById('dp_nominal').value) || 0;
    document.getElementById('info_total').textContent = fmt(total);
    document.getElementById('info_dp').textContent    = fmt(dp);
    document.getElementById('info_sisa').textContent  = fmt(Math.max(0, total - dp));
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
