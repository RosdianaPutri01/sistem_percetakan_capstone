<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class BelumLunasController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::where('status', 'belum_lunas')
            ->orderBy('tenggat')
            ->get();

        $totalSisa = $pesanan->sum('sisa_tagihan');

        return view('belum-lunas', compact('pesanan', 'totalSisa'));
    }
}
