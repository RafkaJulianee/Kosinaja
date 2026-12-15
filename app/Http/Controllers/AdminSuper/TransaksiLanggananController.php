<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\PembayaranLangganan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransaksiLanggananController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->buildFilteredQuery($request);

        $transaksiList = (clone $query)->latest('tanggal_pembayaran')->paginate(15)->withQueryString();

        $totalPendapatan = (clone $query)->where('status', 'disetujui')->sum('jumlah_bayar');
        $pendapatanBulanIni = PembayaranLangganan::where('status', 'disetujui')
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->whereYear('tanggal_pembayaran', now()->year)
            ->sum('jumlah_bayar');
        $totalTransaksiDisetujui = (clone $query)->where('status', 'disetujui')->count();

        return view('admin-super.transaksi-langganan.index', compact(
            'transaksiList',
            'totalPendapatan',
            'pendapatanBulanIni',
            'totalTransaksiDisetujui'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = $this->buildFilteredQuery($request)->latest('tanggal_pembayaran')->get();
        $filename = 'laporan-transaksi-langganan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID Pembayaran', 'Tanggal', 'Mitra', 'Paket', 'Jumlah Bayar', 'Status']);

            foreach ($rows as $item) {
                fputcsv($handle, [
                    $item->id_pembayaran,
                    optional($item->tanggal_pembayaran)->format('Y-m-d H:i:s') ?? '-',
                    $item->langganan?->adminKos?->nama ?? '-',
                    $item->langganan?->paket?->nama_paket ?? '-',
                    $item->jumlah_bayar,
                    $item->status,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->date('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->date('tanggal_selesai'));
        }

        return $query;
    }
}
