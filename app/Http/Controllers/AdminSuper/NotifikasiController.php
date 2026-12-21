<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotifikasiController extends Controller
{
    /** Tampilkan daftar notifikasi platform untuk Admin Super. */
    public function index(): View
    {
        $notifikasiList = Notifikasi::with(['adminKos.kos', 'penghuni'])
            ->whereNotNull('id_admin_super')
            ->latest('tanggal')
            ->latest('id_notifikasi')
            ->paginate(10);

        $allForStats = Notifikasi::whereNotNull('id_admin_super')->get();
        $totalNotifikasi = $allForStats->count();
        $belumDibacaCount = $allForStats->where('status', 'belum_dibaca')->count();
        $sudahDibacaCount = $totalNotifikasi - $belumDibacaCount;
        $hariIniCount = $allForStats->filter(
            fn ($n) => $n->tanggal && $n->tanggal->isToday()
        )->count();

        $kategoriCounts = ['pembayaran' => 0, 'mitra' => 0, 'sistem' => 0];
        foreach ($allForStats as $item) {
            $text = strtolower(($item->judul ?? '').' '.($item->pesan ?? ''));
            if (str_contains($text, 'bayar') || str_contains($text, 'qris') || str_contains($text, 'verifikasi') || str_contains($text, 'invoice')) {
                $kategoriCounts['pembayaran']++;
            } elseif (str_contains($text, 'mitra') || str_contains($text, 'kos') || str_contains($text, 'registrasi')) {
                $kategoriCounts['mitra']++;
            } else {
                $kategoriCounts['sistem']++;
            }
        }

        arsort($kategoriCounts);
        $topKey = array_key_first($kategoriCounts);
        $kategoriTerbanyakLabel = match ($topKey) {
            'pembayaran' => 'Pembayaran & Verifikasi',
            'mitra' => 'Mitra Admin Kos',
            default => 'Langganan & Sistem',
        };
        $kategoriTerbanyakCount = $kategoriCounts[$topKey] ?? 0;

        return view('admin-super.notifikasi', compact(
            'notifikasiList',
            'totalNotifikasi',
            'belumDibacaCount',
            'sudahDibacaCount',
            'hariIniCount',
            'kategoriTerbanyakLabel',
            'kategoriTerbanyakCount'
        ));
    }

    /** Tandai seluruh notifikasi Admin Super sebagai sudah dibaca. */
    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::whereNotNull('id_admin_super')
            ->where('status', 'belum_dibaca')
            ->update(['status' => 'dibaca']);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    /** Tandai satu notifikasi sebagai sudah dibaca. */
    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        if ($notifikasi->id_admin_super !== null && $notifikasi->status === 'belum_dibaca') {
            $notifikasi->update(['status' => 'dibaca']);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }
}
