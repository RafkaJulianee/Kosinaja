<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminKosController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        AdminKos::with('langganan')
            ->where('status_akun', 'aktif')
            ->get()
            ->each(fn (AdminKos $item) => $item->deactivateIfExpired());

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
