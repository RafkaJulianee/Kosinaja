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
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-[12.5px] font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-[12.5px] font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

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
                            +{{ $mitraBulanIni ?? 0 }} Registrasi Bulan Ini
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
                            {{ $totalAktif ?? 0 }} Akun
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
                            {{ $totalPending ?? 0 }} Akun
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
                            {{ $totalNonaktif ?? 0 }} Akun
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
                            Aktif ({{ $totalAktif ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('menunggu', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Menunggu Aktivasi ({{ $totalPending ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('nonaktif', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Nonaktif ({{ $totalNonaktif ?? 0 }})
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
                                @foreach ($paketList ?? [] as $namaPaket)
                                    <button type="button" onclick="setPaketFilter(@json(strtolower($namaPaket)), @json($namaPaket))" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">{{ $namaPaket }}</button>
                                @endforeach
                                <button type="button" onclick="setPaketFilter('belum berlangganan', 'Belum Berlangganan')" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-600 cursor-pointer">Belum Berlangganan</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                <th class="py-3 pr-3 whitespace-nowrap">NAMA &amp; KONTAK ADMIN</th>
                                <th class="py-3 px-3 whitespace-nowrap">PROPERTI KOS TERDAFTAR</th>
                                <th class="py-3 px-3 whitespace-nowrap">PAKET &amp; MASA AKTIF</th>
                                <th class="py-3 px-3 whitespace-nowrap">STATUS AKUN</th>
                                <th class="py-3 pl-2 text-right whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="mitra-table-body" class="divide-y divide-slate-100 text-[12.5px]">
                            @php
                                $avatarColors = ['bg-blue-600', 'bg-indigo-600', 'bg-emerald-600', 'bg-violet-600', 'bg-amber-600', 'bg-rose-600', 'bg-slate-800'];
                            @endphp
                            @forelse ($adminKosList ?? [] as $idx => $adminKos)
                                @php
                                    $words = preg_split('/\s+/', trim($adminKos->nama)) ?: ['AK'];
                                    $initials = strtoupper(
                                        count($words) >= 2
                                            ? substr($words[0], 0, 1) . substr($words[1], 0, 1)
                                            : substr($words[0], 0, 2)
                                    );
                                    $avatarBg = $avatarColors[$idx % count($avatarColors)];
                                    $kontak = $adminKos->email . ($adminKos->no_hp ? ' • ' . $adminKos->no_hp : '');

                                    $firstKos = $adminKos->kos->first();
                                    $properti = $firstKos
                                        ? $firstKos->nama_kos . ($adminKos->kos_count > 1 ? ' (+' . ($adminKos->kos_count - 1) . ' lainnya)' : '')
                                        : 'Belum ada properti';
                                    $alamat = $firstKos?->alamat ?: 'Belum mengatur alamat properti kos';

                                    $langgananAktif = $adminKos->langganan->first();
                                    $hasPaidSub = $adminKos->hasActiveSubscription();
                                    $isOnTrial = $adminKos->isOnTrial();
                                    $canDeactivate = $adminKos->canBeDeactivatedBySuperAdmin();

                                    if ($hasPaidSub && $langgananAktif?->paket) {
                                        $paketNama = $langgananAktif->paket->nama_paket;
                                        $paketClass = 'bg-[#EEF4FF] text-[#2563EB]';
                                        $masaAktif = $langgananAktif->tanggal_berakhir
                                            ? 's/d ' . $langgananAktif->tanggal_berakhir->translatedFormat('d M Y')
                                            : 'Langganan Aktif';
                                        $masaClass = 'text-slate-500';
                                    } elseif ($isOnTrial) {
                                        $paketNama = 'Uji Coba 1 Bulan';
                                        $paketClass = 'bg-emerald-50 text-emerald-700 border border-emerald-200/80';
                                        $masaAktif = 'Sisa ' . $adminKos->trialDaysRemaining() . ' hari (s/d ' . $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y') . ')';
                                        $masaClass = 'text-emerald-600 font-medium';
                                    } else {
                                        $paketNama = 'Uji Coba Habis';
                                        $paketClass = 'bg-rose-50 text-rose-600 border border-rose-200/80';
                                        $masaAktif = 'Belum berlangganan (lewat ' . $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y') . ')';
                                        $masaClass = 'text-rose-500 font-semibold';
                                    }

                                    $statusKey = match ($adminKos->status_akun) {
                                        'aktif' => 'aktif',
                                        'pending' => 'menunggu',
                                        default => 'nonaktif',
                                    };
                                    $statusLabel = match ($adminKos->status_akun) {
                                        'aktif' => 'Aktif',
                                        'pending' => 'Menunggu Aktivasi',
                                        default => 'Nonaktif',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition mitra-row"
                                    data-status="{{ $statusKey }}"
                                    data-paket="{{ strtolower($paketNama) }}"
                                    data-search="{{ strtolower($adminKos->nama . ' ' . $kontak . ' ' . $properti . ' ' . $alamat . ' ' . $paketNama) }}"
                                    data-csv-nama="{{ $adminKos->nama }}"
                                    data-csv-kontak="{{ $kontak }}"
                                    data-csv-properti="{{ $properti }}"
                                    data-csv-paket="{{ $paketNama }}"
                                    data-csv-status="{{ $statusLabel }}">
                                    <td class="py-3.5 pr-4 align-middle">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $avatarBg }} text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-slate-900 leading-snug">{{ $adminKos->nama }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[230px]">{{ $kontak }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900 leading-snug">{{ $properti }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 max-w-[240px] leading-snug">{{ $alamat }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md {{ $paketClass }} text-[11px] font-bold">
                                            {{ $paketNama }}
                                        </span>
                                        <div class="text-[11px] mt-1 {{ $masaClass }}">{{ $masaAktif }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        @if ($statusKey === 'aktif')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Aktif
                                            </span>
                                        @elseif ($statusKey === 'menunggu')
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

                                    <td class="py-3 pl-2 align-middle text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1">
                                            @if ($adminKos->status_akun === 'aktif')
                                                <form method="POST" action="{{ route('admin-super.admin-kos.nonaktifkan', $adminKos->id_admin_kos) }}" onsubmit="return confirm('Yakin ingin menonaktifkan akun Admin Kos ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 rounded-lg bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-[10.5px] font-bold transition cursor-pointer">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @elseif ($adminKos->status_akun === 'pending')
                                                <form method="POST" action="{{ route('admin-super.admin-kos.aktifkan', $adminKos->id_admin_kos) }}" onsubmit="return confirm('Konfirmasi dan aktifkan akun Admin Kos ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[10.5px] font-bold transition cursor-pointer">
                                                        Konfirmasi
                                                    </button>
                                                </form>
                                            @elseif ($adminKos->status_akun === 'nonaktif')
                                                <form method="POST" action="{{ route('admin-super.admin-kos.aktifkan', $adminKos->id_admin_kos) }}" onsubmit="return confirm('Aktifkan kembali akun Admin Kos ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 rounded-lg bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-[10.5px] font-bold transition cursor-pointer">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('admin-super.admin-kos.penghuni', $adminKos->id_admin_kos) }}"
                                               title="Lihat Data Penghuni"
                                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 hover:bg-blue-100/70 text-[#2563EB] text-[10.5px] font-semibold transition">
                                                <span>Penghuni</span>
                                            </a>

                                            <a href="{{ route('admin-super.admin-kos.show', $adminKos->id_admin_kos) }}"
                                               title="Detail &amp; Kelola"
                                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[10.5px] font-semibold transition">
                                                <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/>
                                                    <circle cx="12" cy="12" r="2.5"/>
                                                </svg>
                                                <span>Detail</span>
                                            </a>

                                            <form method="POST" action="{{ route('admin-super.admin-kos.destroy', $adminKos->id_admin_kos) }}" onsubmit="return confirm('Yakin ingin menghapus akun Admin Kos ini beserta seluruh datanya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-2 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-[10.5px] font-bold transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-[13px] text-slate-500">
                                        Belum ada data mitra Admin Kos terdaftar.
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
                        Menampilkan <span id="mitra-visible-range" class="font-bold text-slate-800">{{ isset($adminKosList) && $adminKosList->count() > 0 ? $adminKosList->firstItem() . '–' . $adminKosList->lastItem() : '0' }}</span> dari <span class="font-bold text-slate-800">{{ isset($adminKosList) ? $adminKosList->total() : 0 }}</span> mitra Admin Kos
                    </p>

                    @if (isset($adminKosList) && $adminKosList->hasPages())
                        <div>
                            {{ $adminKosList->links() }}
                        </div>
                    @endif
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>
    let activeStatusFilter = 'all';
    let activePaketFilter = 'all';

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

