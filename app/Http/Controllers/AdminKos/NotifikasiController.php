<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Penghuni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $notifikasiList = Notifikasi::with('penghuni')
            ->where('id_admin_kos', $adminKosId)
            ->latest('tanggal')
            ->paginate(20);

        $penghuniList = Penghuni::whereHas('booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->where('status_akun', 'aktif')
            ->get();

        return view('admin-kos.notifikasi', compact('notifikasiList', 'penghuniList'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $validated = $request->validate([
            'id_penghuni' => ['required', 'exists:tb_penghuni,id_penghuni'],
            'judul' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string'],
        ]);

        Notifikasi::create([
            'id_admin_kos' => $adminKosId,
            'id_penghuni' => $validated['id_penghuni'],
            'judul' => $validated['judul'],
            'pesan' => $validated['pesan'],
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        return back()->with('success', 'Notifikasi berhasil dikirim ke penghuni.');
    }

    /** Tandai notifikasi ini sebagai sudah dibaca. */
    public function markAsRead(Notifikasi $notifikasi): RedirectResponse
    {
        abort_if($notifikasi->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);

        $notifikasi->update(['status' => 'dibaca']);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
