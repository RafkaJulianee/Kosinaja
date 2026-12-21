<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LandingController;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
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

<<<<<<< HEAD
Route::get('/registrasi-mitra', function () {
    $path = resource_path('views/public/registrasi-mitra.blade.php');
    $paketList = \App\Models\PaketLangganan::orderBy('harga')->get();
    $pengaturanPembayaran = \App\Models\PengaturanPembayaran::first();

    return (is_file($path) && filesize($path) > 0)
        ? view('public.registrasi-mitra', compact('paketList', 'pengaturanPembayaran'))
        : redirect('/#paket-pemilik');
})->name('registrasi-mitra');
Route::post('/registrasi-mitra', [LandingController::class, 'storeRegistrasiMitra'])->name('registrasi-mitra.store');
=======
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/auth/google/disconnect', [GoogleAuthController::class, 'disconnect'])->name('auth.google.disconnect');

Route::get('/registrasi-mitra', fn () => redirect()->route('register', ['role' => 'admin_kos']))->name('registrasi-mitra');
>>>>>>> ce18b4be53834184ee96996581e6135256774272

Route::get('/notifikasi/poll', function () {
    $role = null;
    $targetUrl = url('/');
    $query = null;

    if (Auth::guard('admin_super')->check()) {
        $role = 'admin_super';
        $targetUrl = route('admin-super.notifikasi');
        $query = Notifikasi::whereNotNull('id_admin_super');
    } elseif (Auth::guard('admin_kos')->check()) {
        $role = 'admin_kos';
        $targetUrl = route('admin.notifikasi');
        $query = Notifikasi::where('id_admin_kos', Auth::guard('admin_kos')->id());
    } elseif (Auth::guard('penghuni')->check()) {
        $role = 'penghuni';
        $targetUrl = route('penghuni.notifikasi');
        $query = Notifikasi::where('id_penghuni', Auth::guard('penghuni')->id());
    } else {
        return response()->json(['items' => []], 401);
    }

    $items = $query
        ->where('status', 'belum_dibaca')
        ->latest('id_notifikasi')
        ->take(5)
        ->get(['id_notifikasi', 'judul', 'pesan', 'tanggal'])
        ->map(fn (Notifikasi $n) => [
            'id' => (int) $n->id_notifikasi,
            'judul' => $n->judul ?: 'Notifikasi KosinAja',
            'pesan' => $n->pesan ?: '',
            'tanggal' => $n->tanggal ? $n->tanggal->toIso8601String() : null,
        ])
        ->values();

    return response()->json([
        'role' => $role,
        'target_url' => $targetUrl,
        'items' => $items,
    ]);
})->name('notifikasi.poll');

Route::get('/media/{path}', function (string $path) {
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
})->where('path', '.*')->name('media.serve');
