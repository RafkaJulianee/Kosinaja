<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('penghuni.beranda');
})->name('penghuni.beranda');

Route::get('/beranda', function () {
    return view('penghuni.beranda');
});

Route::get('/penghuni/beranda', function () {
    return view('penghuni.beranda');
});

Route::get('/informasi-kamar', function () {
    return view('penghuni.informasi-kamar');
})->name('penghuni.informasi-kamar');

Route::get('/penghuni/informasi-kamar', function () {
    return view('penghuni.informasi-kamar');
});

Route::get('/kontrak-sewa', function () {
    return view('penghuni.kontrak-sewa');
})->name('penghuni.kontrak-sewa');

Route::get('/penghuni/kontrak-sewa', function () {
    return view('penghuni.kontrak-sewa');
});

Route::get('/tagihan-sewa', function () {
    return view('penghuni.tagihan-sewa');
})->name('penghuni.tagihan-sewa');

Route::get('/penghuni/tagihan-sewa', function () {
    return view('penghuni.tagihan-sewa');
});

Route::get('/riwayat-pembayaran', function () {
    return view('penghuni.riwayat-pembayaran');
})->name('penghuni.riwayat-pembayaran');

Route::get('/penghuni/riwayat-pembayaran', function () {
    return view('penghuni.riwayat-pembayaran');
});

Route::get('/profil', function () {
    return view('penghuni.profil');
})->name('penghuni.profil');

Route::get('/penghuni/profil', function () {
    return view('penghuni.profil');
});

Route::get('/pengaduan', function () {
    return view('penghuni.pengaduan.index');
})->name('penghuni.pengaduan');

Route::get('/penghuni/pengaduan', function () {
    return view('penghuni.pengaduan.index');
});

Route::get('/notifikasi', function () {
    return view('penghuni.notifikasi');
})->name('penghuni.notifikasi');

Route::get('/penghuni/notifikasi', function () {
    return view('penghuni.notifikasi');
});
