<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Kos;
use App\Models\Langganan;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $totalAdminKos = AdminKos::count();
        $totalKos = Kos::count();
        $totalPenghuni = Penghuni::count();
        $totalPaket = PaketLangganan::count();
        $langgananAktif = Langganan::where('status', 'aktif')->count();
        $pembayaranMenunggu = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
        $totalPendapatan = PembayaranLangganan::where('status', 'disetujui')->sum('jumlah_bayar');

        $transaksiTerbaru = PembayaranLangganan::with(['langganan.adminKos', 'langganan.paket'])
            ->latest('tanggal_pembayaran')
            ->take(5)
            ->get();

        return view('admin-super.dashboard', compact(
            'totalAdminKos',
            'totalKos',
            'totalPenghuni',
            'totalPaket',
            'langgananAktif',
            'pembayaranMenunggu',
            'totalPendapatan',
            'transaksiTerbaru'
        ));
    }

    /** Tampilkan laporan pendapatan platform terverifikasi. */
    public function laporanPendapatan(Request $request): View
    {
        $query = PembayaranLangganan::with(['langganan.adminKos', 'langganan.paket', 'adminSuper'])
            ->where('status', 'disetujui');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->date('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->date('tanggal_selesai'));
        }

        $transaksi = $query->latest('tanggal_pembayaran')->paginate(15);
        $totalPendapatan = (clone $query)->sum('jumlah_bayar');

        return view('admin-super.laporan-pendapatan', compact('transaksi', 'totalPendapatan'));
    }
}
