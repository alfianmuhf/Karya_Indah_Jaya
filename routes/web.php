<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;

// User Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Redirect /admin to /admin/barang
    Route::get('/', function () {
        return redirect()->route('admin.barang.index');
    });

    // Barang Routes
    Route::resource('barang', BarangController::class);
    Route::patch('barang/{barang}/toggle-status', [BarangController::class, 'toggleStatus'])->name('barang.toggleStatus');
    Route::patch('barang/{barang}/restore', [BarangController::class, 'restore'])->name('barang.restore');

    // Transaksi Routes
    Route::resource('transaksi', TransaksiController::class);
    Route::patch('transaksi/{transaksi}/bayar-hutang', [TransaksiController::class, 'bayarHutang'])->name('transaksi.bayarHutang');
});
