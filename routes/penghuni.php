<?php

use App\Http\Controllers\Penghuni\BerandaController;
use App\Http\Controllers\Penghuni\KamarController;
use App\Http\Controllers\Penghuni\KontrakSewaController;
use App\Http\Controllers\Penghuni\NotifikasiController;
use App\Http\Controllers\Penghuni\PengaduanController;
use App\Http\Controllers\Penghuni\ProfilController;
use App\Http\Controllers\Penghuni\RiwayatPembayaranController;
use App\Http\Controllers\Penghuni\TagihanController;
use App\Http\Controllers\Penghuni\UlasanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes: Portal Penghuni
|--------------------------------------------------------------------------
*/

Route::redirect('/penghuni', '/penghuni/beranda');

Route::prefix('penghuni')
    ->name('penghuni.')
    ->middleware('role:penghuni')
    ->group(function () {
        Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
        Route::get('/informasi-kamar', [KamarController::class, 'index'])->name('informasi-kamar');
        Route::get('/kontrak-sewa', [KontrakSewaController::class, 'index'])->name('kontrak-sewa');

        Route::get('/tagihan-sewa', [TagihanController::class, 'index'])->name('tagihan-sewa');
        Route::post('/tagihan-sewa/{tagihan}/bayar', [TagihanController::class, 'bayar'])->name('tagihan-sewa.bayar');
        Route::get('/tagihan-sewa/{tagihan}/kwitansi', [TagihanController::class, 'kwitansi'])->name('tagihan-sewa.kwitansi');
        Route::post('/tagihan-sewa/{tagihan}/midtrans-token', [TagihanController::class, 'midtransToken'])->name('tagihan-sewa.midtrans-token');
        Route::post('/tagihan-sewa/{tagihan}/midtrans-confirm', [TagihanController::class, 'midtransConfirm'])->name('tagihan-sewa.midtrans-confirm');

        Route::get('/riwayat-pembayaran', [RiwayatPembayaranController::class, 'index'])->name('riwayat-pembayaran');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan');
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');

        Route::get('/ulasan', fn () => redirect()->route('penghuni.informasi-kamar')->withFragment('ulasan-saya'))->name('ulasan');
        Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
        Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.baca');

        Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    });
