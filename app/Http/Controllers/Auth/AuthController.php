<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicMidtransController;
use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** Tampilkan halaman form login. */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /** Proses autentikasi pengguna (Admin Super, Admin Kos, atau Penghuni). */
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
            if ($adminKos->status_akun === 'pending') {
                Auth::guard('admin_kos')->logout();

                return back()->withErrors([
                    'email' => 'Akun Admin Kos Anda sedang menunggu konfirmasi dari Super Admin. Silakan tunggu persetujuan sebelum dapat masuk.',
                ])->onlyInput('email');
            }

            if ($adminKos->deactivateIfExpired()) {
                Auth::guard('admin_kos')->logout();

                return back()->withErrors([
                    'email' => 'Akun Admin Kos Anda dinonaktifkan otomatis karena masa uji coba / langganan telah berakhir.',
                ])->onlyInput('email');
            }

            if ($adminKos->status_akun === 'nonaktif') {
                Auth::guard('admin_kos')->logout();

                return back()->withErrors([
                    'email' => 'Akun Admin Kos Anda sedang dinonaktifkan oleh Super Admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        $penghuni = Penghuni::where('email', $credentials['email'])->first();
        if ($penghuni && Auth::guard('penghuni')->attempt($credentials, $remember)) {
            if ($penghuni->status_akun !== 'aktif') {
                Auth::guard('penghuni')->logout();

                return back()->withErrors([
                    'email' => 'Akun Penghuni Anda belum aktif. Menunggu konfirmasi/persetujuan dari Admin Kos.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('penghuni.beranda'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    /** Tampilkan halaman pendaftaran Admin Kos. */
    public function showRegisterForm(Request $request): View
    {
        $googleData = $request->session()->get('google_register_data');
        $defaultRole = in_array($request->query('role'), ['admin_kos', 'penghuni'], true)
            ? $request->query('role')
            : 'penghuni';
        $selectedKamarId = $request->query('kamar');

        $kosList = Kos::with([
            'kamar' => fn ($q) => $q->where('status', 'tersedia')->orderBy('nama_kamar'),
            'durasiSewa',
        ])
            ->whereHas('kamar', fn ($q) => $q->where('status', 'tersedia'))
            ->orderBy('nama_kos')
            ->get();

        return view('auth.register', compact(
            'googleData',
            'defaultRole',
            'selectedKamarId',
            'kosList'
        ));
    }

    /** Simpan pendaftaran akun baru (Admin Kos langsung aktif uji coba 1 bulan). */
    public function register(Request $request): RedirectResponse
    {
        $googleData = $request->session()->get('google_register_data');
        $role = $request->input('role', 'penghuni');

        if (! in_array($role, ['admin_kos', 'penghuni'], true)) {
            return back()->withErrors(['email' => 'Pilihan jenis akun tidak valid.'])->withInput();
        }

        if ($googleData && ! empty($googleData['email'])) {
            $request->merge(['email' => $googleData['email']]);
        }

        $emailToCheck = strtolower(trim((string) $request->input('email')));
        if (
            AdminSuper::where('email', $emailToCheck)->exists()
            || AdminKos::where('email', $emailToCheck)->exists()
            || Penghuni::where('email', $emailToCheck)->exists()
        ) {
            return back()->withErrors([
                'email' => 'Alamat email tersebut sudah terdaftar. Silakan langsung masuk ke akun Anda.',
            ])->withInput();
        }

        $passwordRule = $googleData
            ? ['nullable', 'string', 'min:6', 'confirmed']
            : ['required', 'string', 'min:6', 'confirmed'];

        if ($role === 'admin_kos') {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100'],
                'no_hp' => ['required', 'string', 'max:20'],
                'nama_kos' => ['required', 'string', 'max:150'],
                'alamat_kos' => ['required', 'string', 'max:500'],
                'password' => $passwordRule,
            ], [
                'nama.required' => 'Nama lengkap pemilik/pengelola wajib diisi.',
                'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi.',
                'nama_kos.required' => 'Nama properti kos wajib diisi.',
                'alamat_kos.required' => 'Alamat lengkap kos wajib diisi.',
                'password.required' => 'Kata sandi wajib diisi.',
                'password.min' => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]);

            $plainPassword = ! empty($validated['password']) ? $validated['password'] : Str::random(32);

            DB::transaction(function () use ($validated, $googleData, $plainPassword) {
                $admin = AdminKos::create([
                    'nama' => $validated['nama'],
                    'email' => strtolower(trim($validated['email'])),
                    'google_id' => $googleData['google_id'] ?? null,
                    'avatar' => $googleData['avatar'] ?? null,
                    'password' => $plainPassword,
                    'no_hp' => $validated['no_hp'],
                    'status_akun' => 'pending',
                    'trial_ends_at' => null,
                ]);

                Kos::create([
                    'id_admin_kos' => $admin->id_admin_kos,
                    'nama_kos' => $validated['nama_kos'],
                    'alamat' => $validated['alamat_kos'],
                ]);

                $adminSuper = AdminSuper::first();
                if ($adminSuper) {
                    Notifikasi::create([
                        'id_admin_super' => $adminSuper->id_admin_super,
                        'id_admin_kos' => $admin->id_admin_kos,
                        'judul' => 'Registrasi Mitra Baru (Menunggu Konfirmasi)',
                        'pesan' => "Mitra {$admin->nama} mendaftarkan properti {$validated['nama_kos']} (Uji Coba 1 Bulan) dan menunggu konfirmasi dari Super Admin.",
                        'tanggal' => now(),
                        'status' => 'belum_dibaca',
                    ]);
                }

                return $admin;
            });

            $request->session()->forget('google_register_data');

            return redirect()->route('login')
                ->with('success', 'Pendaftaran Admin Kos berhasil dikirim! Akun Anda (Uji Coba 1 Bulan) sedang menunggu konfirmasi dari Super Admin sebelum dapat masuk.');
        }

        // Role: Penghuni (Wajib konfirmasi Admin Kos terlebih dahulu)
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'pekerjaan' => ['nullable', 'string', 'max:50'],
            'instansi' => ['nullable', 'string', 'max:150'],
            'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'id_kamar' => ['required', 'exists:tb_kamar,id_kamar'],
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:60'],
            'midtrans_order_id' => ['nullable', 'string', 'max:100'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'bukti_pembayaran' => ['required_without:midtrans_order_id', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'password' => $passwordRule,
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'id_kamar.required' => 'Silakan pilih kos dan kamar yang ingin ditempati.',
            'tanggal_masuk.after_or_equal' => 'Tanggal mulai masuk minimal hari ini.',
            'bukti_pembayaran.required_without' => 'Selesaikan pembayaran via Midtrans Gateway atau unggah bukti pembayaran.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 4MB.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $kamar = Kamar::with('kos.durasiSewa')->findOrFail($validated['id_kamar']);
        if ($kamar->status !== 'tersedia') {
            return back()->withErrors([
                'id_kamar' => 'Maaf, kamar yang dipilih baru saja terisi. Silakan pilih kamar lain.',
            ])->withInput();
        }

        $durasiBulan = (int) $validated['durasi_bulan'];
        $durasiMatch = $kamar->kos->durasiSewa->firstWhere('jumlah_bulan', $durasiBulan);
        $diskonPersen = $durasiMatch ? (int) $durasiMatch->diskon_persen : ($durasiBulan === 12 ? 10 : ($durasiBulan === 6 ? 5 : 0));
        $hargaPokok = (float) $kamar->harga * $durasiBulan;
        $potongan = $hargaPokok * ($diskonPersen / 100);
        $biayaLayanan = (float) ($kamar->kos->biaya_layanan ?? 25000);
        $depositKamar = (float) ($kamar->kos->deposit_kamar ?? 250000);
        $totalTagihan = ($hargaPokok - $potongan) + $biayaLayanan + $depositKamar;

        $ktpPath = $request->hasFile('foto_ktp')
            ? $request->file('foto_ktp')->store('ktp', 'public')
            : null;
        $midtransOrderId = trim((string) ($validated['midtrans_order_id'] ?? ''));
        $buktiPembayaranPath = null;
        $metodePembayaran = $validated['metode_pembayaran'] ?? 'Transfer Bank / QRIS';
        $statusPembayaran = 'menunggu_verifikasi';

        if ($midtransOrderId !== '') {
            if (! preg_match('/^KOSIN-BK-'.$kamar->id_kamar.'-/', $midtransOrderId)) {
                return back()->withErrors([
                    'bukti_pembayaran' => 'Order ID Midtrans tidak sesuai dengan kamar yang dipilih.',
                ])->withInput();
            }

            if (Booking::where('bukti_pembayaran', 'midtrans:'.$midtransOrderId)->exists()) {
                return back()->withErrors([
                    'bukti_pembayaran' => 'Order ID Midtrans tersebut sudah pernah digunakan untuk pendaftaran lain.',
                ])->withInput();
            }

            $verifiedOrders = session('midtrans_verified_booking_orders', []);
            if (isset($verifiedOrders[$midtransOrderId])) {
                $paidAmount = (float) ($verifiedOrders[$midtransOrderId]['amount'] ?? 0);
                if ($paidAmount > 0 && $paidAmount + 1 < $totalTagihan) {
                    return back()->withErrors([
                        'bukti_pembayaran' => 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan kamar & durasi yang dipilih.',
                    ])->withInput();
                }
                $buktiPembayaranPath = 'midtrans:'.$midtransOrderId;
                $metodePembayaran = 'Midtrans ('.($verifiedOrders[$midtransOrderId]['payment_type'] ?? 'Gateway').')';
                $statusPembayaran = 'lunas';
            } else {
                $check = PublicMidtransController::verifyOrderStatus($midtransOrderId);
                if (! $check['paid']) {
                    return back()->withErrors([
                        'bukti_pembayaran' => 'Pembayaran Midtrans belum terverifikasi. Silakan selesaikan pembayaran terlebih dahulu.',
                    ])->withInput();
                }
                if ((float) $check['amount'] + 1 < $totalTagihan) {
                    return back()->withErrors([
                        'bukti_pembayaran' => 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan kamar & durasi yang dipilih.',
                    ])->withInput();
                }
                $buktiPembayaranPath = 'midtrans:'.$midtransOrderId;
                $metodePembayaran = 'Midtrans ('.$check['payment_type'].')';
                $statusPembayaran = 'lunas';
            }
        } elseif ($request->hasFile('bukti_pembayaran')) {
            $buktiPembayaranPath = $request->file('bukti_pembayaran')->store('bukti-sewa', 'public');
        }

        $plainPassword = ! empty($validated['password']) ? $validated['password'] : Str::random(32);

        DB::transaction(function () use ($validated, $googleData, $plainPassword, $ktpPath, $buktiPembayaranPath, $metodePembayaran, $statusPembayaran, $kamar, $durasiBulan, $totalTagihan) {
            $penghuni = Penghuni::create([
                'nama' => $validated['nama'],
                'email' => strtolower(trim($validated['email'])),
                'google_id' => $googleData['google_id'] ?? null,
                'avatar' => $googleData['avatar'] ?? null,
                'password' => $plainPassword,
                'no_hp' => $validated['no_hp'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'pekerjaan' => $validated['pekerjaan'] ?? null,
                'instansi' => $validated['instansi'] ?? null,
                'foto_ktp' => $ktpPath,
                'status_akun' => 'pending',
            ]);

            Booking::create([
                'id_kamar' => $kamar->id_kamar,
                'id_penghuni' => $penghuni->id_penghuni,
                'tanggal_booking' => now(),
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'durasi_bulan' => $durasiBulan,
                'total_tagihan' => $totalTagihan,
                'bukti_pembayaran' => $buktiPembayaranPath,
                'metode_pembayaran' => $metodePembayaran,
                'status_pembayaran' => $statusPembayaran,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'menunggu',
            ]);

            Notifikasi::create([
                'id_admin_kos' => $kamar->kos->id_admin_kos,
                'id_penghuni' => $penghuni->id_penghuni,
                'judul' => 'Pendaftaran & Bukti Bayar Penghuni Baru',
                'pesan' => "Calon penghuni {$penghuni->nama} mendaftar kamar {$kamar->nama_kamar} ({$durasiBulan} bulan) beserta bukti pembayaran awal. Konfirmasi untuk mengaktifkan akun & melunaskan tagihan bulan pertama.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        $request->session()->forget('google_register_data');

        return redirect()->route('login')
            ->with('success', 'Pendaftaran & bukti pembayaran bulan pertama berhasil dikirim! Setelah disetujui Admin Kos, akun Anda aktif dan tagihan bulan pertama otomatis Lunas.');
    }

    /** Keluarkan sesi pengguna dari semua guard aktif. */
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

    /** Buat token reset kata sandi dan arahkan ke halaman atur ulang. */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($validated['email']));
        $exists = AdminSuper::where('email', $email)->exists()
            || AdminKos::where('email', $email)->exists()
            || Penghuni::where('email', $email)->exists();

        if (! $exists) {
            return back()->withErrors([
                'email' => 'Alamat email tersebut tidak terdaftar di sistem kami.',
            ])->onlyInput('email');
        }

        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => hash('sha256', $token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);
        Log::info("Reset password link for {$email}: {$resetUrl}");

        return redirect()->route('password.reset', ['token' => $token, 'email' => $email])
            ->with('info', 'Tautan pemulihan terverifikasi. Silakan buat kata sandi baru Anda di bawah ini.');
    }

    /** Tampilkan form atur ulang kata sandi baru. */
    public function showResetForm(Request $request, string $token): View
    {
        $email = (string) $request->query('email', '');

        return view('auth.reset-password', compact('token', 'email'));
    }

    /** Simpan kata sandi baru setelah token tervalidasi. */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record || ! hash_equals($record->token, hash('sha256', $validated['token']))) {
            return back()->withErrors(['email' => 'Token reset kata sandi tidak valid atau sudah kedaluwarsa.']);
        }

        $user = AdminSuper::where('email', $email)->first()
            ?? AdminKos::where('email', $email)->first()
            ?? Penghuni::where('email', $email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Akun dengan email tersebut tidak ditemukan.']);
        }

        $user->update(['password' => $validated['password']]);
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}
