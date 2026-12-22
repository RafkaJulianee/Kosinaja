<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\UlasanKos;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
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

        $kos = $kontrakAktif?->booking?->kamar?->kos;
        $existingReview = null;
        $ratingAvg = 0.0;
        $ulasanCount = 0;

        if ($kos && Cache::remember('kosin_schema_tb_ulasan_kos', 600, fn () => Schema::hasTable('tb_ulasan_kos'))) {
            $existingReview = UlasanKos::where('id_kos', $kos->id_kos)
                ->where('id_penghuni', $penghuniId)
                ->first();
            $ulasanCount = UlasanKos::where('id_kos', $kos->id_kos)->count();
            $ratingAvg = $ulasanCount > 0
                ? round((float) UlasanKos::where('id_kos', $kos->id_kos)->avg('rating'), 1)
                : 0.0;
        }

        return view('penghuni.informasi-kamar', compact('kontrakAktif', 'existingReview', 'ratingAvg', 'ulasanCount'));
    }
}
