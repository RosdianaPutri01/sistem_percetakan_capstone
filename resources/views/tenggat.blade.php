@extends('layouts.app')
@section('title', 'Daftar Tenggat')

@section('content')

<div class="page-header">
    <div>
        <h2>Daftar Tenggat Pesanan</h2>
        <p>Kelola tenggat berdasarkan periode dan status pembayaran</p>
    </div>
    @if(!$pesanan->isEmpty())
        <div style="background:#fff8e1; border:1px solid #f6c026; border-radius:8px; padding:10px 18px; font-size:.88rem; color:#7d5a00;">
            Total Sisa: <strong style="font-size:1rem;">Rp {{ number_format($totalSisa, 0, ',', '.') }}</strong>
        </div>
    @endif
</div>

{{-- Filter --}}
<div class="filter-box">
    <form method="GET" action="{{ route('tenggat') }}" style="display:flex; gap:12px; align-items:flex-end;">
        <div class="form-group" style="margin:0; flex:1;">
            <label style="font-size:.85rem; font-weight:600; color:#555; margin-bottom:6px; display:block;">Periode Tenggat</label>
            <select name="periode" class="form-control" onchange="this.form.submit()">
                <option value="hari_ini" {{ $periode === 'hari_ini' ? 'selected' : '' }}>Hari ini</option>
                <option value="7_hari" {{ $periode === '7_hari' ? 'selected' : '' }}>7 hari ke depan</option>
                <option value="bulan_ini" {{ $periode === 'bulan_ini' ? 'selected' : '' }}>Bulan ini</option>
                <option value="lewat_tenggat" {{ $periode === 'lewat_tenggat' ? 'selected' : '' }}>Sudah lewat tenggat</option>
                <option value="semua" {{ $periode === 'semua' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
        <div class="form-group" style="margin:0; flex:1;">
            <label style="font-size:.85rem; font-weight:600; color:#555; margin-bottom:6px; display:block;">Status Pembayaran</label>
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua</option>
                <option value="belum_lunas" {{ $status === 'belum_lunas' ? 'selected' : '' }}>Belum lunas</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Sudah lunas</option>
            </select>
        </div>
    </form>
</div>

@if($pesanan->isEmpty())
    <div style="background:#fff; border:1px solid #dde1e7; border-radius:8px; padding:60px 20px; text-align:center;">
        <div style="font-size:1rem; font-weight:600; color:#666; margin-bottom:6px;">Tidak ada pesanan pada pilihan ini.</div>
        <div style="color:#999; font-size:.85rem;">Coba ubah filter periode atau status pembayaran.</div>
    </div>
@else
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
                    @foreach($pesanan as $i => $p)
                    @php $sel = (int) today()->diffInDays($p->tenggat, false); @endphp
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td style="font-weight:600; color:#1e3a5f;">{{ $p->no_nota }}</td>
                        <td>
                            <div style="font-weight:500;">{{ $p->nama_pelanggan }}</div>
                            @if($p->no_telepon)
                                <div class="text-muted" style="font-size:.78rem;">{{ $p->no_telepon }}</div>
                            @endif
                        </td>
                        <td>
                            {{ $p->produk }}
                            @if($p->ukuran_keterangan)
                                <div class="text-muted" style="font-size:.78rem;">{{ $p->ukuran_keterangan }}</div>
                            @endif
                        </td>
                        <td>
                            @if($sel < 0)
                                <span style="color:#c53030; font-weight:600;">
                                    {{ $p->tenggat->format('d M Y') }}
                                    <div style="font-size:.75rem; font-weight:600; background:#fff5f5; color:#c53030; padding:2px 7px; border-radius:4px; display:inline-block; margin-top:3px;">Lewat tenggat</div>
                                </span>
                            @elseif($sel == 0)
                                <span style="color:#d69e2e; font-weight:600;">
                                    Hari Ini
                                    <div style="font-size:.75rem; font-weight:400;">{{ $p->tenggat->format('d M Y') }}</div>
                                </span>
                            @elseif($sel <= 2)
                                <span style="color:#d69e2e; font-weight:600;">
                                    {{ $p->tenggat->format('d M Y') }}
                                    <div style="font-size:.75rem; font-weight:400;">{{ $sel }} hari lagi</div>
                                </span>
                            @else
                                <span>
                                    {{ $p->tenggat->format('d M Y') }}
                                    <div class="text-muted" style="font-size:.75rem;">{{ $sel }} hari lagi</div>
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($p->status === 'lunas')
                                <span style="display:inline-block; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">Lunas</span>
                            @else
                                <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">Belum Lunas</span>
                            @endif
                        </td>
                        <td class="text-right">{{ number_format($p->total, 0, ',', '.') }}</td>
                        <td class="text-right" style="color:#276749;">{{ number_format($p->total_dibayar, 0, ',', '.') }}</td>
                        <td class="text-right" style="color:#c53030; font-weight:700;">{{ number_format($p->sisa_tagihan, 0, ',', '.') }}</td>
                        <td style="text-align:center;">
                            <a href="{{ route('pesanan.show', $p) }}" class="btn btn-outline btn-sm">Lihat Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#fff8e1;">
                        <td colspan="8" style="text-align:right; font-weight:700; padding:13px 16px; font-size:.88rem;">
                            Total Keseluruhan Sisa Tagihan
                        </td>
                        <td class="text-right" style="font-weight:700; font-size:1rem; color:#c53030; padding:13px 16px;">
                            {{ number_format($totalSisa, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endif

@endsection
