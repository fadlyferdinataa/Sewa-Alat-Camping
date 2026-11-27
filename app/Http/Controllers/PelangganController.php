<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::withCount('transaksis');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('nama', 'like', "%$q%")
                   ->orWhere('no_hp', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%");
            });
        }

        $pelanggans = $query->latest()->paginate(10)->withQueryString();
        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:150',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'nullable|email|max:150',
            'alamat' => 'nullable|string',
            'no_ktp' => 'nullable|string|max:20',
        ]);

        Pelanggan::create($request->only('nama', 'no_hp', 'email', 'alamat', 'no_ktp'));

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load('transaksis');
        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama'   => 'required|string|max:150',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'nullable|email|max:150',
            'alamat' => 'nullable|string',
            'no_ktp' => 'nullable|string|max:20',
        ]);

        $pelanggan->update($request->only('nama', 'no_hp', 'email', 'alamat', 'no_ktp'));

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksis()->count() > 0) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
