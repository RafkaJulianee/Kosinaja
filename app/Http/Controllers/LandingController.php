<?php

namespace App\Http\Controllers;

use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Langganan;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kos', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $kosList = $query->latest()->paginate(12);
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

        if ($kos) {
            $kos->load(['adminKos', 'kamar.fotoKamar', 'fasilitas', 'peraturan', 'durasiSewa']);
        }

        return view('public.detail-kos', compact('kos'));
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
            $kamar->load(['kos.fasilitas', 'kos.peraturan', 'kos.durasiSewa', 'fotoKamar']);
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
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];

        if (! $penghuniAuth) {
            if ($googleData && ! empty($googleData['email'])) {
                $request->merge(['email' => $googleData['email']]);
            }

            $rules = array_merge($rules, [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100', 'unique:tb_penghuni,email'],
                'password' => $googleData ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'],
                'no_wa' => ['required', 'string', 'max:20'],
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
            'tanggal_masuk.after_or_equal' => 'Tanggal mulai masuk minimal hari ini.',
            'foto_ktp.max' => 'Ukuran file KTP maksimal 2MB.',
        ]);

        $kamar->load('kos.durasiSewa');
        $durasiBulan = (int) $validated['durasi_bulan'];
        $durasiMatch = $kamar->kos->durasiSewa->firstWhere('jumlah_bulan', $durasiBulan);
        $diskonPersen = $durasiMatch ? (int) $durasiMatch->diskon_persen : ($durasiBulan === 12 ? 10 : ($durasiBulan === 6 ? 5 : 0));

        $hargaPokok = (float) $kamar->harga * $durasiBulan;
        $potongan = $hargaPokok * ($diskonPersen / 100);
        $totalTagihan = ($hargaPokok - $potongan) + 25000 + 250000;

        $ktpPath = null;
        if ($request->hasFile('foto_ktp')) {
            $ktpPath = $request->file('foto_ktp')->store('ktp', 'public');
        }

        DB::transaction(function () use ($validated, $kamar, $penghuniAuth, $googleData, $durasiBulan, $totalTagihan, $ktpPath) {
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
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'menunggu',
            ]);

            Notifikasi::create([
                'id_admin_kos' => $kamar->kos->id_admin_kos,
                'judul' => 'Pengajuan Booking Baru',
                'pesan' => "Calon penghuni {$penghuni->nama} mengajukan sewa {$kamar->nama_kamar} ({$durasiBulan} bulan).",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return back()->with('success', 'Pengajuan sewa kamar berhasil dikirim! Akun portal penghuni Anda sudah dibuat dan sedang menunggu persetujuan Admin Kos.');
    }

    /** Tampilkan halaman pendaftaran mitra pemilik kos. */
    public function showRegistrasiMitra(): View
    {
        $paketList = PaketLangganan::orderBy('harga')->get();

        return view('public.registrasi-mitra', compact('paketList'));
    }

    /** Simpan pendaftaran mitra pemilik kos baru. */
    public function storeRegistrasiMitra(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:tb_admin_kos,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_hp' => ['required', 'string', 'max:20'],
            'id_paket' => ['required', 'exists:tb_paket_langganan,id_paket'],
            'bukti_pembayaran' => ['nullable', 'image', 'max:2048'],
        ]);

        $paket = PaketLangganan::findOrFail($validated['id_paket']);

        DB::transaction(function () use ($request, $validated, $paket) {
            $adminKos = AdminKos::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'no_hp' => $validated['no_hp'],
                'status_akun' => 'pending',
            ]);

            $langganan = Langganan::create([
                'id_admin_kos' => $adminKos->id_admin_kos,
                'id_paket' => $paket->id_paket,
                'status' => 'pending',
            ]);

            $buktiPath = null;
            if ($request->hasFile('bukti_pembayaran')) {
                $buktiPath = $request->file('bukti_pembayaran')->store('bukti-langganan', 'public');
            }

            PembayaranLangganan::create([
                'id_langganan' => $langganan->id_langganan,
                'tanggal_pembayaran' => now(),
                'jumlah_bayar' => $paket->harga,
                'bukti_pembayaran' => $buktiPath,
                'status' => 'menunggu_verifikasi',
            ]);

            $adminSuper = AdminSuper::first();
            if ($adminSuper) {
                Notifikasi::create([
                    'id_admin_super' => $adminSuper->id_admin_super,
                    'judul' => 'Registrasi Mitra Baru',
                    'pesan' => "Admin Kos {$adminKos->nama} mendaftar paket {$paket->nama_paket} dan menunggu verifikasi pembayaran.",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });

        return redirect()->route('login')
            ->with('success', 'Registrasi mitra berhasil. Pembayaran langganan Anda sedang menunggu verifikasi Admin Super.');
    }
}
