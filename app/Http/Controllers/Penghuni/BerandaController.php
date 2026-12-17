<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BerandaController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuni = Auth::guard('penghuni')->user();

        $kontrakAktif = KontrakSewa::with(['booking.kamar.kos'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuni->id_penghuni))
            ->where('status', 'aktif')
            ->latest()
            ->first();

        $tagihanBelumLunas = Tagihan::whereHas('kontrakSewa.booking', fn ($q) => $q->where('id_penghuni', $penghuni->id_penghuni))
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        $pengaduanAktif = Pengaduan::where('id_penghuni', $penghuni->id_penghuni)
            ->whereIn('status', ['menunggu_penanganan', 'diproses'])
            ->count();

        $notifikasiBelumDibaca = Notifikasi::where('id_penghuni', $penghuni->id_penghuni)
            ->where('status', 'belum_dibaca')
            ->count();

        return view('penghuni.beranda', compact(
            'penghuni',
            'kontrakAktif',
            'tagihanBelumLunas',
            'pengaduanAktif',
            'notifikasiBelumDibaca'
        ));
    }
}
