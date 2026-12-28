<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\KontrakSewa;
use App\Models\Notifikasi;
use App\Models\PembayaranSewa;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $tagihanList = $query->latest('tanggal_tagihan')->paginate(10);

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

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan sewa berhasil dibuat.');
    }

    /** Generate tagihan bulan ini untuk semua kontrak aktif yang belum ditagih bulan ini. */
    public function generateBulanan(): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $now = now();

        $kontrakAktif = KontrakSewa::with(['booking.penghuni', 'booking.kamar.kos'])
            ->whereHas('booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->where('status', 'aktif')
            ->get();

        if ($kontrakAktif->isEmpty()) {
            return redirect()->route('admin.tagihan.index')
                ->with('success', 'Belum ada kontrak sewa aktif untuk dibuatkan tagihan bulan ini.');
        }

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($kontrakAktif, $adminKosId, $now, &$created, &$skipped) {
            foreach ($kontrakAktif as $kontrak) {
                $alreadyExists = Tagihan::where('id_kontrak', $kontrak->id_kontrak)
                    ->whereYear('tanggal_tagihan', $now->year)
                    ->whereMonth('tanggal_tagihan', $now->month)
                    ->exists();

                if ($alreadyExists) {
                    $skipped++;

                    continue;
                }

                // Lewati kontrak yang sudah lunas penuh di awal (multi-bulan) selama masih dalam masa kontrak
                $durasiBulan = max(1, (int) ($kontrak->booking?->durasi_bulan ?? 1));
                $paidTotal = (float) Tagihan::where('id_kontrak', $kontrak->id_kontrak)
                    ->where('status', 'lunas')
                    ->sum('jumlah_tagihan');
                if ($durasiBulan > 1 && $kontrak->total_harga > 0 && $paidTotal + 1 >= (float) $kontrak->total_harga && $kontrak->tanggal_berakhir && $kontrak->tanggal_berakhir->isFuture()) {
                    $skipped++;

                    continue;
                }

                $nominal = (float) ($kontrak->booking?->kamar?->harga ?? $kontrak->total_harga ?? 0);
                $jatuhTempo = $now->copy()->addDays(7)->toDateString();

                Tagihan::create([
                    'id_kontrak' => $kontrak->id_kontrak,
                    'tanggal_tagihan' => $now->toDateString(),
                    'tanggal_jatuh_tempo' => $jatuhTempo,
                    'jumlah_tagihan' => $nominal,
                    'status' => 'belum_bayar',
                ]);

                if ($kontrak->booking?->id_penghuni) {
                    Notifikasi::create([
                        'id_admin_kos' => $adminKosId,
                        'id_penghuni' => $kontrak->booking->id_penghuni,
                        'judul' => 'Tagihan Sewa '.$now->translatedFormat('F Y'),
                        'pesan' => 'Tagihan sewa bulan '.$now->translatedFormat('F Y').' sebesar Rp '.number_format($nominal, 0, ',', '.')." jatuh tempo pada {$jatuhTempo}.",
                        'tanggal' => $now,
                        'status' => 'belum_dibaca',
                    ]);
                }

                $created++;
            }
        });

        $msg = $created > 0
            ? "Berhasil membuat {$created} tagihan baru untuk bulan ".$now->translatedFormat('F Y').($skipped > 0 ? " ({$skipped} kontrak sudah memiliki tagihan bulan ini)." : '.')
            : 'Semua kontrak aktif sudah memiliki tagihan untuk bulan '.$now->translatedFormat('F Y').'.';

        return redirect()->route('admin.tagihan.index')->with('success', $msg);
    }

    /** Tampilkan halaman Laporan Keuangan Admin Kos. */
    public function laporanKeuangan(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $bulan = $request->input('bulan', (string) now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        $paymentsQuery = PembayaranSewa::with(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar.kos'])
            ->whereHas('tagihan.kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $tahun);

        $unpaidQuery = Tagihan::whereHas('kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'terlambat'])
            ->whereYear('tanggal_tagihan', $tahun);

        if ($bulan !== 'semua' && is_numeric($bulan)) {
            $paymentsQuery->whereMonth('tanggal_pembayaran', (int) $bulan);
            $unpaidQuery->whereMonth('tanggal_tagihan', (int) $bulan);
        }

        $transaksiList = $paymentsQuery->latest('tanggal_pembayaran')->get();
        $totalPemasukan = (float) $transaksiList->sum('jumlah_bayar');
        $jumlahTransaksi = $transaksiList->count();
        $totalBelumLunas = (float) $unpaidQuery->sum('jumlah_tagihan');
        $jumlahBelumLunas = $unpaidQuery->count();

        return view('admin-kos.laporan-keuangan', compact(
            'transaksiList',
            'totalPemasukan',
            'jumlahTransaksi',
            'totalBelumLunas',
            'jumlahBelumLunas',
            'bulan',
            'tahun'
        ));
    }

    /** Export Laporan Keuangan ke format CSV (siap buka di Microsoft Excel). */
    public function exportLaporanKeuangan(Request $request): StreamedResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $bulan = $request->input('bulan', (string) now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        $query = PembayaranSewa::with(['tagihan.kontrakSewa.booking.penghuni', 'tagihan.kontrakSewa.booking.kamar.kos'])
            ->whereHas('tagihan.kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))
            ->where('status', 'disetujui')
            ->whereYear('tanggal_pembayaran', $tahun);

        if ($bulan !== 'semua' && is_numeric($bulan)) {
            $query->whereMonth('tanggal_pembayaran', (int) $bulan);
        }

        $rows = $query->latest('tanggal_pembayaran')->get();
        $labelPeriode = $bulan === 'semua' ? "Tahun-{$tahun}" : sprintf('%02d-%d', (int) $bulan, $tahun);
        $filename = "laporan-keuangan-kosinaja-{$labelPeriode}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar karakter dan pemisah rapi di Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID Pembayaran', 'Tanggal Bayar', 'Nama Penghuni', 'Properti Kos', 'Kamar', 'Nominal (Rp)', 'Status']);

            foreach ($rows as $p) {
                $booking = $p->tagihan?->kontrakSewa?->booking;
                fputcsv($out, [
                    '#PAY-'.str_pad((string) $p->id_pembayaran, 4, '0', STR_PAD_LEFT),
                    $p->tanggal_pembayaran ? $p->tanggal_pembayaran->format('Y-m-d H:i') : '-',
                    $booking?->penghuni?->nama ?? '-',
                    $booking?->kamar?->kos?->nama_kos ?? '-',
                    $booking?->kamar?->nama_kamar ?? '-',
                    (int) $p->jumlah_bayar,
                    'Disetujui / Lunas',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Tandai tagihan sebagai lunas dan catat pemasukan ke dashboard. */
    public function tandaiLunas(Tagihan $tagihan): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        abort_if($tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos !== $adminKosId, 403);

        if ($tagihan->status === 'lunas') {
            return back()->with('success', 'Tagihan ini sudah berstatus lunas.');
        }

        DB::transaction(function () use ($tagihan, $adminKosId) {
            $tagihan->update(['status' => 'lunas']);

            $pendingPayment = $tagihan->pembayaranSewa()
                ->where('status', 'menunggu_verifikasi')
                ->latest('tanggal_pembayaran')
                ->first();

            if ($pendingPayment) {
                $pendingPayment->update([
                    'status' => 'disetujui',
                    'id_admin_kos' => $adminKosId,
                ]);
            } else {
                PembayaranSewa::create([
                    'id_tagihan' => $tagihan->id_tagihan,
                    'id_admin_kos' => $adminKosId,
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $tagihan->jumlah_tagihan,
                    'bukti_pembayaran' => null,
                    'status' => 'disetujui',
                ]);
            }

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $tagihan->kontrakSewa->booking->id_penghuni,
                'judul' => 'Tagihan Sewa Lunas',
                'pesan' => 'Tagihan sewa Anda sebesar Rp '.number_format((float) $tagihan->jumlah_tagihan, 0, ',', '.').' telah ditandai lunas oleh Admin Kos.',
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan ditandai lunas dan pemasukan telah masuk ke Dashboard.');
    }

    /** Tampilkan kwitansi / bukti lunas digital siap cetak & simpan PDF. */
    public function kwitansi(Tagihan $tagihan): View|RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $tagihan->load(['kontrakSewa.booking.penghuni', 'kontrakSewa.booking.kamar.kos.adminKos', 'pembayaranSewa']);

        abort_if($tagihan->kontrakSewa?->booking?->kamar?->kos?->id_admin_kos !== $adminKosId, 403);

        if ($tagihan->status !== 'lunas') {
            return redirect()->route('admin.tagihan.index')
                ->with('error', 'Kwitansi hanya tersedia untuk tagihan yang sudah lunas.');
        }

        $pembayaran = $tagihan->pembayaranSewa->where('status', 'disetujui')->sortByDesc('tanggal_pembayaran')->first()
            ?? $tagihan->pembayaranSewa->sortByDesc('tanggal_pembayaran')->first();

        $booking = $tagihan->kontrakSewa?->booking;
        $penghuni = $booking?->penghuni;
        $kamar = $booking?->kamar;
        $kos = $kamar?->kos;
        $adminKos = $kos?->adminKos;
        $tanggalLunas = $pembayaran?->tanggal_pembayaran ?? $tagihan->updated_at;
        $nominalBayar = $pembayaran?->jumlah_bayar ?? $tagihan->jumlah_tagihan;
        $nomorKwitansi = 'KW-'.($tanggalLunas ? $tanggalLunas->format('Ymd') : now()->format('Ymd')).'-'.str_pad((string) $tagihan->id_tagihan, 4, '0', STR_PAD_LEFT);
        $backUrl = route('admin.tagihan.index');

        return view('shared.kwitansi', compact(
            'tagihan',
            'pembayaran',
            'penghuni',
            'kamar',
            'kos',
            'adminKos',
            'tanggalLunas',
            'nominalBayar',
            'nomorKwitansi',
            'backUrl'
        ));
    }

    /** Hapus data yang dipilih dari database. */
    public function destroy(Tagihan $tagihan): RedirectResponse
    {
        abort_if($tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);

        $tagihan->delete();

        return redirect()->route('admin.tagihan.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }
}
