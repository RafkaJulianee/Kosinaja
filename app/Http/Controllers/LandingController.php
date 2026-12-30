<?php

namespace App\Http\Controllers;

use App\Models\AdminKos;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use App\Models\Penghuni;
use App\Models\UlasanKos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LandingController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $query = Kos::with(['adminKos', 'kamar' => function ($q) {
            $q->where('status', 'tersedia');
        }, 'fasilitas']);

        if (Cache::remember('kosin_schema_tb_ulasan_kos', 600, fn () => Schema::hasTable('tb_ulasan_kos'))) {
            $query->withAvg('ulasan', 'rating')->withCount('ulasan');
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kos', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $kosList = $query->latest()->paginate(10);
        $paketList = PaketLangganan::withCount([
            'langganan as aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderBy('harga')->get();

        $totalPenghuniAktif = Penghuni::where('status_akun', 'aktif')->count();
        $totalMitraKos = AdminKos::where('status_akun', 'aktif')->count();
        $totalKamarTersedia = Kamar::where('status', 'tersedia')->count();

        return view('public.landing', compact(
            'kosList',
            'paketList',
            'totalPenghuniAktif',
            'totalMitraKos',
            'totalKamarTersedia'
        ));
    }

    /** Tampilkan halaman detail properti kos untuk publik. */
    public function detailKos(?Kos $kos = null): View
    {
        $kos = $kos ?? Kos::latest()->first();

        $ulasanList = collect();
        $ratingAvg = 0.0;
        $ulasanCount = 0;
        $canReview = false;
        $existingReview = null;

        if ($kos) {
            $kos->load(['adminKos', 'kamar.fotoKamar', 'fasilitas', 'peraturan', 'durasiSewa']);

            if (Cache::remember('kosin_schema_tb_ulasan_kos', 600, fn () => Schema::hasTable('tb_ulasan_kos'))) {
                $ulasanList = UlasanKos::with('penghuni')
                    ->where('id_kos', $kos->id_kos)
                    ->latest()
                    ->get();
                $ulasanCount = $ulasanList->count();
                $ratingAvg = $ulasanCount > 0 ? round((float) $ulasanList->avg('rating'), 1) : 0.0;

                if (Auth::guard('penghuni')->check()) {
                    $penghuniId = Auth::guard('penghuni')->id();
                    $canReview = Booking::where('id_penghuni', $penghuniId)
                        ->whereHas('kamar', fn ($q) => $q->where('id_kos', $kos->id_kos))
                        ->exists();
                    $existingReview = $ulasanList->firstWhere('id_penghuni', $penghuniId);
                }
            }
        }

        return view('public.detail-kos', compact(
            'kos',
            'ulasanList',
            'ratingAvg',
            'ulasanCount',
            'canReview',
            'existingReview'
        ));
    }

    /** Simpan atau perbarui ulasan kos oleh penghuni yang terdaftar di kos tersebut. */
    public function storeUlasan(Request $request, Kos $kos): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();

        $hasBooking = Booking::where('id_penghuni', $penghuni->id_penghuni)
            ->whereHas('kamar', fn ($q) => $q->where('id_kos', $kos->id_kos))
            ->exists();

        if (! $hasBooking) {
            return back()->with('error', 'Ulasan hanya dapat dikirim oleh penghuni yang terdaftar pada kos ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'komentar.required' => 'Tulis ulasan Anda terlebih dahulu.',
            'komentar.min' => 'Ulasan minimal 5 karakter.',
        ]);

        UlasanKos::updateOrCreate(
            [
                'id_kos' => $kos->id_kos,
                'id_penghuni' => $penghuni->id_penghuni,
            ],
            [
                'rating' => (int) $validated['rating'],
                'komentar' => $validated['komentar'],
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan dan rating Anda berhasil disimpan.');
    }

    /** Tampilkan halaman detail kamar kos untuk publik. */
    public function detailKamar(Kamar $kamar): View
    {
        $kamar->load(['kos.adminKos', 'kos.fasilitas', 'kos.peraturan', 'kos.durasiSewa', 'fotoKamar']);

        return view('public.detail-kamar', compact('kamar'));
    }

    /** Tampilkan formulir pengajuan sewa kamar. */
    public function showBookingForm(?Kamar $kamar = null): View
    {
        $kamar = $kamar ?? Kamar::latest()->first();

        if ($kamar) {
            $kamar->load(['kos.adminKos', 'kos.fasilitas', 'kos.peraturan', 'kos.durasiSewa', 'fotoKamar']);
        }

        return view('public.booking-kamar', compact('kamar'));
    }

    /** Simpan pengajuan booking kamar dan buat akun penghuni. */
    public function storeBooking(Request $request, Kamar $kamar): RedirectResponse
    {
        if ($kamar->status !== 'tersedia') {
            return back()->withInput()->with('error', 'Maaf, kamar ini sedang tidak tersedia.');
        }

        $penghuniAuth = Auth::guard('penghuni')->user();
        $googleData = $request->session()->get('google_register_data');

        $rules = [
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:60'],
            'midtrans_order_id' => ['nullable', 'string', 'max:100'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'bukti_pembayaran' => ['required_without:midtrans_order_id', 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];

        if (! $penghuniAuth) {
            if ($googleData && ! empty($googleData['email'])) {
                $request->merge(['email' => $googleData['email']]);
            }

            if ($request->filled('no_wa')) {
                $request->merge([
                    'no_wa' => preg_replace('/[\s\-]+/', '', (string) $request->input('no_wa')),
                ]);
            }

            $rules = array_merge($rules, [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100', 'unique:tb_penghuni,email'],
                'password' => $googleData ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'],
                'no_wa' => ['required', 'regex:/^(\+62|62|0)?8[1-9][0-9]{7,11}$/'],
                'jenis_kelamin' => ['nullable', 'in:L,P'],
                'pekerjaan' => ['nullable', 'string', 'max:50'],
                'instansi' => ['nullable', 'string', 'max:150'],
                'foto_ktp' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            ]);
        }

        $validated = $request->validate($rules, [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email login wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'no_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'no_wa.regex' => 'Format nomor WhatsApp tidak valid. Contoh: 81234567890 atau 081234567890.',
            'tanggal_masuk.after_or_equal' => 'Tanggal mulai masuk minimal hari ini.',
            'bukti_pembayaran.required_without' => 'Selesaikan pembayaran via Midtrans Gateway atau unggah bukti pembayaran.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'bukti_pembayaran.max' => 'Ukuran file bukti pembayaran maksimal 4MB.',
            'foto_ktp.max' => 'Ukuran file KTP maksimal 2MB.',
        ]);

        $kamar->load('kos.durasiSewa');
        $durasiBulan = (int) $validated['durasi_bulan'];
        $durasiMatch = $kamar->kos->durasiSewa->firstWhere('jumlah_bulan', $durasiBulan);
        $diskonPersen = $durasiMatch ? (int) $durasiMatch->diskon_persen : ($durasiBulan === 12 ? 10 : ($durasiBulan === 6 ? 5 : 0));

        $hargaPokok = (float) $kamar->harga * $durasiBulan;
        $potongan = $hargaPokok * ($diskonPersen / 100);
        $biayaLayanan = (float) ($kamar->kos->biaya_layanan ?? 25000);
        $depositKamar = (float) ($kamar->kos->deposit_kamar ?? 250000);
        $totalTagihan = ($hargaPokok - $potongan) + $biayaLayanan + $depositKamar;

        $ktpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $ktpPath = $request->file('foto_ktp')->store('ktp', 'public');
        }

        $midtransOrderId = trim((string) ($validated['midtrans_order_id'] ?? ''));
        $buktiPembayaranPath = null;
        $metodePembayaran = $validated['metode_pembayaran'] ?? 'Transfer Bank / QRIS';
        $statusPembayaran = 'menunggu_verifikasi';

        if ($midtransOrderId !== '') {
            if (! preg_match('/^KOSIN-BK-'.$kamar->id_kamar.'-/', $midtransOrderId)) {
                return back()->withInput()->with('error', 'Order ID Midtrans tidak sesuai dengan kamar yang dipilih.');
            }

            if (Booking::where('bukti_pembayaran', 'midtrans:'.$midtransOrderId)->exists()) {
                return back()->withInput()->with('error', 'Order ID Midtrans tersebut sudah pernah digunakan untuk booking lain.');
            }

            $verifiedOrders = session('midtrans_verified_booking_orders', []);
            if (isset($verifiedOrders[$midtransOrderId])) {
                $paidAmount = (float) ($verifiedOrders[$midtransOrderId]['amount'] ?? 0);
                if ($paidAmount > 0 && $paidAmount + 1 < $totalTagihan) {
                    return back()->withInput()->with('error', 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan kamar & durasi yang dipilih.');
                }
                $buktiPembayaranPath = 'midtrans:'.$midtransOrderId;
                $metodePembayaran = 'Midtrans ('.($verifiedOrders[$midtransOrderId]['payment_type'] ?? 'Gateway').')';
                $statusPembayaran = 'lunas';
            } else {
                $check = PublicMidtransController::verifyOrderStatus($midtransOrderId);
                if (! $check['paid']) {
                    return back()->withInput()->with('error', 'Pembayaran Midtrans belum terverifikasi. Silakan selesaikan pembayaran terlebih dahulu.');
                }
                if ((float) $check['amount'] + 1 < $totalTagihan) {
                    return back()->withInput()->with('error', 'Nominal pembayaran Midtrans tidak sesuai dengan total tagihan kamar & durasi yang dipilih.');
                }
                $buktiPembayaranPath = 'midtrans:'.$midtransOrderId;
                $metodePembayaran = 'Midtrans ('.$check['payment_type'].')';
                $statusPembayaran = 'lunas';
            }
        } elseif ($request->hasFile('bukti_pembayaran')) {
            $buktiPembayaranPath = $request->file('bukti_pembayaran')->store('bukti-sewa', 'public');
        }

        DB::transaction(function () use ($validated, $kamar, $penghuniAuth, $googleData, $durasiBulan, $totalTagihan, $ktpPath, $buktiPembayaranPath, $metodePembayaran, $statusPembayaran) {
            $noHp = $validated['no_wa'] ?? ($penghuniAuth->no_hp ?? '-');
            if (! str_starts_with($noHp, '+') && ! str_starts_with($noHp, '0')) {
                $noHp = '+62'.ltrim($noHp, '0');
            }

            $penghuni = $penghuniAuth ?? Penghuni::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'google_id' => $googleData['google_id'] ?? null,
                'avatar' => $googleData['avatar'] ?? null,
                'password' => ! empty($validated['password']) ? $validated['password'] : Str::random(32),
                'no_hp' => $noHp,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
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
                'judul' => 'Pengajuan Booking & Bukti Bayar Baru',
                'pesan' => "Calon penghuni {$penghuni->nama} mengajukan sewa {$kamar->nama_kamar} ({$durasiBulan} bulan) beserta bukti pembayaran awal.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        if (! $penghuniAuth) {
            $request->session()->put('pending_verification_info', [
                'role' => 'penghuni',
                'nama' => $validated['nama'] ?? null,
                'email' => $validated['email'] ?? null,
            ]);

            return redirect()->route('auth.pending-verification');
        }

        return back()->with('success', 'Pengajuan sewa & bukti pembayaran bulan pertama berhasil dikirim! Menunggu verifikasi Admin Kos.');
    }
}
