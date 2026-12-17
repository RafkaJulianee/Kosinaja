<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PembayaranSewa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiPembayaranController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $query = PembayaranSewa::with(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar.kos'])
            ->whereHas('tagihan.kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pembayaranList = $query->latest('tanggal_pembayaran')->paginate(15);

        return view('admin-kos.verifikasi-pembayaran.index', compact('pembayaranList'));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(PembayaranSewa $pembayaran): View
    {
        $this->authorizeOwner($pembayaran);
        $pembayaran->load(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar.kos']);

        return view('admin-kos.verifikasi-pembayaran.show', compact('pembayaran'));
    }

    /** Jalankan proses verifikasi. */
    public function verifikasi(Request $request, PembayaranSewa $pembayaran): RedirectResponse
    {
        $this->authorizeOwner($pembayaran);

        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $adminKosId = Auth::guard('admin_kos')->id();

        DB::transaction(function () use ($validated, $pembayaran, $adminKosId) {
            $pembayaran->update([
                'status' => $validated['status'],
                'id_admin_kos' => $adminKosId,
            ]);

            $tagihan = $pembayaran->tagihan()->with('kontrakSewa.booking.penghuni')->first();

            if ($validated['status'] === 'disetujui') {
                $tagihan->update(['status' => 'lunas']);
                $pesan = 'Pembayaran sewa Anda sebesar Rp '.number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.').' telah disetujui dan tagihan dinyatakan lunas.';
            } else {
                $tagihan->update(['status' => 'belum_bayar']);
                $catatan = $validated['catatan'] ?? 'Silakan unggah ulang bukti pembayaran yang valid.';
                $pesan = "Pembayaran sewa Anda ditolak. {$catatan}";
            }

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $tagihan->kontrakSewa->booking->id_penghuni,
                'judul' => 'Hasil Verifikasi Pembayaran Sewa',
                'pesan' => $pesan,
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin-kos.verifikasi-pembayaran.index')
            ->with('success', 'Pembayaran sewa berhasil diverifikasi.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(PembayaranSewa $pembayaran): void
    {
        abort_if($pembayaran->tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
