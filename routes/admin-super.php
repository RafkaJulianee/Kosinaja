<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes: Portal Admin Super (prefix nama route: 'admin-super.*')
|--------------------------------------------------------------------------
*/

Route::redirect('/admin-super', '/admin-super/dashboard');

Route::prefix('admin-super')
    ->name('admin-super.')
    ->middleware('demo.role:admin_super')
    ->group(function () {
        Route::view('/dashboard', 'admin-super.dashboard')->name('dashboard');

        Route::view('/admin-kos', 'admin-super.admin-kos.index')->name('admin-kos.index');
        Route::get('/admin-kos/{id}', fn (string $id) => view('admin-super.admin-kos.show', ['id' => $id]))
            ->name('admin-kos.show');

        Route::view('/paket-langganan', 'admin-super.paket-langganan.index')->name('paket-langganan.index');
        Route::view('/paket-langganan/create', 'admin-super.paket-langganan.create')->name('paket-langganan.create');
        Route::get('/paket-langganan/{id}/edit', fn (string $id) => view('admin-super.paket-langganan.edit', ['id' => $id]))
            ->name('paket-langganan.edit');

        Route::view('/verifikasi-pembayaran', 'admin-super.verifikasi-pembayaran.index')->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{id}', fn (string $id) => view('admin-super.verifikasi-pembayaran.show', ['id' => $id]))
            ->name('verifikasi-pembayaran.show');

        Route::view('/transaksi-langganan', 'admin-super.transaksi-langganan.index')->name('transaksi-langganan');
        Route::view('/notifikasi', 'admin-super.notifikasi')->name('notifikasi');
        Route::view('/pengaturan-platform', 'admin-super.pengaturan')->name('pengaturan-platform');
        Route::view('/pengaturan', 'admin-super.pengaturan')->name('pengaturan');

        // Fallback aman jika halaman laporan-pendapatan / profil belum diisi
        Route::get('/laporan-pendapatan', function () {
            $path = resource_path('views/admin-super/laporan-pendapatan.blade.php');

            return (is_file($path) && filesize($path) > 0)
                ? view('admin-super.laporan-pendapatan')
                : redirect()->route('admin-super.transaksi-langganan');
        })->name('laporan-pendapatan');

        Route::get('/profil', function () {
            $path = resource_path('views/admin-super/profil.blade.php');

            return (is_file($path) && filesize($path) > 0)
                ? view('admin-super.profil')
                : redirect()->route('admin-super.pengaturan-platform');
        })->name('profil');
    });
