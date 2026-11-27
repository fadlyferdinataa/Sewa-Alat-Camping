<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\KategoriAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::with('kategoriAlat')->latest()->paginate(10);
        return view('alat.index', compact('alats'));
    }

    public function create()
    {
        $kategoris = KategoriAlat::orderBy('nama')->get();
        return view('alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_alat_id' => 'required|exists:kategori_alats,id',
            'nama'             => 'required|string|max:150',
            'deskripsi'        => 'nullable|string',
            'harga_per_hari'   => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'kondisi'          => 'required|in:baik,rusak ringan,rusak berat',
            'foto'             => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        }

        Alat::create($data);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    public function show(Alat $alat)
    {
        $alat->load('kategoriAlat', 'detailTransaksis.transaksi.pelanggan');
        return view('alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        $kategoris = KategoriAlat::orderBy('nama')->get();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $request->validate([
            'kategori_alat_id' => 'required|exists:kategori_alats,id',
            'nama'             => 'required|string|max:150',
            'deskripsi'        => 'nullable|string',
            'harga_per_hari'   => 'required|numeric|min:0',
            'stok'             => 'required|integer|min:0',
            'kondisi'          => 'required|in:baik,rusak ringan,rusak berat',
            'foto'             => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $data['foto'] = $request->file('foto')->store('alat', 'public');
        }

        $alat->update($data);

        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }
        $alat->delete();
        return redirect()->route('alat.index')
            ->with('success', 'Alat berhasil dihapus.');
    }

    /**
     * API: ambil harga alat (untuk kalkulasi JS di form transaksi).
     */
    public function getHarga(Alat $alat)
    {
        return response()->json([
            'harga_per_hari' => $alat->harga_per_hari,
            'stok'           => $alat->stok,
            'nama'           => $alat->nama,
        ]);
    }
}
