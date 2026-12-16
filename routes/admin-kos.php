<?php

use App\Http\Controllers\AdminKos\BookingController;
use App\Http\Controllers\AdminKos\DashboardController;
use App\Http\Controllers\AdminKos\KamarController;
use App\Http\Controllers\AdminKos\PengaduanController;
use App\Http\Controllers\AdminKos\ProfilController;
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

        Route::view('/kontrak', 'admin-kos.kontrak.index')->name('kontrak.index');

        Route::view('/tagihan', 'admin-kos.tagihan.index')->name('tagihan.index');
        Route::view('/tagihan/create', 'admin-kos.tagihan.create')->name('tagihan.create');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.update-status');

        Route::view('/verifikasi-pembayaran', 'admin-kos.verifikasi-pembayaran.index')->name('verifikasi.index');
        Route::view('/verifikasi-pembayaran/detail', 'admin-kos.verifikasi-pembayaran.show')->name('verifikasi.show');

        Route::view('/notifikasi', 'admin-kos.notifikasi')->name('notifikasi');
    });
