<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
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
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/auth/google/disconnect', [GoogleAuthController::class, 'disconnect'])->name('auth.google.disconnect');

Route::get('/registrasi-mitra', fn () => redirect()->route('register', ['role' => 'admin_kos']))->name('registrasi-mitra');

/*
|--------------------------------------------------------------------------
| Role-Based Portal Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/penghuni.php';
require __DIR__.'/admin-kos.php';
require __DIR__.'/admin-super.php';
