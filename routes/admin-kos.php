<?php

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
    ->middleware('demo.role:admin_kos')
    ->group(function () {
        Route::view('/dashboard', 'admin-kos.dashboard')->name('dashboard');
        Route::view('/profil', 'admin-kos.profil')->name('profil');
        Route::view('/kamar', 'admin-kos.kamar.index')->name('kamar.index');

        Route::view('/booking', 'admin-kos.booking.index')->name('booking.index');
        Route::view('/booking/detail', 'admin-kos.booking.show')->name('booking.show');

        Route::view('/kontrak', 'admin-kos.kontrak.index')->name('kontrak.index');

        Route::view('/tagihan', 'admin-kos.tagihan.index')->name('tagihan.index');
        Route::view('/tagihan/create', 'admin-kos.tagihan.create')->name('tagihan.create');

        Route::view('/pengaduan', 'admin-kos.pengaduan.index')->name('pengaduan.index');
        Route::view('/pengaduan/detail', 'admin-kos.pengaduan.show')->name('pengaduan.show');

        Route::view('/verifikasi-pembayaran', 'admin-kos.verifikasi-pembayaran.index')->name('verifikasi.index');
        Route::view('/verifikasi-pembayaran/detail', 'admin-kos.verifikasi-pembayaran.show')->name('verifikasi.show');

        Route::view('/notifikasi', 'admin-kos.notifikasi')->name('notifikasi');
    });
