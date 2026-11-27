<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriAlatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// ══════════════════════════════════════════
//  PUBLIC ROUTES (tanpa login)
// ══════════════════════════════════════════
Route::get('/',        [PublicController::class, 'welcome'])->name('home');
Route::get('/katalog', [PublicController::class, 'katalog'])->name('katalog');

// ══════════════════════════════════════════
//  AUTH — via routes/auth.php (dengan CAPTCHA custom)
// ══════════════════════════════════════════

// ══════════════════════════════════════════
//  AUTHENTICATED ROUTES
// ══════════════════════════════════════════
Route::middleware(['auth'])->group(function () {

    // Dashboard (admin & staff)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── ADMIN ONLY ──────────────────────────
    Route::middleware('role:admin')->group(function () {

        // Kategori Alat
        Route::resource('kategori', KategoriAlatController::class)->except(['show']);

        // Alat Camping (admin bisa CRUD, staff hanya lihat)
        Route::get('alat/{alat}/harga', [AlatController::class, 'getHarga'])->name('alat.harga');
        Route::resource('alat', AlatController::class)->except(['show']);

        // Laporan
        Route::get('/laporan',      [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf',  [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
    });

    // ── ADMIN & STAFF ────────────────────────
    Route::middleware('role:admin,staff')->group(function () {

        // Alat — hanya lihat (show & harga untuk staff)
        Route::get('alat',            [AlatController::class, 'index'])->name('alat.index');
        Route::get('alat/{alat}',     [AlatController::class, 'show'])->name('alat.show');
        Route::get('alat/{alat}/harga', [AlatController::class, 'getHarga'])->name('alat.harga')->withoutMiddleware('role:admin,staff');

        // Pelanggan
        Route::resource('pelanggan', PelangganController::class);

        // Transaksi
        Route::patch('transaksi/{transaksi}/status', [TransaksiController::class, 'ubahStatus'])->name('transaksi.status');
        Route::resource('transaksi', TransaksiController::class);
    });
});

require __DIR__ . '/auth.php';
