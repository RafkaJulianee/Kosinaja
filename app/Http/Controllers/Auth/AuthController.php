<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('admin_super')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin-super.dashboard'));
        }

        $adminKos = AdminKos::where('email', $credentials['email'])->first();
        if ($adminKos && Auth::guard('admin_kos')->attempt($credentials, $remember)) {
            if ($adminKos->status_akun !== 'aktif') {
                Auth::guard('admin_kos')->logout();

                return back()->withErrors([
                    'email' => 'Akun Admin Kos Anda belum aktif atau sedang dinonaktifkan.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin-kos.dashboard'));
        }

        $penghuni = Penghuni::where('email', $credentials['email'])->first();
        if ($penghuni && Auth::guard('penghuni')->attempt($credentials, $remember)) {
            if ($penghuni->status_akun !== 'aktif') {
                Auth::guard('penghuni')->logout();

                return back()->withErrors([
                    'email' => 'Akun Penghuni Anda belum aktif. Menunggu persetujuan booking dari Admin Kos.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('penghuni.beranda'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        foreach (['admin_super', 'admin_kos', 'penghuni', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
