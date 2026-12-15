<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\PengaturanPembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanPembayaranController extends Controller
{
    public function index(): View
    {
        $pengaturan = PengaturanPembayaran::first();

        return view('admin-super.pengaturan-pembayaran.index', compact('pengaturan'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_metode' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:100'],
            'atas_nama' => ['required', 'string', 'max:100'],
            'gambar_qris' => ['nullable', 'image', 'max:2048'],
        ]);

        $pengaturan = PengaturanPembayaran::first() ?? new PengaturanPembayaran();

        if ($request->hasFile('gambar_qris')) {
            if ($pengaturan->gambar_qris && Storage::disk('public')->exists($pengaturan->gambar_qris)) {
                Storage::disk('public')->delete($pengaturan->gambar_qris);
            }
            $validated['gambar_qris'] = $request->file('gambar_qris')->store('qris', 'public');
        }

        $pengaturan->fill($validated)->save();

        return back()->with('success', 'Pengaturan rekening & QRIS berhasil diperbarui.');
    }
}
