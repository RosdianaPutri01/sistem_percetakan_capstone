<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis'   => 'required|in:dp,pelunasan',
            'nominal' => [
                'required',
                'numeric',
                'min:1',
                function ($attr, $value, $fail) use ($pesanan) {
                    if ($value > $pesanan->sisa_tagihan) {
                        $fail('Nominal melebihi sisa tagihan sebesar Rp ' . number_format($pesanan->sisa_tagihan, 0, ',', '.') . '.');
                    }
                },
            ],
            'metode' => 'required|in:tunai,transfer',
        ]);

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'tanggal'    => $validated['tanggal'],
            'jenis'      => $validated['jenis'],
            'nominal'    => $validated['nominal'],
            'metode'     => $validated['metode'],
            'dibatalkan' => false,
        ]);

        $pesanan->recalculate();

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $pesanan = $pembayaran->pesanan;

        // Sisa tagihan sebelum pembayaran ini (anggap pembayaran ini belum ada)
        $sisaTanpaBayaranIni = $pesanan->sisa_tagihan + $pembayaran->nominal;

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis'   => 'required|in:dp,pelunasan',
            'nominal' => [
                'required',
                'numeric',
                'min:1',
                function ($attr, $value, $fail) use ($sisaTanpaBayaranIni) {
                    if ($value > $sisaTanpaBayaranIni) {
                        $fail('Nominal melebihi sisa tagihan sebesar Rp ' . number_format($sisaTanpaBayaranIni, 0, ',', '.') . '.');
                    }
                },
            ],
            'metode' => 'required|in:tunai,transfer',
        ]);

        $pembayaran->update([
            'tanggal' => $validated['tanggal'],
            'jenis'   => $validated['jenis'],
            'nominal' => $validated['nominal'],
            'metode'  => $validated['metode'],
        ]);

        $pesanan->recalculate();

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    public function cancel(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'alasan_batal' => 'required|string|min:5|max:500',
        ], [
            'alasan_batal.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_batal.min'      => 'Alasan minimal 5 karakter.',
        ]);

        $pembayaran->update([
            'dibatalkan'  => true,
            'alasan_batal' => $request->alasan_batal,
        ]);

        $pesanan = $pembayaran->pesanan;
        $pesanan->recalculate();

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Pembayaran berhasil dibatalkan.');
    }
}
