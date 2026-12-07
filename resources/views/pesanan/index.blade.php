@extends('layouts.app')
@section('title', 'Pesanan')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div>
        <h2>Daftar Pesanan</h2>
        <p>Kelola seluruh data pesanan masuk, status pembayaran, dan tenggat waktu</p>
    </div>
    <a href="{{ route('pesanan.create') }}" class="btn btn-primary">+ Pesanan Baru</a>
</div>

{{-- Filter & Sort --}}
<form method="GET" action="{{ route('pesanan.index') }}" id="filter-form">
    <div class="filter-bar">
        {{-- Pill filter --}}
        <div class="filter-pills">
            @php $aktif = request('filter', 'semua'); @endphp
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'semua', 'page' => 1]) }}"
               class="pill {{ $aktif === 'semua' ? 'active' : '' }}">Semua</a>
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'belum_lunas', 'page' => 1]) }}"
               class="pill {{ $aktif === 'belum_lunas' ? 'active' : '' }}">Belum Lunas</a>
            <a href="{{ request()->fullUrlWithQuery(['filter' => 'lunas', 'page' => 1]) }}"
               class="pill {{ $aktif === 'lunas' ? 'active' : '' }}">Lunas</a>
        </div>

        {{-- Sort --}}
        <div class="sort-wrap">
            <span>Urutkan:</span>
            <select name="sort" onchange="document.getElementById('filter-form').submit()">
                <option value="tenggat"        {{ request('sort','tenggat') === 'tenggat'        ? 'selected':'' }}>Tenggat Terdekat</option>
                <option value="created_at_desc" {{ request('sort') === 'created_at_desc' ? 'selected':'' }}>Terbaru</option>
                <option value="nama_pelanggan"  {{ request('sort') === 'nama_pelanggan'  ? 'selected':'' }}>Nama Pelanggan</option>
                <option value="total_desc"      {{ request('sort') === 'total_desc'      ? 'selected':'' }}>Total Terbesar</option>
                <option value="sisa_desc"       {{ request('sort') === 'sisa_desc'       ? 'selected':'' }}>Sisa Tagihan Terbesar</option>
            </select>
        </div>
    </div>
</form>

{{-- Tabel --}}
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
                @forelse($pesanan as $p)
                <tr>
                    <td style="font-weight:600; color:#1e3a5f;">{{ $p->no_nota }}</td>
                    <td>
                        <div style="font-weight:500;">{{ $p->nama_pelanggan }}</div>
                        @if($p->no_telepon)
                            <div class="text-muted" style="font-size:.78rem;">{{ $p->no_telepon }}</div>
                        @endif
                        @if($p->pembayaran->where('dibatalkan', true)->isNotEmpty())
                            <div style="margin-top:4px;">
                                <span style="font-size:.72rem; background:#fff5f5; color:#c53030; border:1px solid #fecaca; border-radius:4px; padding:2px 7px; font-weight:600;">Ada pembayaran dibatalkan</span>
                            </div>
                        @endif
                    </td>
                    <td>{{ $p->produk }}
                        @if($p->ukuran_keterangan)
                            <div class="text-muted" style="font-size:.78rem;">{{ $p->ukuran_keterangan }}</div>
                        @endif
                    </td>
                    <td>
                        @php $sel = (int) today()->diffInDays($p->tenggat, false); @endphp
                        @if($p->status === 'belum_lunas' && $sel === 0)
                            <span style="color:#c53030; font-weight:600;">Hari Ini</span>
                        @elseif($p->status === 'belum_lunas' && $sel === 1)
                            <span style="color:#d69e2e; font-weight:600;">Besok</span>
                        @elseif($p->status === 'belum_lunas' && $sel < 0)
                            <span style="color:#c53030; font-weight:600;">
                                {{ $p->tenggat->format('d M Y') }}
                            </span>
                        @else
                            <span style="color:#333;">{{ $p->tenggat->format('d M Y') }}</span>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($p->total, 0, ',', '.') }}</td>
                    <td class="text-right">
                        @if($p->sisa_tagihan > 0)
                            <span style="color:#c53030; font-weight:700;">{{ number_format($p->sisa_tagihan, 0, ',', '.') }}</span>
                        @else
                            <span style="color:#276749; font-weight:600;">0 (Lunas)</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <a href="{{ route('pesanan.show', $p) }}" class="btn btn-outline btn-sm">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:40px; color:#aaa;">
                        Tidak ada pesanan ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $pesanan->links() }}
</div>

@endsection
