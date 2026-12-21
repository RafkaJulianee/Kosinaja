<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $pengaduanList = Pengaduan::with(['kontrakSewa.booking.kamar.kos'])
            ->where('id_penghuni', $penghuniId)
            ->latest('tanggal_pengaduan')
            ->paginate(10);

        return view('penghuni.pengaduan.index', compact('pengaduanList'));
    }

    /** Tampilkan form untuk menambahkan data baru. */
    public function create(): View
    {
        $penghuniId = Auth::guard('penghuni')->id();

        $kontrakAktif = KontrakSewa::with(['booking.kamar.kos'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->where('status', 'aktif')
            ->get();

        return view('penghuni.pengaduan.create', compact('kontrakAktif'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();

        $validated = $request->validate([
            'id_kontrak' => ['required', 'exists:tb_kontrak_sewa,id_kontrak'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        $kontrak = KontrakSewa::with('booking.kamar.kos')
            ->where('id_kontrak', $validated['id_kontrak'])
            ->whereHas('booking', fn ($q) => $q->where('id_penghuni', $penghuni->id_penghuni))
            ->firstOrFail();

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('pengaduan', 'public')
            : null;

        Pengaduan::create([
            'id_penghuni' => $penghuni->id_penghuni,
            'id_kontrak' => $kontrak->id_kontrak,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'gambar' => $gambarPath,
            'tanggal_pengaduan' => now(),
            'status' => 'menunggu_penanganan',
        ]);

        Notifikasi::create([
            'id_admin_kos' => $kontrak->booking->kamar->kos->id_admin_kos,
            'id_penghuni' => $penghuni->id_penghuni,
            'judul' => 'Pengaduan Baru dari Penghuni',
            'pesan' => "Penghuni {$penghuni->nama} mengajukan pengaduan: {$validated['judul']}.",
            'tanggal' => now(),
            'status' => 'belum_dibaca',
        ]);

        return redirect()->route('penghuni.pengaduan')
            ->with('success', 'Pengaduan berhasil dikirim dan menunggu penanganan.');
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(Pengaduan $pengaduan): View
    {
        abort_if($pengaduan->id_penghuni !== Auth::guard('penghuni')->id(), 403);
        $pengaduan->load(['kontrakSewa.booking.kamar.kos']);

        return view('penghuni.pengaduan.show', compact('pengaduan'));
    }
}
