<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicMidtransController;
use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Langganan;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use App\Models\PengaturanPlatform;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
                $request->session()->put('pending_verification_info', [
                    'role' => 'admin_kos',
                    'nama' => $adminKos->nama,
                    'email' => $adminKos->email,
                ]);

                return redirect()->route('auth.pending-verification');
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
                if ($penghuni->status_akun === 'pending') {
                    $request->session()->put('pending_verification_info', [
                        'role' => 'penghuni',
                        'nama' => $penghuni->nama,
                        'email' => $penghuni->email,
                    ]);

                    return redirect()->route('auth.pending-verification');
                }

                return back()->withErrors([
                    'email' => 'Akun Penghuni Anda sedang tidak aktif. Hubungi Admin Kos untuk informasi lebih lanjut.',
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
        $selectedPaketId = $request->query('paket');
        $paketList = PaketLangganan::orderBy('harga')->get();
        $pengaturanPlatform = PengaturanPlatform::first();

        $kosList = Kos::with([
            'adminKos',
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
            'selectedPaketId',
            'paketList',
            'pengaturanPlatform',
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
                'no_hp' => ['required', 'regex:/^(\+62|62|0)8[1-9][0-9]{7,11}$/'],
                'nama_kos' => ['required', 'string', 'max:150'],
                'alamat_kos' => ['required', 'string', 'max:500'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'id_paket' => ['nullable', 'exists:tb_paket_langganan,id_paket'],
                'bukti_pembayaran_paket' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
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

            $selectedPaket = ! empty($validated['id_paket'])
                ? PaketLangganan::find($validated['id_paket'])
                : null;
            $buktiPaketPath = null;
            if ($selectedPaket && (float) $selectedPaket->harga > 0) {
                if (! $request->hasFile('bukti_pembayaran_paket')) {
                    return back()->withErrors([
                        'bukti_pembayaran_paket' => 'Unggah bukti pembayaran untuk mengaktifkan paket '.$selectedPaket->nama_paket.'.',
                    ])->withInput();
                }
                $buktiPaketPath = $request->file('bukti_pembayaran_paket')->store('bukti-langganan', 'public');
            }

            $plainPassword = ! empty($validated['password']) ? $validated['password'] : Str::random(32);
            $payload = [
                'role' => 'admin_kos',
                'nama' => $validated['nama'],
                'email' => strtolower(trim($validated['email'])),
                'google_id' => $googleData['google_id'] ?? null,
                'avatar' => $googleData['avatar'] ?? null,
                'password' => $plainPassword,
                'no_hp' => $validated['no_hp'],
                'nama_kos' => $validated['nama_kos'],
                'alamat_kos' => $validated['alamat_kos'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'id_paket' => $selectedPaket?->id_paket,
                'bukti_pembayaran_paket' => $buktiPaketPath,
            ];

            if (! $googleData) {
                return $this->startRegisterOtp($request, $payload);
            }

            $this->finalizeAdminKosRegistration($payload);
            $request->session()->forget('google_register_data');
            $request->session()->put('pending_verification_info', [
                'role' => 'admin_kos',
                'nama' => $payload['nama'],
                'email' => $payload['email'],
            ]);

            return redirect()->route('auth.pending-verification');
        }

        // Role: Penghuni (Wajib konfirmasi Admin Kos terlebih dahulu)
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[1-9][0-9]{7,11}$/'],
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
            'bukti_pembayaran.required_without' => 'Silakan unggah bukti pembayaran transfer atau QRIS terlebih dahulu.',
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

        $payload = [
            'role' => 'penghuni',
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
            'id_kamar' => $kamar->id_kamar,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'durasi_bulan' => $durasiBulan,
            'total_tagihan' => $totalTagihan,
            'bukti_pembayaran' => $buktiPembayaranPath,
            'metode_pembayaran' => $metodePembayaran,
            'status_pembayaran' => $statusPembayaran,
            'catatan' => $validated['catatan'] ?? null,
        ];

        if (! $googleData) {
            return $this->startRegisterOtp($request, $payload);
        }

        $this->finalizePenghuniRegistration($payload);
        $request->session()->forget('google_register_data');
        $request->session()->put('pending_verification_info', [
            'role' => 'penghuni',
            'nama' => $payload['nama'],
            'email' => $payload['email'],
        ]);

        return redirect()->route('auth.pending-verification');
    }

    /** Tampilkan halaman verifikasi OTP email pendaftaran. */
    public function showVerifyOtpForm(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('pending_register_otp');
        if (! $pending || empty($pending['payload']['email'])) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi OTP tidak ditemukan. Silakan daftar kembali.');
        }

        return view('auth.verify-otp', [
            'email' => $pending['payload']['email'],
            'role' => $pending['payload']['role'] ?? 'penghuni',
            'expiresAt' => $pending['expires_at'] ?? null,
            'mailIsLog' => config('mail.default') === 'log',
        ]);
    }

    /** Verifikasi kode OTP 6 digit lalu selesaikan pembuatan akun. */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP.',
            'otp.digits' => 'Kode OTP harus berupa 6 angka.',
        ]);

        $pending = $request->session()->get('pending_register_otp');
        if (! $pending || empty($pending['payload'])) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi OTP telah berakhir. Silakan daftar kembali.');
        }

        if (now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Klik "Kirim Ulang Kode OTP".']);
        }

        $attempts = (int) ($pending['attempts'] ?? 0);
        if ($attempts >= 5) {
            $request->session()->forget('pending_register_otp');

            return redirect()->route('register')
                ->withErrors(['email' => 'Terlalu banyak percobaan OTP salah. Silakan daftar ulang.']);
        }

        if (! Hash::check($request->string('otp')->toString(), (string) $pending['otp_hash'])) {
            $pending['attempts'] = $attempts + 1;
            $request->session()->put('pending_register_otp', $pending);

            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai. Sisa percobaan: '.(5 - $pending['attempts']).'.']);
        }

        $payload = $pending['payload'];
        $email = strtolower(trim((string) $payload['email']));
        if (
            AdminSuper::where('email', $email)->exists()
            || AdminKos::where('email', $email)->exists()
            || Penghuni::where('email', $email)->exists()
        ) {
            $request->session()->forget('pending_register_otp');

            return redirect()->route('login')
                ->with('error', 'Alamat email tersebut sudah terdaftar. Silakan langsung masuk.');
        }

        $role = ($payload['role'] ?? '') === 'admin_kos' ? 'admin_kos' : 'penghuni';
        if ($role === 'admin_kos') {
            $this->finalizeAdminKosRegistration($payload);
        } else {
            $this->finalizePenghuniRegistration($payload);
        }

        $request->session()->forget('pending_register_otp');
        $request->session()->put('pending_verification_info', [
            'role' => $role,
            'nama' => $payload['nama'] ?? null,
            'email' => $payload['email'] ?? null,
        ]);

        return redirect()->route('auth.pending-verification');
    }

    /** Tampilkan halaman status menunggu konfirmasi akun (Admin Kos & Penghuni). */
    public function showPendingVerification(Request $request): View|RedirectResponse
    {
        $pendingInfo = $request->session()->get('pending_verification_info', []);
        $email = strtolower(trim((string) ($pendingInfo['email'] ?? '')));
        $role = $pendingInfo['role'] ?? 'penghuni';

        if ($email !== '') {
            $account = $role === 'admin_kos'
                ? AdminKos::where('email', $email)->first()
                : Penghuni::where('email', $email)->first();

            if ($account && $account->status_akun === 'aktif') {
                $request->session()->forget('pending_verification_info');

                return redirect()->route('login')
                    ->with('success', 'Akun Anda sudah dikonfirmasi dan aktif! Silakan masuk.');
            }
        }

        return view('auth.menunggu-konfirmasi', compact('pendingInfo'));
    }

    /** Kirim ulang kode OTP baru ke email pendaftaran. */
    public function resendOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_register_otp');
        if (! $pending || empty($pending['payload'])) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi OTP tidak ditemukan. Silakan daftar kembali.');
        }

        $this->dispatchOtpToSession($request, $pending['payload']);

        return back()->with('success', 'Kode OTP baru telah dikirim ke '.$pending['payload']['email'].'.');
    }

    /** Mulai alur verifikasi OTP email untuk pendaftaran non-Google. */
    private function startRegisterOtp(Request $request, array $payload): RedirectResponse
    {
        $this->dispatchOtpToSession($request, $payload);

        return redirect()->route('register.otp.form')
            ->with('success', 'Kode OTP 6 digit telah dikirim ke '.$payload['email'].'. Berlaku selama 10 menit.');
    }

    /** Generate OTP baru, simpan hash di session, dan kirim lewat Mailer. */
    private function dispatchOtpToSession(Request $request, array $payload): void
    {
        $otp = (string) random_int(100000, 999999);
        $request->session()->put('pending_register_otp', [
            'payload' => $payload,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        try {
            Mail::send('emails.otp', [
                'subjectLine' => 'Kode OTP Verifikasi Email - Kosin Aja',
                'badge' => 'Verifikasi Pendaftaran',
                'nama' => $payload['nama'],
                'intro' => 'Gunakan kode OTP berikut untuk menyelesaikan verifikasi email pendaftaran akun Kosin Aja Anda:',
                'otp' => $otp,
            ], function ($message) use ($payload) {
                $message->to($payload['email'])
                    ->subject('Kode OTP Verifikasi Email - Kosin Aja');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim OTP email pendaftaran: '.$e->getMessage(), [
                'email' => $payload['email'],
            ]);
        }

        if (config('mail.default') === 'log') {
            Log::info("[KosinAja OTP] Email: {$payload['email']} | Kode OTP: {$otp}");
        }
    }

    /** Simpan pendaftaran Admin Kos ke database. */
    private function finalizeAdminKosRegistration(array $payload): void
    {
        DB::transaction(function () use ($payload) {
            $admin = AdminKos::create([
                'nama' => $payload['nama'],
                'email' => $payload['email'],
                'google_id' => $payload['google_id'] ?? null,
                'avatar' => $payload['avatar'] ?? null,
                'password' => $payload['password'],
                'no_hp' => $payload['no_hp'],
                'status_akun' => 'pending',
                'trial_ends_at' => null,
            ]);

            Kos::create([
                'id_admin_kos' => $admin->id_admin_kos,
                'nama_kos' => $payload['nama_kos'],
                'alamat' => $payload['alamat_kos'],
                'latitude' => $payload['latitude'] ?? null,
                'longitude' => $payload['longitude'] ?? null,
            ]);

            $selectedPaket = ! empty($payload['id_paket'])
                ? PaketLangganan::find($payload['id_paket'])
                : null;
            $isPaidPaket = $selectedPaket && (float) $selectedPaket->harga > 0;

            if ($isPaidPaket) {
                $durasiHari = max(1, (int) ($selectedPaket->durasi_hari ?? 30));
                $langganan = Langganan::create([
                    'id_admin_kos' => $admin->id_admin_kos,
                    'id_paket' => $selectedPaket->id_paket,
                    'tanggal_mulai' => today(),
                    'tanggal_berakhir' => today()->addDays($durasiHari),
                    'status' => 'pending',
                ]);

                PembayaranLangganan::create([
                    'id_langganan' => $langganan->id_langganan,
                    'id_admin_super' => null,
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $selectedPaket->harga,
                    'bukti_pembayaran' => $payload['bukti_pembayaran_paket'] ?? null,
                    'status' => 'menunggu_verifikasi',
                ]);
            }

            $adminSuper = AdminSuper::first();
            if ($adminSuper) {
                $paketLabel = $isPaidPaket
                    ? "Paket {$selectedPaket->nama_paket} (bukti pembayaran terunggah)"
                    : 'Uji Coba 1 Bulan';
                Notifikasi::create([
                    'id_admin_super' => $adminSuper->id_admin_super,
                    'id_admin_kos' => $admin->id_admin_kos,
                    'judul' => 'Registrasi Mitra Baru (Menunggu Konfirmasi)',
                    'pesan' => "Mitra {$admin->nama} mendaftarkan properti {$payload['nama_kos']} ({$paketLabel}) dan menunggu konfirmasi dari Super Admin.",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });
    }

    /** Simpan pendaftaran Penghuni & booking awalnya ke database. */
    private function finalizePenghuniRegistration(array $payload): void
    {
        $kamar = Kamar::with('kos')->findOrFail($payload['id_kamar']);

        DB::transaction(function () use ($payload, $kamar) {
            $penghuni = Penghuni::create([
                'nama' => $payload['nama'],
                'email' => $payload['email'],
                'google_id' => $payload['google_id'] ?? null,
                'avatar' => $payload['avatar'] ?? null,
                'password' => $payload['password'],
                'no_hp' => $payload['no_hp'],
                'jenis_kelamin' => $payload['jenis_kelamin'],
                'pekerjaan' => $payload['pekerjaan'] ?? null,
                'instansi' => $payload['instansi'] ?? null,
                'foto_ktp' => $payload['foto_ktp'] ?? null,
                'status_akun' => 'pending',
            ]);

            Booking::create([
                'id_kamar' => $kamar->id_kamar,
                'id_penghuni' => $penghuni->id_penghuni,
                'tanggal_booking' => now(),
                'tanggal_masuk' => $payload['tanggal_masuk'],
                'durasi_bulan' => $payload['durasi_bulan'],
                'total_tagihan' => $payload['total_tagihan'],
                'bukti_pembayaran' => $payload['bukti_pembayaran'] ?? null,
                'metode_pembayaran' => $payload['metode_pembayaran'] ?? null,
                'status_pembayaran' => $payload['status_pembayaran'] ?? 'menunggu_verifikasi',
                'catatan' => $payload['catatan'] ?? null,
                'status' => 'menunggu',
            ]);

            Notifikasi::create([
                'id_admin_kos' => $kamar->kos->id_admin_kos,
                'id_penghuni' => $penghuni->id_penghuni,
                'judul' => 'Pendaftaran & Bukti Bayar Penghuni Baru',
                'pesan' => "Calon penghuni {$penghuni->nama} mendaftar kamar {$kamar->nama_kamar} ({$payload['durasi_bulan']} bulan) beserta bukti pembayaran awal. Konfirmasi untuk mengaktifkan akun & melunaskan tagihan bulan pertama.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });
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

    /** Kirim kode OTP 6 digit ke email untuk verifikasi reset kata sandi. */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = AdminSuper::where('email', $email)->first()
            ?? AdminKos::where('email', $email)->first()
            ?? Penghuni::where('email', $email)->first();

        if (! $user) {
            return redirect()->route('login')
                ->with('success', 'Jika alamat email tersebut terdaftar, kode OTP reset kata sandi telah dikirim.');
        }

        $this->dispatchResetOtpToSession($request, $email, (string) ($user->nama ?? 'Pengguna'));

        return redirect()->route('password.otp.form')
            ->with('success', 'Kode OTP reset kata sandi telah dikirim ke '.$email.'. Berlaku selama 10 menit.');
    }

    /** Tampilkan halaman verifikasi OTP reset kata sandi. */
    public function showResetOtpForm(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('pending_reset_otp');
        if (! $pending || empty($pending['email'])) {
            return redirect()->route('login')
                ->with('error', 'Sesi OTP reset kata sandi tidak ditemukan. Silakan ajukan ulang.');
        }

        return view('auth.verify-otp', [
            'email' => $pending['email'],
            'expiresAt' => $pending['expires_at'] ?? null,
            'mailIsLog' => config('mail.default') === 'log',
            'badge' => 'Reset Kata Sandi',
            'heading' => 'Verifikasi Kode OTP',
            'verifyRoute' => route('password.otp.verify'),
            'resendRoute' => route('password.otp.resend'),
            'backRoute' => route('login'),
            'backLabel' => 'Kembali ke Login',
            'buttonText' => 'Verifikasi & Lanjut Ganti Sandi',
        ]);
    }

    /** Verifikasi kode OTP reset kata sandi lalu buat token reset. */
    public function verifyResetOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan 6 digit kode OTP.',
            'otp.digits' => 'Kode OTP harus berupa 6 angka.',
        ]);

        $pending = $request->session()->get('pending_reset_otp');
        if (! $pending || empty($pending['email'])) {
            return redirect()->route('login')
                ->with('error', 'Sesi OTP reset kata sandi telah berakhir. Silakan ajukan ulang.');
        }

        if (now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Klik "Kirim Ulang Kode OTP".']);
        }

        $attempts = (int) ($pending['attempts'] ?? 0);
        if ($attempts >= 5) {
            $request->session()->forget('pending_reset_otp');

            return redirect()->route('login')
                ->withErrors(['email' => 'Terlalu banyak percobaan OTP salah. Silakan ajukan reset kata sandi ulang.']);
        }

        if (! Hash::check($request->string('otp')->toString(), (string) $pending['otp_hash'])) {
            $pending['attempts'] = $attempts + 1;
            $request->session()->put('pending_reset_otp', $pending);

            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai. Sisa percobaan: '.(5 - $pending['attempts']).'.']);
        }

        $email = $pending['email'];
        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => hash('sha256', $token),
                'created_at' => now(),
            ]
        );

        $request->session()->forget('pending_reset_otp');

        return redirect()->route('password.reset', ['token' => $token, 'email' => $email])
            ->with('info', 'Kode OTP terverifikasi! Silakan buat kata sandi baru Anda di bawah ini.');
    }

    /** Kirim ulang kode OTP reset kata sandi. */
    public function resendResetOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_reset_otp');
        if (! $pending || empty($pending['email'])) {
            return redirect()->route('login')
                ->with('error', 'Sesi OTP reset kata sandi tidak ditemukan. Silakan ajukan ulang.');
        }

        $this->dispatchResetOtpToSession($request, $pending['email'], (string) ($pending['nama'] ?? 'Pengguna'));

        return back()->with('success', 'Kode OTP baru telah dikirim ke '.$pending['email'].'.');
    }

    /** Generate OTP reset kata sandi, simpan hash di session, dan kirim via Mailer. */
    private function dispatchResetOtpToSession(Request $request, string $email, string $nama): void
    {
        $otp = (string) random_int(100000, 999999);
        $request->session()->put('pending_reset_otp', [
            'email' => $email,
            'nama' => $nama,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        try {
            Mail::send('emails.otp', [
                'subjectLine' => 'Kode OTP Reset Kata Sandi - Kosin Aja',
                'badge' => 'Reset Kata Sandi',
                'nama' => $nama,
                'intro' => 'Gunakan kode OTP berikut untuk mengatur ulang kata sandi akun Kosin Aja Anda:',
                'otp' => $otp,
            ], function ($message) use ($email) {
                $message->to($email)
                    ->subject('Kode OTP Reset Kata Sandi - Kosin Aja');
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim OTP reset kata sandi: '.$e->getMessage(), ['email' => $email]);
        }

        if (config('mail.default') === 'log') {
            Log::info("[KosinAja Reset OTP] Email: {$email} | Kode OTP: {$otp}");
        }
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
