@extends('layouts.admin-super')
@section('title', 'Manajemen Paket Berlangganan — Kosin Aja')
@section('active_menu', 'paket-langganan')

@push('styles')
<style>
    .hero-dark-card {
        background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.22) 0%, rgba(15, 23, 42, 0) 55%),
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

        <a href="{{ route('admin-super.paket-langganan.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-bold transition shadow-sm whitespace-nowrap">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
            </svg>
            <span>Tambah Paket Baru</span>
        </a>
    </div>
</header>

{{-- Page Body --}}
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    {{-- Header Title --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">
                    Konfigurasi Langganan SaaS
                </span>
                <span class="inline-flex items-center gap-1.5 text-[11.5px] font-semibold text-slate-500">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Katalog Aktif
                </span>
            </div>
            <h1 class="mt-1.5 text-[22px] sm:text-[25px] font-extrabold text-slate-900 tracking-tight leading-tight">
                Manajemen Paket Berlangganan
            </h1>
            <p class="mt-1 text-[12.5px] text-slate-500">
                Atur skema harga, batas kapasitas kamar, durasi aktif, dan fitur untuk mitra pemilik kos.
            </p>
        </div>

        <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:border-slate-300 text-slate-700 text-[12px] font-bold shadow-2xs transition">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>Midtrans &amp; QRIS Aktif</span>
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Top 3 Summary Cards (Compact) --}}
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 subtle-card flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Paket Tersedia</span>
                <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5"/>
                    </svg>
                </span>
            </div>
            <div class="my-2 text-[24px] font-extrabold text-slate-900 tabular-nums">
                {{ $totalPaket ?? 0 }} Paket
            </div>
            <span class="text-[11px] font-semibold text-emerald-600">Tampil otomatis di portal Admin Kos</span>
        </div>

        <div class="hero-dark-card rounded-2xl p-4 text-white flex flex-col justify-between shadow-md">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paket Paling Diminati</span>
                <span class="w-8 h-8 rounded-xl bg-white/10 text-blue-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
            </div>
            <div class="my-2 text-[22px] font-extrabold tracking-tight truncate">
                {{ $paketTerpopuler?->nama_paket ?? 'Belum Ada' }}
            </div>
            <div class="flex items-center justify-between text-[11px]">
                <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 font-semibold">
                    {{ $totalAktif ?? 0 }} Mitra Aktif
                </span>
                <span class="text-slate-400">Data Real-time</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 subtle-card flex flex-col justify-between">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-Rata Harga Paket</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="6" width="20" height="12" rx="2"/>
                        <circle cx="12" cy="12" r="2.5"/>
                    </svg>
                </span>
            </div>
            <div class="my-2 text-[24px] font-extrabold text-slate-900 tabular-nums">
                Rp {{ number_format($rataHarga ?? 0, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-500">Per periode langganan paket</span>
        </div>
    </section>

    {{-- Grid Kartu Paket Berlangganan --}}
    <section>
        <div class="flex items-center justify-between mb-3.5">
            <h2 class="text-sm font-extrabold text-slate-900">Daftar Paket Aktif</h2>
            <span class="text-xs text-slate-400">{{ $paketList->total() }} paket terdaftar</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @forelse ($paketList as $idx => $paket)
                @php
                    $isHighlight = $paketTerpopuler && $paketTerpopuler->id_paket === $paket->id_paket && ($paket->aktif_count ?? 0) > 0;
                    $fiturItems = collect(preg_split('/[\r\n,]+/', (string) $paket->fitur))
                        ->map(fn ($item) => trim($item))
                        ->filter()
                        ->values();
                @endphp

                <div class="rounded-2xl {{ $isHighlight ? 'bg-[#0B1220] text-white border border-slate-800 shadow-lg' : 'bg-white text-slate-900 border border-slate-200/80 subtle-card' }} p-6 flex flex-col justify-between transition hover:-translate-y-0.5">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-extrabold tracking-tight">{{ $paket->nama_paket }}</h3>
                                    @if ($isHighlight)
                                        <span class="px-2 py-0.5 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-[10px] font-bold">Terpopuler</span>
                                    @endif
                                </div>
                                <p class="text-[11.5px] {{ $isHighlight ? 'text-slate-400' : 'text-slate-500' }} mt-0.5">
                                    Durasi aktif {{ $paket->durasi }} hari &bull; Maks. {{ $paket->batas_kamar }} kamar
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg {{ $isHighlight ? 'bg-white/10 text-emerald-300' : 'bg-emerald-50 text-emerald-700' }} text-[11px] font-bold shrink-0">
                                {{ $paket->aktif_count ?? 0 }} Mitra
                            </span>
                        </div>

                        <div class="mt-5 pb-4 border-b {{ $isHighlight ? 'border-white/10' : 'border-slate-100' }} flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold tracking-tight tabular-nums">
                                Rp {{ number_format((float) $paket->harga, 0, ',', '.') }}
                            </span>
                            <span class="text-xs {{ $isHighlight ? 'text-slate-400' : 'text-slate-400' }}">/ {{ $paket->durasi }} hari</span>
                        </div>

                        <div class="mt-4 space-y-2">
                            <p class="text-[10.5px] font-bold uppercase tracking-wider {{ $isHighlight ? 'text-slate-400' : 'text-slate-400' }}">Fitur Termasuk</p>
                            @forelse ($fiturItems as $ft)
                                <div class="flex items-start gap-2 text-[12.5px] {{ $isHighlight ? 'text-slate-200' : 'text-slate-600' }}">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $ft }}</span>
                                </div>
                            @empty
                                <p class="text-xs {{ $isHighlight ? 'text-slate-400' : 'text-slate-400' }}">Akses penuh seluruh fitur operasional KosinAja.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t {{ $isHighlight ? 'border-white/10' : 'border-slate-100' }} flex items-center gap-2">
                        <a href="{{ route('admin-super.paket-langganan.edit', $paket) }}"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl {{ $isHighlight ? 'bg-white text-slate-900 hover:bg-slate-100' : 'bg-[#0B0F19] text-white hover:bg-slate-800' }} text-xs font-bold transition">
                            Edit Paket
                        </a>
                        <form method="POST" action="{{ route('admin-super.paket-langganan.destroy', $paket) }}"
                              onsubmit="return confirm('Yakin ingin menghapus paket {{ $paket->nama_paket }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="py-2 px-3.5 rounded-xl {{ $isHighlight ? 'bg-rose-500/20 text-rose-300 hover:bg-rose-500/30 border border-rose-400/20' : 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200' }} text-xs font-bold transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white border border-dashed border-slate-300 p-10 text-center">
                    <p class="text-sm font-bold text-slate-800">Belum ada paket berlangganan</p>
                    <p class="text-xs text-slate-500 mt-1">Klik tombol di bawah untuk membuat paket pertama Anda.</p>
                    <a href="{{ route('admin-super.paket-langganan.create') }}"
                       class="mt-4 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold transition">
                        + Tambah Paket Pertama
                    </a>
                </div>
            @endforelse
        </div>

        @if ($paketList->hasPages())
            <div class="mt-5">
                {{ $paketList->links() }}
            </div>
        @endif
    </section>
</main>
@endsection
