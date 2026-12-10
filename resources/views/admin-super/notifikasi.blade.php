<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Notifikasi Platform — Kosin Aja</title>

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
            background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.20) 0%, rgba(15, 23, 42, 0) 55%),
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
                <a href="{{ route('admin-super.dashboard') }}" class="flex items-center gap-2.5">
                    <div class="text-[20px] font-extrabold tracking-tight text-slate-900 leading-[1.05]">
                        Kosin<br>Aja
                    </div>
                    <span class="inline-flex items-center justify-center rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2.5 py-1 text-[10.5px] font-bold">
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
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-1a4 4 0 00-4-4H6a4 4 0 00-4 4v1"/>
                        <circle cx="9" cy="7" r="3"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M22 19v-1a4 4 0 00-3-3.87M16 4.13a3 3 0 010 5.74"/>
                    </svg>
                    <span>Data Admin Kos</span>
                </a>

                <a href="{{ route('admin-super.paket-langganan.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 11l8.586-8.586a2 2 0 011.414-.586H19a2 2 0 012 2v6a2 2 0 01-.586 1.414L11.828 20a2 2 0 01-2.828 0l-6-6a2 2 0 010-2.828z"/>
                    </svg>
                    <span>Paket Berlangganan</span>
                </a>

                <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition">
                    <span class="flex items-center gap-3">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                        </svg>
                        <span>Verifikasi Pembayaran</span>
                    </span>
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-rose-100 text-rose-600 text-[11px] font-bold tabular-nums">4</span>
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
                   class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition">
                    <span class="flex items-center gap-3">
                        <svg class="w-[18px] h-[18px] shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Notifikasi</span>
                    </span>
                    <span id="sidebar-unread-badge" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#2563EB] text-white text-[11px] font-bold tabular-nums">3</span>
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
        <div class="p-4 border-t border-slate-100 space-y-2.5">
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
               class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl hover:bg-rose-50 text-rose-600 text-[13px] font-semibold transition">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                        <p class="text-[11px] font-medium text-slate-400">
                            <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">Dashboard</a>
                            <span class="mx-1 text-slate-300">&rsaquo;</span>
                            <span class="font-semibold text-slate-700">Notifikasi</span>
                        </p>
                        <h1 class="text-[19px] sm:text-[21px] font-extrabold text-slate-900 tracking-tight leading-tight">
                            Pusat Notifikasi Platform
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button type="button"
                            onclick="markAllNotificationsRead()"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 13l3 3 7-7M2 13l3 3M12 10l3-3"/>
                        </svg>
                        <span>Tandai Semua Dibaca</span>
                    </button>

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
            {{-- Top 3 Summary Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Card 1: Dark Card - Notifikasi Belum Dibaca --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[144px] shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-300">Notifikasi Belum Dibaca</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-500/15 border border-amber-400/20 text-amber-400 flex items-center justify-center font-extrabold text-[14px] shrink-0">
                            !
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[23px] sm:text-[25px] font-extrabold tracking-tight tabular-nums">
                            <span id="kpi-unread-count">3</span> Notifikasi Penting
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/20 text-amber-300 text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            Memerlukan Tindakan Cepat
                        </span>
                    </div>
                </div>

                {{-- Card 2: Aktivitas Hari Ini --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[144px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-500">Aktivitas Hari Ini (01 Des 2026)</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[23px] sm:text-[25px] font-extrabold text-slate-900 tracking-tight tabular-nums">
                            8 Pemberitahuan Masuk
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                            Arus Aktivitas Lancar
                        </span>
                    </div>
                </div>

                {{-- Card 3: Kategori Terbanyak --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[144px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-500">Kategori Terbanyak</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[22px] sm:text-[24px] font-extrabold text-slate-900 tracking-tight">
                            Pembayaran &amp; Verifikasi
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            QRIS DANA Dominan
                        </span>
                    </div>
                </div>
            </section>

            {{-- Notification Feed Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card overflow-hidden">
                {{-- Filter Tabs & Category Dropdown --}}
                <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2" role="tablist">
                        <button type="button"
                                onclick="setReadFilter('all', this)"
                                class="notif-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                            Semua Notifikasi (18)
                        </button>
                        <button type="button"
                                onclick="setReadFilter('unread', this)"
                                class="notif-tab inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                            <span>Belum Dibaca (<span id="tab-unread-count">3</span>)</span>
                        </button>
                        <button type="button"
                                onclick="setReadFilter('read', this)"
                                class="notif-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Sudah Dibaca (<span id="tab-read-count">15</span>)
                        </button>
                    </div>

                    <div class="relative ml-auto">
                        <select id="category-filter"
                                onchange="applyNotifFilters()"
                                class="appearance-none pl-9 pr-8 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 cursor-pointer transition">
                            <option value="all">Semua Kategori</option>
                            <option value="pembayaran">Pembayaran &amp; Verifikasi</option>
                            <option value="mitra">Mitra Admin Kos</option>
                            <option value="sistem">Langganan &amp; Sistem</option>
                        </select>
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <svg class="w-3.5 h-3.5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                        </svg>
                    </div>
                </div>

                {{-- Notification List --}}
                <div id="notif-list" class="divide-y divide-slate-100">
                    {{-- Item 1: Unread QRIS Payment --}}
                    <div class="notif-item bg-[#F7FAFF] border-l-[3px] border-l-[#2563EB] px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 transition"
                         data-read="unread"
                         data-category="pembayaran">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                                    <path stroke-linecap="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[13.5px] font-bold text-slate-900">
                                        Bukti Pembayaran Langganan Baru (#PAY-2026-089)
                                    </h3>
                                    <span class="notif-badge px-2 py-0.5 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[10.5px] font-bold">
                                        Belum Dibaca
                                    </span>
                                </div>
                                <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                    Budi Santoso (<strong class="font-bold text-slate-900">Kos Melati Residence</strong>) mengunggah bukti transfer QRIS DANA sebesar <strong class="font-bold text-slate-900">Rp 349.000</strong> untuk Paket Pro.
                                </p>
                                <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    01 Des 2026, 09:20 WIB
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin-super.verifikasi-pembayaran.show', 'PAY-2026-089') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-semibold transition shadow-sm shrink-0 ml-auto">
                            <span>Tinjau Bukti</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    {{-- Item 2: Unread New Mitra Registration --}}
                    <div class="notif-item bg-[#F7FAFF] border-l-[3px] border-l-[#2563EB] px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 transition"
                         data-read="unread"
                         data-category="mitra">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M19 8v6M22 11h-6"/>
                                    <circle cx="9" cy="7" r="3"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[13.5px] font-bold text-slate-900">
                                        Registrasi Mitra Admin Kos Baru
                                    </h3>
                                    <span class="notif-badge px-2 py-0.5 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[10.5px] font-bold">
                                        Belum Dibaca
                                    </span>
                                </div>
                                <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                    Siti Aminah mendaftarkan properti <strong class="font-bold text-slate-900">Kos Putri Anggrek (Bandung)</strong> dan memilih Paket Starter.
                                </p>
                                <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    01 Des 2026, 08:45 WIB
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin-super.admin-kos.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition shrink-0 ml-auto">
                            Lihat Mitra
                        </a>
                    </div>

                    {{-- Item 3: Warning Subscription Expiring --}}
                    <div class="notif-item bg-[#F7FAFF] border-l-[3px] border-l-[#2563EB] px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 transition"
                         data-read="unread"
                         data-category="sistem">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="13" r="8"/>
                                    <path stroke-linecap="round" d="M12 9v4l2.5 1.5M9 3h6"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[13.5px] font-bold text-slate-900">
                                        Pengingat Masa Aktif Langganan Mitra
                                    </h3>
                                    <span class="notif-badge px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[10.5px] font-bold">
                                        Peringatan
                                    </span>
                                </div>
                                <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                    Paket Pro milik <strong class="font-bold text-slate-900">Kos Putra Sejahtera</strong> akan berakhir dalam <strong class="font-bold text-rose-600">3 hari</strong> (04 Des 2026).
                                </p>
                                <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    30 Nov 2026, 17:00 WIB
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin-super.admin-kos.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition shrink-0 ml-auto">
                            Detail
                        </a>
                    </div>

                    {{-- Item 4: Read Payment Verified --}}
                    <div class="notif-item bg-white px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 hover:bg-slate-50/70 transition"
                         data-read="read"
                         data-category="pembayaran">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[13.5px] font-bold text-slate-900">
                                        Pembayaran Langganan Berhasil Diverifikasi
                                    </h3>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-semibold">
                                        Dibaca
                                    </span>
                                </div>
                                <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                    Transaksi <strong class="font-bold text-slate-900">#PAY-2026-085</strong> dari Kos Harmoni Residence (Rp 799.000) telah disetujui.
                                </p>
                                <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    29 Nov 2026, 14:10 WIB
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin-super.transaksi-langganan') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition shrink-0 ml-auto">
                            Riwayat
                        </a>
                    </div>

                    {{-- Item 5: Read Identity Verified --}}
                    <div class="notif-item bg-white px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 hover:bg-slate-50/70 transition"
                         data-read="read"
                         data-category="mitra">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-[13.5px] font-bold text-slate-900">
                                        Verifikasi Identitas Mitra Baru Selesai
                                    </h3>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-semibold">
                                        Dibaca
                                    </span>
                                </div>
                                <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                    Dokumen KTP &amp; bukti kepemilikan bangunan untuk Kos Lavender Executive telah valid dan akun aktif.
                                </p>
                                <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    28 Nov 2026, 11:30 WIB
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin-super.admin-kos.index') }}"
                           class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition shrink-0 ml-auto">
                            Detail
                        </a>
                    </div>
                </div>

                {{-- Empty State --}}
                <div id="notif-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
                    Tidak ada notifikasi yang sesuai dengan filter saat ini.
                </div>

                {{-- Footer & Pagination --}}
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                    <p class="text-slate-500">
                        Menampilkan <span id="notif-visible-range" class="font-bold text-slate-800">1&ndash;5</span> dari <span class="font-bold text-slate-800">18</span> notifikasi sistem
                    </p>

                    <div class="flex items-center gap-1">
                        <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center bg-[#0B0F19] text-white font-bold text-[12px] tabular-nums">1</button>
                        <button type="button" onclick="showToast('Halaman 2 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">2</button>
                        <button type="button" onclick="showToast('Halaman 3 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">3</button>
                        <button type="button" onclick="showToast('Halaman 4 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">4</button>
                        <button type="button" onclick="showToast('Menampilkan halaman 1 dari 4.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition cursor-pointer" aria-label="Berikutnya">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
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
    let activeReadFilter = 'all';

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
        }, 2600);
    }

    function setReadFilter(status, btn) {
        activeReadFilter = status;
        document.querySelectorAll('.notif-tab').forEach((el) => {
            el.className = 'notif-tab inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
        });
        btn.className = 'notif-tab inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer';
        applyNotifFilters();
    }

    function applyNotifFilters() {
        const category = document.getElementById('category-filter')?.value || 'all';
        const items = document.querySelectorAll('.notif-item');
        let visible = 0;

        items.forEach((item) => {
            const matchRead = activeReadFilter === 'all' || item.dataset.read === activeReadFilter;
            const matchCategory = category === 'all' || item.dataset.category === category;
            const show = matchRead && matchCategory;
            item.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        const rangeEl = document.getElementById('notif-visible-range');
        const emptyEl = document.getElementById('notif-empty-state');
        if (rangeEl) rangeEl.textContent = visible > 0 ? `1–${visible}` : '0';
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    function markAllNotificationsRead() {
        const items = document.querySelectorAll('.notif-item');
        let updated = 0;

        items.forEach((item) => {
            if (item.dataset.read === 'unread') {
                item.dataset.read = 'read';
                item.classList.remove('bg-[#F7FAFF]', 'border-l-[3px]', 'border-l-[#2563EB]');
                item.classList.add('bg-white', 'hover:bg-slate-50/70');
                const badge = item.querySelector('.notif-badge');
                if (badge) {
                    badge.className = 'px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-semibold';
                    badge.textContent = 'Dibaca';
                }
                updated++;
            }
        });

        const kpiUnread = document.getElementById('kpi-unread-count');
        const sideUnread = document.getElementById('sidebar-unread-badge');
        const tabUnread = document.getElementById('tab-unread-count');
        const tabRead = document.getElementById('tab-read-count');

        if (kpiUnread) kpiUnread.textContent = '0';
        if (sideUnread) sideUnread.textContent = '0';
        if (tabUnread) tabUnread.textContent = '0';
        if (tabRead) tabRead.textContent = '18';

        applyNotifFilters();
        showToast(updated > 0 ? 'Semua notifikasi ditandai sudah dibaca.' : 'Seluruh notifikasi sudah dibaca.');
    }
</script>
</body>
</html>

