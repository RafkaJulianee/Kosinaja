<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\KontrakSewa;
use App\Models\Notifikasi;
use App\Models\PembayaranSewa;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $query = Booking::with(['kamar.kos', 'penghuni', 'kontrakSewa'])
            ->whereHas('kamar.kos', fn ($q) => $q->where('id_admin_kos', $adminKosId));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $bookingList = $query->latest('tanggal_booking')->get();

        return view('admin-kos.booking.index', compact('bookingList'));
    }

    /** Tampilkan detail data yang dipilih. */
    public function show(Booking $booking): View
    {
        $this->authorizeOwner($booking);
        $booking->load(['kamar.kos', 'penghuni', 'kontrakSewa']);

        return view('admin-kos.booking.show', compact('booking'));
    }

    /** Setujui pengajuan dan perbarui status terkait. */
    public function setujui(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($booking);
        if ($booking->status !== 'menunggu') {
            return redirect()->route('admin.booking.index')
                ->with('error', 'Booking ini sudah diproses sebelumnya.');
        }

        $booking->loadMissing('kamar');
        if ($booking->kamar && $booking->kamar->status !== 'tersedia') {
            return redirect()->route('admin.booking.index')
                ->with('error', 'Kamar ini sudah terisi oleh penghuni lain sehingga booking tidak dapat disetujui.');
        }

        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after:tanggal_mulai'],
            'total_harga' => ['nullable', 'numeric', 'min:0'],
        ]);

        $adminKosId = Auth::guard('admin_kos')->id();
        $otherRejected = 0;

        DB::transaction(function () use ($validated, $booking, $adminKosId, &$otherRejected) {
            $kamarLocked = \App\Models\Kamar::where('id_kamar', $booking->id_kamar)->lockForUpdate()->firstOrFail();
            if ($kamarLocked->status !== 'tersedia') {
                abort(409, 'Kamar ini baru saja terisi oleh penghuni lain.');
            }

            $hasUpfrontPayment = ! empty($booking->bukti_pembayaran);

            $booking->update([
                'status' => 'disetujui',
                'status_pembayaran' => $hasUpfrontPayment ? 'lunas' : ($booking->status_pembayaran ?? 'belum_bayar'),
            ]);
            $booking->penghuni->update(['status_akun' => 'aktif']);
            $kamarLocked->update(['status' => 'terisi']);

            // Otomatis tolak booking lain yang masih menunggu untuk kamar yang sama
            $otherBookings = Booking::where('id_kamar', $booking->id_kamar)
                ->where('id_booking', '!=', $booking->id_booking)
                ->where('status', 'menunggu')
                ->get();

            foreach ($otherBookings as $other) {
                $other->update(['status' => 'ditolak']);
                Notifikasi::create([
                    'id_admin_kos' => $adminKosId,
                    'id_penghuni' => $other->id_penghuni,
                    'judul' => 'Pengajuan Booking Tidak Dapat Diproses',
                    'pesan' => "Maaf, kamar {$kamarLocked->nama_kamar} sudah terisi oleh penghuni lain. Silakan pilih kamar lain yang tersedia.",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
                $otherRejected++;
            }

            $durasiBulan = max(1, (int) ($booking->durasi_bulan ?? 1));
            $tanggalMulai = $validated['tanggal_mulai'] ?? $booking->tanggal_masuk->toDateString();
            $tanggalBerakhir = $validated['tanggal_berakhir'] ?? $booking->tanggal_masuk->copy()->addMonths($durasiBulan)->toDateString();
            $totalHarga = $validated['total_harga'] ?? ($booking->total_tagihan ?? $booking->kamar->harga);

            $kontrak = KontrakSewa::create([
                'id_booking' => $booking->id_booking,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_berakhir' => $tanggalBerakhir,
                'total_harga' => $totalHarga,
                'status' => 'aktif',
            ]);

            $tagihan = Tagihan::create([
                'id_kontrak' => $kontrak->id_kontrak,
                'tanggal_tagihan' => now()->toDateString(),
                'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                'jumlah_tagihan' => $totalHarga,
                'status' => $hasUpfrontPayment ? 'lunas' : 'belum_bayar',
            ]);

            if ($hasUpfrontPayment) {
                PembayaranSewa::create([
                    'id_tagihan' => $tagihan->id_tagihan,
                    'id_admin_kos' => $adminKosId,
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $totalHarga,
                    'bukti_pembayaran' => $booking->bukti_pembayaran,
                    'status' => 'disetujui',
                ]);
            }

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $booking->id_penghuni,
                'judul' => $hasUpfrontPayment ? 'Booking Disetujui & Tagihan Bulan Pertama Lunas' : 'Booking Kamar Disetujui',
                'pesan' => $hasUpfrontPayment
                    ? "Booking Anda untuk kamar {$booking->kamar->nama_kamar} telah disetujui. Pembayaran awal terverifikasi sehingga tagihan bulan pertama Anda sudah LUNAS."
                    : "Booking Anda untuk kamar {$booking->kamar->nama_kamar} telah disetujui. Akun Anda kini aktif, kontrak sewa dan tagihan awal telah dibuat.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin.booking.index')
            ->with('success', $booking->bukti_pembayaran
                ? 'Booking disetujui, akun penghuni diaktifkan, dan tagihan bulan pertama otomatis ditandai LUNAS.'
                : 'Booking disetujui, akun penghuni diaktifkan, dan kontrak sewa berhasil dibuat.');
    }

    /** Tolak pengajuan dan kirim pemberitahuan. */
    public function tolak(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorizeOwner($booking);
        if ($booking->status !== 'menunggu') {
            return redirect()->route('admin.booking.index')
                ->with('error', 'Booking ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'alasan' => ['nullable', 'string', 'max:500'],
        ]);

        $adminKosId = Auth::guard('admin_kos')->id();

        DB::transaction(function () use ($validated, $booking, $adminKosId) {
            $booking->update(['status' => 'ditolak']);

            $alasan = $validated['alasan'] ?? 'Silakan hubungi pemilik kos untuk informasi lebih lanjut.';

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $booking->id_penghuni,
                'judul' => 'Booking Kamar Ditolak',
                'pesan' => "Mohon maaf, booking Anda untuk kamar {$booking->kamar->nama_kamar} ditolak. {$alasan}",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return redirect()->route('admin.booking.index')
            ->with('success', 'Booking telah ditolak.');
    }

    /** Pastikan data ini milik Admin Kos yang sedang login. */
    private function authorizeOwner(Booking $booking): void
    {
        abort_if($booking->kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
