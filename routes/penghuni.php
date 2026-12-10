<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes: Portal Penghuni
|--------------------------------------------------------------------------
*/

Route::redirect('/penghuni', '/penghuni/beranda');

Route::prefix('penghuni')
    ->name('penghuni.')
    ->middleware('demo.role:penghuni')
    ->group(function () {
        Route::view('/beranda', 'penghuni.beranda')->name('beranda');
        Route::view('/informasi-kamar', 'penghuni.informasi-kamar')->name('informasi-kamar');
        Route::view('/kontrak-sewa', 'penghuni.kontrak-sewa')->name('kontrak-sewa');
        Route::view('/tagihan-sewa', 'penghuni.tagihan-sewa')->name('tagihan-sewa');
        Route::view('/riwayat-pembayaran', 'penghuni.riwayat-pembayaran')->name('riwayat-pembayaran');
        Route::view('/pengaduan', 'penghuni.pengaduan.index')->name('pengaduan');
        Route::view('/notifikasi', 'penghuni.notifikasi')->name('notifikasi');
        Route::view('/profil', 'penghuni.profil')->name('profil');
    });
