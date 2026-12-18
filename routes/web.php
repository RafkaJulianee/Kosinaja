<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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

Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, "\0") || str_contains($path, '..')) {
        abort(403);
    }

    $normalized = ltrim(str_replace('\\', '/', $path), '/');

    if ($normalized === '' || preg_match('#^ktp(/|$)#i', $normalized)) {
        abort(403);
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    $fullPath = $disk->path($normalized);
    $mimeType = $disk->mimeType($normalized) ?: 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('storage.serve');

/*
|--------------------------------------------------------------------------
| Role-Based Portal Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/penghuni.php';
require __DIR__.'/admin-kos.php';
require __DIR__.'/admin-super.php';
