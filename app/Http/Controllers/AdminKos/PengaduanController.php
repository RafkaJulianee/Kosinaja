<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $query = Pengaduan::with(['penghuni', 'kontrakSewa.booking.kamar.kos'])
            ->whereHas('kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pengaduanList = $query->latest('tanggal_pengaduan')->paginate(10);

        return view('admin-kos.pengaduan.index', compact('pengaduanList'));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(Pengaduan $pengaduan): View
    {
        $this->authorizeOwner($pengaduan);
        $pengaduan->load(['penghuni', 'kontrakSewa.booking.kamar.kos']);

        return view('admin-kos.pengaduan.show', compact('pengaduan'));
    }

    /** Perbarui status data yang dipilih. */
    public function updateStatus(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $this->authorizeOwner($pengaduan);

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu_penanganan,diproses,selesai,ditolak'],
            'tanggapan' => ['nullable', 'string', 'max:500'],
        ]);

        $pengaduan->update(['status' => $validated['status']]);

        $pesan = "Status pengaduan \"{$pengaduan->judul}\" diperbarui menjadi {$validated['status']}.";
        if (! empty($validated['tanggapan'])) {
            $pesan .= " Catatan: {$validated['tanggapan']}";
        }

        Notifikasi::create([
            'id_admin_kos' => Auth::guard('admin_kos')->id(),
            'id_penghuni' => $pengaduan->id_penghuni,
            'judul' => 'Pembaruan Status Pengaduan',
            'pesan' => $pesan,
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(Pengaduan $pengaduan): void
    {
        abort_if($pengaduan->kontrakSewa->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
