<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'no_nota',
        'nama_pelanggan',
        'no_telepon',
        'produk',
        'ukuran_keterangan',
        'jumlah',
        'harga_satuan',
        'total',
        'total_dibayar',
        'sisa_tagihan',
        'tenggat',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tenggat'       => 'date',
        'total'         => 'decimal:2',
        'harga_satuan'  => 'decimal:2',
        'total_dibayar' => 'decimal:2',
        'sisa_tagihan'  => 'decimal:2',
    ];

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public static function generateNoNota(): string
    {
        $prefix = 'NOT-' . date('Ymd') . '-';
        $last   = static::where('no_nota', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $seq = $last
            ? (int) substr($last->no_nota, strlen($prefix)) + 1
            : 1;

        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PesananLog::class);
    }

    public function recalculate(): void
    {
        // Ambil total langsung dari DB agar tidak ter-overwrite oleh perubahan objek
        $total               = (float) static::where('id', $this->id)->value('total');
        $dibayar             = (float) $this->pembayaran()->where('dibatalkan', false)->sum('nominal');
        $sisa                = max(0, $total - $dibayar);
        $status              = ($sisa <= 0 && $total > 0) ? 'lunas' : 'belum_lunas';

        static::where('id', $this->id)->update([
            'total_dibayar' => $dibayar,
            'sisa_tagihan'  => $sisa,
            'status'        => $status,
        ]);

        // Sinkronkan properti objek
        $this->total_dibayar = $dibayar;
        $this->sisa_tagihan  = $sisa;
        $this->status        = $status;
    }
}
