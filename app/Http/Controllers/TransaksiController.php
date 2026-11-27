<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('pelanggan')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('kode_transaksi', 'like', "%$q%")
                   ->orWhereHas('pelanggan', fn($qb2) => $qb2->where('nama', 'like', "%$q%"));
            });
        }

        $transaksis = $query->paginate(10)->withQueryString();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $alats      = Alat::where('stok', '>', 0)->orderBy('nama')->get();
        $kode       = Transaksi::generateKode();
        return view('transaksi.create', compact('pelanggans', 'alats', 'kode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'            => 'required|exists:pelanggans,id',
            'tanggal_sewa'            => 'required|date',
            'tanggal_kembali'         => 'required|date|after:tanggal_sewa',
            'catatan'                 => 'nullable|string',
            'alat_id'                 => 'required|array|min:1',
            'alat_id.*'               => 'exists:alats,id',
            'jumlah.*'                => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $tanggalSewa    = $request->tanggal_sewa;
            $tanggalKembali = $request->tanggal_kembali;
            $jumlahHari     = max(1, now()->parse($tanggalSewa)->diffInDays($tanggalKembali));

            $transaksi = Transaksi::create([
                'pelanggan_id'    => $request->pelanggan_id,
                'user_id'         => auth()->id(),
                'kode_transaksi'  => Transaksi::generateKode(),
                'tanggal_sewa'    => $tanggalSewa,
                'tanggal_kembali' => $tanggalKembali,
                'status'          => 'aktif',
                'catatan'         => $request->catatan,
            ]);

            $totalHarga = 0;
            foreach ($request->alat_id as $i => $alatId) {
                $alat       = Alat::findOrFail($alatId);
                $jumlah     = (int) $request->jumlah[$i];
                $harga      = $alat->harga_per_hari;
                $subtotal   = $jumlah * $harga * $jumlahHari;

                DetailTransaksi::create([
                    'transaksi_id'  => $transaksi->id,
                    'alat_id'       => $alatId,
                    'jumlah'        => $jumlah,
                    'harga_per_hari'=> $harga,
                    'jumlah_hari'   => $jumlahHari,
                    'subtotal'      => $subtotal,
                ]);

                // Kurangi stok
                $alat->decrement('stok', $jumlah);
                $totalHarga += $subtotal;
            }

            $transaksi->update(['total_harga' => $totalHarga]);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('pelanggan', 'user', 'detailTransaksis.alat');
        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'aktif') {
            return back()->with('error', 'Hanya transaksi aktif yang dapat diedit.');
        }
        $transaksi->load('detailTransaksis.alat');
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $alats      = Alat::orderBy('nama')->get();
        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'alats'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'catatan' => 'nullable|string',
            'status'  => 'required|in:aktif,selesai,dibatalkan',
        ]);

        // Jika transaksi selesai, kembalikan stok
        if ($request->status === 'selesai' && $transaksi->status === 'aktif') {
            foreach ($transaksi->detailTransaksis as $detail) {
                $detail->alat->increment('stok', $detail->jumlah);
            }
        }

        $transaksi->update([
            'catatan' => $request->catatan,
            'status'  => $request->status,
        ]);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        if ($transaksi->status === 'aktif') {
            // Kembalikan stok
            foreach ($transaksi->detailTransaksis as $detail) {
                $detail->alat->increment('stok', $detail->jumlah);
            }
        }
        $transaksi->delete();
        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Ubah status cepat via tombol.
     */
    public function ubahStatus(Request $request, Transaksi $transaksi)
    {
        $request->validate(['status' => 'required|in:aktif,selesai,dibatalkan']);

        if ($request->status === 'selesai' && $transaksi->status === 'aktif') {
            foreach ($transaksi->detailTransaksis as $detail) {
                $detail->alat->increment('stok', $detail->jumlah);
            }
        }

        $transaksi->update(['status' => $request->status]);

        return back()->with('success', 'Status berhasil diubah menjadi ' . $request->status . '.');
    }
}
