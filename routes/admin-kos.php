<?php

use App\Http\Controllers\AdminKos\BookingController;
use App\Http\Controllers\AdminKos\DashboardController;
use App\Http\Controllers\AdminKos\KamarController;
use App\Http\Controllers\AdminKos\KontrakSewaController;
use App\Http\Controllers\AdminKos\LanggananController;
use App\Http\Controllers\AdminKos\NotifikasiController;
use App\Http\Controllers\AdminKos\PengaduanController;
use App\Http\Controllers\AdminKos\PengaduanSistemController;
use App\Http\Controllers\AdminKos\ProfilController;
use App\Http\Controllers\AdminKos\TagihanController;
use App\Http\Controllers\AdminKos\VerifikasiPembayaranController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes: Portal Admin Kos (prefix nama route: 'admin.*')
|--------------------------------------------------------------------------
*/

Route::redirect('/admin-kos', '/admin-kos/dashboard');
Route::redirect('/admin', '/admin-kos/dashboard');

Route::prefix('admin-kos')
    ->name('admin.')
    ->middleware('role:admin_kos')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
        Route::match(['put', 'post'], '/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::resource('kamar', KamarController::class)->except(['show']);

        Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
        Route::post('/booking/{booking}/setujui', [BookingController::class, 'setujui'])->name('booking.setujui');
        Route::post('/booking/{booking}/tolak', [BookingController::class, 'tolak'])->name('booking.tolak');

        Route::get('/kontrak', [KontrakSewaController::class, 'index'])->name('kontrak.index');
        Route::get('/kontrak/{kontrak}', [KontrakSewaController::class, 'show'])->name('kontrak.show');

        Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
        Route::get('/tagihan/create', [TagihanController::class, 'create'])->name('tagihan.create');
        Route::post('/tagihan', [TagihanController::class, 'store'])->name('tagihan.store');
        Route::post('/tagihan/generate-bulanan', [TagihanController::class, 'generateBulanan'])->name('tagihan.generate-bulanan');
        Route::patch('/tagihan/{tagihan}/lunas', [TagihanController::class, 'tandaiLunas'])->name('tagihan.lunas');
        Route::get('/tagihan/{tagihan}/kwitansi', [TagihanController::class, 'kwitansi'])->name('tagihan.kwitansi');

        Route::get('/laporan-keuangan', [TagihanController::class, 'laporanKeuangan'])->name('laporan-keuangan.index');
        Route::get('/laporan-keuangan/export', [TagihanController::class, 'exportLaporanKeuangan'])->name('laporan-keuangan.export');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.update-status');

        Route::get('/pengaduan-sistem', [PengaduanSistemController::class, 'index'])->name('pengaduan-sistem.index');
        Route::get('/pengaduan-sistem/create', [PengaduanSistemController::class, 'create'])->name('pengaduan-sistem.create');
        Route::post('/pengaduan-sistem', [PengaduanSistemController::class, 'store'])->name('pengaduan-sistem.store');

        Route::get('/verifikasi-pembayaran', [VerifikasiPembayaranController::class, 'index'])->name('verifikasi.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [VerifikasiPembayaranController::class, 'show'])->name('verifikasi.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/setujui', [VerifikasiPembayaranController::class, 'setujui'])->name('verifikasi.setujui');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/tolak', [VerifikasiPembayaranController::class, 'tolak'])->name('verifikasi.tolak');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');

        Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan');
        Route::post('/langganan', [LanggananController::class, 'store'])->name('langganan.store');
        Route::post('/langganan/{paket}/midtrans-token', [LanggananController::class, 'midtransToken'])->name('langganan.midtrans-token');
        Route::post('/langganan/{paket}/midtrans-confirm', [LanggananController::class, 'midtransConfirm'])->name('langganan.midtrans-confirm');
    });
