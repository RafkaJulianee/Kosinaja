<?php

use App\Http\Controllers\AdminSuper\AdminKosController;
use App\Http\Controllers\AdminSuper\DashboardController;
use App\Http\Controllers\AdminSuper\NotifikasiController;
use App\Http\Controllers\AdminSuper\PaketLanggananController;
use App\Http\Controllers\AdminSuper\PengaduanController;
use App\Http\Controllers\AdminSuper\PengaturanPlatformController;
use App\Http\Controllers\AdminSuper\TransaksiLanggananController;
use App\Http\Controllers\AdminSuper\VerifikasiPembayaranController;
use App\Models\AdminSuper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/admin-kos', [AdminKosController::class, 'index'])->name('admin-kos.index');
        Route::get('/admin-kos/{adminKos}', [AdminKosController::class, 'show'])->name('admin-kos.show');
        Route::get('/admin-kos/{adminKos}/penghuni', [AdminKosController::class, 'penghuni'])->name('admin-kos.penghuni');
        Route::patch('/admin-kos/{adminKos}/status', [AdminKosController::class, 'updateStatus'])->name('admin-kos.status');
        Route::patch('/admin-kos/{adminKos}/aktifkan', [AdminKosController::class, 'aktifkan'])->name('admin-kos.aktifkan');
        Route::patch('/admin-kos/{adminKos}/nonaktifkan', [AdminKosController::class, 'nonaktifkan'])->name('admin-kos.nonaktifkan');
        Route::delete('/admin-kos/{adminKos}', [AdminKosController::class, 'destroy'])->name('admin-kos.destroy');

        Route::resource('paket-langganan', PaketLanggananController::class)->only(['index', 'edit', 'update']);

        Route::get('/verifikasi-pembayaran', [VerifikasiPembayaranController::class, 'index'])->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [VerifikasiPembayaranController::class, 'show'])->name('verifikasi-pembayaran.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/setujui', [VerifikasiPembayaranController::class, 'setujui'])->name('verifikasi-pembayaran.setujui');
        Route::patch('/verifikasi-pembayaran/{pembayaran}/tolak', [VerifikasiPembayaranController::class, 'tolak'])->name('verifikasi-pembayaran.tolak');

        Route::get('/transaksi-langganan', [TransaksiLanggananController::class, 'index'])->name('transaksi-langganan');
        Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
        Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca-semua');
        Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

        Route::get('/pengaturan-platform', [PengaturanPlatformController::class, 'index'])->name('pengaturan-platform');
        Route::put('/pengaturan-platform', [PengaturanPlatformController::class, 'update'])->name('pengaturan-platform.update');
        Route::get('/pengaturan', [PengaturanPlatformController::class, 'index'])->name('pengaturan');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.update-status');

        Route::get('/laporan-pendapatan', [DashboardController::class, 'laporanPendapatan'])->name('laporan-pendapatan');
        Route::get('/laporan-pendapatan/export', [DashboardController::class, 'exportLaporanKeuangan'])->name('laporan-pendapatan.export');

        Route::view('/profil', 'admin-super.profil')->name('profil');
        Route::put('/profil', function (Request $request) {
            /** @var AdminSuper $adminSuper */
            $adminSuper = Auth::guard('admin_super')->user();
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
