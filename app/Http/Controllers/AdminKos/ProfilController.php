<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\AdminKos;
use App\Models\Kos;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        /** @var AdminKos $adminKos */
        $adminKos = Auth::guard('admin_kos')->user();
        $kos = Kos::with(['fasilitas', 'peraturan', 'durasiSewa'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->first();

        return view('admin-kos.profil', compact('adminKos', 'kos'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        /** @var AdminKos $adminKos */
        $adminKos = Auth::guard('admin_kos')->user();

        if ($request->has('nama_kos') || $request->has('alamat')) {
            $validated = $request->validate([
                'nama_kos' => ['required', 'string', 'max:150'],
                'alamat' => ['required', 'string'],
                'deskripsi' => ['nullable', 'string', 'max:300'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'link_maps' => ['nullable', 'string', 'max:1000'],
                'biaya_layanan' => ['nullable', 'numeric', 'min:0'],
                'deposit_kamar' => ['nullable', 'numeric', 'min:0'],
                'nama_bank' => ['nullable', 'string', 'max:60'],
                'no_rekening' => ['nullable', 'string', 'max:50'],
                'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
                'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'remove_qris' => ['nullable'],
                'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'remove_gambar' => ['nullable'],
                'fasilitas' => ['nullable', 'array'],
                'fasilitas.*' => ['nullable', 'string', 'max:100'],
                'peraturan' => ['nullable', 'array'],
                'peraturan.*' => ['nullable', 'string'],
                'durasi_sewa' => ['nullable', 'array'],
                'durasi_sewa.*.jumlah_bulan' => ['required', 'integer', 'min:1', 'max:60'],
                'durasi_sewa.*.diskon_persen' => ['nullable', 'integer', 'min:0', 'max:90'],
                'durasi_sewa.*.badge' => ['nullable', 'string', 'max:50'],
                'durasi_sewa.*.is_favorit' => ['nullable'],
            ], [
                'nama_kos.required' => 'Nama Kos wajib diisi.',
                'alamat.required' => 'Alamat Lengkap wajib diisi.',
                'gambar.image' => 'File foto kos harus berupa gambar (JPG/PNG).',
                'gambar.max' => 'Ukuran foto kos maksimal 2MB.',
            ]);

            $kos = DB::transaction(function () use ($request, $adminKos, $validated) {
                $existing = Kos::where('id_admin_kos', $adminKos->id_admin_kos)->first();
                $gambarPath = $existing?->gambar;

                if ($request->hasFile('gambar')) {
                    if ($gambarPath) {
                        Storage::disk('public')->delete($gambarPath);
                    }
                    $gambarPath = $request->file('gambar')->store('kos', 'public');
                } elseif ($request->boolean('remove_gambar')) {
                    if ($gambarPath) {
                        Storage::disk('public')->delete($gambarPath);
                    }
                    $gambarPath = null;
                }

                $kosRecord = Kos::updateOrCreate(
                    ['id_admin_kos' => $adminKos->id_admin_kos],
                    [
                        'nama_kos' => trim($validated['nama_kos']),
                        'alamat' => trim($validated['alamat']),
                        'deskripsi' => isset($validated['deskripsi']) && trim($validated['deskripsi']) !== ''
                            ? trim($validated['deskripsi'])
                            : null,
                        'gambar' => $gambarPath,
                        'latitude' => $validated['latitude'] ?? null,
                        'longitude' => $validated['longitude'] ?? null,
                        'link_maps' => isset($validated['link_maps']) && trim($validated['link_maps']) !== ''
                            ? trim($validated['link_maps'])
                            : null,
                        'biaya_layanan' => isset($validated['biaya_layanan']) && $validated['biaya_layanan'] !== ''
                            ? (int) $validated['biaya_layanan']
                            : 0,
                        'deposit_kamar' => isset($validated['deposit_kamar']) && $validated['deposit_kamar'] !== ''
                            ? (int) $validated['deposit_kamar']
                            : 0,
                    ]
                );

                $kosRecord->fasilitas()->delete();
                foreach ($validated['fasilitas'] ?? [] as $namaFasilitas) {
                    $trimmed = trim((string) $namaFasilitas);
                    if ($trimmed !== '') {
                        $kosRecord->fasilitas()->create([
                            'nama_fasilitas' => $trimmed,
                        ]);
                    }
                }

                $kosRecord->peraturan()->delete();
                foreach ($validated['peraturan'] ?? [] as $namaPeraturan) {
                    $trimmed = trim((string) $namaPeraturan);
                    if ($trimmed !== '') {
                        $kosRecord->peraturan()->create([
                            'nama_peraturan' => $trimmed,
                        ]);
                    }
                }

                $kosRecord->durasiSewa()->delete();
                foreach ($validated['durasi_sewa'] ?? [] as $dur) {
                    $bulan = (int) ($dur['jumlah_bulan'] ?? 0);
                    if ($bulan < 1) {
                        continue;
                    }
                    $diskon = (int) ($dur['diskon_persen'] ?? 0);
                    $badge = isset($dur['badge']) && trim((string) $dur['badge']) !== ''
                        ? trim((string) $dur['badge'])
                        : ($diskon > 0 ? "Hemat {$diskon}%" : 'Reguler');
                    $kosRecord->durasiSewa()->create([
                        'jumlah_bulan' => $bulan,
                        'label' => $bulan === 12 ? '12 Bulan' : "{$bulan} Bulan",
                        'diskon_persen' => $diskon,
                        'badge' => $badge,
                        'is_favorit' => filter_var($dur['is_favorit'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    ]);
                }

                return $kosRecord;
            });

            $adminUpdate = [];
            if (array_key_exists('nama_bank', $validated) || array_key_exists('no_rekening', $validated) || array_key_exists('atas_nama_rekening', $validated)) {
                $adminUpdate['nama_bank'] = isset($validated['nama_bank']) && trim((string) $validated['nama_bank']) !== '' ? trim((string) $validated['nama_bank']) : null;
                $adminUpdate['no_rekening'] = isset($validated['no_rekening']) && trim((string) $validated['no_rekening']) !== '' ? trim((string) $validated['no_rekening']) : null;
                $adminUpdate['atas_nama_rekening'] = isset($validated['atas_nama_rekening']) && trim((string) $validated['atas_nama_rekening']) !== '' ? trim((string) $validated['atas_nama_rekening']) : null;
            }

            if ($request->hasFile('qris_image')) {
                if ($adminKos->qris_image) {
                    Storage::disk('public')->delete($adminKos->qris_image);
                }
                $adminUpdate['qris_image'] = $request->file('qris_image')->store('qris', 'public');
            } elseif ($request->boolean('remove_qris')) {
                if ($adminKos->qris_image) {
                    Storage::disk('public')->delete($adminKos->qris_image);
                }
                $adminUpdate['qris_image'] = null;
            }

            if (! empty($adminUpdate)) {
                $adminKos->update($adminUpdate);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profil & fasilitas kos berhasil disimpan dan tampil di katalog publik!',
                    'kos' => [
                        'id_kos' => $kos->id_kos,
                        'nama_kos' => $kos->nama_kos,
                        'gambar_url' => $kos->gambar ? url('media/'.$kos->gambar) : null,
                    ],
                    'qris_url' => $adminKos->qris_image ? url('media/'.$adminKos->qris_image) : null,
                ]);
            }

            return back()->with('success', 'Profil & fasilitas kos berhasil diperbarui.');
        }

        $validatedAdmin = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', "unique:tb_admin_kos,email,{$adminKos->id_admin_kos},id_admin_kos"],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'nama_bank' => ['nullable', 'string', 'max:60'],
            'no_rekening' => ['nullable', 'string', 'max:50'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_qris' => ['nullable'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        unset($validatedAdmin['qris_image'], $validatedAdmin['remove_qris']);

        if (empty($validatedAdmin['password'])) {
            unset($validatedAdmin['password']);
        }

        if ($request->hasFile('qris_image')) {
            if ($adminKos->qris_image) {
                Storage::disk('public')->delete($adminKos->qris_image);
            }
            $validatedAdmin['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        } elseif ($request->boolean('remove_qris')) {
            if ($adminKos->qris_image) {
                Storage::disk('public')->delete($adminKos->qris_image);
            }
            $validatedAdmin['qris_image'] = null;
        }

        $adminKos->update($validatedAdmin);

        return back()->with('success', 'Profil Admin Kos berhasil diperbarui.');
    }
}
