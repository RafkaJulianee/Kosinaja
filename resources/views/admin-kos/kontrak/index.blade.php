<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrak Sewa - KosinAja Admin Kos</title>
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
            <div class="flex items-center justify-center gap-2 pt-1 pb-4">
                <span class="text-[20px] font-bold tracking-tight text-slate-900">Kosin</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#EFF6FF] border border-[#DBEAFE] text-[#2563EB] text-[11px] font-semibold">
                    Admin Kos
                </span>
            </div>

            <!-- Kos Property Card -->
            <div class="rounded-xl border border-[#DBEAFE] bg-[#F5F9FF] p-3 mb-4">
                <p class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati Residence</p>
                <div class="mt-1">
                    <span class="inline-flex items-center gap-1.5 text-emerald-600 text-[11px] font-semibold">
                        Paket Pro &bull; Aktif
                    </span>
                </div>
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

                <!-- Active: Kontrak Sewa -->
                <a href="{{ route('admin.kontrak.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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

            <button type="button" class="w-full py-2 px-3 rounded-xl hover:bg-rose-50 text-rose-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <nav class="flex items-center gap-2 text-[12.5px] font-medium text-slate-400">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                        <span>/</span>
                        <span class="font-semibold text-slate-800">Kontrak Sewa</span>
                    </nav>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200/80 text-blue-600 text-[12px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                        Otomatis dari Booking Disetujui
                    </span>

                    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 6 2 18 2 18 9"></polyline>
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                            <rect x="6" y="14" width="12" height="8"></rect>
                        </svg>
                        <span>Export Rekap PDF</span>
                    </button>

                    <button type="button" class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0 hover:opacity-90 transition-opacity">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Total Kontrak Aktif -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-400 uppercase">TOTAL KONTRAK AKTIF</span>
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight">20 Kontrak</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            Dokumen PDF Lengkap
                        </span>
                    </div>
                </div>

                <!-- Card 2: Perlu Unggah File Kontrak -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Perlu Unggah File Kontrak</span>
                        <svg class="w-4 h-4 text-amber-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="16 16 12 12 8 16"></polyline>
                            <line x1="12" y1="12" x2="12" y2="21"></line>
                            <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"></path>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">2 Draf Baru</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            Baru Disetujui Booking
                        </span>
                    </div>
                </div>

                <!-- Card 3: Akan Berakhir (7 Hari) -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Akan Berakhir (7 Hari)</span>
                        <svg class="w-4 h-4 text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">3 Kontrak</div>

                    <div class="mt-3.5 flex items-center gap-1.5 text-[11.5px] text-slate-500">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 shrink-0"></span>
                        <span>Siap perpanjangan sewa</span>
                    </div>
                </div>

                <!-- Card 4: Kontrak Selesai / Berakhir -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Kontrak Selesai / Berakhir</span>
                        <svg class="w-4 h-4 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="21 8 21 21 3 21 3 8"></polyline>
                            <rect x="1" y="3" width="22" height="5"></rect>
                            <line x1="10" y1="12" x2="14" y2="12"></line>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">14 Kontrak</div>

                    <p class="mt-3.5 text-[11.5px] text-slate-500">
                        Arsip riwayat sewa kos
                    </p>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/80 flex-wrap">
                        <button type="button" onclick="setContractFilter('all')" data-filter="all" class="contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua Kontrak (36)
                        </button>
                        <button type="button" onclick="setContractFilter('Aktif')" data-filter="Aktif" class="contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Aktif (20)
                        </button>
                        <button type="button" onclick="setContractFilter('Menunggu')" data-filter="Menunggu" class="contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Menunggu Dokumen (2)
                        </button>
                        <button type="button" onclick="setContractFilter('Berakhir')" data-filter="Berakhir" class="contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900">
                            Berakhir (14)
                        </button>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            id="contractSearchInput"
                            type="text"
                            oninput="renderContracts()"
                            placeholder="Cari No. Kontrak, ID Booking, nama penghuni, atau kar"
                            class="w-full sm:w-[270px] pl-9 pr-3.5 py-2 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[860px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">ID KONTRAK &amp;<br>BOOKING</th>
                                <th class="py-3 px-4">PENGHUNI &amp; KAMAR</th>
                                <th class="py-3 px-4">PERIODE SEWA</th>
                                <th class="py-3 px-4">TOTAL HARGA &amp; FILE</th>
                                <th class="py-3 px-4">STATUS<br>KONTRAK</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="contractTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div>
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;6</span> dari <span class="font-semibold text-slate-700">36</span> kontrak sewa digital
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <span class="px-1 text-slate-400">...</span>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">6</button>
                    </div>
                </div>

            </section>

        </main>
    </div>

    <!-- Modal Pratinjau & Edit Kontrak -->
    <div id="contractModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-blue-600">Pratinjau &amp; Edit Kontrak</p>
                    <h3 id="modalContractId" class="text-[17px] font-bold text-slate-900 mt-0.5">#KTR-2026-021</h3>
                </div>
                <button type="button" onclick="closeContractModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-2.5 text-[13px] mb-5">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Penghuni &amp; Kamar</span>
                    <span id="modalTenantRoom" class="font-semibold text-slate-900 text-right">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Periode Sewa</span>
                    <span id="modalPeriod" class="font-medium text-slate-800 text-right">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Total Harga</span>
                    <span id="modalPrice" class="font-bold text-slate-900">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500">Status Dokumen</span>
                    <span id="modalFileStatus" class="font-semibold text-blue-600">-</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeContractModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 text-[13px] font-semibold hover:bg-slate-50">
                    Tutup
                </button>
                <button type="button" id="modalUploadBtn" onclick="markPdfUploaded()" class="px-4 py-2 rounded-xl bg-[#0B1220] text-white text-[13px] font-semibold hover:bg-slate-800">
                    Unggah / Perbarui PDF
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

        let currentContractFilter = 'all';
        let activeContractIndex = -1;

        const contracts = [
            {
                id: '#KTR-2026-021',
                ref: 'Ref: #BKG-2026-019',
                tenant: 'Raka Pratama',
                room: 'Kamar B-11',
                period: '05 Des 2026 – 05 Jan 2027',
                duration: 'Durasi 1 Bulan',
                price: 'Rp 1.200.000',
                hasPdf: true,
                status: 'Aktif'
            },
            {
                id: '#KTR-2026-020',
                ref: 'Ref: #BKG-2026-018',
                tenant: 'Siti Nurhaliza',
                room: 'Kamar C-04',
                period: '10 Des 2026 – 10 Mar 2027',
                duration: 'Durasi 3 Bulan',
                price: 'Rp 4.500.000',
                hasPdf: false,
                status: 'Aktif'
            },
            {
                id: '#KTR-2026-019',
                ref: 'Ref: #BKG-2026-015',
                tenant: 'Nadila Putri',
                room: 'Kamar A-04',
                period: '01 Nov 2026 – 01 Nov 2027',
                duration: 'Durasi 1 Tahun',
                price: 'Rp 18.000.000',
                hasPdf: true,
                status: 'Aktif'
            },
            {
                id: '#KTR-2026-018',
                ref: 'Ref: #BKG-2026-014',
                tenant: 'Fajar Nugraha',
                room: 'Kamar B-02',
                period: '15 Okt 2026 – 15 Des 2026',
                duration: 'Durasi 2 Bulan',
                price: 'Rp 2.700.000',
                hasPdf: true,
                status: 'Berakhir'
            },
            {
                id: '#KTR-2026-017',
                ref: 'Ref: #BKG-2026-012',
                tenant: 'Dimas Anggara',
                room: 'Kamar C-02',
                period: '01 Sep 2026 – 01 Mar 2027',
                duration: 'Durasi 6 Bulan',
                price: 'Rp 10.500.000',
                hasPdf: true,
                status: 'Aktif'
            },
            {
                id: '#KTR-2026-016',
                ref: 'Ref: #BKG-2026-010',
                tenant: 'Anisa Larasati',
                room: 'Kamar A-09',
                period: '01 Jul 2026 – 01 Jan 2027',
                duration: 'Durasi 6 Bulan',
                price: 'Rp 5.100.000',
                hasPdf: true,
                status: 'Aktif'
            }
        ];

        function setContractFilter(filter) {
            currentContractFilter = filter;
            document.querySelectorAll('.contract-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-filter') === filter;
                if (isSelected) {
                    btn.className = 'contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white';
                } else {
                    btn.className = 'contract-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900';
                }
            });
            renderContracts();
        }

        function renderContracts() {
            const query = document.getElementById('contractSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('contractTableBody');

            const filtered = contracts
                .map((c, idx) => ({ ...c, originalIndex: idx }))
                .filter(c => {
                    if (currentContractFilter === 'Aktif' && c.status !== 'Aktif') return false;
                    if (currentContractFilter === 'Berakhir' && c.status !== 'Berakhir') return false;
                    if (currentContractFilter === 'Menunggu' && c.hasPdf) return false;
                    if (query) {
                        const text = `${c.id} ${c.ref} ${c.tenant} ${c.room}`.toLowerCase();
                        if (!text.includes(query)) return false;
                    }
                    return true;
                });

            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400 text-[13px]">
                            Tidak ada data kontrak yang sesuai.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(c => {
                const fileBadge = c.hasPdf
                    ? `<span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200/80 text-blue-600 text-[11px] font-semibold">
                           <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                           PDF Tersedia
                       </span>`
                    : `<span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                           <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                           Perlu Unggah
                       </span>`;

                const statusBadge = c.status === 'Aktif'
                    ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11.5px] font-semibold whitespace-nowrap">
                           <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                           Aktif
                       </span>`
                    : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-[11.5px] font-semibold whitespace-nowrap">
                           <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                           Berakhir
                       </span>`;

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 align-middle">
                            <div class="font-bold text-slate-900">${c.id}</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">${c.ref}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${c.tenant}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">${c.room}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-semibold text-slate-800">${c.period}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">${c.duration}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${c.price}</div>
                            ${fileBadge}
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            ${statusBadge}
                        </td>
                        <td class="py-3.5 px-5 align-middle text-right">
                            <button type="button" onclick="openContractModal(${c.originalIndex})" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold leading-tight text-left transition-colors shadow-2xs">
                                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span>Pratinjau<br>&amp; Edit</span>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function openContractModal(index) {
            activeContractIndex = index;
            const c = contracts[index];
            if (!c) return;
            document.getElementById('modalContractId').textContent = c.id;
            document.getElementById('modalTenantRoom').textContent = `${c.tenant} (${c.room})`;
            document.getElementById('modalPeriod').textContent = `${c.period} • ${c.duration}`;
            document.getElementById('modalPrice').textContent = c.price;
            document.getElementById('modalFileStatus').textContent = c.hasPdf ? 'PDF Tersedia' : 'Perlu Unggah PDF';

            const modal = document.getElementById('contractModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function markPdfUploaded() {
            if (activeContractIndex >= 0 && contracts[activeContractIndex]) {
                contracts[activeContractIndex].hasPdf = true;
                closeContractModal();
                renderContracts();
            }
        }

        function closeContractModal() {
            const modal = document.getElementById('contractModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        renderContracts();
    </script>
</body>
</html>

