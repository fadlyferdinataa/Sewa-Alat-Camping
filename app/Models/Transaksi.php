<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'pelanggan_id', 'user_id', 'kode_transaksi',
        'tanggal_sewa', 'tanggal_kembali', 'total_harga',
        'status', 'catatan',
    ];

    protected $casts = [
        'tanggal_sewa'    => 'date',
        'tanggal_kembali' => 'date',
        'total_harga'     => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    /**
     * Hitung durasi sewa dalam hari.
     */
    public function getDurasiAttribute(): int
    {
        return $this->tanggal_sewa->diffInDays($this->tanggal_kembali) ?: 1;
    }

    /**
     * Generate kode transaksi unik.
     */
    public static function generateKode(): string
    {
        $prefix = 'TRX-' . date('Ymd') . '-';
        $last   = static::where('kode_transaksi', 'like', $prefix . '%')
                        ->orderByDesc('id')->first();
        $seq    = $last ? ((int) substr($last->kode_transaksi, -4)) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
