<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KosinAja - Temukan Kos Nyaman & Kelola Properti Lebih Mudah</title>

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
                    },
                    colors: {
                        navy: {
                            800: '#111827',
                            900: '#0B1120',
                            950: '#070B14',
                        },
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        }
                    },
                    boxShadow: {
                        'soft': '0 14px 40px -12px rgba(15, 23, 42, 0.08)',
                        'float': '0 20px 50px -15px rgba(15, 23, 42, 0.14)',
                        'card': '0 10px 30px -10px rgba(15, 23, 42, 0.07)',
                    }
                }
            }
        };
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            color: #0F172A;
            background-color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a[href], button, select {
            cursor: pointer;
        }

        /* Offset untuk fixed floating navbar */
        section[id], div[id="beranda"] {
            scroll-margin-top: 96px;
        }

        /* Top Transition Progress Bar */
        #navProgressBar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            width: 0%;
            z-index: 70;
            background: linear-gradient(90deg, #2563EB, #60A5FA, #1D4ED8);
            box-shadow: 0 0 12px rgba(37, 99, 235, 0.55);
            opacity: 0;
            pointer-events: none;
            transition: width 0.42s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease;
        }

        /* Page Transition Curtain (saat pindah halaman ke /login atau /registrasi-mitra & saat load) */
        #pageTransitionCurtain {
            position: fixed;
            inset: 0;
            z-index: 65;
            pointer-events: none;
            background: radial-gradient(circle at 50% 30%, rgba(239, 246, 255, 0.96), rgba(255, 255, 255, 0.99));
            opacity: 1;
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        body.page-ready #pageTransitionCurtain {
            opacity: 0;
        }
        body.page-leaving #pageTransitionCurtain {
            opacity: 1;
            pointer-events: all;
        }
        #pageWrapper {
            transition: opacity 0.42s cubic-bezier(0.22, 1, 0.36, 1), transform 0.42s cubic-bezier(0.22, 1, 0.36, 1);
        }
        body.page-leaving #pageWrapper {
            opacity: 0;
            transform: translateY(12px) scale(0.992);
        }

        /* Sliding Active Pill di Navbar */
        #navPillIndicator {
            position: absolute;
            top: 4px;
            bottom: 4px;
            left: 0;
            border-radius: 9999px;
            background-color: #EFF6FF;
            box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.12);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), width 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.15s ease;
            z-index: 0;
            pointer-events: none;
        }

        /* Navbar Scrolled State */
        #mainNavbarInner {
            transition: background-color 0.3s ease, box-shadow 0.3s ease, padding 0.3s ease, border-color 0.3s ease;
        }
        #mainHeader.is-scrolled #mainNavbarInner {
            background-color: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 42px -12px rgba(15, 23, 42, 0.14);
            border-color: rgba(226, 232, 240, 0.95);
        }

        /* Mobile Menu Animated Dropdown */
        #mobileMenu {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transform: translateY(-8px) scale(0.98);
            transform-origin: top center;
            pointer-events: none;
            transition: max-height 0.34s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease, transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #mobileMenu.is-open {
            max-height: 320px;
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        /* Scroll Reveal */
        [data-reveal] {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.42s cubic-bezier(0.16, 1, 0.3, 1), transform 0.42s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--reveal-delay, 0ms);
            will-change: opacity, transform;
        }
        [data-reveal="scale"] {
            transform: translateY(14px) scale(0.985);
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        /* Modal Animation */
        #detailModal {
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.26s ease;
        }
        #detailModal.is-open {
            opacity: 1;
            pointer-events: auto;
        }
        #detailModalCard {
            transform: translateY(16px) scale(0.96);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #detailModal.is-open #detailModalCard {
            transform: translateY(0) scale(1);
        }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-brand-600 selection:text-white">

    <!-- Top Navigation Progress Bar & Page Transition Curtain -->
    <div id="navProgressBar" aria-hidden="true"></div>
    <div id="pageTransitionCurtain" aria-hidden="true"></div>

    <!-- ================= FIXED FLOATING PILL NAVBAR ================= -->
    <header id="mainHeader" class="fixed inset-x-0 top-4 z-40 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav id="mainNavbarInner" aria-label="Navigasi Utama" class="flex items-center justify-between rounded-full border border-white/80 bg-white/90 px-4 py-2.5 shadow-soft backdrop-blur-md sm:px-6">
            <!-- Brand Logo -->
            <a href="#beranda" data-section-link="beranda" class="flex items-center gap-2.5 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition-transform duration-300 hover:scale-105">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight text-navy-900">
                    Kosin<span class="text-brand-600">Aja</span>
                </span>
            </a>

            <!-- Desktop Menu Links with Sliding Pill Indicator -->
            <div id="desktopNavTrack" class="relative hidden items-center gap-1 p-1 md:flex">
                <span id="navPillIndicator" aria-hidden="true"></span>

                <a href="#beranda" data-section-link="beranda" data-nav-item="beranda" class="relative z-10 rounded-full px-4 py-1.5 text-xs font-bold text-brand-600 transition-colors duration-200">
                    Beranda
                </a>
                <a href="#cari-kos" data-section-link="cari-kos" data-nav-item="cari-kos" class="relative z-10 rounded-full px-4 py-1.5 text-xs font-semibold text-slate-600 transition-colors duration-200 hover:text-navy-900">
                    Cari Kos
                </a>
                <a href="#keunggulan" data-section-link="keunggulan" data-nav-item="keunggulan" class="relative z-10 rounded-full px-4 py-1.5 text-xs font-semibold text-slate-600 transition-colors duration-200 hover:text-navy-900">
                    Keunggulan
                </a>
                <a href="#paket-pemilik" data-section-link="paket-pemilik" data-nav-item="paket-pemilik" class="relative z-10 rounded-full px-4 py-1.5 text-xs font-semibold text-slate-600 transition-colors duration-200 hover:text-navy-900">
                    Paket Pemilik Kos
                </a>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                <a href="/login" data-page-transition class="group inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-1.5 pr-4 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white transition-transform duration-200 group-hover:scale-105">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                    </span>
                    <span>Masuk</span>
                </a>

                <a href="#cari-kos" data-section-link="cari-kos" data-focus-search="true" aria-label="Cari Kos" class="hidden h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600 sm:inline-flex">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                    </svg>
                </a>

                <!-- Mobile Menu Trigger -->
                <button type="button" id="mobileMenuBtn" aria-expanded="false" aria-controls="mobileMenu" aria-label="Buka menu navigasi" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50 md:hidden">
                    <svg id="mobileIconOpen" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg id="mobileIconClose" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Dropdown Menu -->
        <div id="mobileMenu" class="mt-2 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-float backdrop-blur-md md:hidden">
            <div class="flex flex-col gap-1 text-sm font-semibold">
                <a href="#beranda" data-section-link="beranda" data-mobile-nav="beranda" class="rounded-xl bg-brand-50 px-3.5 py-2.5 text-brand-600 transition">Beranda</a>
                <a href="#cari-kos" data-section-link="cari-kos" data-mobile-nav="cari-kos" class="rounded-xl px-3.5 py-2.5 text-slate-700 transition hover:bg-slate-50">Cari Kos</a>
                <a href="#keunggulan" data-section-link="keunggulan" data-mobile-nav="keunggulan" class="rounded-xl px-3.5 py-2.5 text-slate-700 transition hover:bg-slate-50">Keunggulan</a>
                <a href="#paket-pemilik" data-section-link="paket-pemilik" data-mobile-nav="paket-pemilik" class="rounded-xl px-3.5 py-2.5 text-slate-700 transition hover:bg-slate-50">Paket Pemilik Kos</a>
            </div>
        </div>
    </header>

    <!-- ================= PAGE WRAPPER ================= -->
    <div id="pageWrapper">
        <!-- ================= HERO SECTION ================= -->
        <div id="beranda" data-nav-section="beranda" class="relative overflow-hidden bg-slate-100 pb-12 pt-28 lg:pb-16 lg:pt-32">
            <!-- Background Architectural Image + Soft Left Gradient Overlay -->
            <div class="pointer-events-none absolute inset-0 z-0">
                <img
                    src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1920&q=80"
                    alt=""
                    width="1920"
                    height="1080"
                    class="h-full w-full object-cover object-center opacity-55"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#F4F7FB]/95 via-[#F4F7FB]/85 to-[#E2E8F0]/35"></div>
                <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-b from-[#DCE7F7]/80 to-transparent"></div>
            </div>

            <!-- Hero Content Grid -->
            <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-8">
                    <!-- Left Copy -->
                    <div class="lg:col-span-7" data-reveal>
                        <div class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/95 px-3.5 py-1.5 shadow-sm">
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-700">
                                Platform Kos &amp; Manajemen Properti Modern
                            </span>
                        </div>

                        <h1 class="mt-5 text-3xl font-extrabold leading-[1.15] tracking-tight text-navy-900 sm:text-5xl lg:text-[52px]">
                            Temukan Kos Nyaman &amp;<br class="hidden sm:inline">
                            Kelola Properti Lebih Mudah
                        </h1>

                        <p class="mt-5 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                            Satu platform terpadu untuk mencari kos impian dengan cepat, mengajukan sewa secara digital, hingga mengelola kamar dan tagihan kos otomatis bagi pemilik properti.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-5">
                            <a href="#cari-kos" data-section-link="cari-kos" class="group inline-flex items-center gap-3.5 rounded-full bg-navy-900 py-2 pl-6 pr-2 text-xs font-bold text-white shadow-float transition hover:-translate-y-0.5 hover:bg-slate-800 sm:text-sm">
                                <span>Mulai Cari Kos</span>
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-white transition group-hover:translate-x-0.5 group-hover:bg-brand-500">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>

                            <a href="#paket-pemilik" data-section-link="paket-pemilik" class="inline-flex items-center gap-2 py-2 text-xs font-bold text-navy-900 transition hover:text-brand-600 sm:text-sm">
                                <span>Daftarkan Properti Kos Anda</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Framed Photo + Floating Stat Badges -->
                    <div class="relative mx-auto w-full max-w-md lg:col-span-5 lg:max-w-none" data-reveal="scale" style="--reveal-delay: 120ms;">
                        <!-- Top-Left Floating Card -->
                        <div class="absolute -left-2 -top-5 z-20 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-float sm:-left-6">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kamar Tersedia</span>
                                <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-600">+18% bln ini</span>
                            </div>
                            <p class="mt-0.5 text-lg font-extrabold text-navy-900 sm:text-xl">1.250+ Unit</p>
                        </div>

                        <!-- Framed Kos Building Photo -->
                        <div class="overflow-hidden rounded-[28px] border-4 border-white bg-slate-200 shadow-float">
                            <img
                                src="https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=900&q=85"
                                alt="Gedung kos modern dengan taman asri"
                                width="900"
                                height="1020"
                                fetchpriority="high"
                                class="aspect-[4/4.4] w-full object-cover transition duration-700 hover:scale-105"
                            >
                        </div>

                        <!-- Bottom-Right Floating Verified Card -->
                        <div class="absolute -bottom-4 -right-2 z-20 flex items-center gap-3 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-float sm:-right-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-extrabold text-navy-900">Terverifikasi Resmi</p>
                                <p class="text-[11px] text-slate-500">Mitra kos aman &amp; tepercaya</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Floating 3-Column Metrics Bar -->
                <div data-reveal style="--reveal-delay: 200ms;" class="mt-12 rounded-3xl border border-slate-100 bg-white px-6 py-7 shadow-float sm:mt-14 sm:px-10">
                    <div class="grid grid-cols-1 divide-y divide-slate-100 text-center sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                        <div class="pb-5 sm:pb-0">
                            <p class="text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">15K+</p>
                            <p class="mt-1 text-xs font-medium text-slate-500">Penghuni Aktif Terdaftar</p>
                        </div>
                        <div class="py-5 sm:py-0">
                            <p class="text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">450+</p>
                            <p class="mt-1 text-xs font-medium text-slate-500">Mitra Pemilik Kos Terdaftar</p>
                        </div>
                        <div class="pt-5 sm:pt-0">
                            <div class="flex items-center justify-center gap-2">
                                <span class="text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">4,9/5</span>
                                <div class="flex items-center gap-0.5 text-brand-600" aria-label="Rating 4,9 dari 5 bintang">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                            </div>
                            <p class="mt-1 text-xs font-medium text-slate-500">Tingkat Kepuasan Pengguna</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main>
            <!-- ================= SECTION 2: KEUNGGULAN / EKOSISTEM ================= -->
            <section id="keunggulan" data-nav-section="keunggulan" class="mx-auto max-w-7xl px-4 pt-14 pb-12 sm:px-6 lg:px-8 lg:pt-20">
                <!-- Dark Interior Banner -->
                <div data-reveal="scale" class="relative overflow-hidden rounded-[32px] bg-navy-900 px-6 pb-32 pt-16 text-center sm:px-12 sm:pb-40 sm:pt-20">
                    <img
                        src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80"
                        alt="Ruang bersama hunian kos modern"
                        width="1600"
                        height="720"
                        loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover opacity-40"
                    >
                    <div class="absolute inset-0 bg-gradient-to-b from-navy-900/60 via-navy-900/70 to-navy-900/90"></div>

                    <div class="relative z-10 mx-auto max-w-2xl">
                        <span class="inline-block rounded-full border border-white/20 bg-white/10 px-4 py-1 text-[10px] font-bold uppercase tracking-widest text-slate-200 backdrop-blur-sm">
                            Ekosistem KosinAja Terintegrasi
                        </span>
                        <h2 class="mt-4 text-2xl font-extrabold leading-tight text-white sm:text-4xl">
                            Hunian nyaman hari ini,<br>
                            pengelolaan rapi setiap hari.
                        </h2>
                        <p class="mt-3 text-xs leading-relaxed text-slate-300 sm:text-sm">
                            Solusi terintegrasi yang menghubungkan pencari kos dengan pemilik kos modern.
                        </p>
                    </div>
                </div>

                <!-- 3 Overlapping Feature Cards -->
                <div class="relative z-20 mx-auto -mt-24 grid max-w-6xl grid-cols-1 gap-6 px-2 sm:-mt-28 sm:px-6 md:grid-cols-3">
                    <!-- Feature 1 -->
                    <article data-reveal style="--reveal-delay: 60ms;" class="flex flex-col justify-between rounded-3xl border border-slate-100 bg-white p-7 shadow-float transition duration-300 hover:-translate-y-1.5">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-navy-900">Cari &amp; Sewa Cepat</h3>
                            <p class="mt-2.5 text-xs leading-relaxed text-slate-500 sm:text-[13px]">
                                Filter lokasi akurat, foto kamar asli 100% terverifikasi, dan booking online tanpa perantara maupun biaya tersembunyi.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="#cari-kos" data-section-link="cari-kos" class="group inline-flex items-center gap-3 rounded-full bg-navy-900 py-1.5 pl-4 pr-1.5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span>Selengkapnya</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white transition group-hover:translate-x-0.5">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </article>

                    <!-- Feature 2 -->
                    <article data-reveal style="--reveal-delay: 150ms;" class="flex flex-col justify-between rounded-3xl border border-slate-100 bg-white p-7 shadow-float transition duration-300 hover:-translate-y-1.5">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="4" y="3" width="16" height="18" rx="2" />
                                    <path stroke-linecap="round" d="M8 7h8M8 11h8M8 15h5" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-navy-900">Kelola Kamar &amp; Tagihan</h3>
                            <p class="mt-2.5 text-xs leading-relaxed text-slate-500 sm:text-[13px]">
                                Kirim notifikasi WhatsApp otomatis ke penghuni, pantau jatuh tempo sewa, dan verifikasi bukti pembayaran dalam satu klik.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="#paket-pemilik" data-section-link="paket-pemilik" class="group inline-flex items-center gap-3 rounded-full bg-navy-900 py-1.5 pl-4 pr-1.5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span>Selengkapnya</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white transition group-hover:translate-x-0.5">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </article>

                    <!-- Feature 3 -->
                    <article data-reveal style="--reveal-delay: 240ms;" class="flex flex-col justify-between rounded-3xl border border-slate-100 bg-white p-7 shadow-float transition duration-300 hover:-translate-y-1.5">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-4m3 4v-6m3 6v-2M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="mt-5 text-lg font-extrabold text-navy-900">Kontrak &amp; Laporan Digital</h3>
                            <p class="mt-2.5 text-xs leading-relaxed text-slate-500 sm:text-[13px]">
                                Tanda tangan kontrak bulanan/tahunan secara digital serta rekap laporan arus kas bulanan real-time tanpa pembukuan manual.
                            </p>
                        </div>
                        <div class="mt-6">
                            <a href="#paket-pemilik" data-section-link="paket-pemilik" class="group inline-flex items-center gap-3 rounded-full bg-navy-900 py-1.5 pl-4 pr-1.5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span>Selengkapnya</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white transition group-hover:translate-x-0.5">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </article>
                </div>
            </section>

            <!-- ================= SECTION 3: TEMUKAN KOS SESUAI KEBUTUHANMU ================= -->
            <section id="cari-kos" data-nav-section="cari-kos" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
                <!-- Section Header -->
                <div data-reveal class="mx-auto max-w-2xl text-center">
                    <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-600">
                        Rekomendasi Pilihan
                    </p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
                        Temukan Kos Sesuai Kebutuhanmu
                    </h2>
                    <p class="mt-3 text-xs text-slate-500 sm:text-sm">
                        Pilihan kos terverifikasi dengan fasilitas lengkap dan akses strategis di berbagai kota.
                    </p>
                </div>

                <!-- Floating Pill Search & Filter Bar -->
                <form id="filterKosForm" data-reveal style="--reveal-delay: 80ms;" class="mx-auto mt-9 max-w-4xl rounded-3xl border border-slate-200/80 bg-white p-3 shadow-soft transition-shadow focus-within:ring-2 focus-within:ring-brand-600/20 md:rounded-full md:px-6 md:py-3">
                    <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12 md:gap-4">
                        <!-- Field 1: Lokasi -->
                        <div class="flex items-center gap-3 px-2 md:col-span-4">
                            <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <div class="w-full">
                                <label for="filterLokasi" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Lokasi / Kampus
                                </label>
                                <input
                                    id="filterLokasi"
                                    type="text"
                                    placeholder="Jakarta, Bandung, Jogja..."
                                    class="mt-0.5 w-full rounded-md border border-slate-200 px-2.5 py-1 text-xs font-semibold text-navy-900 placeholder-slate-400 transition focus:border-brand-600 focus:outline-none"
                                >
                            </div>
                        </div>

                        <!-- Field 2: Tipe Kos -->
                        <div class="flex items-center gap-3 border-slate-100 px-2 md:col-span-3 md:border-l md:pl-4">
                            <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2" />
                            </svg>
                            <div class="w-full">
                                <label for="filterTipe" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Tipe Kos
                                </label>
                                <select
                                    id="filterTipe"
                                    class="mt-0.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-navy-900 focus:border-brand-600 focus:outline-none"
                                >
                                    <option value="semua">Semua Tipe (Campur)</option>
                                    <option value="campur">Kos Campur</option>
                                    <option value="putri">Kos Putri</option>
                                    <option value="eksklusif">Kos Co-Living</option>
                                </select>
                            </div>
                        </div>

                        <!-- Field 3: Rentang Harga -->
                        <div class="flex items-center gap-3 border-slate-100 px-2 md:col-span-3 md:border-l md:pl-4">
                            <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <rect x="2" y="6" width="20" height="12" rx="2" />
                                <circle cx="12" cy="12" r="2.5" />
                            </svg>
                            <div class="w-full">
                                <label for="filterHarga" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    Rentang Harga
                                </label>
                                <select
                                    id="filterHarga"
                                    class="mt-0.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-navy-900 focus:border-brand-600 focus:outline-none"
                                >
                                    <option value="semua">Semua Harga (&lt; 3 Jt)</option>
                                    <option value="hemat">&lt; Rp 1.600.000</option>
                                    <option value="menengah">Rp 1.600.000 - 2.000.000</option>
                                    <option value="premium">&gt; Rp 2.000.000</option>
                                </select>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="md:col-span-2 md:text-right">
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-navy-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <circle cx="11" cy="11" r="7" />
                                        <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                                    </svg>
                                </span>
                                <span>Cari Kos</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- 3 Kos Listing Cards -->
                <div id="kosGrid" class="mt-10 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Card 1 -->
                    <article
                        data-kos-card
                        data-reveal
                        style="--reveal-delay: 80ms;"
                        data-lokasi="menteng jakarta pusat stasiun"
                        data-tipe="campur"
                        data-harga="2150000"
                        class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float"
                    >
                        <div class="relative overflow-hidden">
                            <img
                                src="https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80"
                                alt="Kamar Kos Urban Haven Menteng"
                                width="800"
                                height="520"
                                loading="lazy"
                                class="aspect-[16/10.5] w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                                <span class="rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600 shadow-sm">
                                    Kos Campur
                                </span>
                                <span class="rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-navy-900 shadow-sm">
                                    Sisa 3 Kamar
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <svg class="h-3.5 w-3.5 fill-brand-600 text-brand-600" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="font-extrabold text-navy-900">4.9</span>
                                        <span class="text-slate-400">(128 ulasan)</span>
                                    </div>
                                    <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-600">
                                        Terverifikasi
                                    </span>
                                </div>

                                <h3 class="mt-2.5 text-base font-extrabold text-navy-900 sm:text-lg">
                                    Kos Urban Haven Menteng
                                </h3>

                                <p class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                                    </svg>
                                    <span>Menteng, Jakarta Pusat (300m Stasiun)</span>
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-3.5 text-[11px] font-medium text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M5 12.55a11 11 0 0114.08 0M8.53 16.11a6 6 0 016.95 0M12 20h.01"/></svg>
                                        WiFi Cepat
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M12 3v18M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/></svg>
                                        AC
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M4 12h16v5a3 3 0 01-3 3H7a3 3 0 01-3-3v-5zM6 12V7a3 3 0 016 0"/></svg>
                                        K. Mandi Dalam
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 flex items-end justify-between border-t border-slate-100 pt-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</p>
                                    <p class="text-base font-extrabold text-navy-900">
                                        Rp 2.150.000<span class="text-xs font-medium text-slate-400">/bln</span>
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    data-open-detail="Kos Urban Haven Menteng|Menteng, Jakarta Pusat (300m Stasiun)|Rp 2.150.000/bln|WiFi Cepat, AC, Kamar Mandi Dalam, Meja Belajar, Akses 24 Jam"
                                    class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-3.5 pr-1.5 text-[11px] font-bold text-white transition hover:bg-slate-800"
                                >
                                    <span>Lihat Detail</span>
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Card 2 -->
                    <article
                        data-kos-card
                        data-reveal
                        style="--reveal-delay: 160ms;"
                        data-lokasi="dago atas bandung kampus itb"
                        data-tipe="putri"
                        data-harga="1650000"
                        class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float"
                    >
                        <div class="relative overflow-hidden">
                            <img
                                src="https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=800&q=80"
                                alt="Kamar Kost Putri Griya Asri Dago"
                                width="800"
                                height="520"
                                loading="lazy"
                                class="aspect-[16/10.5] w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                                <span class="rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600 shadow-sm">
                                    Kos Putri
                                </span>
                                <span class="rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-navy-900 shadow-sm">
                                    Sisa 2 Kamar
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <svg class="h-3.5 w-3.5 fill-brand-600 text-brand-600" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="font-extrabold text-navy-900">4.8</span>
                                        <span class="text-slate-400">(94 ulasan)</span>
                                    </div>
                                    <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-600">
                                        Terverifikasi
                                    </span>
                                </div>

                                <h3 class="mt-2.5 text-base font-extrabold text-navy-900 sm:text-lg">
                                    Kost Putri Griya Asri Dago
                                </h3>

                                <p class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                                    </svg>
                                    <span>Dago Atas, Bandung (5 Menit Kampus ITB)</span>
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-3.5 text-[11px] font-medium text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M5 12.55a11 11 0 0114.08 0M8.53 16.11a6 6 0 016.95 0M12 20h.01"/></svg>
                                        WiFi Cepat
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M4 12h16v5a3 3 0 01-3 3H7a3 3 0 01-3-3v-5zM6 12V7a3 3 0 016 0"/></svg>
                                        K. Mandi Dalam
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
                                        Dapur Bersama
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 flex items-end justify-between border-t border-slate-100 pt-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</p>
                                    <p class="text-base font-extrabold text-navy-900">
                                        Rp 1.650.000<span class="text-xs font-medium text-slate-400">/bln</span>
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    data-open-detail="Kost Putri Griya Asri Dago|Dago Atas, Bandung (5 Menit Kampus ITB)|Rp 1.650.000/bln|WiFi Cepat, Kamar Mandi Dalam, Water Heater, Dapur Bersama, CCTV 24 Jam"
                                    class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-3.5 pr-1.5 text-[11px] font-bold text-white transition hover:bg-slate-800"
                                >
                                    <span>Lihat Detail</span>
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Card 3 -->
                    <article
                        data-kos-card
                        data-reveal
                        style="--reveal-delay: 240ms;"
                        data-lokasi="pogung baru sleman yogyakarta jogja ugm"
                        data-tipe="eksklusif"
                        data-harga="1450000"
                        class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float"
                    >
                        <div class="relative overflow-hidden">
                            <img
                                src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80"
                                alt="Kamar Kost Co-Living Harmony Pogung"
                                width="800"
                                height="520"
                                loading="lazy"
                                class="aspect-[16/10.5] w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                                <span class="rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600 shadow-sm">
                                    Kos Co-Living
                                </span>
                                <span class="rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-navy-900 shadow-sm">
                                    Sisa 5 Kamar
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-xs">
                                        <svg class="h-3.5 w-3.5 fill-brand-600 text-brand-600" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="font-extrabold text-navy-900">4.9</span>
                                        <span class="text-slate-400">(156 ulasan)</span>
                                    </div>
                                    <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-brand-600">
                                        Populer
                                    </span>
                                </div>

                                <h3 class="mt-2.5 text-base font-extrabold text-navy-900 sm:text-lg">
                                    Kost Co-Living Harmony Pogung
                                </h3>

                                <p class="mt-1.5 flex items-center gap-1.5 text-xs text-slate-500">
                                    <svg class="h-3.5 w-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                                    </svg>
                                    <span>Pogung Baru, Sleman, Yogyakarta (Dekat UGM)</span>
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-3.5 text-[11px] font-medium text-slate-600">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path stroke-linecap="round" d="M8 20h8M12 16v4"/></svg>
                                        Meja Kerja
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M12 3v18M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/></svg>
                                        AC
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-3.5 w-3.5 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" d="M5 17h14v-5l-2-4H7l-2 4v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                                        Parkir Mobil
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 flex items-end justify-between border-t border-slate-100 pt-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</p>
                                    <p class="text-base font-extrabold text-navy-900">
                                        Rp 1.450.000<span class="text-xs font-medium text-slate-400">/bln</span>
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    data-open-detail="Kost Co-Living Harmony Pogung|Pogung Baru, Sleman, Yogyakarta (Dekat UGM)|Rp 1.450.000/bln|Full Furnished, Meja Kerja Ergonomis, AC, WiFi 100 Mbps, Parkir Mobil Luas"
                                    class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-3.5 pr-1.5 text-[11px] font-bold text-white transition hover:bg-slate-800"
                                >
                                    <span>Lihat Detail</span>
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Empty Filter State -->
                <div id="emptyFilterState" class="mt-8 hidden rounded-3xl border border-slate-200 bg-slate-50 p-10 text-center">
                    <p class="text-sm font-bold text-navy-900">Tidak ada kos yang cocok dengan filter pencarian Anda.</p>
                    <p class="mt-1 text-xs text-slate-500">Coba kata kunci lokasi lain atau reset filter untuk melihat semua rekomendasi kos.</p>
                    <button type="button" id="resetFilterBtn" class="mt-4 inline-flex items-center rounded-full bg-navy-900 px-5 py-2 text-xs font-bold text-white hover:bg-slate-800">
                        Tampilkan Semua Kos
                    </button>
                </div>
            </section>

            <!-- ================= SECTION 4: PRICING / PAKET MITRA ================= -->
            <section id="paket-pemilik" data-nav-section="paket-pemilik" class="border-t border-slate-100 py-16 lg:py-24">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <!-- Header -->
                    <div data-reveal class="mx-auto max-w-2xl text-center">
                        <span class="inline-block rounded-full bg-brand-50 px-4 py-1 text-[10px] font-extrabold uppercase tracking-widest text-brand-600">
                            Sistem Otomasi Properti
                        </span>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
                            Ingin Mengelola Kos Anda Sendiri?
                        </h2>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 sm:text-sm">
                            Pilih paket berlangganan SaaS untuk mengelola kamar, penghuni, tagihan otomatis, dan laporan keuangan secara digital.
                        </p>
                    </div>

                    <!-- 3 Pricing Tiers -->
                    <div class="mt-12 grid grid-cols-1 items-stretch gap-7 lg:grid-cols-3 lg:items-center">
                        <!-- Tier 1: Starter -->
                        <div data-reveal style="--reveal-delay: 60ms;" class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-7 shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float sm:p-8">
                            <div>
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 4l9 6.5V20a1 1 0 01-1 1H4a1 1 0 01-1-1v-9.5z" />
                                    </svg>
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-extrabold text-navy-900">Starter</h3>
                                    <span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">
                                        Maks. 15 Kamar
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Solusi dasar pemilik kos baru</p>

                                <div class="mt-5 flex items-baseline gap-1">
                                    <span class="text-3xl font-extrabold tracking-tight text-navy-900">Rp 99.000</span>
                                    <span class="text-xs font-medium text-slate-400">/bulan</span>
                                </div>

                                <ul class="mt-6 space-y-3.5 border-t border-slate-100 pt-6 text-xs text-slate-600">
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Pencatatan data kamar &amp; penghuni</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Pembuatan invoice tagihan otomatis via WhatsApp</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Manajemen kontrak sewa standar</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="/registrasi-mitra" data-page-transition class="mt-8 inline-flex w-full items-center justify-center gap-3 rounded-full bg-navy-900 py-3 px-5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span>Pilih Paket Starter</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>

                        <!-- Tier 2: Pro Mitra (Highlighted) -->
                        <div data-reveal="scale" style="--reveal-delay: 150ms;" class="relative flex flex-col justify-between rounded-3xl border-2 border-brand-600 bg-white p-7 shadow-float transition duration-300 hover:-translate-y-1.5 sm:p-8 lg:py-10">
                            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                                <span class="rounded-full bg-brand-600 px-4 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white shadow-sm">
                                    Paling Populer
                                </span>
                            </div>

                            <div>
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 9h4M10 13h4M10 17h4" />
                                    </svg>
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-extrabold text-navy-900">Pro Mitra</h3>
                                    <span class="rounded-full bg-brand-600 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                        Maks. 50 Kamar
                                    </span>
                                </div>
                                <p class="mt-1 text-xs font-semibold text-brand-600">Paling diminati juragan kos aktif</p>

                                <div class="mt-5 flex items-baseline gap-1">
                                    <span class="text-3xl font-extrabold tracking-tight text-navy-900">Rp 249.000</span>
                                    <span class="text-xs font-medium text-slate-400">/bulan</span>
                                </div>

                                <ul class="mt-6 space-y-3.5 border-t border-slate-100 pt-6 text-xs text-slate-600">
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span class="font-bold text-navy-900">Semua fitur Starter</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Verifikasi pembayaran otomatis (QRIS, Virtual Account, E-Wallet)</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Kontrak digital PDF &amp; tiket pengaduan penghuni</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Laporan keuangan &amp; analitik okupansi lengkap</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="/registrasi-mitra" data-page-transition class="mt-8 inline-flex w-full items-center justify-center gap-3 rounded-full bg-navy-900 py-3 px-5 text-xs font-bold text-white shadow-soft transition hover:bg-slate-800">
                                <span>Coba Gratis 14 Hari</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>

                        <!-- Tier 3: Enterprise -->
                        <div data-reveal style="--reveal-delay: 240ms;" class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-white p-7 shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float sm:p-8">
                            <div>
                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M4 21V8l6-3v16M14 21V4l6 3v14M7 11h1M7 15h1M17 10h1M17 14h1" />
                                    </svg>
                                </div>

                                <div class="mt-5 flex items-center justify-between gap-2">
                                    <h3 class="text-lg font-extrabold text-navy-900">Enterprise</h3>
                                    <span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">
                                        Unlimited Kamar
                                    </span>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">Untuk jaringan kos eksklusif &amp; co-living</p>

                                <div class="mt-5 flex items-baseline gap-1">
                                    <span class="text-3xl font-extrabold tracking-tight text-navy-900">Rp 599.000</span>
                                    <span class="text-xs font-medium text-slate-400">/bulan</span>
                                </div>

                                <ul class="mt-6 space-y-3.5 border-t border-slate-100 pt-6 text-xs text-slate-600">
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span class="font-bold text-navy-900">Semua fitur Pro Mitra</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Multi-cabang &amp; multi-admin pengelola kos</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Integrasi Smart Lock &amp; API Akuntansi Kustom</span>
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                        <span>Dedicated Account Manager &amp; Free Onboarding</span>
                                    </li>
                                </ul>
                            </div>

                            <a href="/registrasi-mitra" data-page-transition class="mt-8 inline-flex w-full items-center justify-center gap-3 rounded-full bg-navy-900 py-3 px-5 text-xs font-bold text-white transition hover:bg-slate-800">
                                <span>Hubungi Tim Sales</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- ================= FLOATING DARK ROUNDED FOOTER ================= -->
        <footer data-reveal class="mx-auto max-w-7xl px-4 pb-10 sm:px-6 lg:px-8">
            <div class="rounded-[32px] bg-navy-900 px-7 py-12 text-slate-300 sm:px-12 sm:py-14">
                <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
                    <!-- Col 1: Brand Info -->
                    <div class="lg:col-span-4">
                        <a href="#beranda" data-section-link="beranda" class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm transition hover:scale-105">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                            </svg>
                        </a>
                        <p class="mt-5 max-w-xs text-xs leading-relaxed text-slate-400">
                            Platform digital pencarian kos dan sistem otomasi properti di Indonesia. Menghadirkan pengalaman sewa yang aman, transparan, dan terintegrasi.
                        </p>
                    </div>

                    <!-- Col 2: Untuk Penghuni -->
                    <div class="lg:col-span-3">
                        <h3 class="text-[11px] font-extrabold uppercase tracking-widest text-white">
                            Untuk Penghuni
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-xs text-slate-400">
                            <li><a href="#cari-kos" data-section-link="cari-kos" class="transition hover:text-white">Cari Kamar Kos</a></li>
                            <li><a href="#keunggulan" data-section-link="keunggulan" class="transition hover:text-white">Jadwal Survei</a></li>
                            <li><a href="/login" data-page-transition class="transition hover:text-white">Masuk Penghuni</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Untuk Pemilik Kos -->
                    <div class="lg:col-span-3">
                        <h3 class="text-[11px] font-extrabold uppercase tracking-widest text-white">
                            Untuk Pemilik Kos
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-xs text-slate-400">
                            <li><a href="/registrasi-mitra" data-page-transition class="transition hover:text-white">Daftarkan Properti</a></li>
                            <li><a href="#keunggulan" data-section-link="keunggulan" class="transition hover:text-white">Fitur Kelola Kos</a></li>
                            <li><a href="#paket-pemilik" data-section-link="paket-pemilik" class="transition hover:text-white">Paket Langganan</a></li>
                        </ul>
                    </div>

                    <!-- Col 4: Hubungi Kami -->
                    <div class="lg:col-span-2">
                        <h3 class="text-[11px] font-extrabold uppercase tracking-widest text-white">
                            Hubungi Layanan Mitra
                        </h3>
                        <ul class="mt-4 space-y-2.5 text-xs text-slate-400">
                            <li><a href="mailto:halo@kosinaja.id" class="transition hover:text-white">halo@kosinaja.id</a></li>
                            <li><a href="#keunggulan" data-section-link="keunggulan" class="transition hover:text-white">Pusat Bantuan</a></li>
                            <li><span>Jakarta, Indonesia</span></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-7 text-[11px] text-slate-500 sm:flex-row">
                    <p>&copy; 2026 KosinAja Digital Platform. Hak cipta dilindungi.</p>
                    <div class="flex items-center gap-6">
                        <a href="#beranda" data-section-link="beranda" class="transition hover:text-slate-300">Privasi</a>
                        <a href="#beranda" data-section-link="beranda" class="transition hover:text-slate-300">Syarat &amp; Ketentuan</a>
                        <a href="#beranda" data-section-link="beranda" class="transition hover:text-slate-300">Keamanan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- ================= MODAL PREVIEW DETAIL KOS (FRONTEND ONLY) ================= -->
    <div id="detailModal" role="dialog" aria-modal="true" aria-labelledby="modalKosTitle" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/60 p-4 backdrop-blur-sm">
        <div id="detailModalCard" class="w-full max-w-md rounded-3xl bg-white p-6 shadow-float sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">
                        Detail Properti Kos
                    </span>
                    <h3 id="modalKosTitle" class="mt-2 text-lg font-extrabold text-navy-900"></h3>
                    <p id="modalKosLokasi" class="mt-1 text-xs text-slate-500"></p>
                </div>
                <button type="button" id="closeModalBtn" aria-label="Tutup detail kos" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200">
                    &times;
                </button>
            </div>

            <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Fasilitas Unggulan</p>
                <p id="modalKosFasilitas" class="mt-1 text-xs leading-relaxed text-slate-700"></p>
            </div>

            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</p>
                    <p id="modalKosHarga" class="text-base font-extrabold text-navy-900"></p>
                </div>
                <a href="/login" data-page-transition class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-2 pl-4 pr-2 text-xs font-bold text-white transition hover:bg-slate-800">
                    <span>Ajukan Sewa</span>
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>

    <!-- ================= FRONTEND NAVIGATION & ANIMATION SCRIPT ================= -->
    <script>
        (function () {
            const header = document.getElementById('mainHeader');
            const progressBar = document.getElementById('navProgressBar');
            const navPill = document.getElementById('navPillIndicator');
            const navItems = document.querySelectorAll('[data-nav-item]');
            const mobileNavItems = document.querySelectorAll('[data-mobile-nav]');
            const mobileBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileIconOpen = document.getElementById('mobileIconOpen');
            const mobileIconClose = document.getElementById('mobileIconClose');

            let activeSectionId = 'beranda';
            let isProgrammaticScroll = false;
            let scrollAnimationId = null;

            // 1. Page Enter Animation (termasuk saat kembali via tombol Back browser)
            function markPageReady() {
                document.body.classList.remove('page-leaving');
                requestAnimationFrame(function () {
                    document.body.classList.add('page-ready');
                });
            }
            window.addEventListener('pageshow', markPageReady);
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', markPageReady);
            } else {
                markPageReady();
            }

            // 2. Sticky Navbar Elevation on Scroll
            function updateHeaderScrollState() {
                if (!header) return;
                header.classList.toggle('is-scrolled', window.scrollY > 24);
            }
            window.addEventListener('scroll', updateHeaderScrollState, { passive: true });
            updateHeaderScrollState();

            // 3. Sliding Pill Indicator & Active Nav State
            function movePillTo(sectionId) {
                activeSectionId = sectionId;

                navItems.forEach(function (item) {
                    const isActive = item.getAttribute('data-nav-item') === sectionId;
                    item.classList.toggle('text-brand-600', isActive);
                    item.classList.toggle('font-bold', isActive);
                    item.classList.toggle('text-slate-600', !isActive);
                    item.classList.toggle('font-semibold', !isActive);

                    if (isActive && navPill) {
                        navPill.style.width = item.offsetWidth + 'px';
                        navPill.style.transform = 'translateX(' + item.offsetLeft + 'px)';
                        navPill.style.opacity = '1';
                    }
                });

                mobileNavItems.forEach(function (item) {
                    const isActive = item.getAttribute('data-mobile-nav') === sectionId;
                    item.classList.toggle('bg-brand-50', isActive);
                    item.classList.toggle('text-brand-600', isActive);
                    item.classList.toggle('text-slate-700', !isActive);
                });
            }

            window.addEventListener('resize', function () {
                movePillTo(activeSectionId);
            });
            window.addEventListener('load', function () {
                movePillTo(activeSectionId);
            });
            setTimeout(function () {
                movePillTo(activeSectionId);
            }, 60);

            // 4. Mobile Menu Toggle
            function closeMobileMenu() {
                if (!mobileMenu || !mobileBtn) return;
                mobileMenu.classList.remove('is-open');
                mobileBtn.setAttribute('aria-expanded', 'false');
                if (mobileIconOpen) mobileIconOpen.classList.remove('hidden');
                if (mobileIconClose) mobileIconClose.classList.add('hidden');
            }

            if (mobileBtn && mobileMenu) {
                mobileBtn.addEventListener('click', function () {
                    const willOpen = !mobileMenu.classList.contains('is-open');
                    mobileMenu.classList.toggle('is-open', willOpen);
                    mobileBtn.setAttribute('aria-expanded', String(willOpen));
                    if (mobileIconOpen) mobileIconOpen.classList.toggle('hidden', willOpen);
                    if (mobileIconClose) mobileIconClose.classList.toggle('hidden', !willOpen);
                });
            }

            // 5. Top Progress Bar Helper (cepat & responsif)
            function runTopProgressBar() {
                if (!progressBar) return;
                progressBar.style.transition = 'none';
                progressBar.style.width = '0%';
                progressBar.style.opacity = '1';

                requestAnimationFrame(function () {
                    progressBar.style.transition = 'width 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease';
                    progressBar.style.width = '100%';
                    setTimeout(function () {
                        progressBar.style.opacity = '0';
                    }, 260);
                });
            }

            // 6. Smooth Scroll Animation (selalu aktif di semua setting OS/browser)
            function easeInOutCubic(t) {
                return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
            }

            function getScrollTop() {
                return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
            }

            function animateScrollToSection(targetId, focusSearchInput) {
                const targetEl = document.getElementById(targetId);
                if (!targetEl) return;

                closeMobileMenu();
                movePillTo(targetId);
                runTopProgressBar();

                const headerOffset = targetId === 'beranda' ? 0 : 88;
                const startY = getScrollTop();
                const targetY = Math.max(0, targetEl.getBoundingClientRect().top + startY - headerOffset);
                const distance = targetY - startY;

                if (Math.abs(distance) < 4) {
                    if (focusSearchInput) {
                        const input = document.getElementById('filterLokasi');
                        if (input) input.focus();
                    }
                    return;
                }

                if (scrollAnimationId) {
                    cancelAnimationFrame(scrollAnimationId);
                }

                // Matikan CSS scroll-behavior sementara agar rAF mulus tanpa konflik
                document.documentElement.style.scrollBehavior = 'auto';
                isProgrammaticScroll = true;

                const duration = Math.min(900, Math.max(550, Math.abs(distance) * 0.38));
                let startTime = null;

                function step(timestamp) {
                    if (startTime === null) startTime = timestamp;
                    const elapsed = timestamp - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const eased = easeInOutCubic(progress);
                    const nextY = startY + distance * eased;

                    window.scrollTo(0, nextY);

                    if (progress < 1) {
                        scrollAnimationId = requestAnimationFrame(step);
                    } else {
                        window.scrollTo(0, targetY);
                        isProgrammaticScroll = false;
                        scrollAnimationId = null;
                        history.replaceState(null, '', '#' + targetId);
                        if (focusSearchInput) {
                            const input = document.getElementById('filterLokasi');
                            if (input) input.focus({ preventScroll: true });
                        }
                    }
                }

                scrollAnimationId = requestAnimationFrame(step);
            }

            document.querySelectorAll('[data-section-link]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    const targetId = link.getAttribute('data-section-link');
                    if (!targetId) return;
                    e.preventDefault();
                    const focusSearch = link.getAttribute('data-focus-search') === 'true';
                    animateScrollToSection(targetId, focusSearch);
                });
            });

            // 7. ScrollSpy otomatis saat user scroll manual
            const trackedSections = Array.from(document.querySelectorAll('[data-nav-section]'));
            function onScrollSpy() {
                if (isProgrammaticScroll) return;
                const probeY = window.scrollY + window.innerHeight * 0.32;
                let current = 'beranda';

                trackedSections.forEach(function (sec) {
                    const secTop = sec.getBoundingClientRect().top + window.scrollY;
                    if (secTop <= probeY) {
                        current = sec.getAttribute('data-nav-section') || current;
                    }
                });

                if (current !== activeSectionId) {
                    movePillTo(current);
                }
            }
            window.addEventListener('scroll', onScrollSpy, { passive: true });

            // 8. Animasi Transisi Pindah Halaman (ke /login, /registrasi-mitra, dll.)
            document.querySelectorAll('a[data-page-transition]').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    const href = link.getAttribute('href');
                    if (!href || href.startsWith('#') || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                        return;
                    }
                    e.preventDefault();
                    closeMobileMenu();
                    runTopProgressBar();

                    document.body.classList.add('page-leaving');
                    setTimeout(function () {
                        window.location.href = href;
                    }, 220);
                });
            });

            // 9. Scroll-Reveal Staggered Observer
            const revealElements = document.querySelectorAll('[data-reveal]');
            if ('IntersectionObserver' in window) {
                const revealObserver = new IntersectionObserver(function (entries, obs) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                revealElements.forEach(function (el) {
                    revealObserver.observe(el);
                });
            } else {
                revealElements.forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }

            // 10. Client-side Kos Search & Filter
            const filterForm = document.getElementById('filterKosForm');
            const inputLokasi = document.getElementById('filterLokasi');
            const selectTipe = document.getElementById('filterTipe');
            const selectHarga = document.getElementById('filterHarga');
            const cards = document.querySelectorAll('[data-kos-card]');
            const emptyState = document.getElementById('emptyFilterState');
            const resetBtn = document.getElementById('resetFilterBtn');

            function applyFilter() {
                const q = (inputLokasi.value || '').trim().toLowerCase();
                const tipe = selectTipe.value;
                const harga = selectHarga.value;
                let visibleCount = 0;

                cards.forEach(function (card) {
                    const cardLokasi = card.getAttribute('data-lokasi') || '';
                    const cardTipe = card.getAttribute('data-tipe') || '';
                    const cardHarga = parseInt(card.getAttribute('data-harga') || '0', 10);

                    const matchLokasi = !q || cardLokasi.includes(q);
                    const matchTipe = tipe === 'semua' || cardTipe === tipe;
                    let matchHarga = true;
                    if (harga === 'hemat') matchHarga = cardHarga < 1600000;
                    if (harga === 'menengah') matchHarga = cardHarga >= 1600000 && cardHarga <= 2000000;
                    if (harga === 'premium') matchHarga = cardHarga > 2000000;

                    if (matchLokasi && matchTipe && matchHarga) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            }

            if (filterForm) {
                filterForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    applyFilter();
                });
                selectTipe.addEventListener('change', applyFilter);
                selectHarga.addEventListener('change', applyFilter);
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    inputLokasi.value = '';
                    selectTipe.value = 'semua';
                    selectHarga.value = 'semua';
                    applyFilter();
                });
            }

            // 11. Animated Detail Preview Modal
            const modal = document.getElementById('detailModal');
            const closeBtn = document.getElementById('closeModalBtn');
            const titleEl = document.getElementById('modalKosTitle');
            const lokasiEl = document.getElementById('modalKosLokasi');
            const hargaEl = document.getElementById('modalKosHarga');
            const fasilitasEl = document.getElementById('modalKosFasilitas');

            document.querySelectorAll('[data-open-detail]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const parts = (btn.getAttribute('data-open-detail') || '').split('|');
                    titleEl.textContent = parts[0] || '';
                    lokasiEl.textContent = parts[1] || '';
                    hargaEl.textContent = parts[2] || '';
                    fasilitasEl.textContent = parts[3] || '';
                    modal.classList.add('is-open');
                });
            });

            function closeModal() {
                if (modal) modal.classList.remove('is-open');
            }

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });
        })();
    </script>
</body>
</html>
