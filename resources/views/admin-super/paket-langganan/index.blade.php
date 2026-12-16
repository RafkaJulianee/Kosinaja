@extends('layouts.admin-super')
@section('title', 'Mengelola Paket Berlangganan � Kosin Aja')
@section('active_menu', 'paket-langganan')

@push('styles')
<style>
    .hero-dark-card {
        background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.20) 0%, rgba(15, 23, 42, 0) 55%),
                    linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
    }
    .subtle-card {
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
    }
</style>
@endpush

@section('content')
{{-- Top Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    {{-- Quick Tabs matching top header --}}
                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('admin-super.paket-langganan.index') }}"
                           class="px-3 py-1.5 rounded-lg bg-[#0B0F19] text-white text-[12px] font-bold transition">
                            Paket
                        </a>
                        <a href="{{ route('admin-super.transaksi-langganan') }}"
                           class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 text-[12px] font-semibold transition">
                            Transaksi
                        </a>
                        <a href="{{ route('admin-super.pengaturan-platform') }}"
                           class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 text-[12px] font-semibold transition">
                            Platform
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin-super.paket-langganan.create') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-bold transition shadow-sm whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Tambah Paket Baru</span>
                    </a>

                    <a href="{{ route('admin-super.profil') }}"
                       class="w-9 h-9 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
                       title="Profil Admin Super">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            {{-- Title & Status Row --}}
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">
                            Konfigurasi Langganan
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-slate-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Katalog Terbuka
                        </span>
                    </div>
                    <h1 class="mt-1.5 text-[23px] sm:text-[26px] font-extrabold text-slate-900 tracking-tight leading-tight">
                        Manajemen Paket Berlangganan
                    </h1>
                    <p class="mt-1 text-[12.5px] sm:text-[13px] text-slate-500">
                        Atur skema tier harga, batas kapasitas kamar, serta hak akses fitur operasional mitra pemilik kos.
                    </p>
                </div>

                <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:border-slate-300 text-slate-700 text-[12px] font-bold shadow-2xs transition">
                    <svg class="w-4 h-4 text-[#2563EB] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                    </svg>
                    <span>Sistem Billing Aktif (QRIS DANA 24/7)</span>
                </a>
            </div>

            {{-- Top 3 Summary Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Card 1: Total Paket Tersedia --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between ">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-semibold text-slate-500">Total Paket Tersedia</span>
                        <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] font-extrabold text-slate-900 tracking-tight leading-[1.12] tabular-nums">
                            <span id="total-paket-count">{{ $totalPaket ?? 0 }}</span> Paket<br>Aktif
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $totalPaket ?? 0 }} Paket Terdaftar
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10.5px] font-bold">
                            100% Online
                        </span>
                    </div>
                </div>

                {{-- Card 2: Dark Card - Paket Paling Diminati --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between  shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-300">Paket Paling Diminati</span>
                        <span class="w-9 h-9 rounded-xl bg-white/10 text-slate-200 flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c.5 3.5-2 5.2-2 8a4 4 0 008 0c0-2.5-1.5-4.5-3-6 .2 1.8-.8 3-2 3.2 0-2 .6-3.7-1-5.2z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 14.5A5.5 5.5 0 0012 20a5.5 5.5 0 005.5-5.5"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] font-extrabold tracking-tight leading-[1.12] tabular-nums">
                            {{ $paketTerpopuler?->nama_paket ?? 'Belum Ada' }}<br>({{ ($totalAktif ?? 0) > 0 && $paketTerpopuler ? round(($paketTerpopuler->aktif_count / $totalAktif) * 100, 1) : 0 }}%)
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 00-4-4H6a4 4 0 00-4 4v1"/>
                                <circle cx="9" cy="7" r="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74"/>
                            </svg>
                            {{ $totalAktif ?? 0 }} Mitra Kos Aktif
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">Data Real-time</span>
                    </div>
                </div>

                {{-- Card 3: Rata-rata Nilai Langganan --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between ">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-semibold text-slate-500">Rata-rata Nilai Langganan</span>
                        <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path stroke-linecap="round" d="M3 10h18M7 15h4"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-[26px] font-extrabold text-slate-900 tracking-tight tabular-nums">Rp {{ number_format($rataHarga ?? 0, 0, ",", ".") }}</span>
                            <span class="text-[12px] font-medium text-slate-400">/ Bulan</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[10.5px] font-bold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                                <path stroke-linecap="round" d="M9 9h2v2H9zM13 13h2v2h-2z"/>
                            </svg>
                            Metode QRIS DANA
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[10.5px] font-bold">
                            Settlement Instan
                        </span>
                    </div>
                </div>
            </section>

            {{-- 3 Pricing Tier Cards --}}
            {{-- Dynamic Pricing Tier Cards --}}
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-[15px] font-bold text-slate-900">Daftar Paket Langganan Aktif</h2>
                <a href="{{ route('admin-super.paket-langganan.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-bold transition">
                    + Tambah Paket Baru
                </a>
            </div>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">
                @forelse ($paketList as $pkt)
                    <article class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-[18px] font-extrabold text-slate-900 tracking-tight">{{ $pkt->nama_paket }}</h2>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold tabular-nums shrink-0">
                                    {{ $pkt->aktif_count ?? 0 }} Kos Aktif
                                </span>
                            </div>

                            <div class="mt-4 flex items-baseline gap-1.5">
                                <span class="text-[28px] font-extrabold text-slate-900 tracking-tight tabular-nums">Rp {{ number_format($pkt->harga, 0, ',', '.') }}</span>
                                <span class="text-[12px] font-medium text-slate-400">/ {{ $pkt->durasi }} Hari</span>
                            </div>

                            <div class="mt-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-3.5 py-2.5 flex items-center gap-2.5">
                                <span class="text-[12.5px] font-bold text-slate-700">Batas Maksimal: {{ $pkt->batas_kamar }} Kamar</span>
                            </div>

                            @if ($pkt->fitur)
                                <p class="mt-4 text-[12.5px] text-slate-600 leading-relaxed whitespace-pre-line">{{ $pkt->fitur }}</p>
                            @endif
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('admin-super.paket-langganan.edit', $pkt->id_paket) }}" class="flex-1 text-center px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-bold transition">
                                Edit Paket
                            </a>
                            <form action="{{ route('admin-super.paket-langganan.destroy', $pkt->id_paket) }}" method="POST" onsubmit="return confirm('Hapus paket {{ $pkt->nama_paket }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-[12px] font-bold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                        <p class="text-sm font-bold text-slate-700">Belum ada paket langganan tersedia.</p>
                        <a href="{{ route('admin-super.paket-langganan.create') }}" class="mt-3 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B0F19] text-white text-xs font-bold hover:bg-slate-800 transition">
                            + Tambah Paket Pertama
                        </a>
                    </div>
                @endforelse
            </section>

            {{-- Bottom Real-Time Banner --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card px-5 py-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                    <span class="w-9 h-9 rounded-full bg-[#F1F5F9] text-slate-500 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-[13px] font-bold text-slate-900">Pembaruan Nilai Berlangganan Real-Time</h3>
                        <p class="text-[12px] text-slate-500 mt-0.5">
                            Setiap modifikasi harga paket akan langsung berlaku pada tagihan periode perpanjangan berikutnya.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 ml-auto">
                    <a href="{{ route('admin-super.notifikasi') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#F1F5F9] hover:bg-slate-200/80 text-slate-700 text-[12px] font-bold transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 103-6.7L3 8m0-5v5h5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                        </svg>
                        <span>Riwayat Perubahan</span>
                    </a>

                    <button type="button"
                            onclick="syncMitraPackages(this)"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-[12px] font-bold shadow-sm transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 9A8 8 0 005.6 5.6L4 9m16 6l-1.6 3.4A8 8 0 014 15"/>
                        </svg>
                        <span>Sinkronisasi Data Mitra</span>
                    </button>
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const text = document.getElementById('toast-message');
        if (!toast || !text) return;
        text.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2800);
    }

    function syncMitraPackages(btn) {
        const icon = btn.querySelector('svg');
        if (icon) {
            icon.classList.add('animate-spin');
            setTimeout(() => icon.classList.remove('animate-spin'), 750);
        }
        showToast('Seluruh data paket berlangganan mitra berhasil disinkronkan.');
    }

    function confirmDeletePackage(name, cardId) {
        if (!window.confirm(`Nonaktifkan / hapus ${name} dari katalog tampilan?`)) return;
        const card = document.getElementById(cardId);
        if (card) {
            card.classList.add('opacity-50', 'pointer-events-none');
            const countEl = document.getElementById('total-paket-count');
            if (countEl) {
                const current = parseInt(countEl.textContent, 10) || 1;
                countEl.textContent = String(Math.max(0, current - 1));
            }
        }
        showToast(`${name} ditandai nonaktif (preview frontend).`);
    }
</script>
@endpush
