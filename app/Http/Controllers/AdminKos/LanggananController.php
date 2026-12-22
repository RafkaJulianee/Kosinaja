<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\AdminSuper;
use App\Models\Langganan;
use App\Models\Notifikasi;
use App\Models\PaketLangganan;
use App\Models\PembayaranLangganan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class LanggananController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(Request $request): View
    {
        $adminKos = Auth::guard('admin_kos')->user();

        // Cek transaksi Midtrans langganan yang tertunda dari query redirect atau session
        $pendingOrders = session('midtrans_pending_langganan', []);
        $queryOrderId = trim((string) $request->query('order_id', ''));
        if ($queryOrderId !== '' && preg_match('/^KOSIN-LNG-\d+-(\d+)-/', $queryOrderId, $matches)) {
            $pendingOrders[(int) $matches[1]] = $queryOrderId;
        }

        foreach ($pendingOrders as $paketId => $ordId) {
            $paketCheck = PaketLangganan::find((int) $paketId);
            if ($paketCheck) {
                $res = $this->verifyAndActivateLangganan($adminKos, $paketCheck, (string) $ordId);
                if (! empty($res['paid'])) {
                    unset($pendingOrders[$paketId]);
                }
            } else {
                unset($pendingOrders[$paketId]);
            }
        }
        session(['midtrans_pending_langganan' => $pendingOrders]);

        $langgananAktif = Langganan::with(['paket', 'pembayaranLangganan'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        $riwayatLangganan = Langganan::with(['paket', 'pembayaranLangganan'])
            ->where('id_admin_kos', $adminKos->id_admin_kos)
            ->latest()
            ->paginate(10);

        $paketList = PaketLangganan::orderBy('harga')->get();

        return view('admin-kos.langganan', compact('langgananAktif', 'riwayatLangganan', 'paketList'));
    }

    /** Validasi dan simpan data baru ke database. */
    public function store(Request $request): RedirectResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $validated = $request->validate([
            'id_paket' => ['required', 'exists:tb_paket_langganan,id_paket'],
            'bukti_pembayaran' => ['required', 'image', 'max:2048'],
        ]);

        $paket = PaketLangganan::findOrFail($validated['id_paket']);
        $buktiPath = $request->file('bukti_pembayaran')->store('bukti-langganan', 'public');

        DB::transaction(function () use ($adminKos, $paket, $buktiPath) {
            $langganan = Langganan::create([
                'id_admin_kos' => $adminKos->id_admin_kos,
                'id_paket' => $paket->id_paket,
                'status' => 'pending',
            ]);

            PembayaranLangganan::create([
                'id_langganan' => $langganan->id_langganan,
                'tanggal_pembayaran' => now(),
                'jumlah_bayar' => $paket->harga,
                'bukti_pembayaran' => $buktiPath,
                'status' => 'menunggu_verifikasi',
            ]);

            $adminSuper = AdminSuper::first();
            if ($adminSuper) {
                Notifikasi::create([
                    'id_admin_super' => $adminSuper->id_admin_super,
                    'id_admin_kos' => $adminKos->id_admin_kos,
                    'judul' => 'Pembayaran Langganan Baru',
                    'pesan' => "Admin Kos {$adminKos->nama} mengajukan langganan paket {$paket->nama_paket}.",
                    'tanggal' => now(),
                    'status' => 'belum_dibaca',
                ]);
            }
        });

        return back()->with('success', 'Pengajuan langganan dan bukti pembayaran berhasil dikirim. Menunggu verifikasi Admin Super.');
    }

    /** Buat Midtrans Snap Token untuk pembayaran otomatis langganan Admin Kos. */
    public function midtransToken(PaketLangganan $paket): JsonResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();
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

        $orderId = 'KOSIN-LNG-'.$adminKos->id_admin_kos.'-'.$paket->id_paket.'-'.time();
        $grossAmount = max(1000, (int) round((float) $paket->harga));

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
                    'first_name' => $adminKos->nama,
                    'email' => $adminKos->email,
                    'phone' => $adminKos->no_hp ?: '',
                ],
                'item_details' => [[
                    'id' => 'PKT-'.$paket->id_paket,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Langganan '.$paket->nama_paket.' ('.$paket->durasi.' hari)',
                ]],
                'callbacks' => [
                    'finish' => route('admin.langganan'),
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

        $pendingOrders = session('midtrans_pending_langganan', []);
        $pendingOrders[$paket->id_paket] = $orderId;
        session(['midtrans_pending_langganan' => $pendingOrders]);

        return response()->json([
            'token' => $response->json('token'),
            'order_id' => $orderId,
        ]);
    }

    /** Konfirmasi pembayaran Midtrans untuk langganan Admin Kos. */
    public function midtransConfirm(Request $request, PaketLangganan $paket): JsonResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();
        $orderId = trim((string) $request->input('order_id'));
        if ($orderId === '' || ! preg_match('/^KOSIN-LNG-'.$adminKos->id_admin_kos.'-'.$paket->id_paket.'-/', $orderId)) {
            return response()->json(['paid' => false, 'message' => 'Order ID tidak valid untuk akun atau paket ini.'], 422);
        }

        $result = $this->verifyAndActivateLangganan($adminKos, $paket, $orderId);

        return response()->json($result);
    }

    /** Verifikasi status ke Midtrans Status API dan aktifkan paket langganan jika settlement/capture. */
    private function verifyAndActivateLangganan($adminKos, PaketLangganan $paket, string $orderId, string $clientStatus = ''): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $isProd = (bool) config('services.midtrans.is_production', false);
        $statusUrl = $isProd
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";

        $txStatus = '';
        $grossAmount = (float) $paket->harga;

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
                $grossAmount = (float) ($response->json('gross_amount') ?? $paket->harga);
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
                'message' => 'Pembayaran belum selesai di Midtrans (status: '.($txStatus ?: 'pending').').',
            ];
        }

        // Hindari duplikasi aktivasi lintas browser/device berdasarkan database
        $dbRef = 'midtrans:'.$orderId;
        if (! PembayaranLangganan::where('bukti_pembayaran', $dbRef)->exists()) {
            DB::transaction(function () use ($adminKos, $paket, $grossAmount, $dbRef) {
                Langganan::where('id_admin_kos', $adminKos->id_admin_kos)
                    ->where('status', 'aktif')
                    ->update(['status' => 'expired']);

                $langganan = Langganan::create([
                    'id_admin_kos' => $adminKos->id_admin_kos,
                    'id_paket' => $paket->id_paket,
                    'tanggal_mulai' => now()->toDateString(),
                    'tanggal_berakhir' => now()->addDays(max(1, (int) $paket->durasi))->toDateString(),
                    'status' => 'aktif',
                ]);

                PembayaranLangganan::create([
                    'id_langganan' => $langganan->id_langganan,
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $grossAmount,
                    'bukti_pembayaran' => $dbRef,
                    'status' => 'disetujui',
                ]);

                $adminSuper = AdminSuper::first();
                if ($adminSuper) {
                    Notifikasi::create([
                        'id_admin_super' => $adminSuper->id_admin_super,
                        'id_admin_kos' => $adminKos->id_admin_kos,
                        'judul' => 'Langganan Aktif (Midtrans)',
                        'pesan' => "Admin Kos {$adminKos->nama} telah melunasi paket {$paket->nama_paket} sebesar Rp ".number_format($grossAmount, 0, ',', '.').' otomatis melalui Midtrans.',
                        'tanggal' => now(),
                        'status' => 'belum_dibaca',
                    ]);
                }
            });

            session()->flash('success', "Pembayaran Midtrans berhasil! Paket {$paket->nama_paket} kini aktif.");
        }

        return [
            'paid' => true,
            'message' => "Pembayaran berhasil! Paket {$paket->nama_paket} kini aktif.",
        ];
    }
}
