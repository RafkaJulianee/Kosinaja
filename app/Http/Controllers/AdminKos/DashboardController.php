<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\KontrakSewa;
use App\Models\Kos;
use App\Models\PembayaranSewa;
use App\Models\Pengaduan;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $adminKos = Auth::guard('admin_kos')->user();
        $kos = Kos::where('id_admin_kos', $adminKos->id_admin_kos)->first();
        $kosIds = Kos::where('id_admin_kos', $adminKos->id_admin_kos)->pluck('id_kos');

        $totalKos = $kosIds->count();
        $totalKamar = Kamar::whereIn('id_kos', $kosIds)->count();
        $kamarTersedia = Kamar::whereIn('id_kos', $kosIds)->where('status', 'tersedia')->count();
        $kamarTerisi = Kamar::whereIn('id_kos', $kosIds)->where('status', 'terisi')->count();

        $bookingMenunggu = Booking::whereHas('kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'menunggu')
            ->count();

        $tagihanBelumLunas = Tagihan::whereHas('kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])
            ->count();

        $pembayaranMenunggu = PembayaranSewa::whereHas('tagihan.kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'menunggu_verifikasi')
            ->count();

        $totalPendapatan = PembayaranSewa::whereHas('tagihan.kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'disetujui')
            ->sum('jumlah_bayar');

        $totalNilaiKontrakAktif = KontrakSewa::whereHas('booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'aktif')
            ->sum('total_harga');

        $pengaduanTerbuka = Pengaduan::whereHas('kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->whereIn('status', ['menunggu_penanganan', 'diproses'])
            ->count();

<<<<<<< HEAD
        $recentBookings = Booking::with(['penghuni', 'kamar'])
            ->whereHas('kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'menunggu')
            ->latest('tanggal_booking')
            ->take(3)
            ->get();

        $recentPengaduan = Pengaduan::with(['penghuni', 'kontrakSewa.booking.kamar'])
            ->whereHas('kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->whereIn('status', ['menunggu_penanganan', 'diproses'])
            ->latest('tanggal_pengaduan')
            ->take(3)
            ->get();

        $pendingPayments = PembayaranSewa::with(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar'])
            ->whereHas('tagihan.kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->where('status', 'menunggu_verifikasi')
=======
        $kosUtama = Kos::where('id_admin_kos', $adminKos->id_admin_kos)->first();

        $recentBookings = Booking::with(['kamar', 'penghuni'])
            ->whereHas('kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
            ->latest('tanggal_booking')
            ->take(5)
            ->get();

        $recentPayments = PembayaranSewa::with(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar'])
            ->whereHas('tagihan.kontrakSewa.booking.kamar', fn ($q) => $q->whereIn('id_kos', $kosIds))
>>>>>>> ce18b4be53834184ee96996581e6135256774272
            ->latest('tanggal_pembayaran')
            ->take(5)
            ->get();

        return view('admin-kos.dashboard', compact(
            'kos',
            'totalKos',
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'bookingMenunggu',
            'tagihanBelumLunas',
            'pembayaranMenunggu',
            'totalPendapatan',
<<<<<<< HEAD
            'pengaduanTerbuka',
            'recentBookings',
            'recentPengaduan',
            'pendingPayments'
=======
            'totalNilaiKontrakAktif',
            'pengaduanTerbuka',
            'kosUtama',
            'recentBookings',
            'recentPayments'
>>>>>>> ce18b4be53834184ee96996581e6135256774272
        ));
    }
}
