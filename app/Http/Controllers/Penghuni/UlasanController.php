<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\UlasanKos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class UlasanController extends Controller
{
    public function index(): View
    {
        $penghuni = Auth::guard('penghuni')->user();

        $activeBooking = Booking::with('kamar.kos')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->latest('tanggal_booking')
            ->first();

        $kos = $activeBooking?->kamar?->kos;
        $existingReview = null;
        $ratingAvg = 0.0;
        $ulasanCount = 0;

        if ($kos && Schema::hasTable('tb_ulasan_kos')) {
            $existingReview = UlasanKos::where('id_kos', $kos->id_kos)
                ->where('id_penghuni', $penghuni->id_penghuni)
                ->first();
            $ulasanCount = UlasanKos::where('id_kos', $kos->id_kos)->count();
            $ratingAvg = $ulasanCount > 0
                ? round((float) UlasanKos::where('id_kos', $kos->id_kos)->avg('rating'), 1)
                : 0.0;
        }

        return view('penghuni.ulasan', compact('kos', 'activeBooking', 'existingReview', 'ratingAvg', 'ulasanCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();

        $booking = Booking::with('kamar.kos')
            ->where('id_penghuni', $penghuni->id_penghuni)
            ->latest('tanggal_booking')
            ->first();

        $kos = $booking?->kamar?->kos;
        if (! $kos) {
            return back()->with('error', 'Anda belum terdaftar pada properti kos mana pun.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'komentar.required' => 'Tulis ulasan Anda terlebih dahulu.',
            'komentar.min' => 'Ulasan minimal 5 karakter.',
        ]);

        UlasanKos::updateOrCreate(
            [
                'id_kos' => $kos->id_kos,
                'id_penghuni' => $penghuni->id_penghuni,
            ],
            [
                'rating' => (int) $validated['rating'],
                'komentar' => $validated['komentar'],
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan dan bintang Anda otomatis tampil di halaman Detail Kos & Landing Page.');
    }
}
