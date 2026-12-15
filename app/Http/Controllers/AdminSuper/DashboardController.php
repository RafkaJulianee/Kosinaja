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
    public function index(): View
    {
        $totalAdminKos = AdminKos::count();
        $totalMitraAktif = AdminKos::where('status_akun', 'aktif')->count();
        $totalKamar = \App\Models\Kamar::count();
        $pembayaranPendingCount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
        $pembayaranPendingAmount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->sum('jumlah_bayar');
        $totalPendapatan = PembayaranLangganan::where('status', 'disetujui')->sum('jumlah_bayar');

        $pendingPayments = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket'])
            ->where('status', 'menunggu_verifikasi')
            ->latest('tanggal_pembayaran')
            ->take(10)
            ->get();

        $expiringSubscriptions = Langganan::with(['adminKos', 'paket'])
            ->where('status', 'aktif')
            ->whereNotNull('tanggal_berakhir')
            ->whereDate('tanggal_berakhir', '<=', now()->addDays(7))
            ->orderBy('tanggal_berakhir')
            ->take(10)
            ->get();

        $paketDistribusi = PaketLangganan::withCount([
            'langganan as aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderByDesc('aktif_count')->get();

        $totalLanggananAktif = $paketDistribusi->sum('aktif_count');

        return view('admin-super.dashboard', compact(
            'totalAdminKos',
            'totalMitraAktif',
            'totalKamar',
            'pembayaranPendingCount',
            'pembayaranPendingAmount',
            'totalPendapatan',
            'pendingPayments',
            'expiringSubscriptions',
            'paketDistribusi',
            'totalLanggananAktif'
        ));
    }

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
