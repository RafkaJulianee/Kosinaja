<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengelola Data Kamar - KosinAja Admin Kos</title>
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

                <!-- Active: Data Kamar -->
                <a href="{{ route('admin.kamar.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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
            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.06em] text-slate-400 uppercase">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">DASHBOARD</a>
                            <span>&gt;</span>
                            <span class="text-slate-500">DATA KAMAR</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Mengelola Data Kamar
                        </h1>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200/80 text-blue-700 text-[12px] font-semibold">
                        Kuota Paket Pro: 28 / 50 Kamar
                    </span>

                    <button type="button" onclick="openRoomModal()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Tambah Kamar</span>
                    </button>
                </div>
            </header>

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Total Unit Kamar -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-400 uppercase">TOTAL UNIT KAMAR</span>
                        <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18"></path>
                            <path d="M5 21V7l8-4v18"></path>
                            <path d="M19 21V11l-6-4"></path>
                            <path d="M9 9v.01M9 13v.01M9 17v.01"></path>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight">28 Kamar</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>
                            Okupansi 78,5%
                        </span>
                    </div>
                </div>

                <!-- Card 2: Kamar Tersedia -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">KAMAR TERSEDIA</span>
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">6 Kamar</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            Siap Dibooking
                        </span>
                    </div>
                </div>

                <!-- Card 3: Kamar Terisi -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">KAMAR TERISI</span>
                        <svg class="w-4 h-4 text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">20 Kamar</div>

                    <p class="mt-3.5 text-[11.5px] text-slate-500">
                        Kontrak sewa aktif berjalan
                    </p>
                </div>

                <!-- Card 4: Dalam Perbaikan -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">DALAM PERBAIKAN</span>
                        <svg class="w-4 h-4 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        </svg>
                    </div>

                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">2 Kamar</div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                            </svg>
                            Maintenance
                        </span>
                    </div>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setRoomFilter('all')" data-filter="all" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua Kamar (28)
                        </button>
                        <button type="button" onclick="setRoomFilter('Tersedia')" data-filter="Tersedia" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Tersedia (6)
                        </button>
                        <button type="button" onclick="setRoomFilter('Terisi')" data-filter="Terisi" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Terisi (20)
                        </button>
                        <button type="button" onclick="setRoomFilter('Perbaikan')" data-filter="Perbaikan" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Perbaikan (2)
                        </button>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            id="roomSearchInput"
                            type="text"
                            oninput="renderRooms()"
                            placeholder="Cari nama kamar atau harga..."
                            class="w-full sm:w-[240px] pl-9 pr-3.5 py-1.5 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">NAMA KAMAR</th>
                                <th class="py-3 px-4">KAPASITAS</th>
                                <th class="py-3 px-4">HARGA SEWA / BULAN</th>
                                <th class="py-3 px-4">STATUS KAMAR</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="roomTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div id="roomPaginationText">
                        Menampilkan 1&ndash;6 dari 28 unit kamar
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">5</button>
                    </div>
                </div>

            </section>

        </main>
    </div>

    <!-- Modal Tambah / Edit Kamar -->
    <div id="roomModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <h3 id="roomModalTitle" class="text-[16px] font-bold text-slate-900">Tambah Kamar Baru</h3>
                <button type="button" onclick="closeRoomModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <form id="roomForm" onsubmit="saveRoom(event)" class="space-y-3.5 text-[13px]">
                <input type="hidden" id="editRoomIndex" value="-1">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Kamar</label>
                    <input id="inputRoomName" type="text" required placeholder="Contoh: Kamar A-04" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 focus:outline-none focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Lantai &amp; Tipe</label>
                        <input id="inputRoomMeta" type="text" required placeholder="Lantai 1 • Tipe Standar" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kapasitas</label>
                        <select id="inputRoomCapacity" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:border-blue-500">
                            <option value="1">1 Orang</option>
                            <option value="2">2 Orang</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Harga / Bulan</label>
                        <input id="inputRoomPrice" type="text" required placeholder="Rp 950.000" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status</label>
                        <select id="inputRoomStatus" class="w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:border-blue-500">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Terisi">Terisi</option>
                            <option value="Perbaikan">Perbaikan</option>
                        </select>
                    </div>
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeRoomModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-50">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#0B1220] text-white font-semibold hover:bg-slate-800">Simpan Kamar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        let currentFilter = 'all';

        const rooms = [
            { name: 'Kamar A-01', meta: 'Lantai 1 • Tipe Standar', capacity: 1, price: 'Rp 850.000', status: 'Tersedia' },
            { name: 'Kamar A-02', meta: 'Lantai 1 • Tipe Standar', capacity: 1, price: 'Rp 850.000', status: 'Terisi' },
            { name: 'Kamar A-03', meta: 'Lantai 1 • Tipe Deluxe', capacity: 2, price: 'Rp 1.200.000', status: 'Terisi' },
            { name: 'Kamar B-01', meta: 'Lantai 2 • Tipe Standar', capacity: 1, price: 'Rp 900.000', status: 'Perbaikan' },
            { name: 'Kamar B-02', meta: 'Lantai 2 • Tipe Deluxe', capacity: 2, price: 'Rp 1.350.000', status: 'Tersedia' },
            { name: 'Kamar C-01', meta: 'Lantai 3 • Tipe VIP', capacity: 2, price: 'Rp 1.750.000', status: 'Terisi' }
        ];

        function setRoomFilter(filter) {
            currentFilter = filter;
            document.querySelectorAll('.room-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-filter') === filter;
                if (isSelected) {
                    btn.className = 'room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white';
                } else {
                    btn.className = 'room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100';
                }
            });
            renderRooms();
        }

        function getStatusBadge(status) {
            if (status === 'Tersedia') {
                return `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11.5px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                        </svg>
                        Tersedia
                    </span>
                `;
            }
            if (status === 'Terisi') {
                return `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-600 text-[11.5px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        Terisi
                    </span>
                `;
            }
            return `
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11.5px] font-semibold">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                    </svg>
                    Perbaikan
                </span>
            `;
        }

        function getCapacityIcon(cap) {
            if (cap > 1) {
                return `<svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>`;
            }
            return `<svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>`;
        }

        function renderRooms() {
            const query = document.getElementById('roomSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('roomTableBody');

            const filtered = rooms
                .map((room, idx) => ({ ...room, originalIndex: idx }))
                .filter(room => {
                    if (currentFilter !== 'all' && room.status !== currentFilter) return false;
                    if (query) {
                        const text = `${room.name} ${room.meta} ${room.price}`.toLowerCase();
                        if (!text.includes(query)) return false;
                    }
                    return true;
                });

            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-400 text-[13px]">
                            Tidak ada data kamar yang sesuai.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(room => `
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="py-3.5 px-5 align-middle">
                        <div class="font-bold text-slate-900">${room.name}</div>
                        <div class="text-[11.5px] text-slate-500 mt-0.5">${room.meta}</div>
                    </td>
                    <td class="py-3.5 px-4 align-middle">
                        <span class="inline-flex items-center gap-1.5 text-slate-700 font-medium">
                            ${getCapacityIcon(room.capacity)}
                            ${room.capacity} Orang
                        </span>
                    </td>
                    <td class="py-3.5 px-4 align-middle">
                        <div class="font-bold text-slate-900">${room.price}</div>
                        <div class="text-[11.5px] text-slate-400">/ bulan</div>
                    </td>
                    <td class="py-3.5 px-4 align-middle">
                        ${getStatusBadge(room.status)}
                    </td>
                    <td class="py-3.5 px-5 align-middle text-right">
                        <div class="inline-flex items-center justify-end gap-2">
                            <button type="button" onclick="openRoomModal(${room.originalIndex})" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-[12px] font-semibold transition-colors">
                                <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                </svg>
                                <span>Edit</span>
                            </button>
                            <button type="button" onclick="deleteRoom(${room.originalIndex})" title="Hapus Kamar" class="w-8 h-8 rounded-lg bg-rose-50/80 border border-rose-200/80 hover:bg-rose-100 text-rose-500 flex items-center justify-center transition-colors">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function openRoomModal(index = -1) {
            const modal = document.getElementById('roomModal');
            document.getElementById('editRoomIndex').value = index;

            if (index >= 0 && rooms[index]) {
                const r = rooms[index];
                document.getElementById('roomModalTitle').textContent = `Edit ${r.name}`;
                document.getElementById('inputRoomName').value = r.name;
                document.getElementById('inputRoomMeta').value = r.meta;
                document.getElementById('inputRoomCapacity').value = r.capacity;
                document.getElementById('inputRoomPrice').value = r.price;
                document.getElementById('inputRoomStatus').value = r.status;
            } else {
                document.getElementById('roomModalTitle').textContent = 'Tambah Kamar Baru';
                document.getElementById('roomForm').reset();
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeRoomModal() {
            const modal = document.getElementById('roomModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function saveRoom(e) {
            e.preventDefault();
            const idx = parseInt(document.getElementById('editRoomIndex').value, 10);
            const payload = {
                name: document.getElementById('inputRoomName').value.trim(),
                meta: document.getElementById('inputRoomMeta').value.trim(),
                capacity: parseInt(document.getElementById('inputRoomCapacity').value, 10),
                price: document.getElementById('inputRoomPrice').value.trim(),
                status: document.getElementById('inputRoomStatus').value
            };

            if (idx >= 0) {
                rooms[idx] = payload;
            } else {
                rooms.unshift(payload);
            }

            closeRoomModal();
            renderRooms();
        }

        function deleteRoom(index) {
            if (confirm(`Hapus ${rooms[index].name}?`)) {
                rooms.splice(index, 1);
                renderRooms();
            }
        }

        renderRooms();
    </script>
</body>
</html>

