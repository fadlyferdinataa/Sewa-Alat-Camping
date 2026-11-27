<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\KategoriAlat;

class PublicController extends Controller
{
    /** Landing page publik */
    public function welcome()
    {
        $totalAlat       = Alat::where('stok', '>', 0)->count();
        $totalKategori   = KategoriAlat::count();
        $alatUnggulan    = Alat::with('kategoriAlat')
            ->where('kondisi', 'baik')
            ->where('stok', '>', 0)
            ->orderBy('harga_per_hari')
            ->limit(6)
            ->get();

        return view('welcome', compact('totalAlat', 'totalKategori', 'alatUnggulan'));
    }

    /** Halaman katalog alat publik */
    public function katalog()
    {
        $kategoris = KategoriAlat::all();
        $alats     = Alat::with('kategoriAlat')
            ->where('stok', '>', 0)
            ->when(request('kategori'), fn($q) => $q->where('kategori_alat_id', request('kategori')))
            ->when(request('search'), fn($q) => $q->where('nama', 'like', '%' . request('search') . '%'))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return view('katalog', compact('alats', 'kategoris'));
    }
}
