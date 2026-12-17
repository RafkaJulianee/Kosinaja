<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\AdminSuper;
use App\Models\Langganan;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LanggananController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $langgananAktif = Langganan::with(['paket', 'pembayaranLangganan'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        $riwayatLangganan = Langganan::with(['paket', 'pembayaranLangganan'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->latest()
            ->paginate(10);

        $paketList = PaketLangganan::orderBy('harga')->get();

        return view('admin-kos.langganan', compact('langgananAktif', 'riwayatLangganan', 'paketList'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $validated = $request->validate([
            'id_paket' => ['required', 'exists:tb_paket_langganan,id_paket'],
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        $paket = PaketLangganan::findOrFail($validated['id_paket']);
        $buktiPath = $request->file('bukti_pembayaran')->store('bukti-langganan', 'public');

        DB::transaction(function () use ($adminKos, $paket, $buktiPath) {
            $langganan = Langganan::create([
                'id_admin_kos' => $adminKos->id_admin_kos,
                'id_paket' => $paket->id_paket,
                'status' => 'pending',
            ]);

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
                    'id_admin_kos' => $adminKos->id_admin_kos,
                    'judul' => 'Pembayaran Langganan Baru',
                    'pesan' => "Admin Kos {$adminKos->nama} mengajukan langganan paket {$paket->nama_paket}.",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });

        return back()->with('success', 'Pengajuan langganan dan bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin Super.');
    }
}
