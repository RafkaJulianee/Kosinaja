<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Langganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KamarController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKos = Auth::guard('admin_kos')->user();
        $adminKosId = $adminKos->id_admin_kos;
        $kosList = Kos::where('id_admin_kos', $adminKosId)->get();
        $kosIds = $kosList->pluck('id_kos');

        $kamarList = Kamar::with(['kos', 'fotoKamar'])
            ->whereIn('id_kos', $kosIds)
            ->latest()
            ->get();

        $kuotaKamar = $adminKos->currentRoomQuota();

        return view('admin-kos.kamar.index', compact('kamarList', 'kosList', 'kuotaKamar'));
    }

    /** Tampilkan form untuk menambahkan data baru. */
    public function create(): View|RedirectResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();
        $kuotaKamar = $adminKos->currentRoomQuota();

        if ($kuotaKamar['penuh']) {
            return redirect()->route('admin.kamar.index')
                ->with('error', "Kuota kamar {$kuotaKamar['nama_paket']} sudah penuh ({$kuotaKamar['terpakai']}/{$kuotaKamar['batas_kamar']} kamar). Upgrade paket langganan untuk menambah kamar lagi.");
        }

        $kosList = Kos::where('id_admin_kos', $adminKos->id_admin_kos)->get();

        return view('admin-kos.kamar.create', compact('kosList', 'kuotaKamar'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $validated = $request->validate([
            'id_kos' => ['required', 'exists:tb_kos,id_kos'],
            'nama_kamar' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'foto_kamar' => ['nullable', 'array'],
            'foto_kamar.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'id_kos.required' => 'Pilih properti kos terlebih dahulu.',
            'foto_kamar.*.image' => 'Semua file foto kamar harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_kamar.*.max' => 'Ukuran masing-masing foto kamar maksimal 2MB.',
        ]);

        $kos = Kos::where('id_kos', $validated['id_kos'])
            ->where('id_admin_kos', $adminKosId)
            ->firstOrFail();

        $adminKos = Auth::guard('admin_kos')->user();
        $kuotaKamar = $adminKos->currentRoomQuota();

        if ($kuotaKamar['penuh']) {
            return back()->withInput()->with('error', "Kuota kamar {$kuotaKamar['nama_paket']} sudah mencapai batas maksimal ({$kuotaKamar['terpakai']}/{$kuotaKamar['batas_kamar']} kamar). Silakan upgrade paket langganan Anda.");
        }

        DB::transaction(function () use ($request, $kos, $validated) {
            $kamar = $kos->kamar()->create([
                'nama_kamar' => $validated['nama_kamar'],
                'harga' => $validated['harga'],
                'kapasitas' => $validated['kapasitas'],
                'status' => $validated['status'],
            ]);

            if ($request->hasFile('foto_kamar')) {
                foreach ($request->file('foto_kamar') as $idx => $file) {
                    $path = $file->store('kamar', 'public');
                    $kamar->fotoKamar()->create([
                        'path_foto' => $path,
                        'urutan' => $idx,
                    ]);
                }
            }
        });

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar beserta foto berhasil ditambahkan.');
    }

    /** Tampilkan form untuk mengubah data yang dipilih. */
    public function edit(Kamar $kamar): View
    {
        $this->authorizeOwner($kamar);
        $kamar->load('fotoKamar');
        $kosList = Kos::where('id_admin_kos', Auth::guard('admin_kos')->id())->get();

        return view('admin-kos.kamar.edit', compact('kamar', 'kosList'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $this->authorizeOwner($kamar);

        $validated = $request->validate([
            'id_kos' => ['required', 'exists:tb_kos,id_kos'],
            'nama_kamar' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
            'foto_kamar' => ['nullable', 'array'],
            'foto_kamar.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'array'],
            'hapus_foto.*' => ['integer'],
        ], [
            'foto_kamar.*.image' => 'Semua file foto kamar harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_kamar.*.max' => 'Ukuran masing-masing foto kamar maksimal 2MB.',
        ]);

        Kos::where('id_kos', $validated['id_kos'])
            ->where('id_admin_kos', Auth::guard('admin_kos')->id())
            ->firstOrFail();

        DB::transaction(function () use ($request, $kamar, $validated) {
            $kamar->update([
                'id_kos' => $validated['id_kos'],
                'nama_kamar' => $validated['nama_kamar'],
                'harga' => $validated['harga'],
                'kapasitas' => $validated['kapasitas'],
                'status' => $validated['status'],
            ]);

            if (! empty($validated['hapus_foto'])) {
                $toDelete = $kamar->fotoKamar()
                    ->whereIn('id_foto_kamar', $validated['hapus_foto'])
                    ->get();

                foreach ($toDelete as $foto) {
                    Storage::disk('public')->delete($foto->path_foto);
                    $foto->delete();
                }
            }

            if ($request->hasFile('foto_kamar')) {
                $nextOrder = ((int) $kamar->fotoKamar()->max('urutan')) + 1;
                foreach ($request->file('foto_kamar') as $idx => $file) {
                    $path = $file->store('kamar', 'public');
                    $kamar->fotoKamar()->create([
                        'path_foto' => $path,
                        'urutan' => $nextOrder + $idx,
                    ]);
                }
            }
        });

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar & foto berhasil diperbarui.');
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(Kamar $kamar): RedirectResponse
    {
        $this->authorizeOwner($kamar);
        $kamar->load('fotoKamar');

        foreach ($kamar->fotoKamar as $foto) {
            Storage::disk('public')->delete($foto->path_foto);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(Kamar $kamar): void
    {
        abort_if($kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
