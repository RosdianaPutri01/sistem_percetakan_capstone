<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class TenggatController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', '7_hari');
        $status = $request->get('status', 'belum_lunas');

        $query = Pesanan::query();

        // Filter status pembayaran
        if ($status === 'belum_lunas') {
            $query->where('status', 'belum_lunas');
        } elseif ($status === 'lunas') {
            $query->where('status', 'lunas');
        }
        // 'semua' = no filter

        // Filter periode tenggat
        $today = now()->startOfDay();
        if ($periode === 'hari_ini') {
            $query->whereDate('tenggat', $today);
        } elseif ($periode === '7_hari') {
            $query->whereBetween('tenggat', [$today, $today->copy()->addDays(7)]);
        } elseif ($periode === 'bulan_ini') {
            $query->whereYear('tenggat', $today->year)
                  ->whereMonth('tenggat', $today->month);
        } elseif ($periode === 'lewat_tenggat') {
            $query->where('tenggat', '<', $today);
        }
        // 'semua' = no filter

        $pesanan = $query->orderBy('tenggat', 'asc')
                         ->orderBy('created_at', 'asc')
                         ->orderBy('nama_pelanggan', 'asc')
                         ->get();

        $totalSisa = $pesanan->sum('sisa_tagihan');

        return view('tenggat', compact('pesanan', 'totalSisa', 'periode', 'status'));
    }
}
