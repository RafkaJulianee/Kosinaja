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
    ->middleware('role:admin_super')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminSuper\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/admin-kos', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'index'])->name('admin-kos.index');
        Route::get('/admin-kos/{adminKos}', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'show'])->name('admin-kos.show');
        Route::patch('/admin-kos/{adminKos}/aktifkan', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'aktifkan'])->name('admin-kos.aktifkan');
        Route::patch('/admin-kos/{adminKos}/nonaktifkan', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'nonaktifkan'])->name('admin-kos.nonaktifkan');

        Route::resource('paket-langganan', \App\Http\Controllers\AdminSuper\PaketLanggananController::class)->except(['show']);

        Route::get('/verifikasi-pembayaran', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'index'])->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'show'])->name('verifikasi-pembayaran.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/setujui', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'setujui'])->name('verifikasi-pembayaran.setujui');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/tolak', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'tolak'])->name('verifikasi-pembayaran.tolak');

        Route::get('/transaksi-langganan', [\App\Http\Controllers\AdminSuper\TransaksiLanggananController::class, 'index'])->name('transaksi-langganan');
        Route::get('/transaksi-langganan/export-csv', [\App\Http\Controllers\AdminSuper\TransaksiLanggananController::class, 'exportCsv'])->name('transaksi-langganan.export-csv');
        Route::get('/pengaturan-pembayaran', [\App\Http\Controllers\AdminSuper\PengaturanPembayaranController::class, 'index'])->name('pengaturan-pembayaran.index');
        Route::put('/pengaturan-pembayaran', [\App\Http\Controllers\AdminSuper\PengaturanPembayaranController::class, 'update'])->name('pengaturan-pembayaran.update');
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

        Route::get('/profil', [\App\Http\Controllers\AdminSuper\ProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [\App\Http\Controllers\AdminSuper\ProfilController::class, 'update'])->name('profil.update');
    });

