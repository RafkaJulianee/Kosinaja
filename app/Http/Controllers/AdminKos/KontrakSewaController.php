<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KontrakSewaController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $query = KontrakSewa::with(['booking.penghuni', 'booking.kamar.kos'])
            ->whereHas('booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $kontrakList = $query->latest()->paginate(15);

        return view('admin-kos.kontrak.index', compact('kontrakList'));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(KontrakSewa $kontrak): View
    {
        $this->authorizeOwner($kontrak);
        $kontrak->load(['booking.penghuni', 'booking.kamar.kos', 'tagihan.pembayaranSewa']);

        return view('admin-kos.kontrak.show', compact('kontrak'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request, KontrakSewa $kontrak): RedirectResponse
    {
        $this->authorizeOwner($kontrak);

        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_berakhir' => ['required', 'date', 'after:tanggal_mulai'],
            'total_harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:aktif,berakhir,dibatalkan'],
            'file_kontrak' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        if ($request->hasFile('file_kontrak')) {
            if ($kontrak->file_kontrak) {
                Storage::disk('public')->delete($kontrak->file_kontrak);
            }
            $validated['file_kontrak'] = $request->file('file_kontrak')->store('kontrak', 'public');
        }

        $kontrak->update($validated);

        if (in_array($validated['status'], ['berakhir', 'dibatalkan'], true)) {
            $kontrak->booking->kamar->update(['status' => 'tersedia']);
        }

        return redirect()->route('admin-kos.kontrak.show', $kontrak)
            ->with('success', 'Kontrak sewa berhasil diperbarui.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(KontrakSewa $kontrak): void
    {
        abort_if($kontrak->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
