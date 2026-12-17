<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\PaketLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminKosController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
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

        $adminKosList = $query->latest()->paginate(15)->withQueryString();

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

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:tb_admin_kos,email'],
            'password' => ['required', 'string', 'min:8'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_akun' => ['required', 'in:pending,aktif,nonaktif'],
        ]);

        AdminKos::create($validated);

        return redirect()->route('admin-super.admin-kos.index')
            ->with('success', 'Data Admin Kos berhasil ditambahkan.');
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request, AdminKos $adminKos): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', "unique:tb_admin_kos,email,{$adminKos->id_admin_kos},id_admin_kos"],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'status_akun' => ['required', 'in:pending,aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $adminKos->update($validated);

        return redirect()->route('admin-super.admin-kos.show', $adminKos)
            ->with('success', 'Data Admin Kos berhasil diperbarui.');
    }

    /** Perbarui status data yang dipilih. */
    public function updateStatus(Request $request, AdminKos $adminKos): RedirectResponse
    {
        $validated = $request->validate([
            'status_akun' => ['required', 'in:pending,aktif,nonaktif'],
        ]);

        if ($validated['status_akun'] === 'nonaktif' && ! $adminKos->canBeDeactivatedBySuperAdmin()) {
            $reason = $adminKos->hasActiveSubscription()
                ? 'Akun mitra ini masih memiliki paket langganan aktif sehingga tidak dapat dinonaktifkan.'
                : 'Akun mitra masih dalam masa Uji Coba Gratis 1 Bulan (hingga '.$adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y').'). Baru dapat dinonaktifkan setelah lewat 1 bulan dan belum berlangganan.';

            return back()->withErrors(['status_akun' => $reason]);
        }

        $adminKos->update($validated);

        return back()->with('success', 'Status akun Admin Kos berhasil diperbarui.');
    }

    /** Aktifkan akun atau data yang dipilih. */
    public function aktifkan(AdminKos $adminKos): RedirectResponse
    {
        $adminKos->update(['status_akun' => 'aktif']);

        return back()->with('success', 'Akun Admin Kos berhasil diaktifkan.');
    }

    /** Nonaktifkan akun atau data yang dipilih. */
    public function nonaktifkan(AdminKos $adminKos): RedirectResponse
    {
        if (! $adminKos->canBeDeactivatedBySuperAdmin()) {
            $reason = $adminKos->hasActiveSubscription()
                ? 'Akun mitra ini masih memiliki paket langganan aktif sehingga tidak dapat dinonaktifkan.'
                : 'Akun mitra masih dalam masa Uji Coba Gratis 1 Bulan (hingga '.$adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y').'). Baru dapat dinonaktifkan setelah lewat 1 bulan dan belum berlangganan.';

            return back()->withErrors(['status_akun' => $reason]);
        }

        $adminKos->update(['status_akun' => 'nonaktif']);

        return back()->with('success', 'Akun Admin Kos berhasil dinonaktifkan karena masa uji coba 1 bulan telah berakhir dan belum berlangganan.');
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(AdminKos $adminKos): RedirectResponse
    {
        $adminKos->delete();

        return redirect()->route('admin-super.admin-kos.index')
            ->with('success', 'Data Admin Kos berhasil dihapus.');
    }
}
