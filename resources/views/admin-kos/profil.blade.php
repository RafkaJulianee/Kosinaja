<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil, Fasilitas &amp; Peraturan Kos - KosinAja</title>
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
                <div class="w-7 h-7 rounded-lg bg-[#0B1220] text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <div class="text-[18px] font-bold leading-[1.08] tracking-tight text-slate-900">
                    Kosin<br>Aja
                </div>
                <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg bg-[#EFF6FF] border border-[#DBEAFE] text-[#2563EB] text-[11px] font-semibold leading-tight">
                    Admin Kos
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

                <!-- Active: Profil & Fasilitas Kos -->
                <a href="{{ route('admin.profil') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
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
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                            <span>&rsaquo;</span>
                            <span class="text-slate-600">Profil &amp; Fasilitas Kos</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 leading-snug tracking-tight mt-0.5">
                            Profil, Fasilitas &amp;<br>Peraturan Kos
                        </h1>
                    </div>
                </div>

                <div>
                    <button type="button" onclick="saveAllChanges()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                        </svg>
                        <span>Simpan Semua Perubahan</span>
                    </button>
                </div>
            </header>

            <!-- Two-Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- Left Column (7 cols): Identitas & Lokasi Properti + Status Langganan SaaS -->
                <div class="lg:col-span-7 space-y-5">

                    <!-- Card 1: Identitas & Lokasi Properti -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                            <div class="flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <h2 class="text-[15.5px] font-bold text-slate-900">Identitas &amp; Lokasi Properti</h2>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Tampil di Katalog Publik
                            </span>
                        </div>

                        <!-- Photo Upload Box -->
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 flex flex-col sm:flex-row sm:items-center gap-4 mb-5">
                            <div id="photoPreviewBox" class="w-[74px] h-[74px] rounded-xl overflow-hidden bg-gradient-to-br from-amber-100 via-orange-50 to-slate-200 border border-slate-200 shrink-0 relative flex items-center justify-center">
                                <!-- Default Architectural Kos Preview -->
                                <img id="kosPhotoImg" src="" alt="Foto Kos" class="w-full h-full object-cover hidden">
                                <svg id="kosPhotoPlaceholder" class="w-full h-full" viewBox="0 0 100 100" fill="none">
                                    <rect width="100" height="100" fill="#E8DFD3"/>
                                    <rect x="0" y="72" width="100" height="28" fill="#8C9685"/>
                                    <rect x="12" y="22" width="76" height="52" rx="2" fill="#F5EFE6" stroke="#C5B9A5" stroke-width="1.5"/>
                                    <rect x="12" y="18" width="76" height="6" fill="#6D4C3D"/>
                                    <rect x="20" y="30" width="12" height="14" rx="1" fill="#475569"/>
                                    <rect x="38" y="30" width="12" height="14" rx="1" fill="#475569"/>
                                    <rect x="56" y="30" width="12" height="14" rx="1" fill="#475569"/>
                                    <rect x="74" y="30" width="8" height="14" rx="1" fill="#475569"/>
                                    <rect x="14" y="48" width="72" height="3" fill="#8D7B68"/>
                                    <rect x="20" y="55" width="12" height="16" rx="1" fill="#334155"/>
                                    <rect x="38" y="55" width="12" height="16" rx="1" fill="#334155"/>
                                    <rect x="56" y="55" width="12" height="16" rx="1" fill="#334155"/>
                                    <rect x="18" y="46" width="24" height="8" rx="1.5" fill="#0B1220"/>
                                    <text x="30" y="52" text-anchor="middle" fill="#FFFFFF" font-size="4.5" font-weight="700" font-family="sans-serif">KOS AJA</text>
                                </svg>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <input type="file" id="kosPhotoInput" accept="image/png, image/jpeg" class="hidden" onchange="handlePhotoChange(event)">
                                    <button type="button" onclick="document.getElementById('kosPhotoInput').click()" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                        <span>Ganti Foto Kos</span>
                                    </button>
                                    <button type="button" onclick="resetPhoto()" class="text-[12.5px] font-medium text-slate-500 hover:text-rose-600 transition-colors">
                                        Hapus
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">
                                    Format JPG/PNG maks. 2MB. Resolusi min. 800&times;600px aspek rasio 1:1 atau 4:3 disarankan.
                                </p>
                            </div>
                        </div>

                        <!-- Form Inputs -->
                        <div class="space-y-4">
                            <div>
                                <label for="namaKos" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Nama Kos</label>
                                <input
                                    id="namaKos"
                                    type="text"
                                    value="Kos Melati Residence"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"
                                >
                            </div>

                            <div>
                                <label for="alamatKos" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Alamat Lengkap</label>
                                <input
                                    id="alamatKos"
                                    type="text"
                                    value="Jl. Talagasari No. 35, Kawali, Kab. Ciamis"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"
                                >
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="deskripsiKos" class="text-[12.5px] font-semibold text-slate-700">Deskripsi Kos</label>
                                    <span id="descCounter" class="text-[11.5px] font-medium text-slate-400">105 / 300</span>
                                </div>
                                <textarea
                                    id="deskripsiKos"
                                    rows="3"
                                    maxlength="300"
                                    oninput="updateDescCounter()"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 leading-relaxed focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors resize-none"
                                >Kos nyaman dan strategis dengan lingkungan bersih, keamanan CCTV 24 jam, dan akses internet cepat.</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Card 2: Status Langganan SaaS -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                                <h2 class="text-[15.5px] font-bold text-slate-900">Status Langganan SaaS</h2>
                            </div>
                            <a href="#" class="inline-flex items-center gap-1 text-[12.5px] font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                                <span>Riwayat Tagihan</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7"></line>
                                    <polyline points="7 7 17 7 17 17"></polyline>
                                </svg>
                            </a>
                        </div>

                        <!-- Dark Subscription Card -->
                        <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Langganan Aktif
                                    </span>
                                    <span class="text-[12px] text-slate-400">Batas: 50 Kamar</span>
                                </div>

                                <div class="mt-3 flex items-baseline gap-2 flex-wrap">
                                    <span class="text-[17px] font-bold text-white">Paket Pro</span>
                                    <span class="text-[12.5px] text-slate-400">&bull; 28/50 Kamar Terpakai</span>
                                </div>

                                <div class="mt-2 flex items-baseline gap-1.5">
                                    <span class="text-[22px] font-bold text-emerald-400 tracking-tight">Rp 349.000</span>
                                    <span class="text-[12px] text-slate-400">/ 30 Hari</span>
                                </div>

                                <p class="mt-2 text-[11.5px] text-slate-400">
                                    Berlaku: 01 Des 2026 &ndash; 31 Des 2026 <span class="text-white font-semibold">(Sisa 30 Hari)</span>
                                </p>
                            </div>

                            <div class="flex flex-col items-start sm:items-end gap-2 shrink-0">
                                <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1D5BF5] hover:bg-blue-600 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                        <path d="M14 14h3v3h-3z"></path>
                                        <path d="M17 17h4v4h-4z"></path>
                                    </svg>
                                    <span>Perpanjang / QRIS DANA</span>
                                </button>
                                <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-400/90 font-medium">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        <polyline points="9 12 11 14 15 10"></polyline>
                                    </svg>
                                    Auto-aktivasi instan
                                </span>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- Right Column (5 cols): Fasilitas Umum Kos + Peraturan & Tata Tertib Kos -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Card 1: Fasilitas Umum Kos -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-slate-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="15 14 20 9 15 4"></polyline>
                                    <path d="M4 20v-7a4 4 0 0 1 4-4h12"></path>
                                </svg>
                                <h2 class="text-[15px] font-bold text-slate-900 truncate">Fasilitas Umum Kos</h2>
                                <span id="facilityCountBadge" class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                    4 Aktif
                                </span>
                            </div>

                            <button type="button" onclick="addFacility()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors shrink-0">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                <span>Tambah Fasilitas</span>
                            </button>
                        </div>

                        <div id="facilityList" class="space-y-2.5"></div>
                    </section>

                    <!-- Card 2: Peraturan & Tata Tertib Kos -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-slate-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                                </svg>
                                <h2 class="text-[15px] font-bold text-slate-900 leading-snug">Peraturan &amp; Tata Tertib Kos</h2>
                                <span id="ruleCountBadge" class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                    3 Aktif
                                </span>
                            </div>

                            <button type="button" onclick="addRule()" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors shrink-0 text-center leading-tight">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                <span>Tambah<br>Peraturan</span>
                            </button>
                        </div>

                        <div id="ruleList" class="space-y-2.5"></div>
                    </section>

                </div>
            </div>

        </main>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B1220] text-white text-[13px] font-medium shadow-lg">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
        </svg>
        <span id="toastText">Semua perubahan berhasil disimpan!</span>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function updateDescCounter() {
            const textarea = document.getElementById('deskripsiKos');
            const counter = document.getElementById('descCounter');
            counter.textContent = `${textarea.value.length} / 300`;
        }
        updateDescCounter();

        function handlePhotoChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('kosPhotoImg');
                const placeholder = document.getElementById('kosPhotoPlaceholder');
                img.src = e.target.result;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }

        function resetPhoto() {
            const img = document.getElementById('kosPhotoImg');
            const placeholder = document.getElementById('kosPhotoPlaceholder');
            document.getElementById('kosPhotoInput').value = '';
            img.src = '';
            img.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }

        // Facilities Data & Render
        const facilities = [
            {
                name: 'Wi-Fi High Speed 100 Mbps',
                iconBg: 'bg-blue-50 text-blue-600 border-blue-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg>`
            },
            {
                name: 'Parkir Motor & Sepeda Beratap',
                iconBg: 'bg-slate-100 text-slate-600 border-slate-200/80',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="6" rx="2"></rect><path d="M5 11l2-5h10l2 5"></path><circle cx="7.5" cy="17" r="2"></circle><circle cx="16.5" cy="17" r="2"></circle></svg>`
            },
            {
                name: 'Dapur Bersama & Kulkas',
                iconBg: 'bg-amber-50 text-amber-600 border-amber-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"></path><path d="M7 2v20"></path><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"></path></svg>`
            },
            {
                name: 'CCTV Keamanan 24 Jam',
                iconBg: 'bg-emerald-50 text-emerald-600 border-emerald-100',
                iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>`
            }
        ];

        function renderFacilities() {
            const container = document.getElementById('facilityList');
            document.getElementById('facilityCountBadge').textContent = `${facilities.length} Aktif`;
            container.innerHTML = facilities.map((item, idx) => `
                <div class="rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 flex items-center justify-between gap-2.5 hover:border-slate-300 transition-colors">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg border ${item.iconBg} flex items-center justify-center shrink-0">
                            ${item.iconSvg}
                        </div>
                        <span class="text-[13px] font-semibold text-slate-800 truncate">${item.name}</span>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" onclick="editFacility(${idx})" title="Edit" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                        </button>
                        <button type="button" onclick="deleteFacility(${idx})" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function addFacility() {
            const name = prompt('Masukkan nama fasilitas baru:');
            if (name && name.trim()) {
                facilities.push({
                    name: name.trim(),
                    iconBg: 'bg-blue-50 text-blue-600 border-blue-100',
                    iconSvg: `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>`
                });
                renderFacilities();
            }
        }

        function editFacility(idx) {
            const updated = prompt('Edit nama fasilitas:', facilities[idx].name);
            if (updated && updated.trim()) {
                facilities[idx].name = updated.trim();
                renderFacilities();
            }
        }

        function deleteFacility(idx) {
            facilities.splice(idx, 1);
            renderFacilities();
        }

        // Rules Data & Render
        const rules = [
            'Jam malam tamu berkunjung maksimal pukul 22.00 WIB demi kenyamanan bersama.',
            'Dilarang merokok dan membawa hewan peliharaan di dalam area kamar kos.',
            'Pembayaran tagihan sewa bulanan maksimal tanggal 5 setiap bulan via QRIS DANA.'
        ];

        function renderRules() {
            const container = document.getElementById('ruleList');
            document.getElementById('ruleCountBadge').textContent = `${rules.length} Aktif`;
            container.innerHTML = rules.map((rule, idx) => `
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 flex items-start justify-between gap-2.5 hover:border-slate-300 transition-colors">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-600 text-[11.5px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                            ${idx + 1}
                        </span>
                        <p class="text-[12.5px] text-slate-700 leading-relaxed">${rule}</p>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" onclick="editRule(${idx})" title="Edit" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-white transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                            </svg>
                        </button>
                        <button type="button" onclick="deleteRule(${idx})" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function addRule() {
            const text = prompt('Masukkan peraturan kos baru:');
            if (text && text.trim()) {
                rules.push(text.trim());
                renderRules();
            }
        }

        function editRule(idx) {
            const updated = prompt('Edit peraturan kos:', rules[idx]);
            if (updated && updated.trim()) {
                rules[idx] = updated.trim();
                renderRules();
            }
        }

        function deleteRule(idx) {
            rules.splice(idx, 1);
            renderRules();
        }

        function saveAllChanges() {
            const toast = document.getElementById('toast');
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2600);
        }

        renderFacilities();
        renderRules();
    </script>
</body>
</html>

