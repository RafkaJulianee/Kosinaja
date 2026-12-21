<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\PaketLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaketLanggananController extends Controller
{
    /** Tampilkan daftar 3 paket langganan tetap (1 Uji Coba + 2 Berbayar, hanya bisa diedit). */
    public function index(): View
    {
        if (PaketLangganan::count() === 0) {
            PaketLangganan::insert([
                [
                    'nama_paket' => 'Uji Coba Gratis',
                    'harga' => 0,
                    'batas_kamar' => 5,
                    'durasi' => 30,
                    'fitur' => "Gratis penuh selama 30 hari pertama\nKelola hingga 5 kamar kos\nTampil di halaman utama Kosin Aja\nTerima pengajuan booking & data penghuni\nKelola kontrak sewa & tagihan bulanan\nTerima laporan pengaduan penghuni",
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_paket' => 'Paket Starter',
                    'harga' => 49000,
                    'batas_kamar' => 25,
                    'durasi' => 30,
                    'fitur' => "Kelola hingga 25 kamar kos aktif\nSemua fitur Uji Coba Gratis\nTagihan otomatis & verifikasi pembayaran\nPembayaran awal via Midtrans Gateway\nLaporan keuangan bulanan & export Excel\nNotifikasi real-time & ulasan bintang penghuni\nCocok untuk kos rumahan & menengah",
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama_paket' => 'Paket Pro',
                    'harga' => 99000,
                    'batas_kamar' => 50,
                    'durasi' => 30,
                    'fitur' => "Kelola hingga 50 kamar kos aktif\nSemua fitur Paket Starter tanpa batas\nLaporan keuangan lengkap (Excel & Cetak PDF)\nManajemen pengaduan penghuni & website\nPrioritas bantuan langsung dari Super Admin\nBadge mitra unggulan untuk tarik lebih banyak penyewa\nCocok untuk kos besar & multi-lantai",
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $paketList = PaketLangganan::withCount([
            'langganan',
            'langganan as aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderBy('harga')->paginate(10);

        $totalPaket = PaketLangganan::count();
        $totalAktif = $paketList->sum('aktif_count');
        $paketTerpopuler = $paketList->sortByDesc('aktif_count')->first();
        $rataHarga = $totalPaket > 0 ? (float) PaketLangganan::where('harga', '>', 0)->avg('harga') : 0;

        return view('admin-super.paket-langganan.index', compact(
            'paketList',
            'totalPaket',
            'totalAktif',
            'paketTerpopuler',
            'rataHarga'
        ));
    }

    /** Tampilkan form untuk menambahkan data baru. */
    public function create(): View
    {
        return view('admin-super.paket-langganan.create');
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $rawHarga = preg_replace('/\D+/', '', (string) $request->input('harga', $request->input('harga_paket', '0')));
        $request->merge([
            'harga' => $rawHarga !== '' ? $rawHarga : 0,
            'durasi' => $request->input('durasi', $request->input('durasi_hari', 30)),
            'fitur' => $request->input('fitur', $request->input('fitur_paket')),
        ]);

        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'batas_kamar' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1'],
            'fitur' => ['nullable', 'string'],
        ]);

        PaketLangganan::create($validated);

        return redirect()->route('admin-super.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil ditambahkan.');
    }

    /** Tampilkan form untuk mengubah data yang dipilih. */
    public function edit(PaketLangganan $paketLangganan): View
    {
        return view('admin-super.paket-langganan.edit', compact('paketLangganan'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request, PaketLangganan $paketLangganan): RedirectResponse
    {
        $rawHarga = preg_replace('/\D+/', '', (string) $request->input('harga', $request->input('harga_paket', '0')));
        $request->merge([
            'harga' => $rawHarga !== '' ? $rawHarga : 0,
            'durasi' => $request->input('durasi', $request->input('durasi_hari', 30)),
            'fitur' => $request->input('fitur', $request->input('fitur_paket')),
        ]);

        $validated = $request->validate([
            'nama_paket' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'batas_kamar' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1'],
            'fitur' => ['nullable', 'string'],
        ]);

        $paketLangganan->update($validated);

        return redirect()->route('admin-super.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil diperbarui.');
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(PaketLangganan $paketLangganan): RedirectResponse
    {
        if ($paketLangganan->langganan()->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena sedang digunakan oleh langganan.');
        }

        $paketLangganan->delete();

        return redirect()->route('admin-super.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil dihapus.');
    }
}
