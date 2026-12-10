<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Paket Berlangganan — Kosin Aja</title>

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
        .hero-dark-card {
            background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.22) 0%, rgba(15, 23, 42, 0) 55%),
                        linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
        }
        .subtle-card {
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
        }
    </style>
</head>
<body class="bg-[#F4F6FA] text-slate-900 min-h-screen">
<div class="min-h-screen flex bg-[#F4F6FA]">
    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[248px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
        <div>
            {{-- Brand Header --}}
            <div class="px-5 pt-5 pb-4 flex items-center justify-between">
                <a href="{{ route('admin-super.dashboard') }}" class="flex items-center gap-2">
                    <span class="text-[20px] font-extrabold tracking-tight text-slate-900">Kosin Aja</span>
                    <span class="inline-flex items-center justify-center rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2 py-0.5 text-[10px] font-extrabold tracking-wide">
                        Admin Super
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
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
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
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold tabular-nums">4</span>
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
               class="w-full flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[13px] font-semibold transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="flex-1 min-w-0 flex flex-col">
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
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[164px]">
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
                            <span id="total-paket-count">3</span> Paket<br>Aktif
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Starter, Pro &amp; Enterprise
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10.5px] font-bold">
                            100% Online
                        </span>
                    </div>
                </div>

                {{-- Card 2: Dark Card - Paket Paling Diminati --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[164px] shadow-md">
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
                            Paket Pro<br>(58,6%)
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 00-4-4H6a4 4 0 00-4 4v1"/>
                                <circle cx="9" cy="7" r="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74"/>
                            </svg>
                            34 Mitra Kos Aktif
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">+14% bln ini</span>
                    </div>
                </div>

                {{-- Card 3: Rata-rata Nilai Langganan --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[164px]">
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
                            <span class="text-[26px] font-extrabold text-slate-900 tracking-tight tabular-nums">Rp 365.000</span>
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
            <section class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch">
                {{-- Tier 1: Paket Starter --}}
                <article id="pkg-card-starter" class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-[18px] font-extrabold text-slate-900 tracking-tight">Paket Starter</h2>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold tabular-nums shrink-0">
                                18 Kos Aktif
                            </span>
                        </div>
                        <p class="mt-1.5 text-[12.5px] text-slate-500 leading-relaxed">
                            Pilihan hemat untuk pemilik kos pemula skala kecil.
                        </p>

                        <div class="mt-4 flex items-baseline gap-1.5">
                            <span class="text-[30px] font-extrabold text-slate-900 tracking-tight tabular-nums">Rp 149.000</span>
                            <span class="text-[12px] font-medium text-slate-400">/ 30 Hari</span>
                        </div>

                        <div class="mt-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-3.5 py-2.5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/80 text-slate-500 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 7h1m3 0h1m-5 4h1m3 0h1"/>
                                </svg>
                            </span>
                            <span class="text-[12.5px] font-bold text-slate-700">Batas Maksimal: 15 Kamar</span>
                        </div>

                        <div class="mt-5 flex items-center justify-between text-[10.5px]">
                            <span class="font-bold uppercase tracking-[0.06em] text-slate-400">FITUR TERMASUK</span>
                            <span class="font-semibold text-slate-400">Tier Dasar</span>
                        </div>

                        <ul class="mt-3 space-y-2.5 text-[12.5px] text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Manajemen <strong class="font-bold text-slate-900">Data Kamar &amp; Penghuni</strong></span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Tagihan &amp; Verifikasi QRIS DANA</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Kontrak Sewa Digital Standar</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Laporan Kas Bulanan</span>
                            </li>
                            <li class="flex items-start gap-2.5 text-slate-400">
                                <span class="w-4 h-4 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 12h12"/></svg>
                                </span>
                                <span class="line-through">Pengingat WhatsApp Otomatis</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-2 flex items-center gap-2.5">
                        <a href="{{ route('admin-super.paket-langganan.edit', 'starter') }}"
                           class="flex-1 py-2.5 px-4 rounded-xl bg-[#F1F5F9] hover:bg-slate-200/80 text-slate-800 text-[12.5px] font-bold flex items-center justify-center gap-2 transition">
                            <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.2 5.2l3.6 3.6M4 20h4l10.5-10.5a2.5 2.5 0 00-3.6-3.6L4 16.4V20z"/>
                            </svg>
                            <span>Edit Paket</span>
                        </a>
                        <button type="button"
                                onclick="confirmDeletePackage('Paket Starter', 'pkg-card-starter')"
                                class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200/70 text-rose-500 flex items-center justify-center transition cursor-pointer shrink-0"
                                title="Hapus Paket Starter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                            </svg>
                        </button>
                    </div>
                </article>

                {{-- Tier 2: Paket Pro (Featured) --}}
                <article id="pkg-card-pro" class="bg-white rounded-2xl border-2 border-[#2563EB] border-t-[5px] shadow-[0_14px_34px_rgba(37,99,235,0.12)] p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="text-[18px] font-extrabold text-slate-900 tracking-tight">Paket Pro</h2>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[11px] font-bold tabular-nums shrink-0">
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3"/>
                                    <path stroke-linecap="round" d="M12 2v3m0 14v3M4.9 4.9l2.1 2.1m10 10l2.1 2.1M2 12h3m14 0h3M4.9 19.1l2.1-2.1m10-10l2.1-2.1"/>
                                </svg>
                                Terpopuler &bull; 34 Kos
                            </span>
                        </div>
                        <p class="mt-1.5 text-[12.5px] text-slate-500 leading-relaxed">
                            Solusi terlengkap &amp; otomatisasi untuk juragan kos modern.
                        </p>

                        <div class="mt-4 flex items-baseline gap-1.5">
                            <span class="text-[30px] font-extrabold text-[#2563EB] tracking-tight tabular-nums">Rp 349.000</span>
                            <span class="text-[12px] font-medium text-slate-400">/ 30 Hari</span>
                        </div>

                        <div class="mt-4 rounded-xl bg-[#EEF4FF]/80 border border-blue-200/80 px-3.5 py-2.5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-[#2563EB] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 7h1m3 0h1m-5 4h1m3 0h1"/>
                                </svg>
                            </span>
                            <span class="text-[12.5px] font-bold text-[#1D4ED8]">Batas Maksimal: 50 Kamar</span>
                        </div>

                        <div class="mt-5 flex items-center justify-between text-[10.5px]">
                            <span class="font-bold uppercase tracking-[0.06em] text-[#2563EB]">FITUR LENGKAP PRO</span>
                            <span class="px-2 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] font-bold">Rekomendasi</span>
                        </div>

                        <ul class="mt-3 space-y-2.5 text-[12.5px] text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Semua Fitur <strong class="font-bold text-slate-900">Paket Starter</strong></span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Pengingat Tagihan <strong class="font-bold text-slate-900">WhatsApp Otomatis</strong></span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Export Laporan Keuangan PDF &amp; Excel</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Prioritas Tampil di Katalog Kos</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Multi-Admin &amp; Manajemen Staff</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-2 flex items-center gap-2.5">
                        <a href="{{ route('admin-super.paket-langganan.edit', 'pro') }}"
                           class="flex-1 py-2.5 px-4 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold flex items-center justify-center gap-2 transition shadow-sm">
                            <svg class="w-3.5 h-3.5 text-white/90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.2 5.2l3.6 3.6M4 20h4l10.5-10.5a2.5 2.5 0 00-3.6-3.6L4 16.4V20z"/>
                            </svg>
                            <span>Edit Paket</span>
                        </a>
                        <button type="button"
                                onclick="confirmDeletePackage('Paket Pro', 'pkg-card-pro')"
                                class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200/70 text-rose-500 flex items-center justify-center transition cursor-pointer shrink-0"
                                title="Hapus Paket Pro">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                            </svg>
                        </button>
                    </div>
                </article>

                {{-- Tier 3: Paket Enterprise --}}
                <article id="pkg-card-enterprise" class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-[18px] font-extrabold text-slate-900 tracking-tight">Paket Enterprise</h2>
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold tabular-nums shrink-0">
                                6 Kos Aktif
                            </span>
                        </div>
                        <p class="mt-1.5 text-[12.5px] text-slate-500 leading-relaxed">
                            Kapasitas tanpa batas untuk pemilik kos multi-cabang.
                        </p>

                        <div class="mt-4 flex items-baseline gap-1.5">
                            <span class="text-[30px] font-extrabold text-slate-900 tracking-tight tabular-nums">Rp 799.000</span>
                            <span class="text-[12px] font-medium text-slate-400">/ 30 Hari</span>
                        </div>

                        <div class="mt-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 px-3.5 py-2.5 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/80 text-slate-500 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 7h1m3 0h1m-5 4h1m3 0h1"/>
                                </svg>
                            </span>
                            <span class="text-[12.5px] font-bold text-slate-700">Batas: 999 Kamar (Unlimited)</span>
                        </div>

                        <div class="mt-5 flex items-center justify-between text-[10.5px]">
                            <span class="font-bold uppercase tracking-[0.06em] text-slate-400">FITUR KORPORASI</span>
                            <span class="font-semibold text-slate-400">Skala Besar</span>
                        </div>

                        <ul class="mt-3 space-y-2.5 text-[12.5px] text-slate-700">
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span><strong class="font-bold text-slate-900">Semua Fitur</strong> Paket Pro</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Manajemen Multi-Cabang Kos</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Analitik Okupansi &amp; Arus Kas Lengkap</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Dukungan Prioritas 24/7 &amp; Dedicated CS</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span>Custom Branding &amp; Integrasi Domain</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-6 pt-2 flex items-center gap-2.5">
                        <a href="{{ route('admin-super.paket-langganan.edit', 'enterprise') }}"
                           class="flex-1 py-2.5 px-4 rounded-xl bg-[#F1F5F9] hover:bg-slate-200/80 text-slate-800 text-[12.5px] font-bold flex items-center justify-center gap-2 transition">
                            <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.2 5.2l3.6 3.6M4 20h4l10.5-10.5a2.5 2.5 0 00-3.6-3.6L4 16.4V20z"/>
                            </svg>
                            <span>Edit Paket</span>
                        </a>
                        <button type="button"
                                onclick="confirmDeletePackage('Paket Enterprise', 'pkg-card-enterprise')"
                                class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200/70 text-rose-500 flex items-center justify-center transition cursor-pointer shrink-0"
                                title="Hapus Paket Enterprise">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                            </svg>
                        </button>
                    </div>
                </article>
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
    </div>
</div>

{{-- Toast --}}
<div id="toast-notice" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold shadow-lg">
    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
    </svg>
    <span id="toast-message">Berhasil.</span>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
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
</body>
</html>

