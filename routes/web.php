<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin-super.dashboard');
})->name('dashboard');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/registrasi-mitra', function () {
    return view('public.registrasi-mitra');
})->name('registrasi-mitra');

Route::get('/admin-super', function () {
    return redirect()->route('admin-super.dashboard');
});

Route::prefix('admin-super')->name('admin-super.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin-super.dashboard');
    })->name('dashboard');

    Route::get('/admin-kos', function () {
        return view('admin-super.admin-kos.index');
    })->name('admin-kos.index');

    Route::get('/admin-kos/{id}', function (string $id) {
        return view('admin-super.admin-kos.show', ['id' => $id]);
    })->name('admin-kos.show');

    Route::get('/paket-langganan', function () {
        return view('admin-super.paket-langganan.index');
    })->name('paket-langganan.index');

    Route::get('/paket-langganan/create', function () {
        return view('admin-super.paket-langganan.create');
    })->name('paket-langganan.create');

    Route::get('/paket-langganan/{id}/edit', function (string $id) {
        return view('admin-super.paket-langganan.edit', ['id' => $id]);
    })->name('paket-langganan.edit');

    Route::get('/verifikasi-pembayaran', function () {
        return view('admin-super.verifikasi-pembayaran.index');
    })->name('verifikasi-pembayaran.index');

    Route::get('/verifikasi-pembayaran/{id}', function (string $id) {
        return view('admin-super.verifikasi-pembayaran.show', ['id' => $id]);
    })->name('verifikasi-pembayaran.show');

    Route::get('/transaksi-langganan', function () {
        return view('admin-super.transaksi-langganan.index');
    })->name('transaksi-langganan');

    Route::get('/laporan-pendapatan', function () {
        return view('admin-super.laporan-pendapatan');
    })->name('laporan-pendapatan');

    Route::get('/notifikasi', function () {
        return view('admin-super.notifikasi');
    })->name('notifikasi');

    Route::get('/pengaturan-platform', function () {
        return view('admin-super.pengaturan');
    })->name('pengaturan-platform');

    Route::get('/pengaturan', function () {
        return view('admin-super.pengaturan');
    })->name('pengaturan');

    Route::get('/profil', function () {
        return view('admin-super.profil');
    })->name('profil');
});
