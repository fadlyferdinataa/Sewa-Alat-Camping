<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriAlat extends Model
{
    use HasFactory;

    protected $table = 'kategori_alats';

    protected $fillable = ['nama', 'deskripsi'];

    public function alats()
    {
        return $this->hasMany(Alat::class);
    }
}
