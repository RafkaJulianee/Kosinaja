<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mengelola Platform &amp; QRIS Resmi — Kosin Aja</title>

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
                    <span class="inline-flex flex-col items-center justify-center rounded-lg bg-slate-50 border border-slate-200 text-slate-600 px-2 py-1 text-[9.5px] font-extrabold tracking-wider leading-[1.15] uppercase">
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

            <div class="px-5 pt-2 pb-1.5 text-[10px] font-bold uppercase tracking-[0.08em] text-slate-400">
                MENU OPERASIONAL
            </div>

            {{-- Navigation --}}
            <nav class="px-3.5 space-y-1">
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
                        <rect x="3" y="5" width="18" height="12" rx="2"/>
                        <path stroke-linecap="round" d="M8 21h8M12 17v4"/>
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
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#2563EB] text-white text-[11px] font-bold tabular-nums">4</span>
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
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-rose-100 text-rose-600 text-[11px] font-bold tabular-nums">3</span>
                </a>

                <a href="{{ route('admin-super.pengaturan-platform') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <circle cx="8" cy="6" r="2" fill="currentColor"/>
                        <circle cx="16" cy="12" r="2" fill="currentColor"/>
                        <circle cx="10" cy="18" r="2" fill="currentColor"/>
                    </svg>
                    <span>Pengaturan Platform</span>
                </a>
            </nav>
        </div>

        {{-- Sidebar Footer --}}
        <div class="p-4 border-t border-slate-100">
            <div class="rounded-xl border border-slate-200/80 p-2.5 flex items-center justify-between gap-2 bg-white">
                <a href="{{ route('admin-super.profil') }}" class="flex items-center gap-2.5 min-w-0 group">
                    <div class="w-9 h-9 rounded-full bg-[#0B0F19] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[12.5px] font-bold text-slate-900 group-hover:text-[#2563EB] truncate transition">Super Admin</div>
                        <div class="text-[11px] text-slate-400 truncate">root@kosinaja.id</div>
                    </div>
                </a>
                <a href="{{ route('login') }}"
                   class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition shrink-0"
                   title="Keluar">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="text-[12.5px]">
                        <span class="text-slate-400">Kosin Aja Admin</span>
                        <span class="mx-1.5 text-slate-300">&rsaquo;</span>
                        <span class="font-bold text-slate-800">Portal Superadmin</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <div class="relative hidden md:block">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input type="text"
                               placeholder="Cari invoice, admin, transaksi..."
                               onkeydown="if(event.key==='Enter'){ window.location.href = @json(route('admin-super.transaksi-langganan')); }"
                               class="w-56 xl:w-64 pl-10 pr-4 py-2 rounded-full bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                    </div>

                    <div class="relative">
                        <button type="button"
                                onclick="toggleQuickActions()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-[12px] font-bold shadow-sm transition cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                            </svg>
                            <span>Aksi Cepat</span>
                        </button>

                        <div id="quick-actions-menu" class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30 text-[12px]">
                            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">Verifikasi Pembayaran (4)</a>
                            <a href="{{ route('admin-super.paket-langganan.create') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">Tambah Paket Langganan</a>
                            <a href="{{ route('admin-super.admin-kos.index') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">Kelola Mitra Admin Kos</a>
                        </div>
                    </div>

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
            {{-- Breadcrumb & Action Title Row --}}
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-[11.5px] font-medium text-slate-400">
                        <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">Dashboard</a>
                        <span class="mx-1 text-slate-300">&rsaquo;</span>
                        <span class="font-bold text-[#2563EB]">Pengaturan Platform</span>
                    </p>
                    <h1 class="mt-1 text-[22px] sm:text-[25px] font-extrabold text-slate-900 tracking-tight leading-tight">
                        Mengelola Platform &amp; QRIS Resmi
                    </h1>
                    <p class="mt-1 text-[12.5px] sm:text-[13px] text-slate-500">
                        Kendali pusat identitas ekosistem Kosin Aja, kredensial superadmin, dan gateway pembayaran QRIS DANA.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button type="button"
                            onclick="resetPlatformSettings()"
                            class="px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button"
                            onclick="savePlatformSettings()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold shadow-sm transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Pengaturan Platform</span>
                    </button>
                </div>
            </div>

            {{-- Main 2-Column Form Grid --}}
            <form id="platform-settings-form" onsubmit="event.preventDefault(); savePlatformSettings();" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                {{-- Left Column --}}
                <div class="lg:col-span-7 space-y-5">
                    {{-- Card 1: Identitas & Kontak Resmi Platform --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 8h4M10 12h4"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900">Identitas &amp; Kontak Resmi Platform</h2>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Sistem Online
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            {{-- Nama Platform SaaS --}}
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="nama-platform" class="text-[12px] font-bold text-slate-800">Nama Platform SaaS</label>
                                    <span class="text-[11px] text-slate-400">Tampil pada invoice &amp; landing page</span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14"/>
                                    </svg>
                                    <input id="nama-platform"
                                           type="text"
                                           value="Kosin Aja — Sistem Manajemen Kos Digital"
                                           class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                </div>
                            </div>

                            {{-- WhatsApp & Email --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="wa-platform" class="block text-[12px] font-bold text-slate-800">
                                        WhatsApp Pusat Bantuan &amp; Verifikasi
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h4M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                        </svg>
                                        <input id="wa-platform"
                                               type="text"
                                               value="0812-9876-5432"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 tabular-nums focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label for="email-platform" class="block text-[12px] font-bold text-slate-800">
                                        Email Resmi Platform
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <span class="text-slate-400 font-bold text-[13px] shrink-0">@</span>
                                        <input id="email-platform"
                                               type="email"
                                               value="admin@kosinaja.id"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Pesan Instruksi Pembayaran --}}
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="pesan-instruksi" class="text-[12px] font-bold text-slate-800">
                                        Pesan Instruksi Pembayaran untuk Mitra Kos
                                    </label>
                                    <span class="text-[11px] text-slate-400 tabular-nums">
                                        Karakter: <span id="char-count">142</span>/250
                                    </span>
                                </div>
                                <textarea id="pesan-instruksi"
                                          rows="3"
                                          maxlength="250"
                                          oninput="updateCharCount()"
                                          class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-3 text-[12.5px] font-medium text-slate-700 leading-relaxed focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition resize-none">Silakan transfer sesuai nominal paket langganan ke QRIS DANA Resmi Kosin Aja, lalu unggah bukti transfer dan konfirmasi via WhatsApp.</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- Card 2: Keamanan & Akun Admin Super --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                        <circle cx="12" cy="11" r="2"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900">Keamanan &amp; Akun Admin Super</h2>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[11px] font-bold">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                </svg>
                                Super Admin
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="nama-superadmin" class="block text-[12px] font-bold text-slate-800">
                                        Nama Admin Super
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <rect x="4" y="4" width="16" height="16" rx="3"/>
                                            <circle cx="12" cy="10" r="2.5"/>
                                            <path stroke-linecap="round" d="M8 17c1-1.5 2.5-2 4-2s3 .5 4 2"/>
                                        </svg>
                                        <input id="nama-superadmin"
                                               type="text"
                                               value="Rafka Julian Pratama"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label for="email-superadmin" class="block text-[12px] font-bold text-slate-800">
                                        Email Login Admin Super
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                                        </svg>
                                        <input id="email-superadmin"
                                               type="email"
                                               value="superadmin@kosinaja.id"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="password-baru" class="block text-[12px] font-bold text-slate-800">
                                    Ubah Password Baru (Opsional)
                                </label>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <rect x="5" y="11" width="14" height="9" rx="2"/>
                                        <path stroke-linecap="round" d="M8 11V8a4 4 0 018 0v3"/>
                                    </svg>
                                    <input id="password-baru"
                                           type="password"
                                           placeholder="Kosongkan jika tidak ingin mengganti password"
                                           class="w-full bg-transparent text-[13px] text-slate-800 placeholder:text-slate-400 focus:outline-none">
                                    <button type="button" onclick="togglePasswordVisibility()" class="text-slate-400 hover:text-slate-600 cursor-pointer shrink-0" aria-label="Tampilkan Password">
                                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/>
                                            <circle cx="12" cy="12" r="2.5"/>
                                        </svg>
                                    </button>
                                </div>
                                <p class="mt-1.5 text-[11px] text-slate-400 leading-relaxed">
                                    Gunakan minimal 8 karakter kombinasi huruf kapital, angka, dan simbol untuk keamanan tingkat superadmin.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Right Column: QRIS DANA Resmi Kosin Aja --}}
                <div class="lg:col-span-5">
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="flex items-start gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                                        <path stroke-linecap="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900 leading-snug">
                                    QRIS DANA<br>Resmi Kosin Aja
                                </h2>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[10.5px] font-bold shrink-0">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="6" height="6" rx="1"/>
                                    <rect x="14" y="4" width="6" height="6" rx="1"/>
                                    <rect x="4" y="14" width="6" height="6" rx="1"/>
                                    <path stroke-linecap="round" d="M14 14h2v2h-2zM18 18h2v2h-2z"/>
                                </svg>
                                Metode Pembayaran Aktif
                            </span>
                        </div>

                        <p class="mt-2.5 text-[12px] text-slate-500 leading-relaxed">
                            QRIS ini digunakan oleh seluruh mitra pemilik kos untuk membayar paket berlangganan SaaS.
                        </p>

                        {{-- QRIS Card Preview Box --}}
                        <div class="mt-4 rounded-2xl bg-[#EEF4FF]/65 border border-slate-200/70 p-4">
                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 text-center">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[12px] font-black tracking-tight text-rose-600">QRIS</span>
                                        <span class="text-[9.5px] font-bold tracking-wider text-slate-400">STANDAR</span>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-md bg-[#008CEB] text-white text-[10px] font-extrabold tracking-wide">
                                        DANA
                                    </span>
                                </div>

                                {{-- QR Code Graphic / Uploaded Preview --}}
                                <div class="mt-3 mx-auto w-[176px] h-[176px] rounded-xl border border-slate-100 bg-white flex items-center justify-center relative p-2">
                                    <img id="qris-uploaded-preview" src="" alt="QRIS DANA Preview" class="hidden w-full h-full object-contain rounded-lg">
                                    <svg id="qris-default-svg" class="w-full h-full text-[#0B0F19]" viewBox="0 0 120 120" fill="currentColor" aria-label="QR Code Kosin Aja Official">
                                        {{-- Top-left finder --}}
                                        <path d="M8 8h32v32H8V8zm6 6v20h20V14H14zm5 5h10v10H19V19z"/>
                                        {{-- Top-right finder --}}
                                        <path d="M80 8h32v32H80V8zm6 6v20h20V14H86zm5 5h10v10H91V19z"/>
                                        {{-- Bottom-left finder --}}
                                        <path d="M8 80h32v32H8V80zm6 6v20h20V86H14zm5 5h10v10H19V91z"/>
                                        {{-- Data modules --}}
                                        <rect x="48" y="10" width="7" height="7"/>
                                        <rect x="62" y="10" width="7" height="7"/>
                                        <rect x="48" y="22" width="14" height="7"/>
                                        <rect x="68" y="22" width="6" height="14"/>
                                        <rect x="10" y="48" width="7" height="7"/>
                                        <rect x="22" y="48" width="14" height="7"/>
                                        <rect x="10" y="62" width="14" height="7"/>
                                        <rect x="30" y="56" width="7" height="14"/>
                                        <rect x="46" y="46" width="7" height="7"/>
                                        <rect x="68" y="46" width="7" height="7"/>
                                        <rect x="82" y="48" width="14" height="7"/>
                                        <rect x="104" y="48" width="7" height="14"/>
                                        <rect x="82" y="62" width="7" height="14"/>
                                        <rect x="96" y="68" width="14" height="7"/>
                                        <rect x="48" y="76" width="7" height="7"/>
                                        <rect x="62" y="76" width="14" height="7"/>
                                        <rect x="48" y="90" width="14" height="7"/>
                                        <rect x="70" y="90" width="7" height="14"/>
                                        <rect x="84" y="84" width="14" height="7"/>
                                        <rect x="104" y="84" width="7" height="14"/>
                                        <rect x="84" y="100" width="14" height="10"/>
                                        <rect x="48" y="104" width="14" height="7"/>
                                    </svg>
                                    <span id="qris-center-badge" class="absolute w-7 h-7 rounded-full bg-[#008CEB] text-white text-[11px] font-extrabold flex items-center justify-center ring-2 ring-white shadow-sm">
                                        D
                                    </span>
                                </div>

                                <div id="qr-merchant-preview" class="mt-3 text-[13px] font-extrabold text-slate-900">
                                    Kosin Aja Official
                                </div>
                                <div class="text-[11px] font-semibold text-slate-500 tabular-nums mt-0.5">
                                    NMID: ID1020268899001
                                </div>
                                <div class="text-[9.5px] font-bold tracking-wider text-slate-400 uppercase mt-1">
                                    DICETAK OLEH PT KOSIN TEKNOLOGI NUSANTARA
                                </div>
                            </div>

                            <input id="qris-file-input" type="file" accept="image/*" class="hidden" onchange="previewQrisImage(this)">
                            <button type="button"
                                    onclick="document.getElementById('qris-file-input').click()"
                                    class="mt-3 w-full py-2.5 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-[12px] font-bold flex items-center justify-center gap-2 shadow-2xs transition cursor-pointer">
                                <svg class="w-4 h-4 text-[#2563EB] shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0l-4 4m4-4l4 4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                </svg>
                                <span>Upload / Ganti Gambar QRIS DANA</span>
                            </button>
                        </div>

                        {{-- Merchant Inputs --}}
                        <div class="mt-4 space-y-3.5">
                            <div>
                                <label for="merchant-qris" class="block text-[12px] font-bold text-slate-800">
                                    Nama Merchant QRIS / Akun DANA
                                </label>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 9l1-4h14l1 4M4 9h16M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9"/>
                                    </svg>
                                    <input id="merchant-qris"
                                           type="text"
                                           value="Kosin Aja Official"
                                           oninput="document.getElementById('qr-merchant-preview').textContent = this.value || 'Kosin Aja Official'"
                                           class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="nomor-dana" class="block text-[12px] font-bold text-slate-800">
                                    Nomor Akun DANA Terdaftar
                                </label>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <rect x="3" y="6" width="18" height="12" rx="2"/>
                                        <circle cx="8" cy="12" r="1.5"/>
                                    </svg>
                                    <input id="nomor-dana"
                                           type="text"
                                           value="0812-9876-5432"
                                           class="w-full bg-transparent text-[13px] font-semibold text-slate-800 tabular-nums focus:outline-none">
                                </div>
                            </div>
                        </div>

                        {{-- Info Note --}}
                        <div class="mt-4 rounded-2xl bg-[#EFF6FF] border border-blue-200/80 p-3.5 flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#2563EB] text-white flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <p class="text-[11.5px] text-slate-600 leading-relaxed">
                                Perubahan kode QRIS DANA akan langsung disinkronkan ke seluruh invoice tagihan mitra kos secara <strong class="font-bold text-[#2563EB] underline">real-time</strong>. Pastikan akun DANA Bisnis terverifikasi.
                            </p>
                        </div>
                    </section>
                </div>
            </form>

            {{-- Bottom Gateway Status Bar --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card px-5 py-3 flex flex-wrap items-center justify-between gap-2 text-[12px]">
                <div class="flex items-center gap-2 font-semibold text-slate-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Gateway QRIS Terkoneksi API DANA Indonesia</span>
                </div>
                <div id="last-sync-label" class="text-slate-500">
                    Sinkronisasi Terakhir: Hari ini, 15:42 WIB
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
    <span id="toast-message">Pengaturan disimpan.</span>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    }

    function toggleQuickActions() {
        const menu = document.getElementById('quick-actions-menu');
        if (menu) menu.classList.toggle('hidden');
    }

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const msg = document.getElementById('toast-message');
        if (!toast || !msg) return;
        msg.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2800);
    }

    function updateCharCount() {
        const textarea = document.getElementById('pesan-instruksi');
        const counter = document.getElementById('char-count');
        if (textarea && counter) {
            counter.textContent = String(textarea.value.length);
        }
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('password-baru');
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function previewQrisImage(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('qris-uploaded-preview');
            const svg = document.getElementById('qris-default-svg');
            const badge = document.getElementById('qris-center-badge');
            if (img && svg) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                svg.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
            }
            showToast('Gambar QRIS DANA baru siap disimpan.');
        };
        reader.readAsDataURL(file);
    }

    function savePlatformSettings() {
        const now = new Date();
        const hh = String(now.getHours()).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const label = document.getElementById('last-sync-label');
        if (label) {
            label.textContent = `Sinkronisasi Terakhir: Hari ini, ${hh}:${mm} WIB`;
        }
        showToast('Pengaturan Platform & QRIS DANA berhasil disimpan.');
    }

    function resetPlatformSettings() {
        const form = document.getElementById('platform-settings-form');
        if (form) form.reset();
        document.getElementById('qr-merchant-preview').textContent = 'Kosin Aja Official';
        const img = document.getElementById('qris-uploaded-preview');
        const svg = document.getElementById('qris-default-svg');
        const badge = document.getElementById('qris-center-badge');
        if (img && svg) {
            img.classList.add('hidden');
            img.src = '';
            svg.classList.remove('hidden');
            if (badge) badge.classList.remove('hidden');
        }
        updateCharCount();
        showToast('Perubahan dibatalkan dan dikembalikan ke pengaturan awal.');
    }

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('quick-actions-menu');
        if (!menu || menu.classList.contains('hidden')) return;
        if (!e.target.closest('#quick-actions-menu') && !e.target.closest('[onclick="toggleQuickActions()"]')) {
            menu.classList.add('hidden');
        }
    });

    updateCharCount();
</script>
</body>
</html>
