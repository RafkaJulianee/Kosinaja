<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KontrakSewaController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $kontrakList = KontrakSewa::with(['booking.kamar.kos'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->latest()
            ->paginate(10);

        $kontrakAktif = KontrakSewa::with(['booking.kamar.kos'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->where('status', 'aktif')
            ->latest()
            ->first();

        return view('penghuni.kontrak-sewa', compact('kontrakList', 'kontrakAktif'));
    }
}
