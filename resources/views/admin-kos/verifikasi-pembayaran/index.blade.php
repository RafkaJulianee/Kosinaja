<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan &amp; Riwayat Transaksi - KosinAja Admin Kos</title>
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
        .bar-tooltip {
            opacity: 0;
            transform: translateX(-50%) translateY(4px);
            transition: all 0.18s ease;
            pointer-events: none;
        }
        .bar-col:hover .bar-tooltip,
        .bar-col.is-active .bar-tooltip {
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
            <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3 mb-4 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati Residence</p>
                    <span class="inline-flex items-center gap-1.5 text-emerald-600 text-[11px] font-semibold mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Paket Pro &bull; Aktif
                    </span>
                </div>
                <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="7 15 12 20 17 15"></polyline>
                    <polyline points="7 9 12 4 17 9"></polyline>
                </svg>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors">
                    <svg class="w-[18px] h-[18px] shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-blue-50 border border-blue-200 text-blue-600 text-[11px] font-semibold shrink-0">2</span>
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

                <!-- Active: Laporan Keuangan -->
                <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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
        <div class="p-4 border-t border-slate-200/80 bg-white flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 min-w-0">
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
            <button type="button" title="Keluar" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors shrink-0">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">

        <!-- Top Utility Bar -->
        <div class="bg-white/80 backdrop-blur-xs border-b border-slate-200/80 px-4 sm:px-6 lg:px-7 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="text-[12.5px] text-slate-400 font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600">Dashboard</a>
                    <span class="mx-1.5">&rsaquo;</span>
                    <span class="font-semibold text-slate-800">Laporan Keuangan</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>

                <a href="{{ route('admin.notifikasi') }}" class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                </a>

                <div class="flex items-center gap-2 pl-2 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <span class="hidden sm:inline text-[12.5px] font-semibold text-slate-800">Budi Santoso</span>
                </div>
            </div>
        </div>

        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Page Header -->
            <header class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-5">
                <div>
                    <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                        <span>&rsaquo;</span>
                        <span class="font-semibold text-blue-600">Laporan Keuangan</span>
                    </nav>
                    <h1 class="text-[22px] font-bold text-slate-900 leading-snug tracking-tight mt-0.5">
                        Laporan Keuangan, Statistik &amp; Riwayat<br>Transaksi
                    </h1>
                    <p class="text-[12.5px] text-slate-500 mt-1">
                        Ikhtisar arus kas, kinerja okupansi tahunan, dan pencatatan sewa terverifikasi sistem.
                    </p>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex flex-col sm:items-end gap-2 shrink-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <div class="relative">
                            <svg class="w-3.5 h-3.5 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <select class="appearance-none bg-white border border-slate-200 rounded-xl pl-8 pr-8 py-2 text-[12.5px] font-semibold text-slate-700 hover:border-slate-300 focus:outline-none cursor-pointer">
                                <option>Tahun 2026</option>
                                <option>Tahun 2025</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>

                        <button type="button" onclick="exportExcelCsv()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-emerald-700 text-[12.5px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                            <svg class="w-4 h-4 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="8" y1="13" x2="16" y2="13"></line>
                                <line x1="8" y1="17" x2="16" y2="17"></line>
                            </svg>
                            <span>Export Excel</span>
                        </button>
                    </div>

                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm w-fit">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        <span>Cetak Laporan PDF</span>
                    </button>
                </div>
            </header>

            <!-- Row 1: 3 Summary KPI Cards -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
                <!-- Card 1: Dark Card - Total Pemasukan Sewa (Tahun 2026) -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-300">Total Pemasukan Sewa (Tahun 2026)</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5">
                        <div class="text-[20px] font-bold leading-tight">Rp</div>
                        <div class="text-[26px] font-bold leading-tight tracking-tight">312.400.000</div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[10.5px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            100% Terverifikasi QRIS DANA
                        </span>
                        <span class="text-[10.5px] text-slate-400 leading-tight text-right">Audit sistem aktif</span>
                    </div>
                </div>

                <!-- Card 2: Pemasukan Bulan Ini (Des 2026) -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Pemasukan Bulan Ini (Des 2026)</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5">
                        <div class="text-[20px] font-bold text-slate-900 leading-tight">Rp</div>
                        <div class="text-[26px] font-bold text-slate-900 leading-tight tracking-tight">28.500.000</div>
                    </div>

                    <div class="mt-3.5 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-600 text-[10.5px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            19 Transaksi Lunas
                        </span>
                        <span class="text-[11px] text-slate-400">Sesuai jatuh tempo</span>
                    </div>
                </div>

                <!-- Card 3: Rata-rata Okupansi Tahunan -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Rata-rata Okupansi Tahunan</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
                                <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2">
                        <div class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">82,4%</div>
                        <div class="text-[18px] font-bold text-slate-900 leading-tight mt-0.5">Kamar Terisi</div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-500">22 dari 28 unit aktif bulan ini</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-blue-50 border border-blue-200/80 text-blue-600 text-[10.5px] font-semibold shrink-0">
                            6 Kamar Kosong
                        </span>
                    </div>
                </div>
            </section>

            <!-- Row 2: Grafik Pemasukan & Statistik Tagihan -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">

                <!-- Left (8 cols): Grafik Pemasukan Sewa Bulanan -->
                <div class="lg:col-span-8 rounded-2xl bg-white border border-slate-200/80 p-6 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-6">
                        <div>
                            <h2 class="text-[15.5px] font-bold text-slate-900 leading-snug">Grafik Pemasukan Sewa Bulanan (Jan &ndash; Des<br>2026)</h2>
                            <p class="text-[12px] text-slate-500 mt-1">Rata-rata pemasukan Rp 26.033.000/bulan &bull; Total agregat tahun berjalan</p>
                        </div>
                        <div class="flex items-center gap-4 text-[11.5px] font-medium text-slate-600 shrink-0">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-[3px] bg-[#DCE8FD]"></span>
                                Bulan Lalu
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-[3px] bg-[#1D5BF5]"></span>
                                Bulan Berjalan
                            </span>
                        </div>
                    </div>

                    <!-- Bar Chart (Jan - Des) -->
                    <div class="relative pt-6">
                        <div id="financeBars" class="h-[185px] flex items-end justify-between gap-1.5 sm:gap-2.5 px-1 pb-6 border-b border-slate-100"></div>
                    </div>
                </div>

                <!-- Right (4 cols): Statistik Tagihan -->
                <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200/80 p-6 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div>
                        <h2 class="text-[15.5px] font-bold text-slate-900">Statistik Tagihan</h2>
                        <p class="text-[12px] text-slate-500 mt-0.5">Alokasi penerimaan bulan berjalan (Des 2026)</p>

                        <!-- Segmented Bar -->
                        <div class="mt-4 h-2 w-full rounded-full overflow-hidden flex bg-slate-100">
                            <div class="bg-[#1D5BF5] h-full" style="width: 86%"></div>
                            <div class="bg-[#F59E0B] h-full" style="width: 9%"></div>
                            <div class="bg-[#EF4444] h-full" style="width: 5%"></div>
                        </div>

                        <!-- 3 Stacked Cards -->
                        <div class="space-y-2.5 mt-4">
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-3 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[11.5px] text-slate-500">Tagihan Lunas (QRIS)</p>
                                    <p class="text-[14px] font-bold text-slate-900 mt-0.5">Rp 28.500.000</p>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold shrink-0">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                                    86%
                                </span>
                            </div>

                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-3 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[11.5px] text-slate-500">Menunggu Verifikasi Admin</p>
                                    <p class="text-[14px] font-bold text-slate-900 mt-0.5">Rp 4.500.000</p>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold shrink-0">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                    9%
                                </span>
                            </div>

                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-3 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[11.5px] text-slate-500">Belum Bayar / Jatuh Tempo</p>
                                    <p class="text-[14px] font-bold text-slate-900 mt-0.5">Rp 2.350.000</p>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold shrink-0">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    5%
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-[11.5px]">
                        <span class="text-slate-500">Total Potensi: <strong class="text-slate-800">Rp 35.350.000</strong></span>
                        <a href="{{ route('admin.tagihan.index') }}" class="font-semibold text-blue-600 hover:text-blue-700 whitespace-nowrap">
                            Kelola Tagihan &rarr;
                        </a>
                    </div>
                </div>
            </section>

            <!-- Row 3: Riwayat Transaksi Pembayaran Sewa (Terverifikasi) -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">
                <!-- Header -->
                <div class="p-5 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[15.5px] font-bold text-slate-900">Riwayat Transaksi Pembayaran Sewa (Terverifikasi)</h2>
                        <p class="text-[12px] text-slate-500 mt-0.5">Daftar penerimaan uang sewa resmi via QRIS DANA yang telah disetujui</p>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            id="trxSearchInput"
                            type="text"
                            oninput="renderTransactions()"
                            placeholder="Cari ID pembayaran, penghuni, kamar..."
                            class="w-full sm:w-[250px] pl-9 pr-3.5 py-2 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">ID PEMBAYARAN &amp;<br>TANGGAL</th>
                                <th class="py-3 px-4">PENGHUNI &amp; KAMAR</th>
                                <th class="py-3 px-4">JUMLAH BAYAR</th>
                                <th class="py-3 px-4">METODE &amp; STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="trxTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div>
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;5</span> dari <span class="font-semibold text-slate-700">19</span> transaksi lunas bulan ini
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">4</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Render Bar Chart (Jan - Des 2026)
        const chartMonths = [
            { label: 'Jan', val: '23.4M', pct: 70, current: false },
            { label: 'Feb', val: '24.8M', pct: 74, current: false },
            { label: 'Mar', val: '25.2M', pct: 76, current: false },
            { label: 'Apr', val: '25.8M', pct: 78, current: false },
            { label: 'Mei', val: '26.1M', pct: 79, current: false },
            { label: 'Jun', val: '26.0M', pct: 78, current: false },
            { label: 'Jul', val: '26.4M', pct: 80, current: false },
            { label: 'Agu', val: '26.5M', pct: 80, current: false },
            { label: 'Sep', val: '26.8M', pct: 81, current: false },
            { label: 'Okt', val: '26.4M', pct: 80, current: false },
            { label: 'Nov', val: '26.5M', pct: 80, current: false },
            { label: 'Des', val: '28.5M', pct: 92, current: true }
        ];

        const barsEl = document.getElementById('financeBars');
        barsEl.innerHTML = chartMonths.map(m => {
            const barColor = m.current ? 'bg-[#1D5BF5]' : 'bg-[#DCE8FD] group-hover:bg-blue-200';
            const labelClass = m.current ? 'font-bold text-[#1D5BF5]' : 'font-medium text-slate-400';
            const topTag = m.current
                ? `<span class="absolute left-1/2 -translate-x-1/2 text-[10.5px] font-bold text-[#1D5BF5]" style="bottom: calc(${m.pct}% + 4px);">${m.val}</span>`
                : `<div class="bar-tooltip absolute left-1/2 z-20 whitespace-nowrap bg-[#0B1220] text-white text-[10px] font-semibold px-2 py-0.5 rounded shadow" style="bottom: calc(${m.pct}% + 6px);">${m.val}</div>`;

            return `
                <div class="bar-col relative flex-1 h-full flex flex-col justify-end items-center group cursor-pointer">
                    ${topTag}
                    <div class="w-full max-w-[34px] rounded-t-md transition-all duration-200 ${barColor}" style="height: ${m.pct}%;"></div>
                    <span class="absolute -bottom-6 text-[11px] ${labelClass}">${m.label}</span>
                </div>
            `;
        }).join('');

        const showBaseUrl = "{{ route('admin.verifikasi.show') }}";

        const transactions = [
            { id: '#PAY-S-2026-040', date: '30 Nov 2026, 16:45', tenant: 'Siti Rahmawati', roomRef: 'Kamar A-02 • Ref #TGH-2026-083', amount: 'Rp 1.500.000' },
            { id: '#PAY-S-2026-039', date: '29 Nov 2026, 11:20', tenant: 'Dimas Anggara', roomRef: 'Kamar C-02 • Ref #TGH-2026-082', amount: 'Rp 1.100.000' },
            { id: '#PAY-S-2026-038', date: '28 Nov 2026, 09:15', tenant: 'Nadila Putri', roomRef: 'Kamar A-04 • Ref #TGH-2026-081', amount: 'Rp 1.500.000' },
            { id: '#PAY-S-2026-037', date: '27 Nov 2026, 14:30', tenant: 'Raka Pratama', roomRef: 'Kamar B-11 • Ref #TGH-2026-080', amount: 'Rp 1.200.000' },
            { id: '#PAY-S-2026-036', date: '26 Nov 2026, 18:05', tenant: 'Fajar Nugraha', roomRef: 'Kamar B-02 • Ref #TGH-2026-079', amount: 'Rp 1.200.000' }
        ];

        function renderTransactions() {
            const query = document.getElementById('trxSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('trxTableBody');

            const filtered = transactions.filter(t => {
                if (!query) return true;
                return `${t.id} ${t.tenant} ${t.roomRef} ${t.amount}`.toLowerCase().includes(query);
            });

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="py-10 text-center text-slate-400 text-[13px]">Tidak ada transaksi yang sesuai.</td></tr>`;
                return;
            }

            tbody.innerHTML = filtered.map(t => {
                const detailUrl = `${showBaseUrl}?id=${encodeURIComponent(t.id.replace('#', ''))}`;
                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 align-middle">
                            <div class="font-bold text-slate-900">${t.id}</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">${t.date}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${t.tenant}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">${t.roomRef}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle font-bold text-slate-900">
                            ${t.amount}
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="flex flex-col items-start gap-1">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 border border-blue-200/80 text-blue-600 text-[10.5px] font-semibold">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><path d="M14 14h3v3h-3z"></path></svg>
                                    QRIS DANA
                                </span>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[10.5px] font-semibold">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                                    Terverifikasi
                                </span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 align-middle text-right">
                            <a href="${detailUrl}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold leading-tight text-left transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="8" y1="13" x2="16" y2="13"></line>
                                </svg>
                                <span>Kwitansi<br>PDF</span>
                            </a>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function exportExcelCsv() {
            const header = 'ID Pembayaran,Tanggal,Penghuni,Kamar & Referensi,Jumlah Bayar,Metode,Status\n';
            const rows = transactions.map(t => `"${t.id}","${t.date}","${t.tenant}","${t.roomRef}","${t.amount}","QRIS DANA","Terverifikasi"`).join('\n');
            const blob = new Blob([header + rows], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'laporan-keuangan-kosinaja.csv';
            a.click();
            URL.revokeObjectURL(url);
        }

        renderTransactions();
    </script>
</body>
</html>

