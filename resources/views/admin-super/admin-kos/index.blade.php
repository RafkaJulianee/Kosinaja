<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mengelola Data Admin Kos — Kosin Aja</title>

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
@php
    $mitraAdmins = [
        [
            'id' => 'mitra-01',
            'initials' => 'BS',
            'avatar_bg' => 'bg-[#0F172A]',
            'nama' => 'Budi Santoso',
            'kontak' => 'budi.melati@gmail.com • 0812-3456-7890',
            'properti' => 'Kos Melati Residence',
            'alamat' => 'Jl. Talagasari No. 35, Kawali (24 Kamar)',
            'paket' => 'Paket Pro',
            'paket_class' => 'bg-[#EEF4FF] text-[#2563EB]',
            'masa_aktif' => 's/d 31 Des 2026',
            'masa_class' => 'text-slate-500',
            'status' => 'Aktif',
            'status_key' => 'aktif',
        ],
        [
            'id' => 'mitra-02',
            'initials' => 'SR',
            'avatar_bg' => 'bg-purple-600',
            'nama' => 'Hj. Siti Rahmawati',
            'kontak' => 'siti.rahma@kosinaja.id • 0813-9876-5432',
            'properti' => 'Wisma Asri Panorama',
            'alamat' => 'Jl. Gejayan No. 12, Sleman (42 Kamar)',
            'paket' => 'Paket Juragan',
            'paket_class' => 'bg-purple-50 text-purple-700',
            'masa_aktif' => 's/d 14 Nov 2026',
            'masa_class' => 'text-slate-500',
            'status' => 'Aktif',
            'status_key' => 'aktif',
        ],
        [
            'id' => 'mitra-03',
            'initials' => 'HP',
            'avatar_bg' => 'bg-blue-700',
            'nama' => 'Hendrawan Putra',
            'kontak' => 'hendra.dago@yahoo.com • 0857-2233-4455',
            'properti' => "D'Kost Singgah Dago",
            'alamat' => 'Jl. Ir. H. Djuanda No. 88, Bandung (65 Kamar)',
            'paket' => 'Paket Sultan',
            'paket_class' => 'bg-sky-50 text-sky-700',
            'masa_aktif' => 'Menunggu Pembayaran QRIS',
            'masa_class' => 'text-amber-600 font-semibold',
            'status' => 'Menunggu Aktivasi',
            'status_key' => 'menunggu',
        ],
        [
            'id' => 'mitra-04',
            'initials' => 'BW',
            'avatar_bg' => 'bg-slate-400',
            'nama' => 'Drs. Bambang Wijaya',
            'kontak' => 'bambang.wijaya@outlook.com • 0819-4455-6677',
            'properti' => 'Kencana Indah Kost',
            'alamat' => 'Jl. Sukarno Hatta No. 102, Malang (18 Kamar)',
            'paket' => 'Paket Pemula',
            'paket_class' => 'bg-slate-100 text-slate-600',
            'masa_aktif' => 'Expired: 10 Des 2026',
            'masa_class' => 'text-rose-600 font-semibold',
            'status' => 'Nonaktif',
            'status_key' => 'nonaktif',
        ],
        [
            'id' => 'mitra-05',
            'initials' => 'AC',
            'avatar_bg' => 'bg-emerald-700',
            'nama' => 'dr. Amanda Clarissa',
            'kontak' => 'amanda.clara@gmail.com • 0821-8899-0011',
            'properti' => 'The Green Pavillion BSD',
            'alamat' => 'Boulevard BSD Timur No. 4, Tangerang (36 Kamar)',
            'paket' => 'Paket Pro',
            'paket_class' => 'bg-[#EEF4FF] text-[#2563EB]',
            'masa_aktif' => 's/d 28 Feb 2027',
            'masa_class' => 'text-slate-500',
            'status' => 'Aktif',
            'status_key' => 'aktif',
        ],
        [
            'id' => 'mitra-06',
            'initials' => 'RS',
            'avatar_bg' => 'bg-indigo-800',
            'nama' => 'Reza Syahputra',
            'kontak' => 'reza.putra@gmail.com • 0811-7766-5544',
            'properti' => 'Griya Pratama UI Depok',
            'alamat' => 'Jl. Margonda Raya No. 201, Depok (50 Kamar)',
            'paket' => 'Paket Juragan',
            'paket_class' => 'bg-purple-50 text-purple-700',
            'masa_aktif' => 's/d 19 Okt 2026',
            'masa_class' => 'text-slate-500',
            'status' => 'Aktif',
            'status_key' => 'aktif',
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
                    <span class="inline-flex items-center justify-center rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2.5 py-1 text-[10px] font-extrabold tracking-wider uppercase">
                        SUPER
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
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition">
                    <svg class="w-[18px] h-[18px] shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                            64 Mitra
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
                            58 Akun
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
                            4 Akun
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
                            2 Akun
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
                            Semua Mitra (64)
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('aktif', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Aktif (58)
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('menunggu', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Menunggu Aktivasi (4)
                        </button>
                        <button type="button"
                                onclick="setStatusFilter('nonaktif', this)"
                                class="status-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Nonaktif (2)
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
                            @foreach ($mitraAdmins as $mitra)
                                <tr class="hover:bg-slate-50/70 transition mitra-row"
                                    data-status="{{ $mitra['status_key'] }}"
                                    data-paket="{{ strtolower($mitra['paket']) }}"
                                    data-search="{{ strtolower($mitra['nama'] . ' ' . $mitra['kontak'] . ' ' . $mitra['properti'] . ' ' . $mitra['alamat'] . ' ' . $mitra['paket']) }}"
                                    data-csv-nama="{{ $mitra['nama'] }}"
                                    data-csv-kontak="{{ $mitra['kontak'] }}"
                                    data-csv-properti="{{ $mitra['properti'] }}"
                                    data-csv-paket="{{ $mitra['paket'] }}"
                                    data-csv-status="{{ $mitra['status'] }}">
                                    <td class="py-3.5 pr-4 align-middle">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full {{ $mitra['avatar_bg'] }} text-white text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ $mitra['initials'] }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-slate-900 leading-snug">{{ $mitra['nama'] }}</div>
                                                <div class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[230px]">{{ $mitra['kontak'] }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900 leading-snug">{{ $mitra['properti'] }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 max-w-[240px] leading-snug">{{ $mitra['alamat'] }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md {{ $mitra['paket_class'] }} text-[11px] font-bold">
                                            {{ $mitra['paket'] }}
                                        </span>
                                        <div class="text-[11px] mt-1 {{ $mitra['masa_class'] }}">{{ $mitra['masa_aktif'] }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        @if ($mitra['status_key'] === 'aktif')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Aktif
                                            </span>
                                        @elseif ($mitra['status_key'] === 'menunggu')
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

                                    <td class="py-3.5 pl-4 align-middle text-right whitespace-nowrap">
                                        <a href="{{ route('admin-super.admin-kos.show', $mitra['id']) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/>
                                                <circle cx="12" cy="12" r="2.5"/>
                                            </svg>
                                            <span>Detail &amp; Kelola</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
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
                        Menampilkan <span id="mitra-visible-range" class="font-bold text-slate-800">1&ndash;6</span> dari <span class="font-bold text-slate-800">64</span> mitra Admin Kos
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
    let activeStatusFilter = 'all';
    let activePaketFilter = 'all';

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
</body>
</html>

