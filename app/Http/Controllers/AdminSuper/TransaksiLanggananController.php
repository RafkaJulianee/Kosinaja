<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\Langganan;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiLanggananController extends Controller
{
    /** Tampilkan ringkasan pemasukan dan riwayat transaksi langganan mitra. */
    public function index(Request $request): View
    {
        $selectedPeriode = (string) $request->query('periode', 'all');

        $baseQuery = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket']);

        if ($selectedPeriode !== 'all' && preg_match('/^\d{4}-\d{2}$/', $selectedPeriode)) {
            [$year, $month] = explode('-', $selectedPeriode);
            $baseQuery->whereYear('tanggal_pembayaran', (int) $year)
                ->whereMonth('tanggal_pembayaran', (int) $month);
        }

        $totalTransaksi = (clone $baseQuery)->count();
        $totalAktifTx = (clone $baseQuery)
            ->whereHas('langganan', fn ($q) => $q->where('status', 'aktif'))
            ->count();
        $totalBerakhirTx = max(0, $totalTransaksi - $totalAktifTx);

        $transaksiList = $baseQuery->latest('tanggal_pembayaran')
            ->latest('id_pembayaran_langganan')
            ->paginate(10)
            ->withQueryString();

        // KPI Cards (Real DB)
        $tahunIni = now()->year;
        $totalPemasukanTahunIni = (float) PembayaranLangganan::where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $tahunIni)
            ->sum('jumlah_bayar');

        $pemasukanBulanIni = (float) PembayaranLangganan::where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', now()->year)
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->sum('jumlah_bayar');

        $bulanLalu = now()->copy()->subMonth();
        $pemasukanBulanLalu = (float) PembayaranLangganan::where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $bulanLalu->year)
            ->whereMonth('tanggal_pembayaran', $bulanLalu->month)
            ->sum('jumlah_bayar');

        $persenPertumbuhan = $pemasukanBulanLalu > 0
            ? round((($pemasukanBulanIni - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100, 1)
            : null;

        $langgananAktifCount = Langganan::where('status', 'aktif')->count();
        $jatuhTempoCount = Langganan::where('status', 'aktif')
            ->whereBetween('tanggal_berakhir', [now()->startOfDay(), now()->addDays(7)->endOfDay()])
            ->count();

        $paketList = PaketLangganan::orderBy('harga')->pluck('nama_paket');

        $periodeOptions = PembayaranLangganan::whereNotNull('tanggal_pembayaran')
            ->orderByDesc('tanggal_pembayaran')
            ->pluck('tanggal_pembayaran')
            ->map(fn ($dt) => Carbon::parse($dt)->format('Y-m'))
            ->unique()
            ->values();

        if (! $periodeOptions->contains(now()->format('Y-m'))) {
            $periodeOptions->prepend(now()->format('Y-m'));
        }

        return view('admin-super.transaksi-langganan.index', compact(
            'transaksiList',
            'totalTransaksi',
            'totalAktifTx',
            'totalBerakhirTx',
            'totalPemasukanTahunIni',
            'tahunIni',
            'pemasukanBulanIni',
            'persenPertumbuhan',
            'bulanLalu',
            'langgananAktifCount',
            'jatuhTempoCount',
            'paketList',
            'periodeOptions',
            'selectedPeriode'
        ));
    }
}
