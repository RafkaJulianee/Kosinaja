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
            <a href="{{ route('login') }}" data-page-transition class="group inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-1.5 pr-4 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">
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
