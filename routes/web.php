<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin-kos.dashboard');
})->name('admin.dashboard');

Route::get('/admin-kos/profil', function () {
    return view('admin-kos.profil');
})->name('admin.profil');

Route::get('/admin-kos/notifikasi', function () {
    return view('admin-kos.notifikasi');
})->name('admin.notifikasi');

Route::get('/admin-kos/kamar', function () {
    return view('admin-kos.kamar.index');
})->name('admin.kamar.index');

Route::get('/admin-kos/booking', function () {
    return view('admin-kos.booking.index');
})->name('admin.booking.index');

Route::get('/admin-kos/booking/show', function () {
    return view('admin-kos.booking.show');
})->name('admin.booking.show');

Route::get('/admin-kos/kontrak', function () {
    return view('admin-kos.kontrak.index');
})->name('admin.kontrak.index');

Route::get('/admin-kos/tagihan', function () {
    return view('admin-kos.tagihan.index');
})->name('admin.tagihan.index');

Route::get('/admin-kos/tagihan/create', function () {
    return view('admin-kos.tagihan.create');
})->name('admin.tagihan.create');

Route::get('/admin-kos/pengaduan', function () {
    return view('admin-kos.pengaduan.index');
})->name('admin.pengaduan.index');

Route::get('/admin-kos/pengaduan/show', function () {
    return view('admin-kos.pengaduan.show');
})->name('admin.pengaduan.show');

Route::get('/admin-kos/verifikasi-pembayaran', function () {
    return view('admin-kos.verifikasi-pembayaran.index');
})->name('admin.verifikasi.index');

Route::get('/admin-kos/verifikasi-pembayaran/show', function () {
    return view('admin-kos.verifikasi-pembayaran.show');
})->name('admin.verifikasi.show');
