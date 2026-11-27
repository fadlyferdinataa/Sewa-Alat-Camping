<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_alat_id', 'nama', 'deskripsi',
        'harga_per_hari', 'stok', 'foto', 'kondisi',
    ];

    protected $casts = [
        'harga_per_hari' => 'decimal:2',
    ];

    public function kategoriAlat()
    {
        return $this->belongsTo(KategoriAlat::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}
