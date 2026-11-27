<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id', 'alat_id', 'jumlah',
        'harga_per_hari', 'jumlah_hari', 'subtotal',
    ];

    protected $casts = [
        'harga_per_hari' => 'decimal:2',
        'subtotal'       => 'decimal:2',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}
