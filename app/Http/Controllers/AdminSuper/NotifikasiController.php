<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    public function index(): View
    {
        $adminSuper = Auth::guard('admin_super')->user();

        $notifikasiList = Notifikasi::where('id_admin_super', $adminSuper->id_admin_super)
            ->latest('tanggal')
            ->paginate(20);

        return view('admin-super.notifikasi', compact('notifikasiList'));
    }

    public function markAsRead(Notifikasi $notifikasi): RedirectResponse
    {
        $notifikasi->update(['status' => 'dibaca']);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
