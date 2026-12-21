<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Kamar;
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
        $totalMitraAktif = AdminKos::where('status_akun', 'aktif')->count();
<<<<<<< HEAD
        $totalKamar = \App\Models\Kamar::count();
        $pembayaranPendingCount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
        $pembayaranPendingAmount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->sum('jumlah_bayar');
        $totalPendapatan = PembayaranLangganan::where('status', 'disetujui')->sum('jumlah_bayar');

        $pendingPayments = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket'])
            ->where('status', 'menunggu_verifikasi')
=======
        $totalKos = Kos::count();
        $totalKamar = Kamar::count();
        $totalPenghuni = Penghuni::count();
        $totalPaket = PaketLangganan::count();
        $langgananAktif = Langganan::where('status', 'aktif')->count();
        $pembayaranPendingCount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
        $pembayaranPendingAmount = (float) PembayaranLangganan::where('status', 'menunggu_verifikasi')->sum('jumlah_bayar');
        $pembayaranMenunggu = $pembayaranPendingCount;
        $totalPendapatan = (float) PembayaranLangganan::where('status', 'disetujui')->sum('jumlah_bayar');
        $totalTransaksiBulanIni = PembayaranLangganan::whereYear('tanggal_pembayaran', now()->year)
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->count();

        $totalMitraUjiCoba = AdminKos::with('langganan')
            ->where('status_akun', 'aktif')
            ->get()
            ->filter(fn (AdminKos $admin) => $admin->isOnTrial())
            ->count();

        $paketList = PaketLangganan::withCount([
            'langganan as aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderBy('harga')->get();

        $totalDistribusi = $totalMitraUjiCoba + (int) $paketList->sum('aktif_count');

        $distribusiPaket = collect();
        $distribusiPaket->push([
            'nama' => 'Uji Coba Gratis (1 Bulan)',
            'jumlah' => $totalMitraUjiCoba,
            'persen' => $totalDistribusi > 0 ? (int) round(($totalMitraUjiCoba / $totalDistribusi) * 100) : 0,
            'harga' => 0,
            'total_nilai' => 0,
            'bar_class' => 'bg-emerald-500',
            'text_class' => 'text-emerald-600',
            'is_trial' => true,
        ]);

        $barColors = ['bg-[#2563EB]', 'bg-[#0B0F19]', 'bg-slate-400', 'bg-indigo-500'];
        $textColors = ['text-[#2563EB]', 'text-slate-800', 'text-slate-500', 'text-indigo-600'];

        foreach ($paketList as $idx => $paket) {
            $jumlah = (int) $paket->aktif_count;
            $harga = (float) $paket->harga;
            $distribusiPaket->push([
                'nama' => $paket->nama_paket,
                'jumlah' => $jumlah,
                'persen' => $totalDistribusi > 0 ? (int) round(($jumlah / $totalDistribusi) * 100) : 0,
                'harga' => $harga,
                'total_nilai' => $jumlah * $harga,
                'bar_class' => $barColors[$idx % count($barColors)],
                'text_class' => $textColors[$idx % count($textColors)],
                'is_trial' => false,
            ]);
        }

        $transaksiTerbaru = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket'])
>>>>>>> ce18b4be53834184ee96996581e6135256774272
            ->latest('tanggal_pembayaran')
            ->take(10)
            ->get();

<<<<<<< HEAD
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
=======
        $pendingPayments = $transaksiTerbaru->map(function (PembayaranLangganan $p) {
            $admin = $p->langganan?->adminKos;
            $kos = $admin?->kos?->first();
            $paket = $p->langganan?->paket;

            return [
                'id' => $p->id_pembayaran_langganan,
                'kos' => $kos?->nama_kos ?? ($admin?->nama ?? '-'),
                'owner' => $admin?->nama ?? '-',
                'paket' => $paket?->nama_paket ?? 'Langganan',
                'paket_style' => 'light',
                'nominal' => 'Rp '.number_format((float) $p->jumlah_bayar, 0, ',', '.'),
                'metode' => 'QRIS DANA',
                'waktu' => $p->tanggal_pembayaran ? $p->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-',
                'status' => $p->status === 'menunggu_verifikasi' ? 'Menunggu' : 'Terverifikasi',
            ];
        })->values();
>>>>>>> ce18b4be53834184ee96996581e6135256774272

        return view('admin-super.dashboard', compact(
            'totalAdminKos',
            'totalMitraAktif',
<<<<<<< HEAD
            'totalKamar',
            'pembayaranPendingCount',
            'pembayaranPendingAmount',
            'totalPendapatan',
            'pendingPayments',
            'expiringSubscriptions',
            'paketDistribusi',
            'totalLanggananAktif'
=======
            'totalKos',
            'totalKamar',
            'totalPenghuni',
            'totalPaket',
            'langgananAktif',
            'pembayaranMenunggu',
            'pembayaranPendingCount',
            'pembayaranPendingAmount',
            'totalPendapatan',
            'totalTransaksiBulanIni',
            'totalDistribusi',
            'distribusiPaket',
            'transaksiTerbaru',
            'pendingPayments'
>>>>>>> ce18b4be53834184ee96996581e6135256774272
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
