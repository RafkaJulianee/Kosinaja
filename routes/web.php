<?php

use App\Http\Controllers\AdminKos\BookingController as AdminKosBookingController;
use App\Http\Controllers\AdminKos\DashboardController as AdminKosDashboardController;
use App\Http\Controllers\AdminKos\KamarController as AdminKosKamarController;
use App\Http\Controllers\AdminKos\KontrakSewaController as AdminKosKontrakSewaController;
use App\Http\Controllers\AdminKos\LanggananController as AdminKosLanggananController;
use App\Http\Controllers\AdminKos\NotifikasiController as AdminKosNotifikasiController;
use App\Http\Controllers\AdminKos\PengaduanController as AdminKosPengaduanController;
use App\Http\Controllers\AdminKos\ProfilController as AdminKosProfilController;
use App\Http\Controllers\AdminKos\PropertiKosController as AdminKosPropertiKosController;
use App\Http\Controllers\AdminKos\TagihanController as AdminKosTagihanController;
use App\Http\Controllers\AdminKos\VerifikasiPembayaranController as AdminKosVerifikasiPembayaranController;
use App\Http\Controllers\AdminSuper\AdminKosController as AdminSuperAdminKosController;
use App\Http\Controllers\AdminSuper\DashboardController as AdminSuperDashboardController;
use App\Http\Controllers\AdminSuper\NotifikasiController as AdminSuperNotifikasiController;
use App\Http\Controllers\AdminSuper\PaketLanggananController as AdminSuperPaketLanggananController;
use App\Http\Controllers\AdminSuper\ProfilController as AdminSuperProfilController;
use App\Http\Controllers\AdminSuper\VerifikasiPembayaranController as AdminSuperVerifikasiPembayaranController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Penghuni\BerandaController as PenghuniBerandaController;
use App\Http\Controllers\Penghuni\KamarController as PenghuniKamarController;
use App\Http\Controllers\Penghuni\KontrakSewaController as PenghuniKontrakSewaController;
use App\Http\Controllers\Penghuni\NotifikasiController as PenghuniNotifikasiController;
use App\Http\Controllers\Penghuni\PengaduanController as PenghuniPengaduanController;
use App\Http\Controllers\Penghuni\ProfilController as PenghuniProfilController;
use App\Http\Controllers\Penghuni\RiwayatPembayaranController as PenghuniRiwayatPembayaranController;
use App\Http\Controllers\Penghuni\TagihanController as PenghuniTagihanController;
use Illuminate\Support\Facades\Route;

// Public & Katalog Kos
Route::get('/', [LandingController::class, 'index'])->name('public.landing');
Route::get('/kos/{kos}', [LandingController::class, 'detailKos'])->name('public.detail-kos');
Route::get('/kamar/{kamar}/booking', [LandingController::class, 'showBookingForm'])->name('public.booking.create');
Route::post('/kamar/{kamar}/booking', [LandingController::class, 'storeBooking'])->name('public.booking.store');
Route::get('/registrasi-mitra', [LandingController::class, 'showRegistrasiMitra'])->name('public.registrasi-mitra');
Route::post('/registrasi-mitra', [LandingController::class, 'storeRegistrasiMitra'])->name('public.registrasi-mitra.store');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Super
Route::prefix('admin-super')
    ->name('admin-super.')
    ->middleware('auth:admin_super')
    ->group(function () {
        Route::get('/dashboard', [AdminSuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/laporan-pendapatan', [AdminSuperDashboardController::class, 'laporanPendapatan'])->name('laporan-pendapatan');

        // Kelola Data Admin Kos
        Route::get('/admin-kos', [AdminSuperAdminKosController::class, 'index'])->name('admin-kos.index');
        Route::post('/admin-kos', [AdminSuperAdminKosController::class, 'store'])->name('admin-kos.store');
        Route::get('/admin-kos/{adminKos}', [AdminSuperAdminKosController::class, 'show'])->name('admin-kos.show');
        Route::put('/admin-kos/{adminKos}', [AdminSuperAdminKosController::class, 'update'])->name('admin-kos.update');
        Route::patch('/admin-kos/{adminKos}/status', [AdminSuperAdminKosController::class, 'updateStatus'])->name('admin-kos.status');
        Route::delete('/admin-kos/{adminKos}', [AdminSuperAdminKosController::class, 'destroy'])->name('admin-kos.destroy');

        // Kelola Paket Langganan
        Route::resource('paket-langganan', AdminSuperPaketLanggananController::class)->except(['show']);

        // Verifikasi Pembayaran Langganan
        Route::get('/verifikasi-pembayaran', [AdminSuperVerifikasiPembayaranController::class, 'index'])->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [AdminSuperVerifikasiPembayaranController::class, 'show'])->name('verifikasi-pembayaran.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}', [AdminSuperVerifikasiPembayaranController::class, 'verifikasi'])->name('verifikasi-pembayaran.verifikasi');

        // Notifikasi & Profil
        Route::get('/notifikasi', [AdminSuperNotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{notifikasi}/read', [AdminSuperNotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
        Route::get('/profil', [AdminSuperProfilController::class, 'index'])->name('profil.index');
        Route::put('/profil', [AdminSuperProfilController::class, 'update'])->name('profil.update');
    });

// Admin Kos
Route::prefix('admin-kos')
    ->name('admin-kos.')
    ->middleware('auth:admin_kos')
    ->group(function () {
        Route::get('/dashboard', [AdminKosDashboardController::class, 'index'])->name('dashboard');

        // Langganan
        Route::get('/langganan', [AdminKosLanggananController::class, 'index'])->name('langganan.index');
        Route::post('/langganan', [AdminKosLanggananController::class, 'store'])->name('langganan.store');

        // Properti Kos, Fasilitas & Peraturan
        Route::resource('properti-kos', AdminKosPropertiKosController::class)
            ->parameters(['properti-kos' => 'kos'])
            ->except(['show']);
        Route::post('/properti-kos/{kos}/fasilitas', [AdminKosPropertiKosController::class, 'storeFasilitas'])->name('properti-kos.fasilitas.store');
        Route::delete('/properti-kos/{kos}/fasilitas/{fasilitas}', [AdminKosPropertiKosController::class, 'destroyFasilitas'])->name('properti-kos.fasilitas.destroy');
        Route::post('/properti-kos/{kos}/peraturan', [AdminKosPropertiKosController::class, 'storePeraturan'])->name('properti-kos.peraturan.store');
        Route::delete('/properti-kos/{kos}/peraturan/{peraturan}', [AdminKosPropertiKosController::class, 'destroyPeraturan'])->name('properti-kos.peraturan.destroy');

        // Kamar
        Route::resource('kamar', AdminKosKamarController::class)->except(['show']);

        // Booking
        Route::get('/booking', [AdminKosBookingController::class, 'index'])->name('booking.index');
        Route::get('/booking/{booking}', [AdminKosBookingController::class, 'show'])->name('booking.show');
        Route::patch('/booking/{booking}/setujui', [AdminKosBookingController::class, 'setujui'])->name('booking.setujui');
        Route::patch('/booking/{booking}/tolak', [AdminKosBookingController::class, 'tolak'])->name('booking.tolak');

        // Kontrak Sewa
        Route::get('/kontrak', [AdminKosKontrakSewaController::class, 'index'])->name('kontrak.index');
        Route::get('/kontrak/{kontrak}', [AdminKosKontrakSewaController::class, 'show'])->name('kontrak.show');
        Route::put('/kontrak/{kontrak}', [AdminKosKontrakSewaController::class, 'update'])->name('kontrak.update');

        // Tagihan
        Route::get('/tagihan', [AdminKosTagihanController::class, 'index'])->name('tagihan.index');
        Route::get('/tagihan/create', [AdminKosTagihanController::class, 'create'])->name('tagihan.create');
        Route::post('/tagihan', [AdminKosTagihanController::class, 'store'])->name('tagihan.store');
        Route::delete('/tagihan/{tagihan}', [AdminKosTagihanController::class, 'destroy'])->name('tagihan.destroy');

        // Verifikasi Pembayaran Sewa
        Route::get('/verifikasi-pembayaran', [AdminKosVerifikasiPembayaranController::class, 'index'])->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{pembayaran}', [AdminKosVerifikasiPembayaranController::class, 'show'])->name('verifikasi-pembayaran.show');
        Route::patch('/verifikasi-pembayaran/{pembayaran}', [AdminKosVerifikasiPembayaranController::class, 'verifikasi'])->name('verifikasi-pembayaran.verifikasi');

        // Pengaduan
        Route::get('/pengaduan', [AdminKosPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{pengaduan}', [AdminKosPengaduanController::class, 'show'])->name('pengaduan.show');
        Route::patch('/pengaduan/{pengaduan}/status', [AdminKosPengaduanController::class, 'updateStatus'])->name('pengaduan.status');

        // Notifikasi & Profil
        Route::get('/notifikasi', [AdminKosNotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::post('/notifikasi', [AdminKosNotifikasiController::class, 'store'])->name('notifikasi.store');
        Route::patch('/notifikasi/{notifikasi}/read', [AdminKosNotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
        Route::get('/profil', [AdminKosProfilController::class, 'index'])->name('profil.index');
        Route::put('/profil', [AdminKosProfilController::class, 'update'])->name('profil.update');
    });

// Penghuni
Route::prefix('penghuni')
    ->name('penghuni.')
    ->middleware('auth:penghuni')
    ->group(function () {
        Route::get('/beranda', [PenghuniBerandaController::class, 'index'])->name('beranda');
        Route::get('/informasi-kamar', [PenghuniKamarController::class, 'index'])->name('informasi-kamar');
        Route::get('/kontrak-sewa', [PenghuniKontrakSewaController::class, 'index'])->name('kontrak-sewa');

        // Tagihan & Pembayaran
        Route::get('/tagihan-sewa', [PenghuniTagihanController::class, 'index'])->name('tagihan-sewa');
        Route::post('/tagihan-sewa/{tagihan}/bayar', [PenghuniTagihanController::class, 'bayar'])->name('tagihan-sewa.bayar');
        Route::get('/riwayat-pembayaran', [PenghuniRiwayatPembayaranController::class, 'index'])->name('riwayat-pembayaran');

        // Pengaduan
        Route::get('/pengaduan', [PenghuniPengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/create', [PenghuniPengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PenghuniPengaduanController::class, 'store'])->name('pengaduan.store');
        Route::get('/pengaduan/{pengaduan}', [PenghuniPengaduanController::class, 'show'])->name('pengaduan.show');

        // Notifikasi & Profil
        Route::get('/notifikasi', [PenghuniNotifikasiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/{notifikasi}/read', [PenghuniNotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
        Route::get('/profil', [PenghuniProfilController::class, 'index'])->name('profil.index');
        Route::put('/profil', [PenghuniProfilController::class, 'update'])->name('profil.update');
    });
