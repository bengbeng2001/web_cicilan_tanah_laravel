<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KavlingController as AdminKavlingController;
use App\Http\Controllers\Admin\OpsiCicilanController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KavlingController;
use App\Http\Controllers\KwitansiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KavlingController::class, 'index'])->name('kavlings.index');
Route::get('/kavling/{kavling}', [KavlingController::class, 'show'])->name('kavlings.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/pesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
    Route::post('/pesanan', [PemesananController::class, 'store'])->name('pemesanan.store')->middleware('role:pembeli');
    Route::get('/pesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
    Route::get('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('pembayaran.bukti');
    Route::get('/kwitansi/{pembayaran}', [KwitansiController::class, 'download'])->name('kwitansi.download');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('kavlings', AdminKavlingController::class)->except(['show', 'destroy']);
    Route::resource('opsi', OpsiCicilanController::class)->except(['show']);
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::put('verifikasi/{pembayaran}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
    Route::get('pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});
