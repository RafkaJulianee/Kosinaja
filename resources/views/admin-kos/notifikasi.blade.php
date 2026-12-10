<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - KosinAja Admin Kos</title>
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
            <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 px-3 py-2.5 mb-4 flex items-center justify-between gap-2">
                <span class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[10.5px] font-semibold shrink-0">
                    Pro &bull; Aktif
                </span>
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
                    <span class="truncate">Profil &amp; Fasilitas</span>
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
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-rose-50 border border-rose-200 text-rose-600 text-[11px] font-semibold shrink-0">2</span>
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

                <!-- Active: Notifikasi -->
                <a href="{{ route('admin.notifikasi') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span>Notifikasi</span>
                    </span>
                    <span id="sidebarUnreadBadge" class="inline-flex items-center justify-center w-5 h-5 rounded-md bg-[#1D5BF5] text-white text-[11px] font-semibold shrink-0">4</span>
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
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <p class="text-[12.5px] font-medium text-slate-500">
                        Kosin Aja / Sistem Operasi
                    </p>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" onclick="deleteReadNotifications()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                        <span>Hapus Notifikasi Dibaca</span>
                    </button>

                    <button type="button" onclick="markAllAsRead()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                            <polyline points="20 12 13 19 10 16" opacity="0.65"></polyline>
                        </svg>
                        <span>Tandai Semua Dibaca</span>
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
                <!-- Card 1: Total Notifikasi -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">TOTAL NOTIFIKASI</p>
                        <div id="kpiTotal" class="text-[28px] font-bold text-slate-900 leading-tight mt-1">22</div>
                        <p class="text-[11.5px] text-slate-500 mt-1 leading-snug">Seluruh kanal<br>operasional</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                            <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Card 2: Perlu Tindakan (Blue Accent) -->
                <div class="rounded-2xl bg-white border border-blue-200/90 border-l-[3px] border-l-[#1D5BF5] p-5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(29,91,245,0.06)]">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.05em] text-[#1D5BF5] uppercase">PERLU TINDAKAN</p>
                        <div id="kpiUnread" class="text-[28px] font-bold text-[#1D5BF5] leading-tight mt-1">4</div>
                        <p class="text-[11.5px] text-[#1D5BF5] font-medium mt-1 leading-snug">Menunggu<br>konfirmasi<br>admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-[#1D5BF5] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                </div>

                <!-- Card 3: Sudah Diproses -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex items-center justify-between gap-3 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">SUDAH DIPROSES</p>
                        <div id="kpiRead" class="text-[28px] font-bold text-slate-900 leading-tight mt-1">18</div>
                        <p class="text-[11.5px] text-slate-500 mt-1 leading-snug">Terverifikasi &amp;<br>tersimpan</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/70 text-slate-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"></path>
                            <path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"></path>
                        </svg>
                    </div>
                </div>

                <!-- Card 4: Status Layanan (Dark Card) -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex items-center justify-between gap-3 shadow-sm">
                    <div>
                        <p class="text-[11px] font-bold tracking-[0.05em] text-slate-400 uppercase">STATUS LAYANAN</p>
                        <div class="text-[17px] font-bold text-white leading-snug mt-1.5">Paket Pro<br>Aktif</div>
                        <p class="text-[11.5px] text-slate-400 mt-1.5 leading-snug">SLA Respon &lt; 15<br>Menit</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l2.4 2.4L17.8 4l.4 3.4L21 9.6l-1.8 3 .8 3.3-3.2 1.2L15 20l-3-1.5L9 20l-1.8-2.9L4 15.9l.8-3.3-1.8-3 2.8-2.2.4-3.4 3.4.4L12 2z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </div>
                </div>
            </section>

            <!-- Main Notification Feed Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <!-- Left Tabs -->
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setFilterTab('all')" data-tab="all" class="filter-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua Notifikasi (<span id="tabAllCount">22</span>)
                        </button>
                        <button type="button" onclick="setFilterTab('unread')" data-tab="unread" class="filter-tab inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">
                            <span>Belum Dibaca</span>
                            <span id="tabUnreadCount" class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-blue-50 text-blue-600 text-[11px] font-bold leading-none">4</span>
                        </button>
                        <button type="button" onclick="setFilterTab('read')" data-tab="read" class="filter-tab px-3 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">
                            Sudah Dibaca (<span id="tabReadCount">18</span>)
                        </button>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center gap-2.5 flex-wrap w-full sm:w-auto">
                        <!-- Category Dropdown -->
                        <div class="relative">
                            <svg class="w-3.5 h-3.5 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                            </svg>
                            <select id="categoryFilter" onchange="renderNotifications()" class="appearance-none bg-white border border-slate-200 rounded-xl pl-8 pr-8 py-1.5 text-[12.5px] font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:border-blue-500 cursor-pointer">
                                <option value="all">Semua Kategori</option>
                                <option value="Pembayaran">Pembayaran</option>
                                <option value="Booking Baru">Booking Baru</option>
                                <option value="Keluhan Baru">Keluhan Baru</option>
                                <option value="Info Sistem">Info Sistem</option>
                                <option value="Kontrak">Kontrak</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-500 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>

                        <!-- Search Input -->
                        <div class="relative flex-1 sm:flex-initial">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input
                                id="searchInput"
                                type="text"
                                oninput="renderNotifications()"
                                placeholder="Cari isi notifikasi..."
                                class="w-full sm:w-[210px] pl-8 pr-3.5 py-1.5 rounded-xl bg-white border border-slate-200 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-blue-500"
                            >
                        </div>
                    </div>
                </div>

                <!-- Notification List -->
                <div id="notificationList" class="divide-y divide-slate-100"></div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div id="paginationSummary">
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;5</span> dari <span class="font-semibold text-slate-700">22</span> notifikasi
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

        let currentTab = 'all';

        const notifications = [
            {
                id: 1,
                unread: true,
                highlighted: true,
                category: 'Pembayaran',
                categoryBadgeClass: 'bg-slate-100 text-slate-600 border-slate-200/80',
                iconBg: 'bg-blue-50 text-blue-600 border-blue-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><path d="M14 14h3v3h-3z"></path><path d="M17 17h4v4h-4z"></path></svg>`,
                title: 'Bukti Pembayaran Sewa Baru (#PAY-S-2026-041)',
                badgeOrder: 'unread-first',
                description: 'Nadila Putri (<strong>Kamar A-04</strong>) mengunggah bukti transfer QRIS DANA sebesar <strong>Rp 1.500.000</strong> untuk sewa Desember 2026.',
                time: '01 Des 2026, 10:15 WIB',
                statusText: 'via QRIS DANA',
                statusClass: 'text-blue-600 font-semibold',
                actionLabel: 'Verifikasi Bukti &rarr;',
                actionClass: 'bg-[#0B1220] hover:bg-slate-800 text-white border-transparent'
            },
            {
                id: 2,
                unread: true,
                highlighted: false,
                category: 'Booking Baru',
                categoryBadgeClass: 'bg-amber-50 text-amber-700 border-amber-200/80',
                iconBg: 'bg-amber-50 text-amber-600 border-amber-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>`,
                title: 'Pengajuan Booking Kamar Baru (#BKG-2026-019)',
                badgeOrder: 'cat-first',
                description: 'Raka Pratama mengajukan penyewaan untuk <strong>Kamar B-11</strong> durasi 6 bulan mulai 05 Des 2026.',
                time: '01 Des 2026, 09:30 WIB',
                statusText: 'Menunggu Persetujuan',
                statusClass: 'text-amber-700 font-semibold',
                actionLabel: 'Tinjau Booking',
                actionClass: 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'
            },
            {
                id: 3,
                unread: true,
                highlighted: false,
                category: 'Keluhan Baru',
                categoryBadgeClass: 'bg-rose-50 text-rose-600 border-rose-200/80',
                iconBg: 'bg-rose-50 text-rose-500 border-rose-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>`,
                title: 'Laporan Pengaduan Fasilitas (#ADU-2026-014)',
                badgeOrder: 'cat-first',
                description: 'Dimas Anggara (Kamar C-02) melaporkan keluhan darurat: <strong>"Keran Kamar Mandi Bocor"</strong> disertai 1 lampiran foto inspeksi.',
                time: '01 Des 2026, 08:10 WIB',
                statusText: 'Perlu Tindak Lanjut Segera',
                statusClass: 'text-rose-600 font-semibold',
                actionLabel: 'Tangani',
                actionClass: 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'
            },
            {
                id: 4,
                unread: true,
                highlighted: false,
                category: 'Info Sistem',
                categoryBadgeClass: 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                iconBg: 'bg-emerald-100/80 text-emerald-600 border-emerald-200/60',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>`,
                title: 'Pembayaran Langganan Paket Pro Disetujui',
                badgeOrder: 'cat-first',
                description: 'Admin Super telah memverifikasi perpanjangan <strong>Paket Pro Kos Melati Residence</strong> aktif hingga 31 Des 2026.',
                time: '30 Nov 2026, 19:00 WIB',
                statusText: 'Otomatis Diperbarui',
                statusClass: 'text-emerald-700 font-semibold',
                actionLabel: 'Detail',
                actionClass: 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'
            },
            {
                id: 5,
                unread: false,
                highlighted: false,
                category: 'Kontrak',
                categoryBadgeClass: 'bg-slate-100 text-slate-500 border-slate-200/80',
                iconBg: 'bg-slate-100 text-slate-400 border-slate-200/70',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><polyline points="9 14 11 16 15 12"></polyline></svg>`,
                title: 'Kontrak Sewa Digital Ditandatangani (#KTR-2026-012)',
                badgeOrder: 'read',
                description: 'Nadila Putri telah melengkapi e-signature kontrak sewa digital untuk Kamar A-04 secara sah.',
                time: '29 Nov 2026, 15:40 WIB',
                statusText: 'Tersimpan di Cloud Vault',
                statusClass: 'text-slate-500 font-normal',
                actionLabel: 'Lihat Kontrak',
                actionClass: 'bg-white hover:bg-slate-50 text-slate-700 border-slate-200'
            }
        ];

        function setFilterTab(tab) {
            currentTab = tab;
            document.querySelectorAll('.filter-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-tab') === tab;
                if (isSelected) {
                    btn.className = 'filter-tab inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white';
                } else {
                    btn.className = 'filter-tab inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50';
                }
            });
            renderNotifications();
        }

        function updateCounters() {
            const unreadCount = notifications.filter(n => n.unread).length;
            const readBase = 17; // 18 total read in mockup (17 archived + 1 visible read item)
            const readCount = readBase + notifications.filter(n => !n.unread).length;
            const totalCount = unreadCount + readCount;

            document.getElementById('kpiTotal').textContent = totalCount;
            document.getElementById('kpiUnread').textContent = unreadCount;
            document.getElementById('kpiRead').textContent = readCount;
            document.getElementById('tabAllCount').textContent = totalCount;
            document.getElementById('tabUnreadCount').textContent = unreadCount;
            document.getElementById('tabReadCount').textContent = readCount;
            document.getElementById('sidebarUnreadBadge').textContent = unreadCount;
        }

        function renderNotifications() {
            const category = document.getElementById('categoryFilter').value;
            const query = document.getElementById('searchInput').value.toLowerCase().trim();
            const container = document.getElementById('notificationList');

            const filtered = notifications.filter(item => {
                if (currentTab === 'unread' && !item.unread) return false;
                if (currentTab === 'read' && item.unread) return false;
                if (category !== 'all' && item.category !== category) return false;
                if (query) {
                    const text = (item.title + ' ' + item.description).toLowerCase();
                    if (!text.includes(query)) return false;
                }
                return true;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="py-12 text-center text-slate-400 text-[13px]">
                        Tidak ada notifikasi yang sesuai dengan filter.
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(item => {
                const rowBg = item.unread && item.highlighted ? 'bg-[#F4F8FF]/75' : 'bg-white hover:bg-slate-50/50';
                const leftBar = item.unread ? 'border-l-[3px] border-l-[#1D5BF5]' : '';
                const titleColor = item.unread ? 'font-bold text-slate-900' : 'font-semibold text-slate-600';

                const unreadBadge = `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 border border-blue-200/80 text-[#1D5BF5] text-[10.5px] font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-[#1D5BF5]"></span>Belum Dibaca</span>`;
                const catBadge = `<span class="inline-flex items-center px-2 py-0.5 rounded-full border ${item.categoryBadgeClass} text-[10.5px] font-semibold">${item.category}</span>`;
                const readBadge = `<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 border border-slate-200/80 text-slate-500 text-[10.5px] font-medium">Sudah Dibaca</span>`;

                let badgesHtml = '';
                if (!item.unread) {
                    badgesHtml = readBadge;
                } else if (item.badgeOrder === 'unread-first') {
                    badgesHtml = unreadBadge + catBadge;
                } else {
                    badgesHtml = catBadge + unreadBadge;
                }

                return `
                    <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors ${rowBg} ${leftBar}">
                        <div class="flex items-start gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl border ${item.iconBg} flex items-center justify-center shrink-0 mt-0.5">
                                ${item.iconSvg}
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-[13.5px] ${titleColor} leading-snug">${item.title}</h3>
                                    ${badgesHtml}
                                </div>
                                <p class="text-[12.5px] text-slate-600 mt-1 leading-relaxed">${item.description}</p>
                                <div class="flex items-center gap-2 flex-wrap mt-1.5 text-[11.5px] text-slate-400">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        ${item.time}
                                    </span>
                                    <span>&bull;</span>
                                    <span class="${item.statusClass}">${item.statusText}</span>
                                </div>
                            </div>
                        </div>

                        <div class="shrink-0 sm:pl-2 self-end sm:self-center">
                            <button type="button" onclick="markOneAsRead(${item.id})" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border text-[12px] font-semibold transition-colors whitespace-nowrap ${item.actionClass}">
                                ${item.actionLabel}
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function markOneAsRead(id) {
            const target = notifications.find(n => n.id === id);
            if (target && target.unread) {
                target.unread = false;
                target.highlighted = false;
                updateCounters();
                renderNotifications();
            }
        }

        function markAllAsRead() {
            notifications.forEach(n => {
                n.unread = false;
                n.highlighted = false;
            });
            updateCounters();
            renderNotifications();
        }

        function deleteReadNotifications() {
            for (let i = notifications.length - 1; i >= 0; i--) {
                if (!notifications[i].unread) {
                    notifications.splice(i, 1);
                }
            }
            updateCounters();
            renderNotifications();
        }

        updateCounters();
        renderNotifications();
    </script>
</body>
</html>

