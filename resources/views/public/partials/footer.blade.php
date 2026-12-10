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
                    <li><a href="{{ route('login') }}" data-page-transition class="transition hover:text-white">Masuk Penghuni</a></li>
                </ul>
            </div>

            <!-- Col 3: Untuk Pemilik Kos -->
            <div class="lg:col-span-3">
                <h3 class="text-[11px] font-extrabold uppercase tracking-widest text-white">
                    Untuk Pemilik Kos
                </h3>
                <ul class="mt-4 space-y-2.5 text-xs text-slate-400">
                    <li><a href="{{ route('login') }}" data-page-transition class="transition hover:text-white">Daftarkan Properti</a></li>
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
