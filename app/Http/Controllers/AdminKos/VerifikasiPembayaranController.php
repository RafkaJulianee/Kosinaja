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

        $pembayaranList = $query->latest('tanggal_pembayaran')->paginate(10);

        return view('admin-kos.verifikasi-pembayaran.index', compact('pembayaranList'));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(PembayaranSewa $pembayaran): View
    {
        $this->authorizeOwner($pembayaran);
        $pembayaran->load(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar.kos']);

        return view('admin-kos.verifikasi-pembayaran.show', compact('pembayaran'));
    }

    /** Setujui pembayaran sewa dan tandai tagihan lunas. */
    public function setujui(PembayaranSewa $pembayaran): RedirectResponse
    {
        $this->authorizeOwner($pembayaran);
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return redirect()->route('admin.verifikasi.index')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $adminKosId = Auth::guard('admin_kos')->id();

        DB::transaction(function () use ($pembayaran, $adminKosId) {
            $pembayaran->update([
                'status' => 'disetujui',
                'id_admin_kos' => $adminKosId,
            ]);

            $tagihan = $pembayaran->tagihan()->with('kontrakSewa.booking.penghuni')->first();
            if ($tagihan) {
                $tagihan->update(['status' => 'lunas']);

                Notifikasi::create([
                    'id_admin_kos' => $adminKosId,
                    'id_penghuni' => $tagihan->kontrakSewa->booking->id_penghuni,
                    'judul' => 'Pembayaran Sewa Disetujui',
                    'pesan' => 'Pembayaran sewa Anda sebesar Rp '.number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.').' telah disetujui dan tagihan dinyatakan lunas.',
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pembayaran sewa disetujui. Pemasukan telah masuk ke Dashboard.');
    }

    /** Tolak pembayaran sewa dan kembalikan status tagihan. */
    public function tolak(Request $request, PembayaranSewa $pembayaran): RedirectResponse
    {
        $this->authorizeOwner($pembayaran);
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return redirect()->route('admin.verifikasi.index')
                ->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $adminKosId = Auth::guard('admin_kos')->id();

        DB::transaction(function () use ($validated, $pembayaran, $adminKosId) {
            $pembayaran->update([
                'status' => 'ditolak',
                'id_admin_kos' => $adminKosId,
            ]);

            $tagihan = $pembayaran->tagihan()->with('kontrakSewa.booking.penghuni')->first();
            if ($tagihan) {
                $tagihan->update(['status' => 'belum_bayar']);
                $catatan = $validated['catatan'] ?? 'Silakan unggah ulang bukti pembayaran yang valid.';

                Notifikasi::create([
                    'id_admin_kos' => $adminKosId,
                    'id_penghuni' => $tagihan->kontrakSewa->booking->id_penghuni,
                    'judul' => 'Pembayaran Sewa Ditolak',
                    'pesan' => "Pembayaran sewa Anda ditolak. {$catatan}",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pembayaran sewa ditolak.');
    }

    /** Jalankan proses verifikasi. */
    public function verifikasi(Request $request, PembayaranSewa $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return $validated['status'] === 'disetujui'
            ? $this->setujui($pembayaran)
            : $this->tolak($request, $pembayaran);
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(PembayaranSewa $pembayaran): void
    {
        abort_if($pembayaran->tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
