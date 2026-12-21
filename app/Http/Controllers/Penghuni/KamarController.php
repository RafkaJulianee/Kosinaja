<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KamarController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $kontrakAktif = KontrakSewa::with(['booking.kamar.fotoKamar', 'booking.kamar.kos.fasilitas', 'booking.kamar.kos.peraturan', 'booking.kamar.kos.adminKos'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->where('status', 'aktif')
            ->latest()
            ->first();

        return view('penghuni.informasi-kamar', compact('kontrakAktif'));
    }
}
