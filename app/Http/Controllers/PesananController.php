<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\PesananLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($q2) use ($q) {
                $q2->where('no_nota', 'like', "%$q%")
                   ->orWhere('nama_pelanggan', 'like', "%$q%")
                   ->orWhere('produk', 'like', "%$q%");
            });
        }

        if ($request->filled('filter') && $request->filter !== 'semua') {
            if ($request->filter === 'belum_lunas') {
                $query->where('status', 'belum_lunas');
            } elseif ($request->filter === 'lunas') {
                $query->where('status', 'lunas');
            } elseif ($request->filter === 'dibatalkan') {
                $query->whereHas('pembayaran', fn($q) => $q->where('dibatalkan', true));
            }
        }

        $sortMap = [
            'tenggat'        => ['tenggat',       'asc'],
            'created_at_desc'=> ['created_at',    'desc'],
            'nama_pelanggan' => ['nama_pelanggan', 'asc'],
            'total_desc'     => ['total',          'desc'],
            'sisa_desc'      => ['sisa_tagihan',   'desc'],
        ];
        [$sortCol, $sortDir] = $sortMap[$request->get('sort', 'tenggat')] ?? ['tenggat', 'asc'];

        $pesanan = $query->orderBy($sortCol, $sortDir)->paginate(15)->withQueryString();

        // Tandai pesanan yang punya pembayaran dibatalkan untuk badge di view
        $pesanan->load('pembayaran');

        return view('pesanan.index', compact('pesanan'));    }

    public function create()
    {
        return view('pesanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'    => 'required|string|max:255',
            'no_telepon'        => 'nullable|string|max:20',
            'produk'            => 'required|string|max:100',
            'ukuran_keterangan' => 'nullable|string',
            'jumlah'            => 'required|integer|min:1',
            'harga_satuan'      => 'required|numeric|min:1',
            'tenggat'           => 'required|date',
            'catatan'           => 'nullable|string',
            'dp_nominal'        => 'nullable|numeric|min:0',
            'dp_metode'         => 'nullable|in:tunai,transfer',
        ]);

        $total = $validated['jumlah'] * $validated['harga_satuan'];

        DB::transaction(function () use ($validated, $total) {
            $pesanan = Pesanan::create([
                'no_nota'           => Pesanan::generateNoNota(),
                'nama_pelanggan'    => $validated['nama_pelanggan'],
                'no_telepon'        => $validated['no_telepon'] ?? null,
                'produk'            => $validated['produk'],
                'ukuran_keterangan' => $validated['ukuran_keterangan'] ?? null,
                'jumlah'            => $validated['jumlah'],
                'harga_satuan'      => $validated['harga_satuan'],
                'total'             => $total,
                'total_dibayar'     => 0,
                'sisa_tagihan'      => $total,
                'tenggat'           => $validated['tenggat'],
                'catatan'           => $validated['catatan'] ?? null,
                'status'            => 'belum_lunas',
            ]);

            if (!empty($validated['dp_nominal']) && $validated['dp_nominal'] > 0) {
                Pembayaran::create([
                    'pesanan_id' => $pesanan->id,
                    'tanggal'    => today(),
                    'jenis'      => 'dp',
                    'nominal'    => $validated['dp_nominal'],
                    'metode'     => $validated['dp_metode'] ?? 'tunai',
                    'dibatalkan' => false,
                ]);
                $pesanan->recalculate();
            }
        });

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil disimpan.');
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'pembayaran' => fn($q) => $q->orderBy('tanggal')->orderBy('id'),
            'logs'       => fn($q) => $q->latest(),
        ]);
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        if ($pesanan->status === 'lunas') {
            return redirect()->route('pesanan.show', $pesanan)
                ->with('error', 'Pesanan yang sudah lunas tidak dapat diedit.');
        }

        return view('pesanan.edit', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status === 'lunas') {
            return redirect()->route('pesanan.show', $pesanan)
                ->with('error', 'Pesanan yang sudah lunas tidak dapat diedit.');
        }

        $validated = $request->validate([
            'nama_pelanggan'    => 'required|string|max:255',
            'no_telepon'        => 'nullable|string|max:20',
            'produk'            => 'required|string|max:100',
            'ukuran_keterangan' => 'nullable|string',
            'jumlah'            => 'required|integer|min:1',
            'harga_satuan'      => 'required|numeric|min:1',
            'tenggat'           => 'required|date',
            'catatan'           => 'nullable|string',
        ]);

        $newTotal = $validated['jumlah'] * $validated['harga_satuan'];

        // Total baru tidak boleh lebih kecil dari yang sudah dibayar
        if ($newTotal < $pesanan->total_dibayar) {
            return back()->withInput()->withErrors([
                'jumlah' => 'Total baru (Rp ' . number_format($newTotal, 0, ',', '.') . ') lebih kecil dari pembayaran yang sudah masuk (Rp ' . number_format($pesanan->total_dibayar, 0, ',', '.') . ').',
            ]);
        }

        // Catat perubahan ke log
        $labelMap = [
            'nama_pelanggan'    => 'Nama Pelanggan',
            'no_telepon'        => 'No. Telepon',
            'produk'            => 'Produk',
            'ukuran_keterangan' => 'Ukuran/Keterangan',
            'jumlah'            => 'Jumlah',
            'harga_satuan'      => 'Harga Satuan',
            'total'             => 'Total',
            'tenggat'           => 'Tenggat',
            'catatan'           => 'Catatan',
        ];

        $trackFields = ['nama_pelanggan', 'no_telepon', 'produk', 'ukuran_keterangan', 'jumlah', 'harga_satuan', 'tenggat', 'catatan'];

        foreach ($trackFields as $field) {
            $oldVal = (string) ($pesanan->$field instanceof \Carbon\Carbon ? $pesanan->$field->format('Y-m-d') : $pesanan->$field);
            $newVal = (string) ($validated[$field] ?? '');

            if ($oldVal !== $newVal) {
                PesananLog::create([
                    'pesanan_id' => $pesanan->id,
                    'field'      => $labelMap[$field] ?? $field,
                    'old_value'  => $oldVal,
                    'new_value'  => $newVal,
                ]);
            }
        }

        // Cek perubahan total
        if ((float) $pesanan->total !== (float) $newTotal) {
            PesananLog::create([
                'pesanan_id' => $pesanan->id,
                'field'      => 'Total',
                'old_value'  => (string) $pesanan->total,
                'new_value'  => (string) $newTotal,
            ]);
        }

        $pesanan->update([
            'nama_pelanggan'    => $validated['nama_pelanggan'],
            'no_telepon'        => $validated['no_telepon'] ?? null,
            'produk'            => $validated['produk'],
            'ukuran_keterangan' => $validated['ukuran_keterangan'] ?? null,
            'jumlah'            => $validated['jumlah'],
            'harga_satuan'      => $validated['harga_satuan'],
            'total'             => $newTotal,
            'tenggat'           => $validated['tenggat'],
            'catatan'           => $validated['catatan'] ?? null,
        ]);

        $pesanan->recalculate();

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function nota(Pesanan $pesanan)
    {
        $pesanan->load(['pembayaran' => fn($q) => $q->orderBy('tanggal')->orderBy('id')]);
        $waktuCetak = now()->format('d/m/Y H:i');
        return view('pesanan.nota', compact('pesanan', 'waktuCetak'));
    }
}
