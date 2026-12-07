@extends('layouts.app')
@section('title', 'Laporan')

@section('content')

<div class="page-header">
    <div>
        <h2>Laporan</h2>
        <p>Laporan penjualan dan penerimaan pembayaran</p>
    </div>
</div>

{{-- Filter --}}
<div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden; margin-bottom:24px;">

    <div style="padding:14px 22px; border-bottom:1px solid #f0f1f3; background:#fafbfc;">
        <span style="font-size:.88rem; font-weight:700; color:#1e3a5f;">Filter Laporan</span>
    </div>

    <form method="POST" action="{{ route('laporan.tampilkan') }}" id="form-laporan" style="padding:20px 22px;">
        @csrf

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0;">
                <label>Jenis Laporan</label>
                <select name="jenis" class="form-control" required>
                    <option value="penjualan"  {{ ($jenis ?? old('jenis','penjualan')) === 'penjualan'  ? 'selected':'' }}>Penjualan (nilai pesanan)</option>
                    <option value="penerimaan" {{ ($jenis ?? old('jenis')) === 'penerimaan' ? 'selected':'' }}>Penerimaan Pembayaran</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <label>Periode</label>
                <select name="periode" id="sel-periode" class="form-control" required onchange="ubahPeriode()">
                    <option value="hari"    {{ ($periode ?? old('periode','bulan')) === 'hari'    ? 'selected':'' }}>Hari</option>
                    <option value="bulan"   {{ ($periode ?? old('periode','bulan')) === 'bulan'   ? 'selected':'' }}>Bulan</option>
                    <option value="rentang" {{ ($periode ?? old('periode')) === 'rentang' ? 'selected':'' }}>Rentang Tanggal</option>
                </select>
            </div>
        </div>

        {{-- Hari --}}
        <div id="periode-hari" style="display:none; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0; max-width:280px;">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal ?? old('tanggal', date('Y-m-d')) }}">
                @error('tanggal')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Bulan --}}
        <div id="periode-bulan" style="display:none; margin-bottom:16px;">
            <div class="form-group" style="margin-bottom:0; max-width:280px;">
                <label>Bulan</label>
                <input type="month" name="bulan" class="form-control" value="{{ $bulan ?? old('bulan', date('Y-m')) }}">
                @error('bulan')<div class="error-msg">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Rentang --}}
        <div id="periode-rentang" style="display:none; margin-bottom:16px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control" value="{{ old('tanggal_dari') }}">
                    @error('tanggal_dari')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ old('tanggal_sampai') }}">
                    @error('tanggal_sampai')<div class="error-msg">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Tampilkan Laporan</button>
    </form>
</div>

{{-- Hasil --}}
@isset($data)
<div style="background:#fff; border:1px solid #dde1e7; border-radius:10px; overflow:hidden;" id="hasil-laporan">

    {{-- Header hasil --}}
    <div style="padding:14px 22px; border-bottom:1px solid #f0f1f3; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
        <div>
            <span style="font-size:.88rem; font-weight:700; color:#1e3a5f;">
                Laporan {{ $jenis === 'penjualan' ? 'Penjualan' : 'Penerimaan Pembayaran' }}
            </span>
            <span style="margin-left:10px; font-size:.82rem; color:#888;">
                @if($periode === 'hari') {{ $dari->format('d F Y') }}
                @elseif($periode === 'bulan') {{ $dari->translatedFormat('F Y') }}
                @else {{ $dari->format('d/m/Y') }} — {{ $sampai->format('d/m/Y') }}
                @endif
            </span>
        </div>
        @if(!$data->isEmpty())
        <div style="background:{{ $jenis === 'penjualan' ? '#f0fdf4' : '#eff6ff' }}; border:1px solid {{ $jenis === 'penjualan' ? '#bbf7d0' : '#bfdbfe' }}; border-radius:7px; padding:7px 16px; font-size:.88rem; color:{{ $jenis === 'penjualan' ? '#276749' : '#1e40af' }};">
            Total: <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
        </div>
        @endif
    </div>

    @if($data->isEmpty())
        <div style="text-align:center; padding:50px 20px; color:#aaa;">
            <div style="font-size:2rem; margin-bottom:10px;">📭</div>
            <div style="font-size:.9rem;">Tidak ada data pada periode ini.</div>
        </div>
    @else
        <div style="overflow-x:auto;">
            @if($jenis === 'penjualan')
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
                    @foreach($data as $i => $row)
                    <tr style="{{ $i % 2 === 1 ? 'background:#fafbfc;' : '' }}">
                        <td style="padding:11px 16px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;">{{ $i + 1 }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['tanggal'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;">{{ $row['no_nota'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['pelanggan'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['produk'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; border-bottom:1px solid #f3f4f6;">{{ $row['jumlah'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;">{{ number_format($row['total'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#f0fdf4;">
                        <td colspan="6" style="padding:12px 16px; text-align:right; font-weight:700; font-size:.88rem; color:#276749;">Total Penjualan</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:800; font-size:.95rem; color:#276749;">{{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
            @else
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
                    @foreach($data as $i => $row)
                    <tr style="{{ $i % 2 === 1 ? 'background:#fafbfc;' : '' }}">
                        <td style="padding:11px 16px; font-size:.88rem; color:#aaa; border-bottom:1px solid #f3f4f6;">{{ $i + 1 }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['tanggal'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; font-weight:600; color:#1e3a5f; border-bottom:1px solid #f3f4f6;">{{ $row['no_nota'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['pelanggan'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">
                            <span style="display:inline-block; padding:2px 10px; border-radius:999px; font-size:.75rem; font-weight:600; {{ $row['jenis'] === 'Dp' ? 'background:#dbeafe;color:#1e40af;' : 'background:#dcfce7;color:#166534;' }}">
                                {{ strtoupper($row['jenis']) }}
                            </span>
                        </td>
                        <td style="padding:11px 16px; font-size:.88rem; border-bottom:1px solid #f3f4f6;">{{ $row['metode'] }}</td>
                        <td style="padding:11px 16px; font-size:.88rem; text-align:right; font-weight:600; border-bottom:1px solid #f3f4f6;">{{ number_format($row['nominal'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#eff6ff;">
                        <td colspan="6" style="padding:12px 16px; text-align:right; font-weight:700; font-size:.88rem; color:#1e40af;">Total Penerimaan</td>
                        <td style="padding:12px 16px; text-align:right; font-weight:800; font-size:.95rem; color:#1e40af;">{{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
            @endif
        </div>
    @endif
</div>
@endisset

@push('scripts')
<script>
function ubahPeriode() {
    var p = document.getElementById('sel-periode').value;
    document.getElementById('periode-hari').style.display    = p === 'hari'    ? 'block' : 'none';
    document.getElementById('periode-bulan').style.display   = p === 'bulan'   ? 'block' : 'none';
    document.getElementById('periode-rentang').style.display = p === 'rentang' ? 'block' : 'none';
}
ubahPeriode();

@isset($data)
var el = document.getElementById('hasil-laporan');
if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
@endisset
</script>
@endpush

@endsection
