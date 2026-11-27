<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $query = Transaksi::with('pelanggan')
            ->whereBetween('tanggal_sewa', [$dari, $sampai]);

        if ($status) {
            $query->where('status', $status);
        }

        $transaksis      = $query->orderBy('tanggal_sewa')->get();
        $totalPendapatan = $transaksis->where('status', 'selesai')->sum('total_harga');
        $jumlahTransaksi = $transaksis->count();

        // Rekap per bulan
        $rekapBulanan = Transaksi::select(
                DB::raw("DATE_FORMAT(tanggal_sewa, '%Y-%m') as bulan"),
                DB::raw('COUNT(*) as jumlah'),
                DB::raw('SUM(total_harga) as total')
            )
            ->whereBetween('tanggal_sewa', [$dari, $sampai])
            ->where('status', 'selesai')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        return view('laporan.index', compact(
            'transaksis', 'dari', 'sampai', 'status',
            'totalPendapatan', 'jumlahTransaksi', 'rekapBulanan'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $dari   = $request->input('dari', now()->startOfMonth()->format('Y-m-d'));
        $sampai = $request->input('sampai', now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $query = Transaksi::with('pelanggan')
            ->whereBetween('tanggal_sewa', [$dari, $sampai]);

        if ($status) {
            $query->where('status', $status);
        }

        $transaksis      = $query->orderBy('tanggal_sewa')->get();
        $totalPendapatan = $transaksis->where('status', 'selesai')->sum('total_harga');

        $pdf = Pdf::loadView('laporan.pdf', compact('transaksis', 'dari', 'sampai', 'totalPendapatan'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download("laporan-sewa-{$dari}-{$sampai}.pdf");
    }
}
