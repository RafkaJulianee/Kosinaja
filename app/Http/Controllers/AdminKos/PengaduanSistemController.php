<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\AdminSuper;
use App\Models\Notifikasi;
use App\Models\PengaduanSistem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaduanSistemController extends Controller
{
    public function index(): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $pengaduanList = PengaduanSistem::where('id_admin_kos', $adminKosId)
            ->latest()
            ->paginate(10);

        return view('admin-kos.pengaduan-sistem.index', compact('pengaduanList'));
    }

    public function create(): View
    {
        return view('admin-kos.pengaduan-sistem.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'judul.required' => 'Judul pengaduan wajib diisi.',
            'deskripsi.required' => 'Deskripsi kendala wajib diisi.',
            'lampiran.mimes' => 'Lampiran harus berupa JPG, PNG, atau PDF.',
            'lampiran.max' => 'Ukuran lampiran maksimal 4MB.',
        ]);

        $adminKos = Auth::guard('admin_kos')->user();
        $lampiranPath = $request->hasFile('lampiran')
            ? $request->file('lampiran')->store('bukti-pengaduan', 'public')
            : null;

        PengaduanSistem::create([
            'id_admin_kos' => $adminKos->id_admin_kos,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'] ?? 'Bug / Error Website',
            'deskripsi' => $validated['deskripsi'],
            'lampiran' => $lampiranPath,
            'status' => 'menunggu',
        ]);

        $adminSuper = AdminSuper::first();
        if ($adminSuper) {
            Notifikasi::create([
                'id_admin_super' => $adminSuper->id_admin_super,
                'id_admin_kos' => $adminKos->id_admin_kos,
                'judul' => 'Pengaduan Website dari Mitra',
                'pesan' => "{$adminKos->nama} mengirim pengaduan: {$validated['judul']}",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        }

        return redirect()->route('admin.pengaduan-sistem.index')
            ->with('success', 'Pengaduan website berhasil dikirim ke Super Admin.');
    }
}
