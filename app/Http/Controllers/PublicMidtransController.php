<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PublicMidtransController extends Controller
{
    /** Hitung total tagihan awal di server berdasarkan kamar & durasi sewa. */
    public static function calculateTotal(Kamar $kamar, int $durasiBulan): array
    {
        $kamar->loadMissing('kos.durasiSewa');
        $durasiBulan = max(1, min(60, $durasiBulan));
        $durasiMatch = $kamar->kos->durasiSewa->firstWhere('jumlah_bulan', $durasiBulan);
        $diskonPersen = $durasiMatch
            ? (int) $durasiMatch->diskon_persen
            : ($durasiBulan === 12 ? 10 : ($durasiBulan === 6 ? 5 : 0));

        $hargaPokok = (float) $kamar->harga * $durasiBulan;
        $potongan = $hargaPokok * ($diskonPersen / 100);
        $biayaLayanan = (float) ($kamar->kos->biaya_layanan ?? 25000);
        $depositKamar = (float) ($kamar->kos->deposit_kamar ?? 250000);
        $totalTagihan = max(1000, (int) round(($hargaPokok - $potongan) + $biayaLayanan + $depositKamar));

        return [
            'harga_pokok' => $hargaPokok,
            'diskon_persen' => $diskonPersen,
            'potongan' => $potongan,
            'biaya_layanan' => $biayaLayanan,
            'deposit_kamar' => $depositKamar,
            'total_tagihan' => $totalTagihan,
        ];
    }

    /** Buat Midtrans Snap Token untuk pembayaran awal booking / pendaftaran penghuni. */
    public function bookingToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_kamar' => ['required', 'exists:tb_kamar,id_kamar'],
            'durasi_bulan' => ['required', 'integer', 'min:1', 'max:60'],
            'nama' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:25'],
        ]);

        $kamar = Kamar::with('kos.durasiSewa')->findOrFail($validated['id_kamar']);
        if ($kamar->status !== 'tersedia') {
            return response()->json(['message' => 'Maaf, kamar ini sedang tidak tersedia.'], 422);
        }

        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return response()->json([
                'message' => 'Midtrans Server Key belum diatur di file .env (MIDTRANS_SERVER_KEY).',
            ], 500);
        }

        $calc = self::calculateTotal($kamar, (int) $validated['durasi_bulan']);
        $isProd = (bool) config('services.midtrans.is_production', false);
        $snapUrl = $isProd
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $orderId = 'KOSIN-BK-'.$kamar->id_kamar.'-'.time().'-'.random_int(100, 999);
        $grossAmount = $calc['total_tagihan'];

        $itemName = mb_substr(
            'Sewa '.$kamar->nama_kamar.' ('.(int) $validated['durasi_bulan'].' bln) + Layanan & Deposit',
            0,
            50
        );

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
                    'first_name' => $validated['nama'] ?: 'Calon Penghuni',
                    'email' => $validated['email'] ?: 'guest@kosinaja.id',
                    'phone' => $validated['no_hp'] ?: '',
                ],
                'item_details' => [[
                    'id' => 'KMR-'.$kamar->id_kamar,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => $itemName,
                ]],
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

        return response()->json([
            'token' => $response->json('token'),
            'order_id' => $orderId,
            'total_tagihan' => $grossAmount,
        ]);
    }

    /** Konfirmasi status transaksi Midtrans untuk booking / registrasi penghuni. */
    public function bookingConfirm(Request $request): JsonResponse
    {
        $orderId = trim((string) $request->input('order_id'));
        $clientStatus = (string) $request->input('transaction_status', '');

        if ($orderId === '' || ! str_starts_with($orderId, 'KOSIN-BK-')) {
            return response()->json(['paid' => false, 'message' => 'Order ID tidak valid.'], 422);
        }

        $result = self::verifyOrderStatus($orderId, $clientStatus);

        if (! empty($result['paid'])) {
            $verified = session('midtrans_verified_booking_orders', []);
            $verified[$orderId] = [
                'amount' => $result['amount'],
                'payment_type' => $result['payment_type'],
                'verified_at' => now()->toIso8601String(),
            ];
            session(['midtrans_verified_booking_orders' => $verified]);
        }

        return response()->json($result);
    }

    /** Verifikasi status order ke Midtrans Status API. */
    public static function verifyOrderStatus(string $orderId, string $clientStatus = ''): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $isProd = (bool) config('services.midtrans.is_production', false);
        $statusUrl = $isProd
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";

        $txStatus = '';
        $paymentType = 'Midtrans Gateway';
        $amount = 0.0;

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
                $paymentType = (string) ($response->json('payment_type') ?: 'Midtrans Gateway');
                $amount = (float) ($response->json('gross_amount') ?? 0);
            }
        } catch (\Throwable $e) {
            return [
                'paid' => false,
                'order_id' => $orderId,
                'status' => 'error',
                'payment_type' => 'MIDTRANS',
                'amount' => 0.0,
                'message' => 'Gagal menghubungi Midtrans untuk verifikasi status. Silakan coba lagi.',
            ];
        }

        $paid = in_array($txStatus, ['settlement', 'capture'], true);

        return [
            'paid' => $paid,
            'order_id' => $orderId,
            'status' => $txStatus ?: 'pending',
            'payment_type' => strtoupper(str_replace('_', ' ', $paymentType)),
            'amount' => $amount,
            'message' => $paid
                ? 'Pembayaran berhasil terverifikasi oleh Midtrans!'
                : 'Pembayaran belum selesai di Midtrans (status: '.($txStatus ?: 'pending').').',
        ];
    }
}
