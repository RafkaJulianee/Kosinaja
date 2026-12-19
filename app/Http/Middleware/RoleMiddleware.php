<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pastikan pengguna sudah login pada guard role yang sesuai.
     */
    public function handle(Request $request, Closure $next, string $role = 'penghuni'): Response
    {
        if (! Auth::guard($role)->check()) {
            return redirect()->guest(route('login'))->withErrors([
                'email' => 'Silakan masuk terlebih dahulu untuk mengakses halaman ini.',
            ]);
        }

        $user = Auth::guard($role)->user();
        if ($role === 'admin_kos' && method_exists($user, 'deactivateIfExpired') && $user->deactivateIfExpired()) {
            Auth::guard($role)->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Admin Kos Anda telah dinonaktifkan otomatis karena masa uji coba / langganan telah berakhir.',
            ]);
        }

        if (in_array($role, ['admin_kos', 'penghuni'], true) && ($user->status_akun ?? null) !== 'aktif') {
            Auth::guard($role)->logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda belum aktif atau sedang dinonaktifkan.',
            ]);
        }

        return $next($request);
    }
}
