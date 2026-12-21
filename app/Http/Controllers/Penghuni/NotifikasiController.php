<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $notifikasiList = Notifikasi::where('id_penghuni', $penghuniId)
            ->latest('tanggal')
            ->paginate(10);

        return view('penghuni.notifikasi', compact('notifikasiList'));
    }

    /** Tandai notifikasi ini sebagai sudah dibaca. */
    public function markAsRead(Notifikasi $notifikasi): RedirectResponse
    {
        abort_if($notifikasi->id_penghuni !== Auth::guard('penghuni')->id(), 403);

        $notifikasi->update(['status' => 'dibaca']);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
