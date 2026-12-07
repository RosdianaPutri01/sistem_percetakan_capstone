@extends('layouts.app')
@section('title', 'Belum Lunas')

@section('content')

<div class="page-header">
    <div>
        <h2>Pesanan Belum Lunas</h2>
        <p>Daftar pesanan yang masih memiliki sisa tagihan</p>
    </div>
    @if(!$pesanan->isEmpty())
        <div style="background:#fff8e1; border:1px solid #f6c026; border-radius:8px; padding:10px 18px; font-size:.88rem; color:#7d5a00;">
            Total Sisa: <strong style="font-size:1rem;">Rp {{ number_format($totalSisa, 0, ',', '.') }}</strong>
        </div>
    @endif
</div>

@if($pesanan->isEmpty())
    <div style="background:#fff; border:1px solid #dde1e7; border-radius:8px; padding:60px 20px; text-align:center;">
        <div style="font-size:1rem; font-weight:600; color:#276749; margin-bottom:6px;">Semua pesanan sudah lunas.</div>
        <div style="color:#999; font-size:.85rem; margin-bottom:20px;">Tidak ada tagihan yang tertunggak saat ini.</div>
        <a href="{{ route('pesanan.index') }}" class="btn btn-primary" style="display:inline-flex;">Lihat Semua Pesanan</a>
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
                                    <div style="font-size:.75rem; font-weight:400;">Terlambat {{ abs($sel) }} hari</div>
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
                        <td colspan="7" style="text-align:right; font-weight:700; padding:13px 16px; font-size:.88rem;">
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
