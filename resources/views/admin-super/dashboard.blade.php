<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin Super — Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                    },
                },
            };
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F4F6FA;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        .hero-revenue-card {
            background: radial-gradient(circle at 88% 12%, rgba(37, 99, 235, 0.22) 0%, rgba(15, 23, 42, 0) 55%),
                        linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
        }
        .subtle-card {
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
        }
    </style>
</head>
<body class="bg-[#F4F6FA] text-slate-900 min-h-screen">
@php
    $pendingPayments = [
        [
            'id' => 'TX-202612-0041',
            'kos' => 'Kos Griya Pratama',
            'owner' => 'Bpk. Bambang',
            'paket' => 'Paket Juragan (50 Kamar)',
            'paket_style' => 'light',
            'nominal' => 'Rp 350.000',
            'metode' => 'QRIS DANA',
            'waktu' => '10 menit lalu',
            'status' => 'Menunggu',
        ],
        [
            'id' => 'TX-202612-0040',
            'kos' => "D'Kost Singgah Dago",
            'owner' => 'Ibu Ratna',
            'paket' => 'Paket Sultan (100+ Kamar)',
            'paket_style' => 'dark',
            'nominal' => 'Rp 600.000',
            'metode' => 'QRIS DANA',
            'waktu' => '24 menit lalu',
            'status' => 'Menunggu',
        ],
        [
            'id' => 'TX-202612-0039',
            'kos' => 'Wisma Melati UI',
            'owner' => 'Ibu Sri',
            'paket' => 'Paket Pemula (15 Kamar)',
            'paket_style' => 'light',
            'nominal' => 'Rp 150.000',
            'metode' => 'QRIS DANA',
            'waktu' => '42 menit lalu',
            'status' => 'Menunggu',
        ],
        [
            'id' => 'TX-202612-0038',
            'kos' => 'Kost Residence BSD',
            'owner' => 'Bpk. Kevin',
            'paket' => 'Paket Juragan (50 Kamar)',
            'paket_style' => 'light',
            'nominal' => 'Rp 350.000',
            'metode' => 'QRIS DANA',
            'waktu' => '1 jam lalu',
            'status' => 'Menunggu',
        ],
        [
            'id' => 'TX-202612-0037',
            'kos' => 'Kencana Indah Kost',
            'owner' => 'Bpk. Aris',
            'paket' => 'Paket Juragan (50 Kamar)',
            'paket_style' => 'light',
            'nominal' => 'Rp 350.000',
            'metode' => 'QRIS DANA',
            'waktu' => '2 jam lalu',
            'status' => 'Terverifikasi',
        ],
    ];
@endphp

<div class="min-h-screen flex bg-[#F4F6FA]">
    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[248px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
        <div>
            {{-- Brand Header --}}
            <div class="px-5 pt-5 pb-4 flex items-center justify-between">
                <a href="{{ route('admin-super.dashboard') }}" class="flex items-center gap-2.5 group">
                    <div class="text-[20px] font-extrabold tracking-tight text-slate-900 leading-[1.05]">
                        Kosin<br>Aja
                    </div>
                    <span class="inline-flex flex-col items-center justify-center rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2.5 py-1 text-[10px] font-extrabold tracking-wider leading-[1.15] uppercase">
                        <span>ADMIN</span>
                        <span>SUPER</span>
                    </span>
                </a>
                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100" aria-label="Tutup Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="px-3.5 mt-2 space-y-1">
                <a href="{{ route('admin-super.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin-super.admin-kos.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/>
                    </svg>
                    <span>Data Admin Kos</span>
                </a>

                <a href="{{ route('admin-super.paket-langganan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/>
                    </svg>
                    <span>Paket Berlangganan</span>
                </a>

                <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <span class="flex items-center gap-3">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                        </svg>
                        <span>Verifikasi Pembayaran</span>
                    </span>
                    <span id="sidebar-pending-badge" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold tabular-nums">4</span>
                </a>

                <a href="{{ route('admin-super.transaksi-langganan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v16l-3-2-3 2-3-2-3 2V5a2 2 0 012-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 8.5h5M9.5 12h5M9.5 15.5h3"/>
                    </svg>
                    <span>Transaksi Langganan</span>
                </a>

                <a href="{{ route('admin-super.notifikasi') }}"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <span class="flex items-center gap-3">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Notifikasi</span>
                    </span>
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold tabular-nums">3</span>
                </a>

                <a href="{{ route('admin-super.pengaturan-platform') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.3 4.3c.4-1.7 2.9-1.7 3.4 0a1.7 1.7 0 002.6 1.1c1.5-.9 3.3.9 2.4 2.4a1.7 1.7 0 001.1 2.6c1.7.4 1.7 2.9 0 3.4a1.7 1.7 0 00-1.1 2.6c.9 1.5-.9 3.3-2.4 2.4a1.7 1.7 0 00-2.6 1.1c-.4 1.7-2.9 1.7-3.4 0a1.7 1.7 0 00-2.6-1.1c-1.5.9-3.3-.9-2.4-2.4a1.7 1.7 0 00-1.1-2.6c-1.7-.4-1.7-2.9 0-3.4a1.7 1.7 0 001.1-2.6c-.9-1.5.9-3.3 2.4-2.4 1 .6 2.3.1 2.6-1.1z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <span>Pengaturan Platform</span>
                </a>
            </nav>
        </div>

        {{-- Sidebar Footer --}}
        <div class="p-4 border-t border-slate-100 space-y-3">
            <a href="{{ route('admin-super.profil') }}" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-50 transition">
                <div class="w-9 h-9 rounded-full bg-[#0B0F19] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="text-[13px] font-bold text-slate-900 truncate">Rafka Julian</div>
                    <div class="text-[11px] text-slate-500 truncate">Admin Super</div>
                </div>
            </a>

            <a href="{{ route('login') }}"
               class="w-full flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#F3F6FB] hover:bg-slate-200/80 text-slate-700 text-[13px] font-semibold transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="flex-1 min-w-0 flex flex-col">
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
                        <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400">
                            RINGKASAN PLATFORM SAAS &bull; KOSIN AJA
                        </p>
                        <h1 class="text-[19px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight">
                            Dashboard Admin Super
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3 ml-auto">
                    {{-- Search Input --}}
                    <div class="relative hidden md:block">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="dashboard-search"
                               type="text"
                               placeholder="Cari mitra kos, paket, atau ID transaksi."
                               class="w-64 xl:w-72 pl-10 pr-4 py-2 rounded-full bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                    </div>

                    {{-- Notification Bell --}}
                    <a href="{{ route('admin-super.notifikasi') }}"
                       class="relative w-10 h-10 rounded-full bg-white border border-slate-200/90 hover:bg-slate-50 flex items-center justify-center text-slate-600 transition"
                       title="Notifikasi Sistem">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-2 right-2.5 w-2 h-2 rounded-full bg-[#2563EB] ring-2 ring-white"></span>
                    </a>

                    {{-- Quick QRIS CTA --}}
                    <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-semibold transition shadow-sm whitespace-nowrap">
                        <svg class="w-4 h-4 text-white/90 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                        </svg>
                        <span id="topbar-qris-label">Verifikasi QRIS DANA (4)</span>
                    </a>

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

        {{-- Page Body --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            {{-- Breadcrumb & Sync Status Row --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-[12px]">
                    <span class="inline-flex items-center gap-1.5 text-slate-500">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14"/>
                        </svg>
                        Platform Multi-Tenant
                    </span>
                    <span class="text-slate-300">/</span>
                    <span class="font-bold text-slate-800">Ikhtisar Pusat SaaS</span>
                    <span class="ml-1 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[10px] font-extrabold tracking-wide uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                        SINKRONISASI AKTIF
                    </span>
                </div>

                <div class="flex items-center gap-2 text-[12px] text-slate-500">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                    </svg>
                    <span id="sync-timestamp">Pembaruan Terakhir: 19 Des 2026 &bull; 15:42 WIB</span>
                    <button type="button" onclick="refreshSyncStatus(this)" class="p-1 rounded-lg hover:bg-white hover:text-slate-800 text-slate-500 transition" title="Segarkan data">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 9A8 8 0 005.6 5.6L4 9m16 6l-1.6 3.4A8 8 0 014 15"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Top KPI Cards --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- KPI 1: Dark Revenue Card --}}
                <a href="{{ route('admin-super.laporan-pendapatan') }}"
                   class="hero-revenue-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[196px] shadow-md hover:shadow-lg transition group">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400 leading-snug">
                            PENDAPATAN<br>LANGGANAN (DES 2026)
                        </span>
                        <span class="text-slate-400 group-hover:text-slate-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.5"/>
                                <path stroke-linecap="round" d="M7 10h.01M17 14h.01"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <div class="text-[24px] xl:text-[26px] font-extrabold tracking-tight leading-[1.12] tabular-nums">
                            Rp<br>24.850.000
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 7-7M14 8h6v6"/>
                            </svg>
                            +18,4% vs Nov &bull; QRIS DANA
                        </span>
                        <p class="text-[11px] text-slate-400 truncate">
                            Otomatisasi rekonsiliasi e-wallet aktif
                        </p>
                    </div>
                </a>

                {{-- KPI 2: Total Mitra Admin Kos --}}
                <a href="{{ route('admin-super.admin-kos.index') }}"
                   class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[196px] hover:border-slate-300 transition group">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            TOTAL MITRA ADMIN KOS
                        </span>
                        <span class="text-[#2563EB]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 00-4-4H6a4 4 0 00-4 4v1"/>
                                <circle cx="9" cy="7" r="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <div class="text-[28px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                            142 Mitra
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M19 8v6M22 11h-6"/>
                                <circle cx="9" cy="7" r="3"/>
                            </svg>
                            +12 mitra baru bulan ini
                        </span>
                        <p class="text-[11px] text-slate-500 truncate">
                            138 aktif berbayar, 4 masa percobaan
                        </p>
                    </div>
                </a>

                {{-- KPI 3: Kamar Dikelola di Platform --}}
                <a href="{{ route('admin-super.admin-kos.index') }}"
                   class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[196px] hover:border-slate-300 transition group">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            KAMAR DIKELOLA DI<br>PLATFORM
                        </span>
                        <span class="text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 7h1m3 0h1m-5 4h1m3 0h1m-5 4h1m3 0h1"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <div class="text-[27px] font-extrabold text-slate-900 tracking-tight leading-[1.12] tabular-nums">
                            1.890<br>Kamar
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 20h16M6 20V8l6-4 6 4v12"/>
                            </svg>
                            91,2% Okupansi Rata-rata
                        </span>
                        <p class="text-[11px] text-slate-500 truncate">
                            1.724 terisi sewa aktif se-Indonesia
                        </p>
                    </div>
                </a>

                {{-- KPI 4: Menunggu Verifikasi QRIS --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[196px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            MENUNGGU VERIFIKASI<br>QRIS
                        </span>
                        <span class="text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v4m0 2h.01"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-3">
                        <div id="kpi-pending-count" class="text-[28px] font-extrabold text-[#B45309] tracking-tight leading-tight tabular-nums">
                            4 Transaksi
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <span id="kpi-pending-amount" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/70 text-amber-800 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 8v4m0 3h.01"/>
                            </svg>
                            Total Rp 1.450.000 butuh review
                        </span>
                        <div>
                            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                               class="inline-flex items-center gap-1.5 text-[12px] font-bold text-[#2563EB] hover:text-blue-700 transition">
                                <span>Buka Verifikasi Cepat</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Main Content Grid --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- Left Column: Antrean Verifikasi Pembayaran Langganan Mitra --}}
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                    {{-- Header --}}
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-[16px] sm:text-[17px] font-bold text-slate-900 tracking-tight leading-snug">
                            Antrean Verifikasi Pembayaran Langganan Mitra
                        </h2>

                        <div class="flex items-center gap-2.5">
                            <span id="table-pending-pill" class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-bold tabular-nums">
                                4 Tertunda
                            </span>
                            <button type="button"
                                    onclick="markAllAutoVerified()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold shadow-2xs transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Tandai Terverifikasi Otomatis</span>
                            </button>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="mt-4 border border-slate-200/80 rounded-xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#F8FAFC] border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                        <th class="py-3 px-4 whitespace-nowrap">ID TRANSAKSI</th>
                                        <th class="py-3 px-4 whitespace-nowrap">NAMA MITRA KOS</th>
                                        <th class="py-3 px-4 whitespace-nowrap">PAKET</th>
                                        <th class="py-3 px-4 text-right whitespace-nowrap">NOMINAL &amp; METODE</th>
                                        <th class="py-3 px-4 whitespace-nowrap">WAKTU UPLOAD</th>
                                        <th class="py-3 px-4 text-right whitespace-nowrap">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody id="verification-table-body" class="divide-y divide-slate-100 text-[12.5px]">
                                    @foreach ($pendingPayments as $item)
                                        <tr class="hover:bg-slate-50/70 transition tx-row"
                                            data-search="{{ strtolower($item['id'] . ' ' . $item['kos'] . ' ' . $item['owner'] . ' ' . $item['paket']) }}"
                                            data-status="{{ $item['status'] }}">
                                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                                <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item['id']) }}"
                                                   class="font-bold text-[#2563EB] hover:text-blue-700 hover:underline tabular-nums leading-tight block">
                                                    {{ $item['id'] }}
                                                </a>
                                            </td>
                                            <td class="py-3.5 px-4 align-middle">
                                                <a href="{{ route('admin-super.admin-kos.index') }}" class="block group">
                                                    <div class="font-bold text-slate-900 group-hover:text-[#2563EB] transition leading-snug">
                                                        {{ $item['kos'] }}
                                                    </div>
                                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                                        {{ $item['owner'] }}
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="py-3.5 px-4 align-middle">
                                                @if ($item['paket_style'] === 'dark')
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#0B0F19] text-white text-[11px] font-semibold leading-tight">
                                                        {{ $item['paket'] }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#F1F5F9] text-slate-700 text-[11px] font-semibold leading-tight">
                                                        {{ $item['paket'] }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                                <div class="font-bold text-slate-900 tabular-nums">{{ $item['nominal'] }}</div>
                                                <div class="text-[10px] font-semibold tracking-wide text-slate-400 mt-0.5">{{ $item['metode'] }}</div>
                                            </td>
                                            <td class="py-3.5 px-4 align-middle whitespace-nowrap text-slate-500 text-[12px]">
                                                {{ $item['waktu'] }}
                                            </td>
                                            <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                                @if ($item['status'] === 'Menunggu')
                                                    <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item['id']) }}"
                                                       class="tx-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 hover:bg-amber-100 text-[11px] font-semibold transition">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                        Menunggu
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item['id']) }}"
                                                       class="tx-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 hover:bg-emerald-100 text-[11px] font-semibold transition">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        Terverifikasi
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Empty search state --}}
                    <div id="search-empty-state" class="hidden py-8 text-center text-[13px] text-slate-500">
                        Tidak ada transaksi yang cocok dengan pencarian Anda.
                    </div>

                    {{-- Table Footer --}}
                    <div class="mt-4 pt-1 flex flex-wrap items-center justify-between gap-2 text-[12px]">
                        <p class="text-slate-500">
                            Menampilkan <span id="visible-count" class="font-bold text-slate-800">5</span> dari <span class="font-bold text-slate-800">142</span> total transaksi bulan ini
                        </p>
                        <a href="{{ route('admin-super.transaksi-langganan') }}"
                           class="inline-flex items-center gap-1.5 font-bold text-[#2563EB] hover:text-blue-700 transition">
                            <span>Lihat Semua Transaksi Langganan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-4 space-y-5">
                    {{-- Card A: Distribusi Paket Langganan --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="text-[#2563EB]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v9l6.5 6.5A9 9 0 1112 3z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 4.1A9 9 0 0120.9 12H12V3.1z"/>
                                    </svg>
                                </span>
                                <h3 class="text-[15px] font-bold text-slate-900 leading-snug">
                                    Distribusi Paket Langganan
                                </h3>
                            </div>
                            <span class="inline-flex flex-col items-center justify-center px-2.5 py-1 rounded-lg bg-[#F1F5F9] text-slate-600 text-[11px] font-bold leading-tight tabular-nums shrink-0">
                                <span>142</span>
                                <span class="text-[10px] font-semibold text-slate-500">Total</span>
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            {{-- Paket Juragan --}}
                            <div>
                                <div class="flex items-center justify-between text-[12px] gap-2">
                                    <span class="font-bold text-slate-900">Paket Juragan (50 Kamar)</span>
                                    <span class="font-bold text-[#2563EB] tabular-nums">68 Mitra (48%)</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#2563EB]" style="width: 48%"></div>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between text-[11px] tabular-nums">
                                    <span class="text-slate-400">Rp 350.000 / bln</span>
                                    <span class="font-bold text-slate-700">Rp 23.800.000 / bln</span>
                                </div>
                            </div>

                            {{-- Paket Sultan --}}
                            <div>
                                <div class="flex items-center justify-between text-[12px] gap-2">
                                    <span class="font-bold text-slate-900">Paket Sultan (100+ Kamar)</span>
                                    <span class="font-bold text-slate-800 tabular-nums">42 Mitra (30%)</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-[#0B0F19]" style="width: 30%"></div>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between text-[11px] tabular-nums">
                                    <span class="text-slate-400">Rp 600.000 / bln</span>
                                    <span class="font-bold text-slate-700">Rp 25.200.000 / bln</span>
                                </div>
                            </div>

                            {{-- Paket Pemula --}}
                            <div>
                                <div class="flex items-center justify-between text-[12px] gap-2">
                                    <span class="font-bold text-slate-900">Paket Pemula (15 Kamar)</span>
                                    <span class="font-semibold text-slate-500 tabular-nums">32 Mitra (22%)</span>
                                </div>
                                <div class="mt-1.5 h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-slate-400" style="width: 22%"></div>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between text-[11px] tabular-nums">
                                    <span class="text-slate-400">Rp 150.000 / bln</span>
                                    <span class="font-bold text-slate-700">Rp 4.800.000 / bln</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('admin-super.paket-langganan.index') }}"
                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-[#EEF4FF] hover:bg-blue-100/70 text-[#2563EB] text-[11px] font-semibold transition">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M20 9A8 8 0 005.6 5.6L4 9m16 6l-1.6 3.4A8 8 0 014 15"/>
                                </svg>
                                <span>Konversi trial ke berbayar: 88,4%</span>
                            </a>
                            <span class="text-[11px] font-semibold text-slate-500">Stabil</span>
                        </div>
                    </div>

                    {{-- Card B: Aktivitas Sistem & Log Otomatisasi --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="text-slate-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 11a9 9 0 019 9M4 4a16 16 0 0116 16"/>
                                        <circle cx="5" cy="19" r="1.5" fill="currentColor"/>
                                    </svg>
                                </span>
                                <h3 class="text-[15px] font-bold text-slate-900 leading-snug">
                                    Aktivitas Sistem &amp; Log Otomatisasi
                                </h3>
                            </div>
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0" title="Sistem aktif"></span>
                        </div>

                        <div class="mt-4 space-y-4">
                            {{-- Log 1 --}}
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 12L3 4l4 8-4 8 19-8z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[12px] text-slate-700 leading-relaxed">
                                        Notifikasi WhatsApp tagihan otomatis terkirim ke <span class="font-bold text-slate-900">84 penyewa Kos Griya Pratama</span>
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        5 menit lalu &bull; WhatsApp Gateway API
                                    </p>
                                </div>
                            </div>

                            {{-- Log 2 --}}
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <ellipse cx="12" cy="6" rx="7" ry="3"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 6v6c0 1.66 3.13 3 7 3s7-1.34 7-3V6M5 12v6c0 1.66 3.13 3 7 3s7-1.34 7-3v-6"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[12px] text-slate-700 leading-relaxed">
                                        Backup database harian Cloud PostgreSQL selesai tanpa kendala (98.4 MB)
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        1 jam lalu &bull; Automated CRON Job
                                    </p>
                                </div>
                            </div>

                            {{-- Log 3 --}}
                            <a href="{{ route('admin-super.admin-kos.index') }}" class="flex items-start gap-3 group">
                                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M19 8v6M22 11h-6"/>
                                        <circle cx="9" cy="7" r="3"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[12px] text-slate-700 leading-relaxed group-hover:text-slate-900">
                                        Registrasi mitra baru: <span class="font-bold text-slate-900">Kost Cemerlang Malang</span>
                                    </p>
                                    <div class="mt-1 flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200/80 text-amber-700 text-[10px] font-semibold">
                                            Verifikasi Dokumen pending
                                        </span>
                                        <span class="text-[11px] text-slate-400">2 jam lalu</span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('admin-super.notifikasi') }}"
                               class="w-full py-2.5 px-4 rounded-xl bg-[#F8FAFC] hover:bg-slate-100 border border-slate-200/80 text-[12px] font-semibold text-slate-700 flex items-center justify-center gap-2 transition">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 103-6.7L3 8m0-5v5h5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                </svg>
                                <span>Buka Audit Trail Lengkap</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast-notice" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold shadow-lg">
    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
    </svg>
    <span id="toast-message">Sinkronisasi berhasil diperbarui.</span>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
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
        }, 2800);
    }

    function refreshSyncStatus(btn) {
        const svg = btn.querySelector('svg');
        if (svg) {
            svg.classList.add('animate-spin');
            setTimeout(() => svg.classList.remove('animate-spin'), 700);
        }
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const el = document.getElementById('sync-timestamp');
        if (el) {
            el.textContent = `Pembaruan Terakhir: Hari ini • ${hh}:${mm} WIB`;
        }
        showToast('Data mutasi QRIS DANA berhasil disinkronkan.');
    }

    function markAllAutoVerified() {
        const rows = document.querySelectorAll('.tx-row');
        let changed = 0;
        rows.forEach((row) => {
            if (row.dataset.status === 'Menunggu') {
                row.dataset.status = 'Terverifikasi';
                const badge = row.querySelector('.tx-status-badge');
                if (badge) {
                    badge.className = 'tx-status-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 hover:bg-emerald-100 text-[11px] font-semibold transition';
                    badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Terverifikasi';
                }
                changed++;
            }
        });

        const sidebarBadge = document.getElementById('sidebar-pending-badge');
        const topbarLabel = document.getElementById('topbar-qris-label');
        const kpiCount = document.getElementById('kpi-pending-count');
        const kpiAmount = document.getElementById('kpi-pending-amount');
        const tablePill = document.getElementById('table-pending-pill');

        if (sidebarBadge) sidebarBadge.textContent = '0';
        if (topbarLabel) topbarLabel.textContent = 'Verifikasi QRIS DANA (0)';
        if (kpiCount) kpiCount.textContent = '0 Transaksi';
        if (kpiAmount) kpiAmount.innerHTML = '<svg class="w-3 h-3 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Semua mutasi terverifikasi';
        if (kpiAmount) kpiAmount.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold';
        if (tablePill) {
            tablePill.textContent = '0 Tertunda';
            tablePill.className = 'inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-bold tabular-nums';
        }

        showToast(changed > 0 ? `${changed} transaksi ditandai terverifikasi otomatis.` : 'Semua transaksi sudah terverifikasi.');
    }

    const searchInput = document.getElementById('dashboard-search');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('.tx-row');
            let visible = 0;
            rows.forEach((row) => {
                const match = !q || (row.dataset.search || '').includes(q);
                row.classList.toggle('hidden', !match);
                if (match) visible++;
            });
            const countEl = document.getElementById('visible-count');
            const emptyEl = document.getElementById('search-empty-state');
            if (countEl) countEl.textContent = String(visible);
            if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
        });
    }
</script>
</body>
</html>

