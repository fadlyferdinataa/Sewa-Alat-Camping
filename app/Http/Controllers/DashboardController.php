<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTransaksiAktif  = Transaksi::where('status', 'aktif')->count();
        $totalPendapatanBulan = Transaksi::where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total_harga');
        $totalAlat      = Alat::count();
        $totalPelanggan = Pelanggan::count();

        // Pendapatan 6 bulan terakhir untuk grafik
        $pendapatanBulanan = Transaksi::select(
                DB::raw("DATE_FORMAT(tanggal_sewa, '%Y-%m') as bulan"),
                DB::raw('SUM(total_harga) as total')
            )
            ->where('status', 'selesai')
            ->where('tanggal_sewa', '>=', now()->subMonths(6))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Alat paling sering disewa
        $alatPopuler = Alat::withCount('detailTransaksis')
            ->orderByDesc('detail_transaksis_count')
            ->limit(5)
            ->get();

        // Transaksi terbaru
        $transaksiTerbaru = Transaksi::with('pelanggan')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalTransaksiAktif', 'totalPendapatanBulan',
            'totalAlat', 'totalPelanggan',
            'pendapatanBulanan', 'alatPopuler', 'transaksiTerbaru'
        ));
    }
}
