<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\PaketLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaketLanggananController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $paketList = PaketLangganan::withCount([
            'langganan',
            'langganan as aktif_count' => fn ($q) => $q->where('status', 'aktif'),
        ])->orderBy('harga')->paginate(15);

        $totalPaket = PaketLangganan::count();
        $totalAktif = $paketList->sum('aktif_count');
        $paketTerpopuler = $paketList->sortByDesc('aktif_count')->first();
        $rataHarga = $totalPaket > 0 ? (float) PaketLangganan::avg('harga') : 0;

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
<<<<<<< HEAD
        $request->merge([
            'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
=======
        $rawHarga = preg_replace('/\D+/', '', (string) $request->input('harga', $request->input('harga_paket', '0')));
        $request->merge([
            'harga' => $rawHarga !== '' ? $rawHarga : 0,
            'durasi' => $request->input('durasi', $request->input('durasi_hari', 30)),
            'fitur' => $request->input('fitur', $request->input('fitur_paket')),
>>>>>>> ce18b4be53834184ee96996581e6135256774272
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
<<<<<<< HEAD
        $request->merge([
            'harga' => preg_replace('/[^0-9]/', '', (string) $request->input('harga')),
=======
        $rawHarga = preg_replace('/\D+/', '', (string) $request->input('harga', $request->input('harga_paket', '0')));
        $request->merge([
            'harga' => $rawHarga !== '' ? $rawHarga : 0,
            'durasi' => $request->input('durasi', $request->input('durasi_hari', 30)),
            'fitur' => $request->input('fitur', $request->input('fitur_paket')),
>>>>>>> ce18b4be53834184ee96996581e6135256774272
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
