<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\Notifikasi;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $query = Tagihan::with(['kontrakSewa.booking.penghuni', 'kontrakSewa.booking.kamar.kos', 'pembayaranSewa'])
            ->whereHas('kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $tagihanList = $query->latest('tanggal_tagihan')->paginate(15);

        return view('admin-kos.tagihan.index', compact('tagihanList'));
    }

    /** Tampilkan form untuk menambahkan data baru. */
    public function create(): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $kontrakList = KontrakSewa::with(['booking.penghuni', 'booking.kamar.kos'])
            ->whereHas('booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->where('status', 'aktif')
            ->get();

        return view('admin-kos.tagihan.create', compact('kontrakList'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $validated = $request->validate([
            'id_kontrak' => ['required', 'exists:tb_kontrak_sewa,id_kontrak'],
            'tanggal_tagihan' => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_tagihan'],
            'jumlah_tagihan' => ['required', 'numeric', 'min:0'],
        ]);

        $kontrak = KontrakSewa::with('booking.penghuni')
            ->where('id_kontrak', $validated['id_kontrak'])
            ->whereHas('booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->firstOrFail();

        Tagihan::create([
            'id_kontrak' => $kontrak->id_kontrak,
            'tanggal_tagihan' => $validated['tanggal_tagihan'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
            'jumlah_tagihan' => $validated['jumlah_tagihan'],
            'status' => 'belum_bayar',
        ]);

        Notifikasi::create([
            'id_admin_kos' => $adminKosId,
            'id_penghuni' => $kontrak->booking->id_penghuni,
            'judul' => 'Tagihan Sewa Baru',
            'pesan' => 'Tagihan sewa baru sebesar Rp '.number_format((float) $validated['jumlah_tagihan'], 0, ',', '.')." jatuh tempo pada {$validated['tanggal_jatuh_tempo']}.",
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        return redirect()->route('admin-kos.tagihan.index')
            ->with('success', 'Tagihan sewa berhasil dibuat.');
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(Tagihan $tagihan): RedirectResponse
    {
        abort_if($tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);

        $tagihan->delete();

        return redirect()->route('admin-kos.tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }
}
