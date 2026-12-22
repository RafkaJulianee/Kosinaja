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
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $query = PembayaranLangganan::with(['langganan.adminKos.kos', 'langganan.paket', 'adminSuper']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $pembayaranList = $query->latest('tanggal_pembayaran')->paginate(10)->withQueryString();

        $totalSemua = PembayaranLangganan::count();
        $totalMenunggu = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
        $nominalMenunggu = (float) PembayaranLangganan::where('status', 'menunggu_verifikasi')->sum('jumlah_bayar');
        $totalDisetujui = PembayaranLangganan::where('status', 'disetujui')->count();
        $disetujuiBulanIni = PembayaranLangganan::where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', now()->year)
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->count();
        $totalDitolak = PembayaranLangganan::where('status', 'ditolak')->count();

        return view('admin-super.verifikasi-pembayaran.index', compact(
            'pembayaranList',
            'totalSemua',
            'totalMenunggu',
            'nominalMenunggu',
            'totalDisetujui',
            'disetujuiBulanIni',
            'totalDitolak'
        ));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(PembayaranLangganan $pembayaran): View
    {
        $pembayaran->load(['langganan.adminKos', 'langganan.paket', 'adminSuper']);

        return view('admin-super.verifikasi-pembayaran.show', compact('pembayaran'));
    }

    /** Setujui pembayaran langganan dan aktifkan paket Admin Kos. */
    public function setujui(PembayaranLangganan $pembayaran): RedirectResponse
    {
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return redirect()->route('admin-super.verifikasi-pembayaran.index')
                ->with('error', 'Pembayaran langganan ini sudah diproses sebelumnya.');
        }

        $adminSuper = Auth::guard('admin_super')->user();

        DB::transaction(function () use ($pembayaran, $adminSuper) {
            $pembayaran->update([
                'status' => 'disetujui',
                'id_admin_super' => $adminSuper->id_admin_super,
            ]);

            $langganan = $pembayaran->langganan()->with(['paket', 'adminKos'])->first();
            if (! $langganan) {
                return;
            }

            // Nonaktifkan langganan aktif sebelumnya agar tidak dobel aktif
            \App\Models\Langganan::where('id_admin_kos', $langganan->id_admin_kos)
                ->where('id_langganan', '!=', $langganan->id_langganan)
                ->where('status', 'aktif')
                ->update(['status' => 'expired']);

            $durasiHari = max(1, (int) ($langganan->paket?->durasi ?? 30));
            $langganan->update([
                'tanggal_mulai' => now()->toDateString(),
                'tanggal_berakhir' => now()->addDays($durasiHari)->toDateString(),
                'status' => 'aktif',
            ]);

            if ($langganan->adminKos) {
                $langganan->adminKos->update([
                    'status_akun' => 'aktif',
                ]);
            }

            Notifikasi::create([
                'id_admin_super' => $adminSuper->id_admin_super,
                'id_admin_kos' => $langganan->id_admin_kos,
                'judul' => 'Pembayaran Langganan Disetujui',
                'pesan' => 'Pembayaran langganan paket '.($langganan->paket?->nama_paket ?? '').' Anda telah disetujui. Akun dan langganan Anda kini aktif.',
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin-super.verifikasi-pembayaran.index')
            ->with('success', 'Pembayaran langganan disetujui dan paket Admin Kos telah diaktifkan.');
    }

    /** Tolak pembayaran langganan dan kirim notifikasi ke Admin Kos. */
    public function tolak(Request $request, PembayaranLangganan $pembayaran): RedirectResponse
    {
        if ($pembayaran->status !== 'menunggu_verifikasi') {
            return redirect()->route('admin-super.verifikasi-pembayaran.index')
                ->with('error', 'Pembayaran langganan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $adminSuper = Auth::guard('admin_super')->user();

        DB::transaction(function () use ($validated, $pembayaran, $adminSuper) {
            $pembayaran->update([
                'status' => 'ditolak',
                'id_admin_super' => $adminSuper->id_admin_super,
            ]);

            $langganan = $pembayaran->langganan()->with(['paket', 'adminKos'])->first();
            if (! $langganan) {
                return;
            }

            $langganan->update(['status' => 'ditolak']);
            $catatan = $validated['catatan'] ?? 'Silakan periksa kembali bukti pembayaran Anda.';

            Notifikasi::create([
                'id_admin_super' => $adminSuper->id_admin_super,
                'id_admin_kos' => $langganan->id_admin_kos,
                'judul' => 'Pembayaran Langganan Ditolak',
                'pesan' => 'Pembayaran langganan paket '.($langganan->paket?->nama_paket ?? '')." ditolak. {$catatan}",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin-super.verifikasi-pembayaran.index')
            ->with('success', 'Pembayaran langganan telah ditolak.');
    }

    /** Jalankan proses verifikasi. */
    public function verifikasi(Request $request, PembayaranLangganan $pembayaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        return $validated['status'] === 'disetujui'
            ? $this->setujui($pembayaran)
            : $this->tolak($request, $pembayaran);
    }
}
