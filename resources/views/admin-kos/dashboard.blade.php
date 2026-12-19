@extends('layouts.admin-kos')
@section('title', 'Dashboard Admin Kos - KosinAja')
@section('active_menu', 'dashboard')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    {{-- Top Header Bar --}}
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-start gap-3">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
            <div>
                <p class="text-[11px] font-semibold tracking-[0.06em] text-slate-500 uppercase">
                    OPERASIONAL PROPERTI &bull; {{ strtoupper($kosUtama?->nama_kos ?: 'KOS BELUM DIATUR') }}
                </p>
                <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                    Dashboard Admin Kos
                </h1>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.langganan') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[13px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                <svg class="w-4 h-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <polyline points="9 12 11 14 15 10"></polyline>
                </svg>
                <span>Paket &amp; Langganan</span>
            </a>

            <a href="{{ route('admin.verifikasi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                <span>Verifikasi Pembayaran ({{ $pembayaranMenunggu ?? 0 }})</span>
            </a>
        </div>
    </header>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Row 1: 4 KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Card 1: Pemasukan Sewa Terverifikasi --}}
        <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
            <div class="flex items-start justify-between gap-2">
                <span class="text-[12.5px] font-medium text-slate-300 leading-snug">
                    Pemasukan Sewa<br>Terverifikasi
                </span>
                <svg class="w-5 h-5 text-slate-400 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
            </div>
            <div class="mt-3">
                <div class="text-[22px] font-bold leading-tight tracking-tight tabular-nums">
                    Rp {{ number_format((float) ($totalPendapatan ?? 0), 0, ',', '.') }}
                </div>
                <p class="mt-1 text-[11px] text-slate-400">
                    Total pembayaran sewa disetujui
                    @if (($totalNilaiKontrakAktif ?? 0) > 0)
                        <span class="block text-slate-300 mt-0.5">Nilai kontrak aktif: Rp {{ number_format((float) $totalNilaiKontrakAktif, 0, ',', '.') }}</span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Card 2: Okupansi Kamar --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-2xs">
            <div class="flex items-start justify-between gap-2">
                <span class="text-[12.5px] font-semibold text-slate-500">Kamar Terisi / Total</span>
                <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold">
                    {{ ($totalKamar ?? 0) > 0 ? round(($kamarTerisi / $totalKamar) * 100) : 0 }}%
                </span>
            </div>
            <div class="mt-3">
                <div class="text-[24px] font-extrabold text-slate-900 tabular-nums">
                    {{ $kamarTerisi ?? 0 }} / {{ $totalKamar ?? 0 }}
                </div>
                <p class="mt-1 text-[11.5px] text-slate-500">{{ $kamarTersedia ?? 0 }} kamar tersedia</p>
            </div>
        </div>

        {{-- Card 3: Booking Menunggu & Tagihan --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-2xs">
            <div class="flex items-start justify-between gap-2">
                <span class="text-[12.5px] font-semibold text-slate-500">Booking Menunggu</span>
                <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">Perlu Aksi</span>
            </div>
            <div class="mt-3">
                <div class="text-[24px] font-extrabold text-slate-900 tabular-nums">{{ $bookingMenunggu ?? 0 }}</div>
                <p class="mt-1 text-[11.5px] text-slate-500">{{ $tagihanBelumLunas ?? 0 }} tagihan belum lunas</p>
            </div>
        </div>

        {{-- Card 4: Pengaduan Terbuka --}}
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-2xs">
            <div class="flex items-start justify-between gap-2">
                <span class="text-[12.5px] font-semibold text-slate-500">Pengaduan Aktif</span>
                <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 text-[11px] font-bold">Keluhan</span>
            </div>
            <div class="mt-3">
                <div class="text-[24px] font-extrabold text-slate-900 tabular-nums">{{ $pengaduanTerbuka ?? 0 }}</div>
                <p class="mt-1 text-[11.5px] text-slate-500">Menunggu penanganan / diproses</p>
            </div>
        </div>
    </section>

    {{-- Row 2: Recent Bookings & Recent Payments --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Pengajuan Booking Terbaru --}}
        <section class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="text-sm font-extrabold text-slate-900">Pengajuan Booking Terbaru</h2>
                <a href="{{ route('admin.booking.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($recentBookings ?? [] as $bk)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 truncate">{{ $bk->penghuni?->nama ?? 'Calon Penghuni' }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $bk->kamar?->nama_kamar ?? '-' }} &bull; {{ $bk->durasi_bulan ?? 1 }} bulan
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0
                            {{ $bk->status === 'disetujui' ? 'bg-emerald-50 text-emerald-700' : ($bk->status === 'menunggu' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-600') }}">
                            {{ ucfirst($bk->status) }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400">
                        Belum ada pengajuan booking masuk.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Pembayaran Sewa Terbaru --}}
        <section id="antrean-verifikasi" class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="text-sm font-extrabold text-slate-900">Pembayaran Sewa Terbaru</h2>
                <a href="{{ route('admin.verifikasi.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 text-xs">
                @forelse ($recentPayments ?? [] as $pay)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 truncate">
                                {{ $pay->tagihan?->kontrakSewa?->booking?->penghuni?->nama ?? 'Penghuni' }}
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Rp {{ number_format((float) $pay->jumlah_bayar, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0
                            {{ $pay->status === 'disetujui' ? 'bg-emerald-50 text-emerald-700' : ($pay->status === 'menunggu_verifikasi' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-600') }}">
                            {{ ucfirst(str_replace('_', ' ', $pay->status)) }}
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400">
                        Belum ada pembayaran sewa masuk.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
