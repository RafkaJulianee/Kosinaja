<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengelola Pengaduan &amp; Laporan Kerusakan - KosinAja Admin Kos</title>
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

                <!-- Active: Pengaduan -->
                <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                        <span>Pengaduan</span>
                    </span>
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-[#1D5BF5] text-white text-[11px] font-semibold shrink-0">2</span>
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
        <div class="bg-white/80 backdrop-blur-xs border-b border-slate-200/80 px-4 sm:px-6 lg:px-7 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
                <div class="text-[12.5px] text-slate-500 font-medium">
                    <span class="font-semibold text-slate-800">Kos Melati Residence</span>
                    <span class="mx-1.5 text-slate-400">&rsaquo;</span>
                    <span>Operasional</span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="relative hidden sm:block">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" placeholder="Cari unit atau nama penghuni..." class="w-[235px] pl-8 pr-10 py-1.5 rounded-xl bg-slate-100/80 border border-slate-200/80 text-[12px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500">
                    <span class="absolute right-2.5 top-1/2 -translate-y-1/2 px-1.5 py-0.5 rounded bg-white border border-slate-200 text-[10px] font-semibold text-slate-400">&#8984;K</span>
                </div>

                <a href="{{ route('admin.notifikasi') }}" class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                </a>

                <button type="button" class="w-9 h-9 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center text-slate-600 hover:bg-slate-50 transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </button>

                <button type="button" class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0">
                    <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </button>
            </div>
        </div>

        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Page Header -->
            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                <div>
                    <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                        <span>&rsaquo;</span>
                        <span class="font-semibold text-slate-700">Pengaduan</span>
                    </nav>
                    <h1 class="text-[24px] font-bold text-slate-900 leading-tight tracking-tight mt-1">
                        Mengelola Pengaduan &amp; Laporan<br>Kerusakan
                    </h1>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[12px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        2 Keluhan Aktif Perlu Penanganan
                    </span>

                    <button type="button" onclick="exportComplaintsCsv()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold leading-tight text-left transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Export Log<br>Perbaikan</span>
                    </button>
                </div>
            </header>

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Total Pengaduan Masuk -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-400 uppercase leading-snug">TOTAL PENGADUAN<br>MASUK</span>
                        <div class="w-8 h-8 rounded-lg bg-slate-800/90 border border-slate-700/80 text-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight">14 Laporan</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            12 Selesai Ditangani
                        </span>
                    </div>
                </div>

                <!-- Card 2: Laporan Baru -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">LAPORAN BARU</span>
                        <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">1 Laporan</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Belum Ditinjau
                        </span>
                    </div>
                </div>

                <!-- Card 3: Sedang Diproses -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">SEDANG DIPROSES</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">1 Laporan</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Dalam Perbaikan
                        </span>
                    </div>
                </div>

                <!-- Card 4: Rata-Rata Waktu Respon -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase leading-snug">RATA-RATA WAKTU<br>RESPON</span>
                        <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200/80 text-slate-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">&lt; 4 Jam</div>

                    <p class="mt-3 text-[11.5px] text-slate-500">
                        Respon teknisi &amp; Admin Kos
                    </p>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/80 flex-wrap">
                        <button type="button" onclick="setComplaintFilter('all')" data-filter="all" class="complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua Pengaduan (14)
                        </button>
                        <button type="button" onclick="setComplaintFilter('Baru')" data-filter="Baru" class="complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Baru (1)
                        </button>
                        <button type="button" onclick="setComplaintFilter('Diproses')" data-filter="Diproses" class="complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Diproses (1)
                        </button>
                        <button type="button" onclick="setComplaintFilter('Selesai')" data-filter="Selesai" class="complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Selesai (12)
                        </button>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:flex-initial">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input
                                id="complaintSearchInput"
                                type="text"
                                oninput="renderComplaints()"
                                placeholder="Cari judul keluhan, nama penghuni, atau kan"
                                class="w-full sm:w-[250px] pl-9 pr-3.5 py-2 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                            >
                        </div>

                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                            </svg>
                            <span>Filter</span>
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[900px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">ID &amp; TANGGAL<br>LAPORAN</th>
                                <th class="py-3 px-4">PENGHUNI &amp; KAMAR</th>
                                <th class="py-3 px-4">JUDUL &amp; DESKRIPSI KELUHAN</th>
                                <th class="py-3 px-4">LAMPIRAN</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="complaintTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div>
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;6</span> dari <span class="font-semibold text-slate-700">14</span> laporan pengaduan
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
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

        let currentComplaintFilter = 'all';
        const showBaseUrl = "{{ route('admin.pengaduan.show') }}";

        const complaints = [
            {
                id: '#ADU-2026-014',
                date: '01 Des 2026, 08:10',
                tenant: 'Dimas Anggara',
                roomRef: 'Kamar C-02 • #KTR-009',
                title: 'Keran Kamar Mandi Bocor',
                desc: 'Air menetes terus dari sambungan pipa wastafel...',
                photos: '1 Foto',
                status: 'Baru'
            },
            {
                id: '#ADU-2026-013',
                date: '30 Nov 2026, 14:25',
                tenant: 'Nadila Putri',
                roomRef: 'Kamar A-04 • #KTR-012',
                title: 'AC Kurang Dingin & Berisik',
                desc: 'Unit AC mengeluarkan suara dengung dan angin tidak dingin...',
                photos: '1 Foto',
                status: 'Diproses'
            },
            {
                id: '#ADU-2026-012',
                date: '28 Nov 2026, 09:15',
                tenant: 'Raka Pratama',
                roomRef: 'Kamar B-11 • #KTR-021',
                title: 'Lampu Utama Kamar Mati',
                desc: 'Bohlam lampu utama plafon redup lalu mati total...',
                photos: '2 Foto',
                status: 'Selesai'
            },
            {
                id: '#ADU-2026-011',
                date: '25 Nov 2026, 19:40',
                tenant: 'Fajar Nugraha',
                roomRef: 'Kamar B-02 • #KTR-015',
                title: 'Kunci Pintu Kamar Macet',
                desc: 'Silinder slot kunci handle pintu susah diputar dari luar...',
                photos: '1 Foto',
                status: 'Selesai'
            },
            {
                id: '#ADU-2026-010',
                date: '22 Nov 2026, 11:05',
                tenant: 'Siti Nurhaliza',
                roomRef: 'Kamar C-04 • #KTR-004',
                title: 'Saluran Pembuangan Lambat',
                desc: 'Genangan air di lantai kamar mandi surut lambat...',
                photos: '2 Foto',
                status: 'Selesai'
            },
            {
                id: '#ADU-2026-009',
                date: '18 Nov 2026, 16:30',
                tenant: 'Anisa Larasati',
                roomRef: 'Kamar A-09 • #KTR-008',
                title: 'Stopkontak Meja Belajar Longgar',
                desc: 'Colokan charger sering kendor dan percik api kecil...',
                photos: '1 Foto',
                status: 'Selesai'
            }
        ];

        function setComplaintFilter(filter) {
            currentComplaintFilter = filter;
            document.querySelectorAll('.complaint-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-filter') === filter;
                if (isSelected) {
                    btn.className = 'complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white';
                } else {
                    btn.className = 'complaint-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900';
                }
            });
            renderComplaints();
        }

        function getStatusBadge(status) {
            if (status === 'Baru') {
                return `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold whitespace-nowrap">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        Baru
                    </span>
                `;
            }
            if (status === 'Diproses') {
                return `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold whitespace-nowrap">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                        Diproses
                    </span>
                `;
            }
            return `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold whitespace-nowrap">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                    Selesai
                </span>
            `;
        }

        function renderComplaints() {
            const query = document.getElementById('complaintSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('complaintTableBody');

            const filtered = complaints.filter(c => {
                if (currentComplaintFilter !== 'all' && c.status !== currentComplaintFilter) return false;
                if (query) {
                    const text = `${c.id} ${c.tenant} ${c.roomRef} ${c.title} ${c.desc}`.toLowerCase();
                    if (!text.includes(query)) return false;
                }
                return true;
            });

            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400 text-[13px]">
                            Tidak ada laporan pengaduan yang sesuai.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(c => {
                const isActionable = c.status === 'Baru' || c.status === 'Diproses';
                const detailUrl = `${showBaseUrl}?id=${encodeURIComponent(c.id.replace('#', ''))}`;
                const actionBtn = isActionable
                    ? `<a href="${detailUrl}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[11.5px] font-semibold leading-tight text-left transition-colors shadow-2xs">
                           <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                           <span>Tindak<br>Lanjut</span>
                       </a>`
                    : `<a href="${detailUrl}" class="inline-flex items-center justify-center px-4 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors">
                           Detail
                       </a>`;

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 align-middle">
                            <div class="font-bold text-slate-900">${c.id}</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">${c.date}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${c.tenant}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">${c.roomRef}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle max-w-[280px]">
                            <div class="font-bold text-slate-900 truncate">${c.title}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5 truncate">${c.desc}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100/80 border border-slate-200/80 text-slate-600 text-[11px] font-medium whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                ${c.photos}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            ${getStatusBadge(c.status)}
                        </td>
                        <td class="py-3.5 px-5 align-middle text-right">
                            ${actionBtn}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function exportComplaintsCsv() {
            const header = 'ID Laporan,Tanggal,Penghuni,Kamar,Judul Keluhan,Status\n';
            const rows = complaints.map(c => `"${c.id}","${c.date}","${c.tenant}","${c.roomRef}","${c.title}","${c.status}"`).join('\n');
            const blob = new Blob([header + rows], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'log-pengaduan-perbaikan.csv';
            a.click();
            URL.revokeObjectURL(url);
        }

        renderComplaints();
    </script>
</body>
</html>

