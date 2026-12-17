<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kos;
use App\Models\Peraturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertiKosController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $kosList = Kos::withCount('kamar')
            ->with(['fasilitas', 'peraturan'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->latest()
            ->paginate(10);

        return view('admin-kos.properti-kos.index', compact('kosList'));
    }

    /** Tampilkan form untuk menambahkan data baru. */
    public function create(): View
    {
        return view('admin-kos.properti-kos.create');
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $validated = $request->validate([
            'nama_kos' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['nullable', 'string', 'max:100'],
            'peraturan' => ['nullable', 'array'],
            'peraturan.*' => ['nullable', 'string'],
        ]);

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('kos', 'public')
            : null;

        $kos = Kos::create([
            'id_admin_kos' => $adminKos->id_admin_kos,
            'nama_kos' => $validated['nama_kos'],
            'alamat' => $validated['alamat'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar' => $gambarPath,
        ]);

        foreach (array_filter($validated['fasilitas'] ?? []) as $namaFasilitas) {
            Fasilitas::create([
                'id_kos' => $kos->id_kos,
                'nama_fasilitas' => $namaFasilitas,
            ]);
        }

        foreach (array_filter($validated['peraturan'] ?? []) as $namaPeraturan) {
            Peraturan::create([
                'id_kos' => $kos->id_kos,
                'nama_peraturan' => $namaPeraturan,
            ]);
        }

        return redirect()->route('admin-kos.properti-kos.index')
            ->with('success', 'Properti kos berhasil ditambahkan.');
    }

    /** Tampilkan form untuk mengubah data yang dipilih. */
    public function edit(Kos $kos): View
    {
        $this->authorizeOwner($kos);
        $kos->load(['fasilitas', 'peraturan']);

        return view('admin-kos.properti-kos.edit', compact('kos'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request, Kos $kos): RedirectResponse
    {
        $this->authorizeOwner($kos);

        $validated = $request->validate([
            'nama_kos' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($kos->gambar) {
                Storage::disk('public')->delete($kos->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kos', 'public');
        }

        $kos->update($validated);

        return redirect()->route('admin-kos.properti-kos.index')
            ->with('success', 'Data properti kos berhasil diperbarui.');
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(Kos $kos): RedirectResponse
    {
        $this->authorizeOwner($kos);

        if ($kos->gambar) {
            Storage::disk('public')->delete($kos->gambar);
        }

        $kos->delete();

        return redirect()->route('admin-kos.properti-kos.index')
            ->with('success', 'Properti kos berhasil dihapus.');
    }

    /** Jalankan proses storeFasilitas. */
    public function storeFasilitas(Request $request, Kos $kos): RedirectResponse
    {
        $this->authorizeOwner($kos);

        $validated = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:100'],
        ]);

        $kos->fasilitas()->create($validated);

        return back()->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /** Jalankan proses destroyFasilitas. */
    public function destroyFasilitas(Kos $kos, Fasilitas $fasilitas): RedirectResponse
    {
        $this->authorizeOwner($kos);
        abort_if($fasilitas->id_kos !== $kos->id_kos, 403);

        $fasilitas->delete();

        return back()->with('success', 'Fasilitas berhasil dihapus.');
    }

    /** Jalankan proses storePeraturan. */
    public function storePeraturan(Request $request, Kos $kos): RedirectResponse
    {
        $this->authorizeOwner($kos);

        $validated = $request->validate([
            'nama_peraturan' => ['required', 'string'],
        ]);

        $kos->peraturan()->create($validated);

        return back()->with('success', 'Peraturan berhasil ditambahkan.');
    }

    /** Jalankan proses destroyPeraturan. */
    public function destroyPeraturan(Kos $kos, Peraturan $peraturan): RedirectResponse
    {
        $this->authorizeOwner($kos);
        abort_if($peraturan->id_kos !== $kos->id_kos, 403);

        $peraturan->delete();

        return back()->with('success', 'Peraturan berhasil dihapus.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(Kos $kos): void
    {
        abort_if($kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
