<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// ===== Pelanggan =====
Route::get('/', [PelangganController::class, 'beranda'])->name('beranda');
Route::get('/meja/{nomor}', [PelangganController::class, 'menu'])->name('menu');

Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
Route::post('/keranjang/tambah/{menu}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::post('/keranjang/ubah/{menu}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::post('/keranjang/hapus/{menu}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

Route::post('/pesanan', [PesananController::class, 'kirim'])->name('pesanan.kirim');
Route::get('/pesanan', [PesananController::class, 'daftar'])->name('pesanan.daftar');
Route::get('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->name('pesanan.bayar');
Route::post('/pesanan/{pesanan}/bayar', [PesananController::class, 'prosesBayar'])->name('pesanan.prosesBayar');
Route::get('/pesanan/{pesanan}/status', [PesananController::class, 'status'])->name('pesanan.status');

// ===== Admin / Dapur =====
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [AdminPesananController::class, 'index'])->name('admin.dashboard');
    Route::post('/pesanan/{pesanan}/status', [AdminPesananController::class, 'ubahStatus'])->name('admin.pesanan.status');

    Route::get('/qr', function () {
        $mejas = \App\Models\Meja::orderBy('nomor')->get();

        return view('admin.qr', compact('mejas'));
    })->name('admin.qr');

    Route::resource('menu', AdminMenuController::class)
        ->except('show')
        ->names('admin.menu');
});