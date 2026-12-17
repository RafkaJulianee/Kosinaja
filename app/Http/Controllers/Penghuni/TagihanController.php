<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PembayaranSewa;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $tagihanList = Tagihan::with(['kontrakSewa.booking.kamar.kos', 'pembayaranSewa'])
            ->whereHas('kontrakSewa.booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->latest('tanggal_tagihan')
            ->paginate(15);

        return view('penghuni.tagihan-sewa', compact('tagihanList'));
    }

    /** Proses dan simpan bukti pembayaran sewa. */
    public function bayar(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();
        abort_if($tagihan->kontrakSewa->booking->id_penghuni !== $penghuni->id_penghuni, 403);

        if ($tagihan->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $validated = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        $buktiPath = $request->file('bukti_pembayaran')->store('bukti-sewa', 'public');
        $adminKosId = $tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos;

        DB::transaction(function () use ($validated, $tagihan, $buktiPath, $adminKosId, $penghuni) {
            PembayaranSewa::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_admin_kos' => $adminKosId,
                'tanggal_pembayaran' => now(),
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'bukti_pembayaran' => $buktiPath,
                'status' => 'menunggu_verifikasi',
            ]);

            $tagihan->update(['status' => 'menunggu_verifikasi']);

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $penghuni->id_penghuni,
                'judul' => 'Bukti Pembayaran Sewa Baru',
                'pesan' => "Penghuni {$penghuni->nama} telah mengunggah bukti pembayaran sewa dan menunggu verifikasi.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin Kos.');
    }
}
