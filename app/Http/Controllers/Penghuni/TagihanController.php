<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\PembayaranSewa;
use App\Models\Tagihan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $penghuni = Auth::guard('penghuni')->user();
        $penghuniId = $penghuni->id_penghuni;

        // Cek order_id dari query redirect Midtrans maupun dari session transaksi terakhir
        $ordersToCheck = session('midtrans_pending_orders', []);
        $queryOrderId = trim((string) $request->query('order_id', ''));
        if ($queryOrderId !== '' && preg_match('/^KOSIN-TGH-(\d+)-/', $queryOrderId, $matches)) {
            $ordersToCheck[(int) $matches[1]] = $queryOrderId;
        }

        foreach ($ordersToCheck as $tagihanId => $ordId) {
            $tagihanToCheck = Tagihan::with('kontrakSewa.booking.kamar.kos')
                ->where('id_tagihan', (int) $tagihanId)
                ->whereHas('kontrakSewa.booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
                ->first();

            if ($tagihanToCheck && $tagihanToCheck->status !== 'lunas') {
                $res = $this->verifyAndSettleMidtrans($tagihanToCheck, (string) $ordId, $penghuni);
                if (! empty($res['paid'])) {
                    unset($ordersToCheck[$tagihanId]);
                }
            } else {
                unset($ordersToCheck[$tagihanId]);
            }
        }
        session(['midtrans_pending_orders' => $ordersToCheck]);

        $tagihanList = Tagihan::with(['kontrakSewa.booking.kamar.kos.adminKos', 'pembayaranSewa'])
            ->whereHas('kontrakSewa.booking', fn ($q) => $q->where('id_penghuni', $penghuniId))
            ->latest('tanggal_tagihan')
            ->paginate(10);

        return view('penghuni.tagihan-sewa', compact('tagihanList'));
    }

    /** Proses dan simpan bukti pembayaran sewa. */
    public function bayar(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();
        abort_if($tagihan->kontrakSewa->booking->id_penghuni !== $penghuni->id_penghuni, 403);

        if ($tagihan->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        if ($tagihan->status === 'menunggu_verifikasi') {
            return back()->with('error', 'Bukti pembayaran sebelumnya masih menunggu verifikasi Admin Kos.');
        }

        $validated = $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $buktiPath = $request->file('bukti_pembayaran')->store('bukti-sewa', 'public');
        $adminKosId = $tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos;
        $nominalTagihan = (float) $tagihan->jumlah_tagihan;

        DB::transaction(function () use ($nominalTagihan, $tagihan, $buktiPath, $adminKosId, $penghuni) {
            PembayaranSewa::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_admin_kos' => $adminKosId,
                'tanggal_pembayaran' => now(),
                'jumlah_bayar' => $nominalTagihan,
                'bukti_pembayaran' => $buktiPath,
                'status' => 'menunggu_verifikasi',
            ]);

            $tagihan->update(['status' => 'menunggu_verifikasi']);

            Notifikasi::create([
                'id_admin_kos' => $adminKosId,
                'id_penghuni' => $penghuni->id_penghuni,
                'judul' => 'Bukti Pembayaran Sewa Baru',
                'pesan' => "Penghuni {$penghuni->nama} telah mengunggah bukti pembayaran sewa dan menunggu verifikasi.",
                'tanggal' => now(),
                'status' => 'belum_dibaca',
            ]);
        });

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin Kos.');
    }

    /** Tampilkan kwitansi / bukti lunas digital siap cetak & simpan PDF. */
    public function kwitansi(Tagihan $tagihan): View|RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();
        $tagihan->load(['kontrakSewa.booking.penghuni', 'kontrakSewa.booking.kamar.kos.adminKos', 'pembayaranSewa']);

        abort_if($tagihan->kontrakSewa?->booking?->id_penghuni !== $penghuni->id_penghuni, 403);

        if ($tagihan->status !== 'lunas') {
            return redirect()->route('penghuni.tagihan-sewa')
                ->with('error', 'Kwitansi hanya tersedia untuk tagihan yang sudah lunas.');
        }

        $pembayaran = $tagihan->pembayaranSewa->where('status', 'disetujui')->sortByDesc('tanggal_pembayaran')->first()
            ?? $tagihan->pembayaranSewa->sortByDesc('tanggal_pembayaran')->first();

        $booking = $tagihan->kontrakSewa?->booking;
        $kamar = $booking?->kamar;
        $kos = $kamar?->kos;
        $adminKos = $kos?->adminKos;
        $tanggalLunas = $pembayaran?->tanggal_pembayaran ?? $tagihan->updated_at;
        $nominalBayar = $pembayaran?->jumlah_bayar ?? $tagihan->jumlah_tagihan;
        $nomorKwitansi = 'KW-'.($tanggalLunas ? $tanggalLunas->format('Ymd') : now()->format('Ymd')).'-'.str_pad((string) $tagihan->id_tagihan, 4, '0', STR_PAD_LEFT);
        $backUrl = route('penghuni.tagihan-sewa');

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

    /** Buat Midtrans Snap Token untuk pembayaran otomatis tagihan sewa. */
    public function midtransToken(Tagihan $tagihan): JsonResponse
    {
        $penghuni = Auth::guard('penghuni')->user();
        abort_if($tagihan->kontrakSewa->booking->id_penghuni !== $penghuni->id_penghuni, 403);

        if ($tagihan->status === 'lunas') {
            return response()->json(['message' => 'Tagihan ini sudah lunas.'], 422);
        }

        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return response()->json([
                'message' => 'Midtrans Server Key belum diisi di file .env (MIDTRANS_SERVER_KEY).',
            ], 500);
        }

        $isProd = (bool) config('services.midtrans.is_production', false);
        $snapUrl = $isProd
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $orderId = 'KOSIN-TGH-'.$tagihan->id_tagihan.'-'.time();
        $grossAmount = max(1000, (int) round((float) $tagihan->jumlah_tagihan));

        try {
            $http = Http::withBasicAuth($serverKey, '')
                ->timeout(25)
                ->acceptJson();

            if (app()->isLocal()) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post($snapUrl, [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $penghuni->nama,
                    'email' => $penghuni->email,
                    'phone' => $penghuni->no_hp ?: '',
                ],
                'item_details' => [[
                    'id' => 'INV-'.$tagihan->id_tagihan,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Tagihan Sewa '.$tagihan->kontrakSewa->booking->kamar->nama_kamar,
                ]],
                'callbacks' => [
                    'finish' => route('penghuni.tagihan-sewa'),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Koneksi ke Midtrans gagal: '.$e->getMessage(),
            ], 504);
        }

        if (! $response->successful() || ! $response->json('token')) {
            return response()->json([
                'message' => 'Gagal menghubungi Midtrans: '.($response->json('error_messages.0') ?? $response->body()),
            ], 502);
        }

        $pendingOrders = session('midtrans_pending_orders', []);
        $pendingOrders[$tagihan->id_tagihan] = $orderId;
        session(['midtrans_pending_orders' => $pendingOrders]);

        return response()->json([
            'token' => $response->json('token'),
            'order_id' => $orderId,
        ]);
    }

    /** Verifikasi status pembayaran Midtrans ke Status API lalu lunaskan tagihan otomatis. */
    public function midtransConfirm(Request $request, Tagihan $tagihan): JsonResponse
    {
        $penghuni = Auth::guard('penghuni')->user();
        abort_if($tagihan->kontrakSewa->booking->id_penghuni !== $penghuni->id_penghuni, 403);

        $orderId = trim((string) $request->input('order_id'));
        if ($orderId === '' || ! preg_match('/^KOSIN-TGH-'.$tagihan->id_tagihan.'-/', $orderId)) {
            return response()->json(['paid' => false, 'message' => 'Order ID tidak valid untuk tagihan ini.'], 422);
        }

        $result = $this->verifyAndSettleMidtrans($tagihan, $orderId, $penghuni);

        return response()->json($result);
    }

    /** Cek status transaksi ke Midtrans Status API dan lunaskan tagihan jika sudah settlement/capture. */
    private function verifyAndSettleMidtrans(Tagihan $tagihan, string $orderId, $penghuni, string $clientStatus = ''): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $isProd = (bool) config('services.midtrans.is_production', false);
        $statusUrl = $isProd
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";

        $txStatus = '';
        $grossAmount = (float) $tagihan->jumlah_tagihan;

        try {
            $http = Http::withBasicAuth($serverKey, '')
                ->timeout(25)
                ->acceptJson();

            if (app()->isLocal()) {
                $http = $http->withoutVerifying();
            }

            $response = $http->get($statusUrl);

            if ($response->successful()) {
                $txStatus = (string) $response->json('transaction_status');
                $grossAmount = (float) ($response->json('gross_amount') ?? $tagihan->jumlah_tagihan);
            }
        } catch (\Throwable) {
            return [
                'paid' => false,
                'status' => 'error',
                'message' => 'Gagal menghubungi Midtrans untuk verifikasi status. Silakan coba lagi.',
            ];
        }

        if (! in_array($txStatus, ['settlement', 'capture'], true)) {
            return [
                'paid' => false,
                'status' => $txStatus ?: 'pending',
                'message' => 'Pembayaran belum berstatus selesai di Midtrans (status: '.($txStatus ?: 'pending').').',
            ];
        }

        if ($tagihan->status !== 'lunas') {
            $adminKosId = $tagihan->kontrakSewa->booking->kamar->kos->id_admin_kos;

            DB::transaction(function () use ($tagihan, $adminKosId, $penghuni, $grossAmount) {
                $tagihan->update(['status' => 'lunas']);

                PembayaranSewa::create([
                    'id_tagihan' => $tagihan->id_tagihan,
                    'id_admin_kos' => $adminKosId,
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $grossAmount,
                    'bukti_pembayaran' => null,
                    'status' => 'disetujui',
                ]);

                Notifikasi::create([
                    'id_admin_kos' => $adminKosId,
                    'id_penghuni' => $penghuni->id_penghuni,
                    'judul' => 'Pembayaran Sewa Lunas (Midtrans)',
                    'pesan' => "Penghuni {$penghuni->nama} telah melunasi tagihan sebesar Rp ".number_format($grossAmount, 0, ',', '.').' otomatis melalui Midtrans.',
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            });

            session()->flash('success', 'Pembayaran Midtrans berhasil! Tagihan Anda kini berstatus Lunas.');
        }

        return [
            'paid' => true,
            'message' => 'Pembayaran berhasil diverifikasi otomatis oleh Midtrans! Tagihan kini Lunas.',
        ];
    }
}
