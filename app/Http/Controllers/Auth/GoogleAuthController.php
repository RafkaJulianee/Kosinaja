<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    /** Arahkan pengguna ke halaman OAuth Google sambil menyimpan konteks niat & role. */
    public function redirect(Request $request): RedirectResponse
    {
        $request->session()->put('google_auth_context', [
            'intent' => $request->query('intent', 'login'),
            'role' => in_array($request->query('role'), ['admin_kos', 'penghuni'], true)
                ? $request->query('role')
                : null,
            'kamar_id' => $request->query('kamar'),
        ]);

        /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
        $provider = Socialite::driver('google');

        return $provider->redirect();
    }

    /** Proses callback dari Google OAuth: login langsung jika terdaftar, atau arahkan ke form daftar. */
    public function callback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Autentikasi Google dibatalkan atau gagal diproses.',
            ]);
        }

        /** @var \Laravel\Socialite\Two\AbstractProvider $provider */
        $provider = Socialite::driver('google');

        try {
            $googleUser = $provider->user();
        } catch (Throwable) {
            try {
                $googleUser = $provider->stateless()->user();
            } catch (Throwable) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Gagal menghubungkan akun Google. Silakan coba lagi.',
                ]);
            }
        }

        $context = $request->session()->pull('google_auth_context', []);
        $googleId = (string) $googleUser->getId();
        $email = strtolower(trim((string) $googleUser->getEmail()));
        $nama = trim((string) ($googleUser->getName() ?: explode('@', $email)[0]));
        $avatar = $googleUser->getAvatar();

        if ($email === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google tidak memiliki alamat email yang valid.',
            ]);
        }

        // 1. Cek Admin Super
        $adminSuper = AdminSuper::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($adminSuper) {
            if (! $adminSuper->google_id) {
                $adminSuper->update(['google_id' => $googleId]);
            }

            Auth::guard('admin_super')->login($adminSuper, true);
            $request->session()->regenerate();

            return redirect()->intended(route('admin-super.dashboard'));
        }

        // 2. Cek Admin Kos (Wajib dikonfirmasi Super Admin dan berstatus aktif)
        $adminKos = AdminKos::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($adminKos) {
            $updates = [];
            if (! $adminKos->google_id) {
                $updates['google_id'] = $googleId;
            }
            if (! $adminKos->avatar && $avatar) {
                $updates['avatar'] = $avatar;
            }
            if ($updates) {
                $adminKos->update($updates);
            }

            if ($adminKos->status_akun === 'pending') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Admin Kos Anda sedang menunggu konfirmasi dari Super Admin. Silakan tunggu persetujuan sebelum dapat masuk.',
                ]);
            }

            if ($adminKos->deactivateIfExpired()) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Admin Kos Anda dinonaktifkan otomatis karena masa uji coba / langganan telah berakhir.',
                ]);
            }

            if ($adminKos->status_akun === 'nonaktif') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Admin Kos Anda sedang dinonaktifkan oleh Super Admin.',
                ]);
            }

            Auth::guard('admin_kos')->login($adminKos, true);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        // 3. Cek Penghuni (Harus dikonfirmasi Admin Kos terlebih dahulu)
        $penghuni = Penghuni::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($penghuni) {
            $updates = [];
            if (! $penghuni->google_id) {
                $updates['google_id'] = $googleId;
            }
            if (! $penghuni->avatar && $avatar) {
                $updates['avatar'] = $avatar;
            }
            if ($updates) {
                $penghuni->update($updates);
            }

            if ($penghuni->status_akun !== 'aktif') {
                $pesan = $penghuni->status_akun === 'pending'
                    ? 'Akun Penghuni Anda belum aktif. Silakan tunggu konfirmasi persetujuan dari Admin Kos.'
                    : 'Akun Penghuni Anda sedang tidak aktif. Silakan hubungi Admin Kos.';

                return redirect()->route('login')->withErrors([
                    'email' => $pesan,
                ]);
            }

            Auth::guard('penghuni')->login($penghuni, true);
            $request->session()->regenerate();

            return redirect()->intended(route('penghuni.beranda'));
        }

        // 4. Belum terdaftar: arahkan ke form pendaftaran yang sesuai
        $request->session()->put('google_register_data', [
            'google_id' => $googleId,
            'nama' => $nama,
            'email' => $email,
            'avatar' => $avatar,
        ]);

        if (! empty($context['kamar_id'])) {
            return redirect()->route('public.booking-kamar', $context['kamar_id'])
                ->with('info', 'Akun Google terhubung! Silakan lengkapi data sewa kamar di bawah ini.');
        }

        if (($context['role'] ?? null) === 'penghuni') {
            return redirect('/#cari-kos')
                ->with('info', 'Akun Google terhubung! Silakan pilih kos & kamar yang ingin Anda sewa.');
        }

        return redirect()->route('register', ['role' => 'admin_kos'])
            ->with('info', 'Akun Google berhasil terhubung! Silakan lengkapi data pendaftaran Admin Kos di bawah ini.');
    }

    /** Putuskan koneksi akun Google sementara dari session pendaftaran. */
    public function disconnect(Request $request): RedirectResponse
    {
        $request->session()->forget('google_register_data');

        return redirect()->route('register', array_filter([
            'role' => $request->input('role'),
        ]))->with('info', 'Koneksi akun Google dilepas. Anda dapat mendaftar manual atau memilih akun Google lain.');
    }
}
