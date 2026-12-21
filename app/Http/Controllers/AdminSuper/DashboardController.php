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
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $totalAdminKos = AdminKos::count();
        $totalMitraAktif = AdminKos::where('status_akun', 'aktif')->count();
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
            ->latest('tanggal_pembayaran')
            ->take(5)
            ->get();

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

        return view('admin-super.dashboard', compact(
            'totalAdminKos',
            'totalMitraAktif',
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
        ));
    }

    /** Tampilkan laporan keuangan & pendapatan platform terverifikasi. */
    public function laporanPendapatan(Request $request): View
    {
        $tahun = $request->filled('tahun') ? (int) $request->input('tahun') : (int) now()->year;
        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;

        $query = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket', 'adminSuper'])
            ->where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_pembayaran', $bulan);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->date('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->date('tanggal_selesai'));
        }

        $totalPendapatan = (float) (clone $query)->sum('jumlah_bayar');
        $totalTransaksi = (clone $query)->count();
        $rataRataTransaksi = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;
        $totalPendingNominal = (float) PembayaranLangganan::where('status', 'menunggu_verifikasi')->sum('jumlah_bayar');
        $transaksi = $query->latest('tanggal_pembayaran')->paginate(10)->withQueryString();

        $availableYears = range((int) now()->year, max(2024, (int) now()->year - 3));

        return view('admin-super.laporan-pendapatan', compact(
            'transaksi',
            'totalPendapatan',
            'totalTransaksi',
            'rataRataTransaksi',
            'totalPendingNominal',
            'tahun',
            'bulan',
            'availableYears'
        ));
    }

    /** Export laporan keuangan platform ke format CSV (UTF-8 BOM untuk Excel). */
    public function exportLaporanKeuangan(Request $request): StreamedResponse
    {
        $tahun = $request->filled('tahun') ? (int) $request->input('tahun') : (int) now()->year;
        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;

        $query = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket'])
            ->where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $tahun);

        if ($bulan) {
            $query->whereMonth('tanggal_pembayaran', $bulan);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->date('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->date('tanggal_selesai'));
        }

        $rows = $query->latest('tanggal_pembayaran')->get();
        $filename = 'laporan-keuangan-kosinaja-' . $tahun . ($bulan ? '-' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) : '') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Tanggal', 'Mitra Admin Kos', 'Properti Kos', 'Paket Langganan', 'Nominal (Rp)', 'Status']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->tanggal_pembayaran ? $row->tanggal_pembayaran->format('Y-m-d H:i') : '-',
                    $row->langganan?->adminKos?->nama ?? '-',
                    $row->langganan?->adminKos?->kos?->first()?->nama_kos ?? '-',
                    $row->langganan?->paket?->nama_paket ?? '-',
                    number_format((float) $row->jumlah_bayar, 0, ',', '.'),
                    'Disetujui',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
