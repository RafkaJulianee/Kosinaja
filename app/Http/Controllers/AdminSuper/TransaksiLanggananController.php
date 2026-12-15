<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\PembayaranLangganan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiLanggananController extends Controller
{
    public function index(Request $request): View
    {
        $query = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $transaksiList = $query->latest('tanggal_pembayaran')->paginate(15);

        $totalPendapatan = PembayaranLangganan::where('status', 'disetujui')->sum('jumlah_bayar');
        $pendapatanBulanIni = PembayaranLangganan::where('status', 'disetujui')
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->whereYear('tanggal_pembayaran', now()->year)
            ->sum('jumlah_bayar');
        $totalTransaksiDisetujui = PembayaranLangganan::where('status', 'disetujui')->count();

        return view('admin-super.transaksi-langganan.index', compact(
            'transaksiList',
            'totalPendapatan',
            'pendapatanBulanIni',
            'totalTransaksiDisetujui'
        ));
    }
}
