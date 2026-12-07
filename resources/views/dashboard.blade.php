@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div class="page-header" style="margin-bottom:20px;">
    <div>
        <h2>Dashboard</h2>
        <p>Selamat datang, <strong>{{ ucfirst(auth()->user()->name) }}</strong> — {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-primary">+ Pesanan Baru</a>
</div>

{{-- Kartu Ringkasan --}}
<div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:16px; margin-bottom:24px;">

    {{-- Kartu 1: Pesanan Hari Ini --}}
    <div style="background:linear-gradient(135deg,#1e3a5f,#2d6a9f); border-radius:12px; padding:20px 22px; color:#fff; position:relative; overflow:hidden;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Pesanan Hari Ini</div>
        <div style="font-size:2rem; font-weight:800; line-height:1;">{{ $pesananHariIni }}</div>
    </div>

    {{-- Kartu 2: Total Penjualan --}}
    <div style="background:linear-gradient(135deg,#276749,#38a169); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Omzet Bulan Ini</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</div>
    </div>

    {{-- Kartu 3: Total Penerimaan --}}
    <div style="background:linear-gradient(135deg,#2b6cb0,#4299e1); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Pembayaran Diterima Bulan Ini</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp {{ number_format($totalPenerimaanBulanIni, 0, ',', '.') }}</div>
    </div>

    {{-- Kartu 4: Sisa Tagihan --}}
    <div style="background:linear-gradient(135deg,#c53030,#e53e3e); border-radius:12px; padding:20px 22px; color:#fff;">
        <div style="font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.06em; opacity:.8; margin-bottom:10px;">Total Sisa Tagihan</div>
        <div style="font-size:1.35rem; font-weight:800; line-height:1.2;">Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }}</div>
    </div>

</div>

{{-- Daftar 5 tenggat terdekat --}}
<div class="table-box">
    <div style="padding:16px 20px; border-bottom:1px solid #dde1e7; display:flex; align-items:center; justify-content:space-between;">
        <div style="font-size:.95rem; font-weight:700; color:#1e3a5f;">5 Pesanan Tenggat Terdekat</div>
        <a href="{{ route('belum-lunas') }}" class="btn btn-outline btn-sm">Lihat semua</a>
    </div>

    @if($pesananTenggat->isEmpty())
        <div style="text-align:center; padding:40px 20px; color:#888;">
            <div style="font-size:.9rem;">Tidak ada pesanan yang belum lunas.</div>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Tenggat</th>
                        <th class="text-right">Sisa Tagihan (Rp)</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesananTenggat as $p)
                    @php $selisih = (int) today()->diffInDays($p->tenggat, false); @endphp
                    <tr>
                        <td style="font-weight:600; color:#1e3a5f;">{{ $p->no_nota }}</td>
                        <td>
                            <div style="font-weight:500;">{{ $p->nama_pelanggan }}</div>
                            @if($p->no_telepon)<div class="text-muted" style="font-size:.78rem;">{{ $p->no_telepon }}</div>@endif
                        </td>
                        <td>{{ $p->produk }}</td>
                        <td>
                            @if($selisih < 0)
                                <span style="display:inline-block; background:#fff5f5; color:#c53030; border:1px solid #fed7d7; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    Terlambat {{ abs($selisih) }}h
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;">{{ $p->tenggat->format('d M Y') }}</div>
                            @elseif($selisih == 0)
                                <span style="display:inline-block; background:#fffbeb; color:#d69e2e; border:1px solid #faf089; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    Hari Ini
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;">{{ $p->tenggat->format('d M Y') }}</div>
                            @elseif($selisih <= 2)
                                <span style="display:inline-block; background:#fffbeb; color:#d69e2e; border:1px solid #faf089; border-radius:6px; padding:3px 10px; font-size:.8rem; font-weight:700;">
                                    {{ $selisih }}h lagi
                                </span>
                                <div class="text-muted" style="font-size:.75rem; margin-top:2px;">{{ $p->tenggat->format('d M Y') }}</div>
                            @else
                                <div style="font-weight:500;">{{ $p->tenggat->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $selisih }} hari lagi</div>
                            @endif
                        </td>
                        <td class="text-right" style="color:#c53030; font-weight:700;">
                            {{ number_format($p->sisa_tagihan, 0, ',', '.') }}
                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('pesanan.show', $p) }}" class="btn btn-outline btn-sm">Lihat</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
@media (max-width: 900px) {
    .cards-grid { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 600px) {
    .cards-grid { grid-template-columns: 1fr !important; }
}
</style>
@endpush
