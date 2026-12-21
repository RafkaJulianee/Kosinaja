<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Booking;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdminKosController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        Cache::remember('kosin_expire_trials_check', 300, function () {
            AdminKos::with('langganan')
                ->where('status_akun', 'aktif')
                ->get()
                ->each(fn (AdminKos $item) => $item->deactivateIfExpired());

            return true;
        });

        $query = AdminKos::withCount('kos')->with([
            'kos',
            'langganan' => function ($q) {
                $q->latest()->with('paket');
            },
        ]);

        if ($request->filled('status_akun')) {
            $query->where('status_akun', $request->string('status_akun'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $adminKosList = $query->latest()->paginate(10)->withQueryString();

        $totalMitra = AdminKos::count();
        $mitraBulanIni = AdminKos::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalAktif = AdminKos::where('status_akun', 'aktif')->count();
        $totalPending = AdminKos::where('status_akun', 'pending')->count();
        $totalNonaktif = AdminKos::where('status_akun', 'nonaktif')->count();
        $paketList = PaketLangganan::orderBy('harga')->pluck('nama_paket');

        return view('admin-super.admin-kos.index', compact(
            'adminKosList',
            'totalMitra',
            'mitraBulanIni',
            'totalAktif',
            'totalPending',
            'totalNonaktif',
            'paketList'
        ));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(AdminKos $adminKos): View
    {
        $adminKos->load(['kos.kamar', 'langganan' => fn ($q) => $q->latest()->with('paket'), 'langganan.pembayaranLangganan']);

        $totalMitra = AdminKos::count();
        $totalAktif = AdminKos::where('status_akun', 'aktif')->count();
        $totalPending = AdminKos::where('status_akun', 'pending')->count();
        $totalNonaktif = AdminKos::where('status_akun', 'nonaktif')->count();

        return view('admin-super.admin-kos.show', compact(
            'adminKos',
            'totalMitra',
            'totalAktif',
            'totalPending',
            'totalNonaktif'
        ));
    }

    /** Tampilkan daftar penghuni yang terdaftar pada properti milik Admin Kos tertentu. */
    public function penghuni(AdminKos $adminKos): View
    {
        $adminKos->load('kos');

        $bookings = Booking::with(['penghuni', 'kamar.kos', 'kontrakSewa'])
            ->whereHas('kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKos->id_admin_kos))
            ->latest('tanggal_booking')
            ->get();

        $totalPenghuni = $bookings->pluck('id_penghuni')->unique()->count();
        $aktifCount = $bookings->filter(fn (Booking $b) => $b->penghuni?->status_akun === 'aktif')->pluck('id_penghuni')->unique()->count();
        $pendingCount = $bookings->filter(fn (Booking $b) => $b->penghuni?->status_akun !== 'aktif')->pluck('id_penghuni')->unique()->count();

        return view('admin-super.admin-kos.penghuni', compact(
            'adminKos',
            'bookings',
            'totalPenghuni',
            'aktifCount',
            'pendingCount'
        ));
    }

    /** Perbarui status data yang dipilih. */
    public function updateStatus(Request $request, AdminKos $adminKos): RedirectResponse
    {
        $validated = $request->validate([
            'status_akun' => ['required', 'in:pending,aktif,nonaktif'],
        ]);

        $previousStatus = $adminKos->status_akun;
        $updates = ['status_akun' => $validated['status_akun']];
        if ($validated['status_akun'] === 'aktif' && ! $adminKos->trial_ends_at) {
            $updates['trial_ends_at'] = now()->addMonth();
        }

        $adminKos->update($updates);
        $adminKos->refresh();

        if ($validated['status_akun'] === 'aktif' && $previousStatus !== 'aktif') {
            $this->kirimNotifikasiKonfirmasi($adminKos, $previousStatus === 'pending');
        } elseif ($validated['status_akun'] === 'nonaktif' && $previousStatus !== 'nonaktif') {
            $this->kirimNotifikasiNonaktif($adminKos);
        }

        return back()->with('success', 'Status akun Admin Kos berhasil diperbarui.');
    }

    /** Aktifkan / konfirmasi akun Admin Kos yang dipilih. */
    public function aktifkan(AdminKos $adminKos): RedirectResponse
    {
        $wasPending = $adminKos->status_akun === 'pending';
        $updates = ['status_akun' => 'aktif'];
        if (! $adminKos->trial_ends_at) {
            $updates['trial_ends_at'] = now()->addMonth();
        }

        $adminKos->update($updates);
        $adminKos->refresh();

        $this->kirimNotifikasiKonfirmasi($adminKos, $wasPending);

        return back()->with('success', 'Akun Admin Kos berhasil dikonfirmasi dan diaktifkan.');
    }

    /** Nonaktifkan akun Admin Kos yang dipilih. */
    public function nonaktifkan(AdminKos $adminKos): RedirectResponse
    {
        $adminKos->update(['status_akun' => 'nonaktif']);
        $this->kirimNotifikasiNonaktif($adminKos);

        return back()->with('success', 'Akun Admin Kos berhasil dinonaktifkan.');
    }

    /** Kirim notifikasi ke Admin Kos saat akunnya dikonfirmasi / diaktifkan Super Admin. */
    private function kirimNotifikasiKonfirmasi(AdminKos $adminKos, bool $wasPending): void
    {
        $trialUntil = $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y');

        Notifikasi::create([
            'id_admin_kos' => $adminKos->id_admin_kos,
            'judul' => $wasPending ? 'Akun Admin Kos Telah Dikonfirmasi' : 'Akun Admin Kos Diaktifkan Kembali',
            'pesan' => $wasPending
                ? "Selamat! Akun Admin Kos Anda telah dikonfirmasi oleh Super Admin. Masa Uji Coba Gratis 1 Bulan aktif hingga {$trialUntil}."
                : 'Akun Admin Kos Anda telah diaktifkan kembali oleh Super Admin. Anda sudah dapat mengelola properti kos seperti biasa.',
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);
    }

    /** Kirim notifikasi ke Admin Kos saat akunnya dinonaktifkan Super Admin. */
    private function kirimNotifikasiNonaktif(AdminKos $adminKos): void
    {
        Notifikasi::create([
            'id_admin_kos' => $adminKos->id_admin_kos,
            'judul' => 'Akun Admin Kos Dinonaktifkan',
            'pesan' => 'Akun Admin Kos Anda telah dinonaktifkan oleh Super Admin. Hubungi pengelola platform untuk informasi lebih lanjut.',
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(AdminKos $adminKos): RedirectResponse
    {
        $adminKos->delete();

        return redirect()->route('admin-super.admin-kos.index')
            ->with('success', 'Data Admin Kos berhasil dihapus.');
    }
}
