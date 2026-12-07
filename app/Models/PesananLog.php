<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananLog extends Model
{
    protected $fillable = [
        'pesanan_id',
        'field',
        'old_value',
        'new_value',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
