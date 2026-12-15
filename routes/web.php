<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('public.landing');
Route::get('/detail-kos/{kos?}', [LandingController::class, 'detailKos'])->name('public.detail-kos');
Route::get('/detail-kamar/{kamar}', [LandingController::class, 'detailKamar'])->name('public.detail-kamar');
Route::get('/booking-kamar/{kamar?}', [LandingController::class, 'showBookingForm'])->name('public.booking-kamar');
Route::post('/booking-kamar/{kamar}', [LandingController::class, 'storeBooking'])->name('public.booking-kamar.store');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/registrasi-mitra', function () {
    $path = resource_path('views/public/registrasi-mitra.blade.php');
    $paketList = \App\Models\PaketLangganan::orderBy('harga')->get();
    $pengaturanPembayaran = \App\Models\PengaturanPembayaran::first();

    return (is_file($path) && filesize($path) > 0)
        ? view('public.registrasi-mitra', compact('paketList', 'pengaturanPembayaran'))
        : redirect('/#paket-pemilik');
})->name('registrasi-mitra');
Route::post('/registrasi-mitra', [LandingController::class, 'storeRegistrasiMitra'])->name('registrasi-mitra.store');

/*
|--------------------------------------------------------------------------
| Role-Based Portal Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/penghuni.php';
require __DIR__.'/admin-kos.php';
require __DIR__.'/admin-super.php';
