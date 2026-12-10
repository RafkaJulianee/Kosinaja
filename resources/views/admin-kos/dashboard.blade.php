<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Kos - KosinAja</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #F4F6FA;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        .chart-tooltip {
            opacity: 0;
            transform: translateX(-50%) translateY(4px);
            transition: all 0.18s ease;
            pointer-events: none;
        }
        .chart-bar-item:hover .chart-tooltip,
        .chart-bar-item.is-active .chart-tooltip {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    </style>
</head>
<body class="min-h-screen flex bg-[#F4F6FA] text-slate-900">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden backdrop-blur-[1px]"></div>

    <!-- Left Sidebar -->
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[240px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
        <div class="p-4 overflow-y-auto">
            <!-- Brand Header -->
            <div class="flex items-center justify-center gap-2.5 pt-1 pb-4">
                <div class="text-[20px] font-bold leading-[1.08] tracking-tight text-slate-900 text-center">
                    Kosin<br>Aja
                </div>
                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-[#EFF6FF] border border-[#DBEAFE] text-[#2563EB] text-[11px] font-semibold leading-[1.15] text-center">
                    Admin<br>Kos
                </span>
            </div>

            <!-- Kos Property Card -->
            <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3 mb-4">
                <p class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati Residence</p>
                <div class="mt-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Paket Pro &bull; Aktif
                    </span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-1">
                <!-- Active: Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.profil') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"></path>
                        <path d="M5 21V7l8-4v18"></path>
                        <path d="M19 21V11l-6-4"></path>
                        <path d="M9 9v.01M9 13v.01M9 17v.01"></path>
                    </svg>
                    <span class="truncate">Profil &amp; Fasilitas Kos</span>
                </a>

                <a href="{{ route('admin.kamar.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 17v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"></path>
                        <path d="M2 14h20"></path>
                        <path d="M4 9V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                        <path d="M6 17v2M18 17v2"></path>
                    </svg>
                    <span>Data Kamar</span>
                </a>

                <a href="{{ route('admin.booking.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span class="truncate">Booking &amp; Penghuni</span>
                    </span>
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-amber-50 border border-amber-200 text-amber-600 text-[11px] font-semibold shrink-0">2</span>
                </a>

                <a href="{{ route('admin.kontrak.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="8" y1="13" x2="16" y2="13"></line>
                        <line x1="8" y1="17" x2="14" y2="17"></line>
                    </svg>
                    <span>Kontrak Sewa</span>
                </a>

                <a href="{{ route('admin.tagihan.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                        <span class="truncate">Tagihan &amp; Verifikasi</span>
                    </span>
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-blue-50 border border-blue-200 text-blue-600 text-[11px] font-semibold shrink-0">3</span>
                </a>

                <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                        <span>Pengaduan</span>
                    </span>
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-rose-50 border border-rose-200 text-rose-600 text-[11px] font-semibold shrink-0">2</span>
                </a>

                <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                    <span>Laporan Keuangan</span>
                </a>

                <a href="{{ route('admin.notifikasi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span>Notifikasi</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Profile & Logout -->
        <div class="p-4 border-t border-slate-200/80 bg-white">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0">
                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-slate-900 truncate">Budi Santoso</p>
                    <p class="text-[11.5px] text-slate-500 truncate">Admin Kos</p>
                </div>
            </div>

            <button type="button" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Top Header Bar -->
            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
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
                            OPERASIONAL PROPERTI &bull; KOS MELATI RESIDENCE
                        </p>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Dashboard Admin Kos
                        </h1>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[13px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                        <span>Perpanjang Paket</span>
                    </button>

                    <a href="#antrean-verifikasi" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            <path d="M14 14h3v3h-3z"></path>
                            <path d="M17 17h4v4h-4z"></path>
                        </svg>
                        <span>Verifikasi QRIS (3)</span>
                    </a>

                    <button type="button" class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0 hover:opacity-90 transition-opacity">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Status Banner: Rekonsiliasi Otomatis QRIS DANA -->
            <div class="rounded-xl bg-[#F0F5FF] border border-[#DBEAFE] px-3.5 py-2.5 flex flex-wrap items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-2.5 text-[12.5px] min-w-0">
                    <div class="w-7 h-7 rounded-lg bg-[#1D5BF5] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="5" r="2"></circle>
                            <circle cx="5" cy="19" r="2"></circle>
                            <circle cx="19" cy="19" r="2"></circle>
                            <path d="M12 7v4l-5.5 6.5"></path>
                            <path d="M12 11l5.5 6.5"></path>
                        </svg>
                    </div>
                    <p class="text-slate-700 truncate">
                        <span class="font-bold text-slate-900">Rekonsiliasi Otomatis QRIS DANA Terhubung</span>
                        <span class="mx-1.5 text-slate-400">&bull;</span>
                        <span class="text-slate-600">Update terakhir: Hari ini, 10:42 WIB via Gateway DANA Bisnis</span>
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-emerald-200 text-emerald-700 text-[11.5px] font-semibold shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Sistem Normal
                </span>
            </div>

            <!-- Row 1: 4 KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Pemasukan Sewa Terverifikasi -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm overflow-hidden">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-300 leading-snug">
                            Pemasukan Sewa<br>Terverifikasi (Des 2026)
                        </span>
                        <svg class="w-5 h-5 text-slate-400 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l2.4 2.4L17.8 4l.4 3.4L21 9.6l-1.8 3 .8 3.3-3.2 1.2L15 20l-3-1.5L9 20l-1.8-2.9L4 15.9l.8-3.3-1.8-3 2.8-2.2.4-3.4 3.4.4L12 2z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </div>

                    <div class="mt-3">
                        <div class="text-[22px] font-bold leading-tight tracking-tight">Rp</div>
                        <div class="text-[26px] font-bold leading-tight tracking-tight">28.500.000</div>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium max-w-full truncate">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            <span class="truncate">19 dari 22 Tagihan Lunas &bull; QRIS</span>
                        </span>
                    </div>
                </div>

                <!-- Card 2: Tingkat Okupansi Kamar -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600">Tingkat Okupansi Kamar</span>
                        <svg class="w-5 h-5 text-blue-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 17v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"></path>
                            <path d="M2 14h20"></path>
                            <path d="M6 17v2M18 17v2"></path>
                        </svg>
                    </div>

                    <div class="mt-4 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">22</span>
                        <span class="text-[13px] font-medium text-slate-500">/ 28 Kamar</span>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200/80 text-blue-600 text-[11px] font-medium max-w-full truncate">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l8-4v18"></path>
                                <path d="M19 21V11l-6-4"></path>
                            </svg>
                            <span class="truncate">6 Kamar Tersedia (78,5% Okupansi)</span>
                        </span>
                    </div>
                </div>

                <!-- Card 3: Booking Baru Menunggu -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600">Booking Baru Menunggu</span>
                        <svg class="w-5 h-5 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="8.5" cy="7" r="4"></circle>
                            <line x1="20" y1="8" x2="20" y2="14"></line>
                            <line x1="23" y1="11" x2="17" y2="11"></line>
                        </svg>
                    </div>

                    <div class="mt-4 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">2</span>
                        <span class="text-[13px] font-medium text-slate-500">Pengajuan</span>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Perlu Konfirmasi Segera
                        </span>
                    </div>
                </div>

                <!-- Card 4: Pengaduan Aktif -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600">Pengaduan Aktif</span>
                        <svg class="w-5 h-5 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                    </div>

                    <div class="mt-4 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">2</span>
                        <span class="text-[13px] font-medium text-slate-500">Laporan</span>
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            1 Baru &bull; 1 Diproses
                        </span>
                    </div>
                </div>
            </section>

            <!-- Row 2: Revenue Trend Chart & Activity Summary -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

                <!-- Left (8 cols): Tren Pemasukan Sewa Bulanan (2026) -->
                <div class="lg:col-span-8 rounded-2xl bg-white border border-slate-200/80 p-6 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <!-- Header -->
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
                        <div>
                            <h2 class="text-[15.5px] font-bold text-slate-900">Tren Pemasukan Sewa Bulanan (2026)</h2>
                            <p class="text-[12px] text-slate-500 mt-0.5">Pemasukan bruto sewa kamar dari seluruh penghuni terkonfirmasi QRIS DANA</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-[11.5px] font-semibold shrink-0">
                            Rata-rata Rp 27,2 Jt/bln
                        </span>
                    </div>

                    <!-- Bar Chart (Jan - Des) -->
                    <div class="relative pt-8">
                        <div class="relative h-[185px]">
                            <!-- Subtle Horizontal Gridlines -->
                            <div class="absolute inset-x-0 top-0 bottom-6 flex flex-col justify-between pointer-events-none">
                                <div class="border-b border-dashed border-slate-100 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 w-full"></div>
                                <div class="border-b border-dashed border-slate-100 w-full"></div>
                                <div class="border-b border-slate-200/70 w-full"></div>
                            </div>

                            <!-- Bars rendered via JS for clean data binding -->
                            <div id="revenueBars" class="relative z-10 h-full flex items-end justify-between gap-1.5 sm:gap-3 px-1 pb-6"></div>
                        </div>
                    </div>

                    <!-- Chart Footer -->
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                        <div class="flex items-center gap-5">
                            <div class="flex items-center gap-2 text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-[3px] bg-[#DCE8FD] inline-block"></span>
                                <span>Bulan Lalu Terbayar</span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-[3px] bg-[#1D5BF5] inline-block"></span>
                                <span>Bulan Berjalan (Des 2026)</span>
                            </div>
                        </div>
                        <div class="text-slate-800 font-bold">
                            Total YTD: Rp 326.000.000
                        </div>
                    </div>
                </div>

                <!-- Right (4 cols): Ringkasan Aktivitas -->
                <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200/80 p-6 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div>
                                <h2 class="text-[15.5px] font-bold text-slate-900">Ringkasan Aktivitas</h2>
                                <p class="text-[12px] text-slate-500 mt-0.5 leading-snug">3 agenda mendesak yang membutuhkan respons pengelola</p>
                            </div>
                            <svg class="w-4 h-4 text-blue-600 shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                <line x1="17" y1="16" x2="23" y2="16"></line>
                            </svg>
                        </div>

                        <!-- Agenda List -->
                        <div class="space-y-2.5">
                            <!-- Item 1 -->
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 flex items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                            <path d="M14 14h3v3h-3z"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[12.5px] font-bold text-slate-900 truncate">Nadila Putri (A-04)</p>
                                        <p class="text-[11px] text-slate-500 truncate">Bukti QRIS Rp 1.500.000</p>
                                    </div>
                                </div>
                                <a href="#antrean-verifikasi" class="text-[12px] font-semibold text-blue-600 hover:text-blue-700 shrink-0 whitespace-nowrap">
                                    Verifikasi &rarr;
                                </a>
                            </div>

                            <!-- Item 2 -->
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 flex items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="8.5" cy="7" r="4"></circle>
                                            <line x1="20" y1="8" x2="20" y2="14"></line>
                                            <line x1="23" y1="11" x2="17" y2="11"></line>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[12.5px] font-bold text-slate-900 truncate">Raka Pratama (B-11)</p>
                                        <p class="text-[11px] text-slate-500 truncate">Masuk tgl 15 Des 2026</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.booking.index') }}" class="text-[12px] font-semibold text-amber-600 hover:text-amber-700 shrink-0 whitespace-nowrap">
                                    Tinjau &rarr;
                                </a>
                            </div>

                            <!-- Item 3 -->
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 flex items-center justify-between gap-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-lg bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[12.5px] font-bold text-slate-900 truncate">Dimas Anggara (C-02)</p>
                                        <p class="text-[11px] text-slate-500 truncate">Keran mandi bocor</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.pengaduan.index') }}" class="text-[12px] font-semibold text-rose-600 hover:text-rose-700 shrink-0 whitespace-nowrap">
                                    Tangani &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2 text-center">
                        <a href="{{ route('admin.notifikasi') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 hover:text-slate-900 transition-colors">
                            <span>Buka pusat log notifikasi kos</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                <polyline points="15 3 21 3 21 9"></polyline>
                                <line x1="10" y1="14" x2="21" y2="3"></line>
                            </svg>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Row 3: Antrean Verifikasi Pembayaran Sewa (QRIS DANA) -->
            <section id="antrean-verifikasi" class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                <!-- Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 class="text-[15.5px] font-bold text-slate-900">Antrean Verifikasi Pembayaran Sewa (QRIS DANA)</h2>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11.5px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            3 Menunggu
                        </span>
                    </div>

                    <a href="#" class="inline-flex items-center gap-1 text-[12.5px] font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                        <span>Lihat Semua Tagihan</span>
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[780px]">
                        <thead>
                            <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-2.5 px-3 rounded-l-lg">ID &amp; TANGGAL BAYAR</th>
                                <th class="py-2.5 px-3">PENGHUNI &amp; KAMAR</th>
                                <th class="py-2.5 px-3">PERIODE TAGIHAN</th>
                                <th class="py-2.5 px-3">JUMLAH &amp; METODE</th>
                                <th class="py-2.5 px-3 text-right rounded-r-lg">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="verificationRows" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Table Footer -->
                <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[12px] text-slate-500">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span>Semua pembayaran via QRIS DANA diverifikasi langsung oleh Admin Kos sebelum kwitansi resmi digital terbit.</span>
                    </div>
                    <div class="font-medium text-slate-500">
                        Menampilkan 3 dari 3 antrean aktif
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- Modal Preview Verifikasi Bukti -->
    <div id="verifyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-600">Verifikasi Pembayaran QRIS DANA</p>
                    <h3 id="modalTitle" class="text-[17px] font-bold text-slate-900 mt-0.5">#PAY-S-2026-041</h3>
                </div>
                <button type="button" onclick="closeVerifyModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-2 text-[13px] mb-5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Penghuni</span>
                    <span id="modalTenant" class="font-semibold text-slate-900">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Kamar &amp; Kontrak</span>
                    <span id="modalRoom" class="font-medium text-slate-700">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Periode</span>
                    <span class="font-medium text-slate-700">Desember 2026</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-slate-200">
                    <span class="text-slate-500">Nominal Transfer</span>
                    <span id="modalAmount" class="font-bold text-slate-900">-</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeVerifyModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 text-[13px] font-semibold hover:bg-slate-50">
                    Tutup
                </button>
                <button type="button" onclick="closeVerifyModal()" class="px-4 py-2 rounded-xl bg-[#0B1220] text-white text-[13px] font-semibold hover:bg-slate-800">
                    Konfirmasi Lunas
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Render Bar Chart (Jan - Des 2026)
        const monthlyRevenue = [
            { label: 'Jan', value: '24,5', heightPct: 58, current: false },
            { label: 'Feb', value: '25,8', heightPct: 63, current: false },
            { label: 'Mar', value: '27,0', heightPct: 68, current: false },
            { label: 'Apr', value: '26,2', heightPct: 64, current: false },
            { label: 'Mei', value: '27,4', heightPct: 70, current: false },
            { label: 'Jun', value: '26,9', heightPct: 67, current: false },
            { label: 'Jul', value: '27,8', heightPct: 72, current: false },
            { label: 'Agu', value: '28,2', heightPct: 74, current: false },
            { label: 'Sep', value: '27,5', heightPct: 70, current: false },
            { label: 'Okt', value: '26,7', heightPct: 66, current: false },
            { label: 'Nov', value: '28,0', heightPct: 76, current: true, activeTooltip: false },
            { label: 'Des', value: '28,5', heightPct: 86, current: true, activeTooltip: true },
        ];

        const barsContainer = document.getElementById('revenueBars');
        barsContainer.innerHTML = monthlyRevenue.map((item) => {
            const barColor = item.current
                ? 'bg-[#1D5BF5] group-hover:bg-blue-700'
                : 'bg-[#DCE8FD] group-hover:bg-blue-200';
            const labelClass = item.current
                ? 'font-bold text-[#1D5BF5]'
                : 'font-medium text-slate-400';
            const activeClass = item.activeTooltip ? 'is-active' : '';

            return `
                <div class="chart-bar-item ${activeClass} relative flex-1 h-full flex flex-col justify-end items-center group cursor-pointer">
                    <div class="chart-tooltip absolute left-1/2 z-20 whitespace-nowrap bg-[#0B1220] text-white text-[10.5px] font-semibold px-2.5 py-1 rounded-md shadow-md"
                         style="bottom: calc(${item.heightPct}% + 8px);">
                        Rp ${item.value} Jt
                        <span class="absolute left-1/2 -translate-x-1/2 top-full w-0 h-0 border-l-[4px] border-l-transparent border-r-[4px] border-r-transparent border-t-[4px] border-t-[#0B1220]"></span>
                    </div>
                    <div class="w-full max-w-[34px] rounded-t-md transition-all duration-200 ${barColor}"
                         style="height: ${item.heightPct}%;"></div>
                    <span class="absolute -bottom-6 text-[11px] ${labelClass}">${item.label}</span>
                </div>
            `;
        }).join('');

        // Render Verification Queue Table Rows
        const queueData = [
            {
                id: '#PAY-S-2026-041',
                date: '01 Des 2026, 10:15 WIB',
                tenant: 'Nadila Putri',
                room: 'Kamar A-04 • Kontrak #KTR-012',
                period: 'Desember 2026',
                due: 'Jatuh tempo 05 Des 2026',
                amount: 'Rp 1.500.000',
            },
            {
                id: '#PAY-S-2026-040',
                date: '01 Des 2026, 08:30 WIB',
                tenant: 'Fajar Nugraha',
                room: 'Kamar B-02 • Kontrak #KTR-008',
                period: 'Desember 2026',
                due: 'Jatuh tempo 05 Des 2026',
                amount: 'Rp 1.650.000',
            },
            {
                id: '#PAY-S-2026-039',
                date: '30 Nov 2026, 19:40 WIB',
                tenant: 'Anisa Larasati',
                room: 'Kamar A-09 • Kontrak #KTR-015',
                period: 'Desember 2026',
                due: 'Jatuh tempo 05 Des 2026',
                amount: 'Rp 1.500.000',
            },
        ];

        const tbody = document.getElementById('verificationRows');
        tbody.innerHTML = queueData.map((row, idx) => `
            <tr class="hover:bg-slate-50/70 transition-colors">
                <td class="py-3.5 px-3 align-middle">
                    <div class="font-bold text-slate-900">${row.id}</div>
                    <div class="text-[11.5px] text-slate-500 mt-0.5">${row.date}</div>
                </td>
                <td class="py-3.5 px-3 align-middle">
                    <div class="font-semibold text-slate-900">${row.tenant}</div>
                    <div class="text-[11.5px] text-slate-500 mt-0.5">${row.room}</div>
                </td>
                <td class="py-3.5 px-3 align-middle">
                    <div class="font-semibold text-slate-800">${row.period}</div>
                    <div class="text-[11.5px] text-slate-500 mt-0.5">${row.due}</div>
                </td>
                <td class="py-3.5 px-3 align-middle">
                    <div class="font-bold text-slate-900">${row.amount}</div>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-blue-50 border border-blue-200/80 text-blue-600 text-[10px] font-bold tracking-wide">
                        QRIS DANA
                    </span>
                </td>
                <td class="py-3.5 px-3 align-middle text-right">
                    <button type="button" onclick="openVerifyModal(${idx})"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors shadow-2xs">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                        </svg>
                        <span>Verifikasi Bukti</span>
                    </button>
                </td>
            </tr>
        `).join('');

        function openVerifyModal(index) {
            const item = queueData[index];
            if (!item) return;
            document.getElementById('modalTitle').textContent = item.id;
            document.getElementById('modalTenant').textContent = item.tenant;
            document.getElementById('modalRoom').textContent = item.room;
            document.getElementById('modalAmount').textContent = item.amount;

            const modal = document.getElementById('verifyModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeVerifyModal() {
            const modal = document.getElementById('verifyModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>

