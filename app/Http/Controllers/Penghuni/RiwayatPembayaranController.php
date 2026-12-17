<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\PembayaranSewa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RiwayatPembayaranController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $pembayaranList = PembayaranSewa::with(['tagihan.kontrakSewa.booking.kamar.kos'])
            ->whereHas('tagihan.kontrakSewa.booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->latest('tanggal_pembayaran')
            ->paginate(15);

        return view('penghuni.riwayat-pembayaran', compact('pembayaranList'));
    }
}
