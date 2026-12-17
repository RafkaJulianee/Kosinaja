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
        Route::patch('/admin-kos/{adminKos}/status', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'updateStatus'])->name('admin-kos.status');
        Route::patch('/admin-kos/{adminKos}/aktifkan', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'aktifkan'])->name('admin-kos.aktifkan');
        Route::patch('/admin-kos/{adminKos}/nonaktifkan', [\App\Http\Controllers\AdminSuper\AdminKosController::class, 'nonaktifkan'])->name('admin-kos.nonaktifkan');

        Route::resource('paket-langganan', \App\Http\Controllers\AdminSuper\PaketLanggananController::class)->except(['show']);

        Route::get('/verifikasi-pembayaran', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'index'])->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'show'])->name('verifikasi-pembayaran.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/setujui', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'setujui'])->name('verifikasi-pembayaran.setujui');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/tolak', [\App\Http\Controllers\AdminSuper\VerifikasiPembayaranController::class, 'tolak'])->name('verifikasi-pembayaran.tolak');

        Route::get('/transaksi-langganan', [\App\Http\Controllers\AdminSuper\TransaksiLanggananController::class, 'index'])->name('transaksi-langganan');
        Route::get('/notifikasi', [\App\Http\Controllers\AdminSuper\NotifikasiController::class, 'index'])->name('notifikasi');
        Route::patch('/notifikasi/baca-semua', [\App\Http\Controllers\AdminSuper\NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
        Route::patch('/notifikasi/{notifikasi}/baca', [\App\Http\Controllers\AdminSuper\NotifikasiController::class, 'baca'])->name('notifikasi.baca');

        Route::get('/pengaturan-platform', [\App\Http\Controllers\AdminSuper\PengaturanPlatformController::class, 'index'])->name('pengaturan-platform');
        Route::put('/pengaturan-platform', [\App\Http\Controllers\AdminSuper\PengaturanPlatformController::class, 'update'])->name('pengaturan-platform.update');
        Route::get('/pengaturan', [\App\Http\Controllers\AdminSuper\PengaturanPlatformController::class, 'index'])->name('pengaturan');

        Route::get('/laporan-pendapatan', [\App\Http\Controllers\AdminSuper\DashboardController::class, 'laporanPendapatan'])->name('laporan-pendapatan');

        Route::view('/profil', 'admin-super.profil')->name('profil');
        Route::put('/profil', function (\Illuminate\Http\Request $request) {
            /** @var \App\Models\AdminSuper $adminSuper */
            $adminSuper = \Illuminate\Support\Facades\Auth::guard('admin_super')->user();
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100', "unique:tb_admin_super,email,{$adminSuper->id_admin_super},id_admin_super"],
                'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            ]);
            if (empty($validated['password'])) {
                unset($validated['password']);
            }
            $adminSuper->update($validated);

            return back()->with('success', 'Profil Admin Super berhasil diperbarui.');
        })->name('profil.update');
    });
