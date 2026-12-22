@extends('layouts.dashboard')

{{--
    Layout Portal Admin Kos.

    Cara pakai di halaman:
        @extends('layouts.admin-kos')
        @section('title', 'Judul Halaman - KosinAja')
        @section('active_menu', 'booking')     (kunci menu sidebar yang aktif)
        @section('content')
            <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">
                <x-admin-kos.page-header title="..." :breadcrumb="[...]"> ...aksi... </x-admin-kos.page-header>
                ...
            </main>
        @endsection
        @section('overlays') ...modal fixed... @endsection   (opsional)
        @push('styles') ... @endpush
        @push('scripts') ... @endpush
--}}

@section('body_class', 'min-h-screen flex bg-[#F4F6FA] text-slate-900 antialiased')

@section('head_assets')
    <x-ui.tailwind-config />
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
@endsection

@section('shell')
    @php
        $activeMenu = trim($__env->yieldContent('active_menu', 'dashboard'));
        $akUser = \Illuminate\Support\Facades\Auth::guard('admin_kos')->user();
        $akBadges = $akUser
            ? \Illuminate\Support\Facades\Cache::remember('kosin_badges_admin_kos_' . $akUser->id_admin_kos, 15, fn () => [
                'booking' => \App\Models\Booking::whereHas('kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu')->count(),
                'tagihan' => \App\Models\Tagihan::whereHas('kontrakSewa.booking.kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu_verifikasi')->count(),
                'pengaduan' => \App\Models\Pengaduan::whereHas('kontrakSewa.booking.kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu_penanganan')->count(),
                'notif' => \App\Models\Notifikasi::where('id_admin_kos', $akUser->id_admin_kos)->where('status', 'belum_dibaca')->count(),
            ])
            : ['booking' => 0, 'tagihan' => 0, 'pengaduan' => 0, 'notif' => 0];
        $akBookingDot = $akBadges['booking'] > 0;
        $akTagihanDot = $akBadges['tagihan'] > 0;
        $akPengaduanDot = $akBadges['pengaduan'] > 0;
        $akNotifDot = $akBadges['notif'] > 0;

        $dockItems = [
            ['label' => 'Dashboard', 'short' => 'Beranda', 'href' => route('admin.dashboard'), 'active' => $activeMenu === 'dashboard', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>'],
            ['label' => 'Profil & Fasilitas Kos', 'short' => 'Profil', 'href' => route('admin.profil'), 'active' => $activeMenu === 'profil', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>'],
            ['label' => 'Data Kamar', 'short' => 'Kamar', 'href' => route('admin.kamar.index'), 'active' => $activeMenu === 'kamar', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 17v-6a2 2 0 012-2h16a2 2 0 012 2v6M2 14h20M4 9V7a2 2 0 012-2h12a2 2 0 012 2v2"/></svg>'],
            ['label' => 'Booking & Penghuni', 'short' => 'Booking', 'href' => route('admin.booking.index'), 'active' => $activeMenu === 'booking', 'dot' => $akBookingDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/></svg>'],
            ['label' => 'Kontrak Sewa', 'short' => 'Kontrak', 'href' => route('admin.kontrak.index'), 'active' => $activeMenu === 'kontrak', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>'],
            ['label' => 'Tagihan & Verifikasi', 'short' => 'Tagihan', 'href' => route('admin.tagihan.index'), 'active' => $activeMenu === 'tagihan', 'dot' => $akTagihanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'],
            ['label' => 'Laporan Keuangan', 'short' => 'Laporan', 'href' => route('admin.laporan-keuangan.index'), 'active' => $activeMenu === 'laporan-keuangan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 3 5-6"/></svg>'],
            ['label' => 'Pengaduan', 'short' => 'Keluhan', 'href' => route('admin.pengaduan.index'), 'active' => $activeMenu === 'pengaduan', 'dot' => $akPengaduanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>'],
            ['label' => 'Pengaduan Website', 'short' => 'Web', 'href' => route('admin.pengaduan-sistem.index'), 'active' => $activeMenu === 'pengaduan-sistem', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>'],
            ['label' => 'Notifikasi', 'short' => 'Notif', 'href' => route('admin.notifikasi'), 'active' => $activeMenu === 'notifikasi', 'dot' => $akNotifDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>'],
            ['label' => 'Paket & Langganan', 'short' => 'Paket', 'href' => route('admin.langganan'), 'active' => $activeMenu === 'langganan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>'],
        ];
    @endphp

    <x-sidebar.admin-kos :active="$activeMenu" />

    <div class="flex-1 min-w-0 flex flex-col pb-24 lg:pb-0">
        @if ($akUser && ! $akUser->hasActiveSubscription())
            @php
                $akIsTrial = $akUser->isOnTrial();
                $akDaysLeft = $akUser->trialDaysRemaining();
                $akTrialDate = $akUser->effectiveTrialEndsAt()->translatedFormat('d M Y');
            @endphp
            <div class="{{ $akIsTrial ? 'bg-indigo-50/90 border-b border-indigo-200/80 text-indigo-900' : 'bg-rose-50 border-b border-rose-200 text-rose-900' }} px-4 sm:px-6 lg:px-7 py-2.5 text-xs flex flex-wrap items-center justify-between gap-2.5">
                <div class="flex items-center gap-2">
                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10.5px] font-bold {{ $akIsTrial ? 'bg-indigo-600 text-white' : 'bg-rose-600 text-white' }}">
                        {{ $akIsTrial ? 'Uji Coba 1 Bulan' : 'Uji Coba Berakhir' }}
                    </span>
                    <span class="font-medium">
                        @if ($akIsTrial)
                            Masa uji coba gratis Anda aktif (sisa <strong>{{ $akDaysLeft }} hari</strong> hingga {{ $akTrialDate }}).
                        @else
                            Masa uji coba 1 bulan telah berakhir ({{ $akTrialDate }}). Segera berlangganan agar akun tidak dinonaktifkan.
                        @endif
                    </span>
                </div>
                <a href="{{ route('admin.langganan') }}" class="inline-flex items-center gap-1 font-bold underline hover:opacity-80">
                    <span>Pilih Paket Langganan</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endif

        @yield('content')
    </div>

    <x-ui.mobile-dock :items="$dockItems" />

    @yield('overlays')

    <x-ui.toast />

    @if ($akUser)
        <style>
            .kosin-tour-spotlight {
                position: fixed;
                z-index: 9990;
                border-radius: 12px;
                box-shadow: 0 0 0 9999px rgba(11, 18, 32, 0.72), 0 0 0 3px #3b82f6;
                pointer-events: none;
                transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
                animation: kosinSpotlightPulse 1.6s ease-in-out infinite;
                display: none;
            }
            @keyframes kosinSpotlightPulse {
                0%, 100% { box-shadow: 0 0 0 9999px rgba(11, 18, 32, 0.72), 0 0 0 3px #3b82f6; }
                50% { box-shadow: 0 0 0 9999px rgba(11, 18, 32, 0.72), 0 0 0 6px rgba(59, 130, 246, 0.65); }
            }
            .kosin-tour-card {
                position: fixed;
                z-index: 9995;
                width: 300px;
                max-width: calc(100vw - 32px);
                background: #ffffff;
                border-radius: 16px;
                padding: 18px;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.35);
                border: 1px solid #e2e8f0;
                display: none;
                transition: all 0.25s ease;
            }
        </style>

        <div id="kosinTourSpotlight" class="kosin-tour-spotlight"></div>
        <div id="kosinTourCard" class="kosin-tour-card" role="dialog" aria-modal="true">
            <div class="flex items-center justify-between gap-2 mb-1.5">
                <span id="kosinTourStep" class="text-[10.5px] font-extrabold uppercase tracking-wider text-blue-600">Langkah 1 / 7</span>
                <button type="button" onclick="endAdminTour()" class="text-[11px] font-semibold text-slate-400 hover:text-slate-700 cursor-pointer">Lewati</button>
            </div>
            <h4 id="kosinTourTitle" class="text-sm font-extrabold text-slate-900"></h4>
            <p id="kosinTourDesc" class="mt-1 text-xs text-slate-600 leading-relaxed"></p>
            <div class="mt-4 flex items-center justify-between gap-2">
                <button type="button" id="kosinTourPrev" onclick="stepAdminTour(-1)" class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">Kembali</button>
                <button type="button" id="kosinTourNext" onclick="stepAdminTour(1)" class="px-3.5 py-1.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer">Lanjut</button>
            </div>
        </div>

        <script>
        (function () {
            const storageKey = 'kosin_admin_tour_done_{{ $akUser->id_admin_kos }}';
            const steps = [
                {
                    href: @json(route('admin.booking.index')),
                    title: '1. Booking & Penghuni',
                    desc: 'Setujui atau tolak pengajuan sewa masuk. Saat disetujui, akun penghuni aktif dan kontrak dibuat otomatis.'
                },
                {
                    href: @json(route('admin.tagihan.index')),
                    title: '2. Tagihan & Verifikasi',
                    desc: 'Buat tagihan sewa bulanan dan periksa bukti pembayaran yang diunggah oleh penghuni.'
                },
                {
                    href: @json(route('admin.pengaduan.index')),
                    title: '3. Pengaduan Penghuni',
                    desc: 'Terima laporan keluhan fasilitas dari penghuni dan perbarui status penanganannya.'
                },
                {
                    href: @json(route('admin.kamar.index')),
                    title: '4. Data Kamar',
                    desc: 'Tambahkan daftar kamar, harga sewa per bulan, dan foto kamar agar calon penghuni bisa langsung membooking.'
                },
                {
                    href: @json(route('admin.kontrak.index')),
                    title: '5. Kontrak Sewa',
                    desc: 'Lihat seluruh kontrak sewa aktif beserta tanggal mulai dan masa berakhirnya.'
                },
                {
                    href: @json(route('admin.laporan-keuangan.index')),
                    title: '6. Laporan Keuangan',
                    desc: 'Pantau rekap pemasukan sewa kos bulanan dan export laporan keuangan Anda.'
                },
                {
                    href: @json(route('admin.notifikasi')),
                    title: '7. Notifikasi',
                    desc: 'Lihat seluruh pemberitahuan booking, pembayaran, dan pengaduan terbaru.'
                },
                {
                    href: @json(route('admin.profil')),
                    title: '8. Profil & Fasilitas Kos',
                    desc: 'Atur foto kos, deskripsi, fasilitas, peraturan, deposit, dan titik Google Maps agar tampil maksimal di katalog.'
                },
                {
                    href: @json(route('admin.langganan')),
                    title: '9. Paket & Langganan',
                    desc: 'Akun Anda gratis uji coba 1 bulan. Pilih paket berlangganan di sini sebelum masa uji coba berakhir.'
                },
                {
                    href: @json(route('admin.pengaduan-sistem.index')),
                    title: '10. Pengaduan Website',
                    desc: 'Laporkan kendala teknis atau bug website langsung ke Super Admin Kosin Aja.'
                }
            ];

            let currentIdx = 0;
            const spotlight = document.getElementById('kosinTourSpotlight');
            const card = document.getElementById('kosinTourCard');
            const stepEl = document.getElementById('kosinTourStep');
            const titleEl = document.getElementById('kosinTourTitle');
            const descEl = document.getElementById('kosinTourDesc');
            const prevBtn = document.getElementById('kosinTourPrev');
            const nextBtn = document.getElementById('kosinTourNext');

            function findTarget(href) {
                if (window.innerWidth < 1024) {
                    return document.querySelector(`nav.kosin-mobile-dock a[href="${href}"]`)
                        || document.querySelector('.kosin-dock-menu-btn');
                }
                return document.querySelector(`#sidebar nav a[href="${href}"]`);
            }

            function renderStep() {
                const s = steps[currentIdx];
                const target = findTarget(s.href);
                let rect = null;
                if (target) {
                    target.scrollIntoView({ inline: 'center', block: 'nearest' });
                    rect = target.getBoundingClientRect();
                    spotlight.style.display = 'block';
                    spotlight.style.top = (rect.top - 4) + 'px';
                    spotlight.style.left = (rect.left - 4) + 'px';
                    spotlight.style.width = (rect.width + 8) + 'px';
                    spotlight.style.height = (rect.height + 8) + 'px';
                } else {
                    spotlight.style.display = 'none';
                }

                card.style.display = 'block';
                if (window.innerWidth < 1024) {
                    card.style.top = 'auto';
                    card.style.bottom = '96px';
                    card.style.left = '50%';
                    card.style.transform = 'translateX(-50%)';
                    card.style.width = 'calc(100vw - 24px)';
                    card.style.maxWidth = '340px';
                } else {
                    card.style.bottom = 'auto';
                    card.style.transform = 'none';
                    card.style.width = '320px';
                    card.style.maxWidth = '320px';
                    const cardLeft = rect ? Math.min(window.innerWidth - 340, rect.right + 18) : 260;
                    const cardTop = rect ? Math.min(window.innerHeight - 220, Math.max(16, rect.top - 10)) : 80;
                    card.style.left = (cardLeft > 16 ? cardLeft : 16) + 'px';
                    card.style.top = cardTop + 'px';
                }

                stepEl.textContent = `Langkah ${currentIdx + 1} / ${steps.length}`;
                titleEl.textContent = s.title;
                descEl.textContent = s.desc;
                prevBtn.style.visibility = currentIdx === 0 ? 'hidden' : 'visible';
                nextBtn.textContent = currentIdx === steps.length - 1 ? 'Selesai' : 'Lanjut';
            }

            window.stepAdminTour = function (delta) {
                const next = currentIdx + delta;
                if (next >= steps.length) {
                    endAdminTour();
                    return;
                }
                if (next >= 0) {
                    currentIdx = next;
                    renderStep();
                }
            };

            window.endAdminTour = function () {
                spotlight.style.display = 'none';
                card.style.display = 'none';
                try { localStorage.setItem(storageKey, '1'); } catch (e) {}
            };

            window.startAdminTour = function () {
                currentIdx = 0;
                renderStep();
            };

            document.addEventListener('DOMContentLoaded', function () {
                const forceTour = new URLSearchParams(window.location.search).get('tour') === '1';
                let done = false;
                try { done = localStorage.getItem(storageKey) === '1'; } catch (e) {}
                if (forceTour || !done) {
                    setTimeout(window.startAdminTour, 450);
                }
            });
        })();
        </script>
    @endif

    <script src="{{ asset('js/app-shell.js') }}"></script>
@endsection
