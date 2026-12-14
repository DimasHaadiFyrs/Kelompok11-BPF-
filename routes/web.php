<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LayananHargaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Semua peran: Owner, Kasir, Operasional
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/stok-bahan', [BahanBakuController::class, 'index'])->name('stok.index');
    Route::post('/stok-bahan', [BahanBakuController::class, 'store'])->name('stok.store');
    Route::post('/stok-bahan/{bahanBaku}/mutasi', [BahanBakuController::class, 'mutasi'])->name('stok.mutasi');
    Route::put('/stok-bahan/{bahanBaku}/minimum', [BahanBakuController::class, 'updateMinimum'])->name('stok.minimum');

    // Khusus Operasional & Owner: update status pengerjaan
    Route::middleware('role:operasional,owner')->group(function () {
        Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
    });

    // Khusus Kasir & Owner: transaksi kasir, pelunasan, pengambilan, data pelanggan
    Route::middleware('role:kasir,owner')->group(function () {
        Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir', [KasirController::class, 'store'])->name('kasir.store');
        Route::get('/kasir/nota/{pesanan}', [KasirController::class, 'nota'])->name('kasir.nota');

        Route::patch('/pesanan/{pesanan}/lunasi', [PesananController::class, 'lunasi'])->name('pesanan.lunasi');
        Route::patch('/pesanan/{pesanan}/ambil', [PesananController::class, 'ambil'])->name('pesanan.ambil');

        Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::get('/pelanggan/{pelanggan}', [PelangganController::class, 'show'])->name('pelanggan.show');
    });

    // Khusus Owner: kelola layanan & harga, kelola karyawan
    Route::middleware('role:owner')->group(function () {
        Route::get('/layanan-harga', [LayananHargaController::class, 'index'])->name('layanan.index');
        Route::post('/layanan-harga/cucian', [LayananHargaController::class, 'storeCucian'])->name('layanan.cucian.store');
        Route::patch('/layanan-harga/cucian/{jenisCucian}/toggle', [LayananHargaController::class, 'toggleCucian'])->name('layanan.cucian.toggle');
        Route::delete('/layanan-harga/cucian/{jenisCucian}', [LayananHargaController::class, 'destroyCucian'])->name('layanan.cucian.destroy');
        Route::post('/layanan-harga/layanan', [LayananHargaController::class, 'storeLayanan'])->name('layanan.layanan.store');
        Route::put('/layanan-harga/layanan/{jenisLayanan}', [LayananHargaController::class, 'updateLayanan'])->name('layanan.layanan.update');
        Route::delete('/layanan-harga/layanan/{jenisLayanan}', [LayananHargaController::class, 'destroyLayanan'])->name('layanan.layanan.destroy');
        Route::post('/layanan-harga/tarif', [LayananHargaController::class, 'saveTarif'])->name('layanan.tarif.save');
        Route::delete('/layanan-harga/tarif/{id}', [LayananHargaController::class, 'destroyTarif'])->name('layanan.tarif.destroy');

        Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
        Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
        Route::put('/karyawan/{user}', [KaryawanController::class, 'update'])->name('karyawan.update');
        Route::patch('/karyawan/{user}/reset-password', [KaryawanController::class, 'resetPassword'])->name('karyawan.reset');

        Route::get('/cek', [PelangganController::class, 'cek'])->name('cek');
        Route::post('/cek', [PelangganController::class, 'cari'])->middleware('throttle:10,1')->name('cek.cari');
        Route::get('/cek/pesanan', [PelangganController::class, 'status'])->name('cek.status');
        Route::post('/cek/keluhan', [PelangganController::class, 'keluhan'])->middleware('throttle:5,1')->name('cek.keluhan');
    });
});
