<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function tampilkan(Request $request)
    {
        $request->validate([
            'jenis'       => 'required|in:penjualan,penerimaan',
            'periode'     => 'required|in:hari,bulan,rentang',
            'tanggal'     => 'required_if:periode,hari|nullable|date',
            'bulan'       => 'required_if:periode,bulan|nullable|string',
            'tanggal_dari'=> 'required_if:periode,rentang|nullable|date',
            'tanggal_sampai'=>'required_if:periode,rentang|nullable|date|after_or_equal:tanggal_dari',
        ]);

        [$dari, $sampai] = $this->resolvePeriode($request);

        $data  = collect();
        $total = 0;

        if ($request->jenis === 'penjualan') {
            $rows = Pesanan::whereBetween('created_at', [$dari->startOfDay(), $sampai->copy()->endOfDay()])
                ->orderBy('created_at')
                ->get();

            $data  = $rows->map(fn($p) => [
                'tanggal'  => $p->created_at->format('d/m/Y'),
                'no_nota'  => $p->no_nota,
                'pelanggan'=> $p->nama_pelanggan,
                'produk'   => $p->produk,
                'jumlah'   => $p->jumlah,
                'total'    => $p->total,
            ]);
            $total = $rows->sum('total');
        } else {
            $rows = Pembayaran::with('pesanan')
                ->whereBetween('tanggal', [$dari, $sampai])
                ->orderBy('tanggal')
                ->orderBy('id')
                ->get();

            $data  = $rows->map(fn($b) => [
                'tanggal'  => $b->tanggal->format('d/m/Y'),
                'no_nota'  => $b->pesanan->no_nota ?? '-',
                'pelanggan'=> $b->pesanan->nama_pelanggan ?? '-',
                'jenis'    => ucfirst($b->jenis),
                'metode'   => ucfirst($b->metode),
                'nominal'  => $b->nominal,
            ]);
            $total = $rows->sum('nominal');
        }

        return view('laporan.index', compact('data', 'total'))->with([
            'jenis'   => $request->jenis,
            'periode' => $request->periode,
            'dari'    => $dari->copy(),
            'sampai'  => $sampai->copy(),
            'bulan'   => $request->bulan,
            'tanggal' => $request->tanggal,
            'tanggal_dari'    => $request->tanggal_dari,
            'tanggal_sampai'  => $request->tanggal_sampai,
        ]);
    }

    private function resolvePeriode(Request $request): array
    {
        if ($request->periode === 'hari') {
            $d = \Carbon\Carbon::parse($request->tanggal);
            return [$d->copy()->startOfDay(), $d->copy()->endOfDay()];
        }

        if ($request->periode === 'bulan') {
            $d = \Carbon\Carbon::createFromFormat('Y-m', $request->bulan);
            return [$d->copy()->startOfMonth(), $d->copy()->endOfMonth()];
        }

        // rentang
        return [
            \Carbon\Carbon::parse($request->tanggal_dari)->startOfDay(),
            \Carbon\Carbon::parse($request->tanggal_sampai)->endOfDay(),
        ];
    }
}
