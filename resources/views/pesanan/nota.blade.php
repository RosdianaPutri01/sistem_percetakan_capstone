<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $pesanan->no_nota }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f0f2f5;
            padding: 30px 16px;
        }

        .nota-wrap {
            background: #fff;
            max-width: 680px;
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 2px 16px rgba(0,0,0,.1);
            overflow: hidden;
            position: relative;
        }

        /* Watermark logo */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 280px;
            height: 280px;
            opacity: 0.07;
            pointer-events: none;
            z-index: 0;
        }
        .watermark img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Semua konten di atas watermark */
        .nota-header, .nota-body { position: relative; z-index: 1; }

        /* Header */
        .nota-header {
            background: #1e3a5f;
            color: #fff;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .nota-header-left { display: flex; align-items: center; gap: 12px; }
        .nota-header-logo { width: 46px; height: 46px; object-fit: contain; }
        .nota-header-title { font-size: 1.1rem; font-weight: 700; letter-spacing: .02em; }
        .nota-header-sub   { font-size: .78rem; opacity: .7; margin-top: 2px; }
        .nota-header-meta  { display: flex; gap: 24px; }
        .nota-header-meta div { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; }
        .nota-header-meta span { font-size: .72rem; opacity: .65; }
        .nota-header-meta strong { font-size: .88rem; }

        /* Body */
        .nota-body { padding: 22px 28px; }

        /* Pelanggan */
        .pelanggan-row {
            display: flex;
            gap: 0;
            margin-bottom: 20px;
            border: 1px solid #e8eaed;
            border-radius: 7px;
            overflow: hidden;
        }
        .pelanggan-cell {
            flex: 1;
            padding: 11px 16px;
            border-right: 1px solid #e8eaed;
        }
        .pelanggan-cell:last-child { border-right: none; }
        .pelanggan-cell .lbl { font-size: .72rem; color: #999; margin-bottom: 3px; }
        .pelanggan-cell .val { font-size: .9rem; font-weight: 600; color: #1a1a1a; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        thead th {
            background: #f7f8fa;
            padding: 8px 12px;
            text-align: left;
            font-size: .75rem;
            color: #666;
            font-weight: 700;
            border-bottom: 1px solid #e8eaed;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #f3f4f6;
            font-size: .86rem;
            color: #1a1a1a;
        }
        tbody tr:last-child td { border-bottom: none; }
        .tr { text-align: right; }

        /* Total box */
        .total-box {
            border: 1px solid #e8eaed;
            border-radius: 7px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 16px;
            font-size: .88rem;
            border-bottom: 1px solid #f3f4f6;
            color: #444;
        }
        .total-row:last-child { border-bottom: none; }
        .total-row.final {
            background: #f7f8fa;
            font-weight: 700;
            font-size: .95rem;
        }
        .total-row.final span { color: #1a1a1a; }

        /* Status */
        .status-bar {
            text-align: center;
            padding: 10px;
            border-radius: 7px;
            font-weight: 700;
            font-size: .9rem;
            margin-bottom: 18px;
            letter-spacing: .03em;
        }
        .status-lunas { background: #dcfce7; color: #166534; }
        .status-belum { background: #fff5f5; color: #c53030; }

        /* Catatan */
        .catatan {
            font-size: .82rem;
            color: #666;
            margin-bottom: 18px;
            padding: 9px 14px;
            border-left: 3px solid #cbd5e0;
            background: #fafbfc;
            border-radius: 0 6px 6px 0;
        }

        /* TTD */
        .ttd-wrap { display: flex; justify-content: flex-end; padding-top: 4px; }
        .ttd-box { text-align: center; width: 160px; }
        .ttd-line {
            border-top: 1px solid #aaa;
            margin-top: 56px;
            padding-top: 6px;
            font-size: .78rem;
            color: #666;
        }

        /* Buttons */
        .btn-area {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 22px;
        }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 26px; border-radius: 7px; font-size: .88rem;
            font-weight: 600; cursor: pointer; border: none; text-decoration: none;
        }
        .btn-print { background: #1e3a5f; color: #fff; }
        .btn-close { background: #e2e8f0; color: #333; }

        @media print {
            body { background: #fff; padding: 0; }
            .nota-wrap { box-shadow: none; border-radius: 0; }
            .btn-area { display: none; }
            .watermark { opacity: 0.06; }
        }
    </style>
</head>
<body>

<div class="nota-wrap">

    {{-- Watermark logo di tengah --}}
    <div class="watermark">
        <img src="/images/logo.jpg" alt="">
    </div>

    {{-- Header --}}
    <div class="nota-header">
        <div class="nota-header-left">
            <img src="/images/logo.jpg" alt="Logo" class="nota-header-logo">
            <div>
                <div class="nota-header-title">NOTA PESANAN</div>
                <div class="nota-header-sub">Percetakan Purwa Barokah</div>
            </div>
        </div>
        <div class="nota-header-meta">
            <div>
                <span>No. Nota</span>
                <strong>{{ $pesanan->no_nota }}</strong>
            </div>
            <div>
                <span>Tanggal Pesanan</span>
                <strong>{{ $pesanan->created_at->format('d/m/Y') }}</strong>
            </div>
            <div>
                <span>Tenggat</span>
                <strong>{{ $pesanan->tenggat->format('d/m/Y') }}</strong>
            </div>
            <div>
                <span>Dicetak</span>
                <strong>{{ $waktuCetak }} WIB</strong>
            </div>
        </div>
    </div>

    {{-- Body --}}
    <div class="nota-body">

        {{-- Pelanggan --}}
        <div class="pelanggan-row">
            <div class="pelanggan-cell">
                <div class="lbl">Nama Pelanggan</div>
                <div class="val">{{ $pesanan->nama_pelanggan }}</div>
            </div>
            @if($pesanan->no_telepon)
            <div class="pelanggan-cell">
                <div class="lbl">No. Telepon</div>
                <div class="val">{{ $pesanan->no_telepon }}</div>
            </div>
            @endif
        </div>

        {{-- Rincian Produk --}}
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Keterangan</th>
                    <th style="text-align:right;">Jml</th>
                    <th style="text-align:right;">Harga Satuan</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{ $pesanan->produk }}</td>
                    <td>{{ $pesanan->ukuran_keterangan ?: '-' }}</td>
                    <td style="text-align:right;">{{ $pesanan->jumlah }}</td>
                    <td style="text-align:right;">Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</td>
                    <td style="text-align:right; font-weight:700;">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Riwayat Pembayaran --}}
        @php
            $pembayaranAktif = $pesanan->pembayaran->where('dibatalkan', false);
        @endphp
        @if($pembayaranAktif->isNotEmpty())
        <table>
            <thead>
                <tr>
                    <th>Tanggal Pembayaran</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th style="text-align:right;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaranAktif as $b)
                <tr>
                    <td>{{ $b->tanggal->format('d/m/Y') }}</td>
                    <td>{{ strtoupper($b->jenis) }}</td>
                    <td>{{ ucfirst($b->metode) }}</td>
                    <td style="text-align:right;">Rp {{ number_format($b->nominal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Total --}}
        <div class="total-box">
            <div class="total-row">
                <span>Total</span>
                <span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Jumlah Dibayar</span>
                <span style="color:#276749; font-weight:600;">Rp {{ number_format($pesanan->total_dibayar, 0, ',', '.') }}</span>
            </div>
            <div class="total-row final">
                <span>Sisa Tagihan</span>
                <span style="color:{{ $pesanan->sisa_tagihan > 0 ? '#c53030' : '#276749' }};">
                    Rp {{ number_format($pesanan->sisa_tagihan, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Status --}}
        <div class="status-bar {{ $pesanan->status === 'lunas' ? 'status-lunas' : 'status-belum' }}">
            {{ $pesanan->status === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
        </div>

        @if($pesanan->catatan)
        <div class="catatan"><strong>Catatan:</strong> {{ $pesanan->catatan }}</div>
        @endif

        <div style="font-size:.75rem; color:#999; text-align:center; margin-bottom:18px; border-top:1px solid #f0f1f3; padding-top:12px;">
            Nota menampilkan data transaksi yang tercatat saat dicetak.
        </div>

        <div class="ttd-wrap">
            <div class="ttd-box">
                <div class="ttd-line">Pemilik</div>
            </div>
        </div>

    </div>
</div>

<div class="btn-area">
    <button class="btn btn-print" onclick="window.print()">Cetak</button>
    <button class="btn btn-close" onclick="window.close()">Tutup</button>
</div>

</body>
</html>
