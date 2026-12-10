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
use Illuminate\View\View;

class LandingController extends Controller
{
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
        $paketList = PaketLangganan::orderBy('harga')->get();

        return view('public.landing', compact('kosList', 'paketList'));
    }

    public function detailKos(Kos $kos): View
    {
        $kos->load(['adminKos', 'kamar', 'fasilitas', 'peraturan']);

        return view('public.detail-kos', compact('kos'));
    }

    public function showBookingForm(Kamar $kamar): View
    {
        $kamar->load(['kos.fasilitas', 'kos.peraturan']);

        return view('public.booking-kamar', compact('kamar'));
    }

    public function storeBooking(Request $request, Kamar $kamar): RedirectResponse
    {
        if ($kamar->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kamar ini sedang tidak tersedia.');
        }

        $penghuniAuth = Auth::guard('penghuni')->user();

        $rules = [
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
        ];

        if (! $penghuniAuth) {
            $rules = array_merge($rules, [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:100', 'unique:tb_penghuni,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'no_hp' => ['required', 'string', 'max:20'],
            ]);
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $kamar, $penghuniAuth) {
            $penghuni = $penghuniAuth ?? Penghuni::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'no_hp' => $validated['no_hp'],
                'status_akun' => 'pending',
            ]);

            Booking::create([
                'id_kamar' => $kamar->id_kamar,
                'id_penghuni' => $penghuni->id_penghuni,
                'tanggal_booking' => now(),
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'status' => 'menunggu',
            ]);

            Notifikasi::create([
                'id_admin_kos' => $kamar->kos->id_admin_kos,
                'judul' => 'Pengajuan Booking Baru',
                'pesan' => "Penghuni {$penghuni->nama} mengajukan booking untuk kamar {$kamar->nama_kamar}.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('public.detail-kos', $kamar->id_kos)
            ->with('success', 'Pengajuan booking berhasil dikirim. Mohon tunggu persetujuan dari Admin Kos.');
    }

    public function showRegistrasiMitra(): View
    {
        $paketList = PaketLangganan::orderBy('harga')->get();

        return view('public.registrasi-mitra', compact('paketList'));
    }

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
