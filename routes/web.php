<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PublicMidtransController;
use App\Models\Booking;
use App\Models\Notifikasi;
use App\Models\PembayaranLangganan;
use App\Models\PembayaranSewa;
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
Route::post('/detail-kos/{kos}/ulasan', [LandingController::class, 'storeUlasan'])->middleware('role:penghuni')->name('public.detail-kos.ulasan.store');
Route::get('/detail-kamar/{kamar}', [LandingController::class, 'detailKamar'])->name('public.detail-kamar');
Route::get('/booking-kamar/{kamar?}', [LandingController::class, 'showBookingForm'])->name('public.booking-kamar');
Route::post('/booking-kamar/{kamar}', [LandingController::class, 'storeBooking'])->middleware('throttle:10,1')->name('public.booking-kamar.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtpForm'])->name('register.otp.form');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('register.otp.verify');
Route::get('/verify-otp/resend', fn () => redirect()->route('register.otp.form'));
Route::get('/menunggu-konfirmasi', [AuthController::class, 'showPendingVerification'])->name('auth.pending-verification');
Route::post('/verify-otp/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('register.otp.resend');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:10,1')->name('password.email');
Route::get('/forgot-password/verify-otp', [AuthController::class, 'showResetOtpForm'])->name('password.otp.form');
Route::post('/forgot-password/verify-otp', [AuthController::class, 'verifyResetOtp'])->middleware('throttle:10,1')->name('password.otp.verify');
Route::post('/forgot-password/verify-otp/resend', [AuthController::class, 'resendResetOtp'])->middleware('throttle:3,1')->name('password.otp.resend');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/auth/google/disconnect', [GoogleAuthController::class, 'disconnect'])->name('auth.google.disconnect');

Route::get('/registrasi-mitra', fn () => redirect()->route('register', ['role' => 'admin_kos']))->name('registrasi-mitra');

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

    $isPrivateProof = (bool) preg_match('#^(bukti-sewa|bukti-langganan|bukti-pembayaran|bukti-booking)(/|$)#i', $normalized);

    if ($isPrivateProof) {
        $allowed = false;

        if (Auth::guard('admin_super')->check()) {
            $allowed = true;
        } elseif (Auth::guard('admin_kos')->check()) {
            $adminKosId = Auth::guard('admin_kos')->id();
            $allowed = PembayaranLangganan::where('bukti_pembayaran', $normalized)
                ->whereHas('langganan', fn ($q) => $q->where('id_admin_kos', $adminKosId))
                ->exists()
                || PembayaranSewa::where('bukti_pembayaran', $normalized)
                    ->where(function ($q) use ($adminKosId) {
                        $q->where('id_admin_kos', $adminKosId)
                            ->orWhereHas('tagihan.kontrakSewa.booking.kamar.kos', fn ($k) => $k->where('id_admin_kos', $adminKosId));
                    })
                    ->exists()
                || Booking::where('bukti_pembayaran', $normalized)
                    ->whereHas('kamar.kos', fn ($k) => $k->where('id_admin_kos', $adminKosId))
                    ->exists();
        } elseif (Auth::guard('penghuni')->check()) {
            $penghuniId = Auth::guard('penghuni')->id();
            $allowed = PembayaranSewa::where('bukti_pembayaran', $normalized)
                ->whereHas('tagihan.kontrakSewa.booking', fn ($b) => $b->where('id_penghuni', $penghuniId))
                ->exists()
                || Booking::where('bukti_pembayaran', $normalized)
                    ->where('id_penghuni', $penghuniId)
                    ->exists();
        }

        if (! $allowed) {
            abort(403);
        }
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    $fullPath = $disk->path($normalized);
    $mimeType = $disk->mimeType($normalized) ?: 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => $isPrivateProof ? 'private, no-store, max-age=0' : 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('media.serve');
