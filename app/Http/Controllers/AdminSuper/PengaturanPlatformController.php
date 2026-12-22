<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\AdminSuper;
use App\Models\PembayaranLangganan;
use App\Models\PengaturanPlatform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaturanPlatformController extends Controller
{
    /** Tampilkan halaman pengaturan platform, akun Admin Super, dan QRIS resmi. */
    public function index(): View
    {
        $pengaturan = PengaturanPlatform::current();
        $adminSuper = Auth::guard('admin_super')->user() ?? AdminSuper::first();
        $pendingVerifikasiCount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();

        return view('admin-super.pengaturan', compact(
            'pengaturan',
            'adminSuper',
            'pendingVerifikasiCount'
        ));
    }

    /** Simpan perubahan pengaturan platform, kredensial Admin Super, dan gambar QRIS. */
    public function update(Request $request): RedirectResponse
    {
        $pengaturan = PengaturanPlatform::current();
        $adminSuper = Auth::guard('admin_super')->user() ?? AdminSuper::firstOrFail();

        $validated = $request->validate([
            'nama_platform' => ['required', 'string', 'max:150'],
            'wa_platform' => ['nullable', 'string', 'max:30'],
            'email_platform' => ['nullable', 'email', 'max:100'],
            'pesan_instruksi' => ['nullable', 'string', 'max:250'],
            'merchant_qris' => ['required', 'string', 'max:120'],
            'nomor_dana' => ['nullable', 'string', 'max:50'],
            'nama_bank' => ['nullable', 'string', 'max:60'],
            'no_rekening' => ['nullable', 'string', 'max:50'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:100'],
            'qris_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'nama_superadmin' => ['required', 'string', 'max:100'],
            'email_superadmin' => [
                'required',
                'email',
                'max:100',
                Rule::unique('tb_admin_super', 'email')->ignore($adminSuper->id_admin_super, 'id_admin_super'),
            ],
            'password_baru' => ['nullable', 'string', 'min:6'],
        ]);

        $platformData = [
            'nama_platform' => $validated['nama_platform'],
            'wa_platform' => $validated['wa_platform'] ?? null,
            'email_platform' => $validated['email_platform'] ?? null,
            'pesan_instruksi' => $validated['pesan_instruksi'] ?? null,
            'merchant_qris' => $validated['merchant_qris'],
            'nomor_dana' => $validated['nomor_dana'] ?? null,
            'nama_bank' => $validated['nama_bank'] ?? null,
            'no_rekening' => $validated['no_rekening'] ?? null,
            'atas_nama_rekening' => $validated['atas_nama_rekening'] ?? null,
        ];

        if ($request->hasFile('qris_image')) {
            if ($pengaturan->qris_image && Storage::disk('public')->exists($pengaturan->qris_image)) {
                Storage::disk('public')->delete($pengaturan->qris_image);
            }
            $platformData['qris_image'] = $request->file('qris_image')->store('platform', 'public');
        }

        $pengaturan->update($platformData);

        $adminData = [
            'nama' => $validated['nama_superadmin'],
            'email' => $validated['email_superadmin'],
        ];
        if (! empty($validated['password_baru'])) {
            $adminData['password'] = $validated['password_baru'];
        }
        $adminSuper->update($adminData);

        return redirect()->route('admin-super.pengaturan-platform')
            ->with('success', 'Pengaturan Platform, Kredensial Admin Super & QRIS DANA berhasil disimpan.');
    }
}
