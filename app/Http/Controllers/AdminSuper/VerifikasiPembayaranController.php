<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PembayaranLangganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiPembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $query = PembayaranLangganan::with(['langganan.adminKos', 'langganan.paket', 'adminSuper']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pembayaranList = $query->latest('tanggal_pembayaran')->paginate(15);

        return view('admin-super.verifikasi-pembayaran.index', compact('pembayaranList'));
    }

    public function show(PembayaranLangganan $pembayaran): View
    {
        $pembayaran->load(['langganan.adminKos', 'langganan.paket', 'adminSuper']);

        return view('admin-super.verifikasi-pembayaran.show', compact('pembayaran'));
    }

    public function setujui(PembayaranLangganan $pembayaran): RedirectResponse
    {
        return $this->prosesVerifikasi($pembayaran, 'disetujui');
    }

    public function tolak(Request $request, PembayaranLangganan $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->prosesVerifikasi($pembayaran, 'ditolak', $validated['catatan'] ?? null);
    }

    public function verifikasi(Request $request, PembayaranLangganan $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->prosesVerifikasi($pembayaran, $validated['status'], $validated['catatan'] ?? null);
    }

    private function prosesVerifikasi(PembayaranLangganan $pembayaran, string $status, ?string $catatan = null): RedirectResponse
    {
        $adminSuper = Auth::guard('admin_super')->user();

        DB::transaction(function () use ($status, $catatan, $pembayaran, $adminSuper) {
            $pembayaran->update([
                'status' => $status,
                'id_admin_super' => $adminSuper->id_admin_super,
            ]);

            $langganan = $pembayaran->langganan()->with(['paket', 'adminKos'])->first();

            if ($status === 'disetujui') {
                $durasiHari = $langganan->paket->durasi;
                $langganan->update([
                    'tanggal_mulai' => now()->toDateString(),
                    'tanggal_berakhir' => now()->addDays($durasiHari)->toDateString(),
                    'status' => 'aktif',
                ]);

                $langganan->adminKos->update([
                    'status_akun' => 'aktif',
                ]);

                $pesan = "Pembayaran langganan paket {$langganan->paket->nama_paket} Anda telah disetujui. Akun dan langganan Anda kini aktif.";
            } else {
                $langganan->update([
                    'status' => 'ditolak',
                ]);

                $catatanText = $catatan ?: 'Silakan periksa kembali bukti pembayaran Anda.';
                $pesan = "Pembayaran langganan paket {$langganan->paket->nama_paket} ditolak. {$catatanText}";
            }

            Notifikasi::create([
                'id_admin_super' => $adminSuper->id_admin_super,
                'id_admin_kos' => $langganan->id_admin_kos,
                'judul' => 'Hasil Verifikasi Pembayaran Langganan',
                'pesan' => $pesan,
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin-super.verifikasi-pembayaran.index')
            ->with('success', 'Status pembayaran langganan berhasil diverifikasi.');
    }
}
