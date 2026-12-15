@extends('layouts.admin-super')
@section('title', 'Mengelola Data Admin Kos � Kosin Aja')
@section('active_menu', 'admin-kos')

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
{{-- Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.08em] text-slate-400">
                            <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">DASHBOARD</a>
                            <span class="mx-1 text-slate-300">&rsaquo;</span>
                            <span class="text-slate-500">DATA ADMIN KOS</span>
                        </p>
                        <h1 class="text-[18px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight">
                            Mengelola Data Admin Kos
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    {{-- Pendaftaran Mandiri Mitra --}}
                    <a href="{{ route('registrasi-mitra') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#EEF4FF] border border-blue-200/80 hover:bg-blue-100/70 text-[#2563EB] text-[12px] font-semibold transition whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M19 8v6M22 11h-6"/>
                            <circle cx="9" cy="7" r="3"/>
                        </svg>
                        <span>Pendaftaran Mandiri Mitra</span>
                    </a>

                    {{-- Export Data CSV --}}
                    <button type="button"
                            onclick="exportMitraCsv()"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                        </svg>
                        <span>Export Data CSV</span>
                    </button>

                    {{-- Profile Avatar --}}
                    <a href="{{ route('admin-super.profil') }}"
                       class="w-10 h-10 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
                       title="Profil Admin Super">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            {{-- 4 KPI Summary Cards --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- Card 1: Dark Card --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[168px] shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400">
                            TOTAL AKUN ADMIN KOS
                        </span>
                        <span class="text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="2.5"/>
                                <circle cx="5" cy="7" r="1.5"/>
                                <circle cx="19" cy="7" r="1.5"/>
                                <circle cx="5" cy="17" r="1.5"/>
                                <circle cx="19" cy="17" r="1.5"/>
                                <path stroke-linecap="round" d="M6.5 8l3.5 2.5M17.5 8L14 10.5M6.5 16l3.5-2.5M17.5 16L14 13.5"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[30px] font-extrabold tracking-tight leading-tight tabular-nums">
                            {{ $totalMitra ?? 0 }} Mitra
                        </div>
                    </div>

                    <div class="space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 7-7M14 8h6v6"/>
                            </svg>
                            +8 Registrasi Bulan Ini
                        </span>
                        <p class="text-[11px] text-slate-400 truncate">
                            100% data terintegrasi multi-tenant
                        </p>
                    </div>
                </div>

                {{-- Card 2: Akun Aktif & Terverifikasi --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            AKUN AKTIF &amp;<br>TERVERIFIKASI
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[30px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                            {{ $aktifCount ?? 0 }} Akun
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Status Akun: Aktif
                        </span>
                    </div>
                </div>

                {{-- Card 3: Menunggu Aktivasi --}}
                <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                   class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px] hover:border-slate-300 transition">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            MENUNGGU AKTIVASI
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[30px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                            {{ $pendingCount ?? 0 }} Akun
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/70 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 4h10M7 20h10M8 4v3a4 4 0 004 4 4 4 0 004-4V4M8 20v-3a4 4 0 014-4 4 4 0 014 4v3"/>
                            </svg>
                            Menunggu Verifikasi QRIS
                        </span>
                    </div>
                </a>

                {{-- Card 4: Akun Dinonaktifkan --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            AKUN DINONAKTIFKAN
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M6.5 6.5l11 11"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[30px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                            {{ $nonaktifCount ?? 0 }} Akun
                        </div>
                    </div>

                    <div>
                        <p class="text-[11px] text-slate-500 leading-snug">
                            Masa langganan habis / ditangguhkan
                        </p>
                    </div>
                </div>
            </section>

            {{-- Table & Filter Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                {{-- Top Tabs & Search/Filter Controls --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    {{-- Filter Status Tabs --}}
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist">
                        <button type="button"
                                onclick="setStatusFilter('all', this)"
                                class="status-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                            Semua Mitra ({{ $totalMitra ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('aktif', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Aktif ({{ $aktifCount ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('menunggu', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Menunggu Aktivasi ({{ $pendingCount ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('nonaktif', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Nonaktif ({{ $nonaktifCount ?? 0 }})
                        </button>
                    </div>

                    {{-- Search & Package Filter --}}
                    <div class="flex items-center gap-2.5 ml-auto w-full sm:w-auto">
                        <div class="relative flex-1 sm:flex-initial">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                            </svg>
                            <input id="mitra-search"
                                   type="text"
                                   placeholder="Cari nama admin, email, no. HP, atau nama kos..."
                                   class="w-full sm:w-64 lg:w-72 pl-10 pr-4 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                        </div>

                        <div class="relative">
                            <button type="button"
                                    onclick="toggleFilterMenu()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/>
                                </svg>
                                <span id="filter-button-label">Filter</span>
                            </button>

                            <div id="filter-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-20 text-[12px]">
                                <div class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Filter Paket</div>
                                <button type="button" onclick="setPaketFilter('all', 'Filter')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 font-semibold text-slate-700 cursor-pointer">Semua Paket</button>
                                <button type="button" onclick="setPaketFilter('paket pro', 'Paket Pro')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">Paket Pro</button>
                                <button type="button" onclick="setPaketFilter('paket juragan', 'Paket Juragan')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">Paket Juragan</button>
                                <button type="button" onclick="setPaketFilter('paket sultan', 'Paket Sultan')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">Paket Sultan</button>
                                <button type="button" onclick="setPaketFilter('paket pemula', 'Paket Pemula')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">Paket Pemula</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                <th class="py-3 pr-4 whitespace-nowrap">NAMA &amp; KONTAK ADMIN</th>
                                <th class="py-3 px-4 whitespace-nowrap">PROPERTI KOS TERDAFTAR</th>
                                <th class="py-3 px-4 whitespace-nowrap">PAKET &amp; MASA AKTIF</th>
                                <th class="py-3 px-4 whitespace-nowrap">STATUS AKUN</th>
                                <th class="py-3 pl-4 text-right whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="mitra-table-body" class="divide-y divide-slate-100 text-[12.5px]">
                            @forelse ($adminKosList as $mitra)
                                @php
                                    $latestLangganan = $mitra->langganan->first();
                                    $paketName = $latestLangganan?->paket?->nama_paket ?? 'Belum berlangganan';
                                    $propertiName = $mitra->kos_count > 0 ? "{$mitra->kos_count} Properti Kos" : 'Belum ada properti';
                                    $kontak = trim(($mitra->email ?? '') . ($mitra->no_hp ? ' • ' . $mitra->no_hp : ''));
                                    $initials = collect(explode(' ', $mitra->nama))->filter()->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('') ?: 'MK';
                                    $statusKey = $mitra->status_akun === 'pending' ? 'menunggu' : $mitra->status_akun;
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition mitra-row"
                                    data-status="{{ $statusKey }}"
                                    data-paket="{{ strtolower($paketName) }}"
                                    data-search="{{ strtolower($mitra->nama . ' ' . $kontak . ' ' . $propertiName . ' ' . $paketName) }}"
                                    data-csv-nama="{{ $mitra->nama }}"
                                    data-csv-kontak="{{ $kontak }}"
                                    data-csv-properti="{{ $propertiName }}"
                                    data-csv-paket="{{ $paketName }}"
                                    data-csv-status="{{ $mitra->status_akun }}">
                                    <td class="py-3.5 pr-4 align-middle">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-indigo-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-slate-900 leading-snug">{{ $mitra->nama }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[230px]">{{ $kontak }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900 leading-snug">{{ $propertiName }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">Terdaftar {{ optional($mitra->created_at)->format('d M Y') ?? '-' }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">
                                            {{ $paketName }}
                                        </span>
                                        <div class="text-[11px] mt-1 text-slate-400">
                                            {{ $latestLangganan ? ucfirst($latestLangganan->status) : '-' }}
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        @if ($mitra->status_akun === 'aktif')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Aktif
                                            </span>
                                        @elseif ($mitra->status_akun === 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                                </svg>
                                                Menunggu Aktivasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path stroke-linecap="round" d="M9.5 9.5l5 5m0-5l-5 5"/>
                                                </svg>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 pl-4 align-middle text-right whitespace-nowrap space-x-1.5">
                                        @if ($mitra->status_akun !== 'aktif')
                                            <form action="{{ route('admin-super.admin-kos.aktifkan', $mitra) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[12px] font-semibold transition cursor-pointer">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin-super.admin-kos.nonaktifkan', $mitra) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[12px] font-semibold transition cursor-pointer">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin-super.admin-kos.show', $mitra) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/>
                                                <circle cx="12" cy="12" r="2.5"/>
                                            </svg>
                                            <span>Detail &amp; Kelola</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-sm text-slate-500">
                                        Belum ada data mitra Admin Kos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Empty State --}}
                <div id="mitra-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
                    Tidak ada mitra Admin Kos yang sesuai dengan filter atau pencarian.
                </div>

                {{-- Footer & Pagination --}}
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                    <p class="text-slate-500">
                        Menampilkan <span id="mitra-visible-range" class="font-bold text-slate-800">{{ $adminKosList->count() }}</span> dari <span class="font-bold text-slate-800">{{ $totalMitra ?? 0 }}</span> mitra Admin Kos
                    </p>

                    <div class="flex items-center gap-1">
                        <button type="button" onclick="showToast('Menampilkan halaman 1 dari 11.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition cursor-pointer" aria-label="Sebelumnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center bg-[#0B0F19] text-white font-bold text-[12px] tabular-nums">1</button>
                        <button type="button" onclick="showToast('Halaman 2 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">2</button>
                        <button type="button" onclick="showToast('Halaman 3 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">3</button>
                        <span class="px-1.5 text-slate-400">...</span>
                        <button type="button" onclick="showToast('Halaman 11 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">11</button>
                        <button type="button" onclick="showToast('Menampilkan halaman 1 dari 11.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition cursor-pointer" aria-label="Berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>
    let activeStatusFilter = 'all';
    let activePaketFilter = 'all';
        backdrop.classList.toggle('hidden', !open);
    }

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
        }, 2600);
    }

    function setStatusFilter(status, btn) {
        activeStatusFilter = status;
        document.querySelectorAll('.status-tab').forEach((el) => {
            el.className = 'status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
        });
        btn.className = 'status-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer';
        applyMitraFilters();
    }

    function toggleFilterMenu() {
        const menu = document.getElementById('filter-dropdown');
        if (menu) menu.classList.toggle('hidden');
    }

    function setPaketFilter(paket, label) {
        activePaketFilter = paket;
        const labelEl = document.getElementById('filter-button-label');
        if (labelEl) labelEl.textContent = label;
        const menu = document.getElementById('filter-dropdown');
        if (menu) menu.classList.add('hidden');
        applyMitraFilters();
    }

    function applyMitraFilters() {
        const query = (document.getElementById('mitra-search')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('.mitra-row');
        let visibleCount = 0;

        rows.forEach((row) => {
            const matchStatus = activeStatusFilter === 'all' || row.dataset.status === activeStatusFilter;
            const matchPaket = activePaketFilter === 'all' || row.dataset.paket === activePaketFilter;
            const matchSearch = !query || (row.dataset.search || '').includes(query);
            const show = matchStatus && matchPaket && matchSearch;
            row.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        const rangeEl = document.getElementById('mitra-visible-range');
        const emptyEl = document.getElementById('mitra-empty-state');
        if (rangeEl) rangeEl.textContent = visibleCount > 0 ? `1–${visibleCount}` : '0';
        if (emptyEl) emptyEl.classList.toggle('hidden', visibleCount > 0);
    }

    function exportMitraCsv() {
        const rows = Array.from(document.querySelectorAll('.mitra-row')).filter((r) => !r.classList.contains('hidden'));
        const csvLines = [['Nama Admin', 'Kontak', 'Properti Kos', 'Paket', 'Status'].join(',')];
        rows.forEach((r) => {
            const cols = [
                r.dataset.csvNama,
                r.dataset.csvKontak,
                r.dataset.csvProperti,
                r.dataset.csvPaket,
                r.dataset.csvStatus,
            ].map((val) => `"${String(val || '').replace(/"/g, '""')}"`);
            csvLines.push(cols.join(','));
        });
        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'data-admin-kos.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        showToast(`Berhasil mengunduh ${rows.length} data mitra (CSV).`);
    }

    document.getElementById('mitra-search')?.addEventListener('input', applyMitraFilters);
    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('filter-dropdown');
        if (!dropdown || dropdown.classList.contains('hidden')) return;
        if (!e.target.closest('#filter-dropdown') && !e.target.closest('[onclick="toggleFilterMenu()"]')) {
            dropdown.classList.add('hidden');
        }
    });
</script>
@endpush

