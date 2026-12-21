<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PengaduanSistem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $query = PengaduanSistem::with(['adminKos.kos']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pengaduanList = $query->latest()->paginate(10)->withQueryString();

        $totalPengaduan = PengaduanSistem::count();
        $menungguCount = PengaduanSistem::where('status', 'menunggu')->count();
        $diprosesCount = PengaduanSistem::where('status', 'diproses')->count();
        $selesaiCount = PengaduanSistem::where('status', 'selesai')->count();

        return view('admin-super.pengaduan.index', compact(
            'pengaduanList',
            'totalPengaduan',
            'menungguCount',
            'diprosesCount',
            'selesaiCount'
        ));
    }

    public function show(PengaduanSistem $pengaduan): View
    {
        $pengaduan->load(['adminKos.kos']);

        return view('admin-super.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, PengaduanSistem $pengaduan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai'],
            'tanggapan' => ['nullable', 'string', 'max:2000'],
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'] ?? $pengaduan->tanggapan,
        ]);

        $statusLabel = match ($validated['status']) {
            'diproses' => 'Sedang Diproses',
            'selesai' => 'Selesai',
            default => 'Menunggu',
        };

        Notifikasi::create([
            'id_admin_super' => Auth::guard('admin_super')->id(),
            'id_admin_kos' => $pengaduan->id_admin_kos,
            'judul' => "Tanggapan Pengaduan Website ({$statusLabel})",
            'pesan' => "Pengaduan \"{$pengaduan->judul}\" diperbarui ke status {$statusLabel}."
                . (! empty($validated['tanggapan']) ? " Tanggapan: {$validated['tanggapan']}" : ''),
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        return back()->with('success', 'Status dan tanggapan pengaduan berhasil disimpan.');
    }
}
