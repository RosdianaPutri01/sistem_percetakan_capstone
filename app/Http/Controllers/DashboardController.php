<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $bulanIni = now()->format('Y-m');

        $pesananHariIni = Pesanan::whereDate('created_at', $today)->count();

        $totalPenjualanBulanIni = Pesanan::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $totalPenerimaanBulanIni = Pembayaran::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nominal');

        $totalSisaTagihan = Pesanan::where('status', 'belum_lunas')->sum('sisa_tagihan');

        $pesananTenggat = Pesanan::where('status', 'belum_lunas')
            ->orderBy('tenggat')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'pesananHariIni',
            'totalPenjualanBulanIni',
            'totalPenerimaanBulanIni',
            'totalSisaTagihan',
            'pesananTenggat'
        ));
    }
}
