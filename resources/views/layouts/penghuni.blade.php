@extends('layouts.dashboard')

{{--
    Layout Portal Penghuni.

    Cara pakai di halaman:
        @extends('layouts.penghuni')
        @section('title', 'Judul Halaman - Kosin Aja')
        @section('active_menu', 'beranda')     (kunci menu sidebar yang aktif)
        @section('content')
            <x-penghuni.topbar title="..." breadcrumb="..."> ...aksi... </x-penghuni.topbar>
            <main class="content"> ... </main>
        @endsection
        @push('styles') ... @endpush            (opsional: style khusus halaman)
        @push('scripts') ... @endpush           (opsional: script khusus halaman)
--}}

@section('head_assets')
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">
    <style>
        @media (max-width: 1023px) {
            .main-wrapper { padding-bottom: calc(96px + env(safe-area-inset-bottom)) !important; }
        }
    </style>
@endsection

@section('shell')
    @php
        $activeMenu = trim($__env->yieldContent('active_menu', 'beranda'));
        $pAuth = \Illuminate\Support\Facades\Auth::guard('penghuni')->user();
        $pBadges = $pAuth
            ? \Illuminate\Support\Facades\Cache::remember('kosin_badges_penghuni_' . $pAuth->id_penghuni, 15, fn () => [
                'tagihan' => \App\Models\Tagihan::whereHas('kontrakSewa.booking', fn($q) => $q->where('id_penghuni', $pAuth->id_penghuni))->whereIn('status', ['belum_bayar', 'terlambat'])->count(),
                'notif' => \App\Models\Notifikasi::where('id_penghuni', $pAuth->id_penghuni)->where('status', 'belum_dibaca')->count(),
            ])
            : ['tagihan' => 0, 'notif' => 0];
        $pTagihanDot = $pBadges['tagihan'] > 0;
        $pNotifDot = $pBadges['notif'] > 0;

        $dockItems = [
            ['label' => 'Beranda', 'short' => 'Beranda', 'href' => route('penghuni.beranda'), 'active' => $activeMenu === 'beranda', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/></svg>'],
            ['label' => 'Informasi Kamar', 'short' => 'Kamar', 'href' => route('penghuni.informasi-kamar'), 'active' => $activeMenu === 'informasi-kamar', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 17v-6a2 2 0 012-2h16a2 2 0 012 2v6M2 14h20M4 9V7a2 2 0 012-2h12a2 2 0 012 2v2"/></svg>'],
            ['label' => 'Kontrak Sewa', 'short' => 'Kontrak', 'href' => route('penghuni.kontrak-sewa'), 'active' => $activeMenu === 'kontrak-sewa', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>'],
            ['label' => 'Tagihan Sewa', 'short' => 'Tagihan', 'href' => route('penghuni.tagihan-sewa'), 'active' => $activeMenu === 'tagihan-sewa', 'dot' => $pTagihanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'],
            ['label' => 'Riwayat Pembayaran', 'short' => 'Riwayat', 'href' => route('penghuni.riwayat-pembayaran'), 'active' => $activeMenu === 'riwayat-pembayaran', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>'],
            ['label' => 'Pengaduan', 'short' => 'Keluhan', 'href' => route('penghuni.pengaduan'), 'active' => $activeMenu === 'pengaduan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>'],
            ['label' => 'Notifikasi', 'short' => 'Notif', 'href' => route('penghuni.notifikasi'), 'active' => $activeMenu === 'notifikasi', 'dot' => $pNotifDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>'],
            ['label' => 'Profil Saya', 'short' => 'Profil', 'href' => route('penghuni.profil'), 'active' => $activeMenu === 'profil', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'],
        ];
    @endphp

    <x-sidebar.penghuni :active="$activeMenu" />

    <div class="main-wrapper">
        @yield('content')
    </div>

    <x-ui.mobile-dock :items="$dockItems" />

    @yield('overlays')

    <x-penghuni.toast />

    @if ($pAuth)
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
                font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
                display: none;
                transition: all 0.25s ease;
            }
            .kosin-tour-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px; }
            .kosin-tour-step { font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #2563eb; }
            .kosin-tour-skip { background: none; border: none; font-size: 11px; font-weight: 600; color: #94a3b8; cursor: pointer; }
            .kosin-tour-title { margin: 0; font-size: 14px; font-weight: 800; color: #0f172a; }
            .kosin-tour-desc { margin: 6px 0 0; font-size: 12px; line-height: 1.55; color: #475569; }
            .kosin-tour-foot { margin-top: 16px; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
            .kosin-tour-prev { padding: 6px 12px; border-radius: 8px; border: 1px solid #e2e8f0; background: #fff; font-size: 12px; font-weight: 600; color: #475569; cursor: pointer; }
            .kosin-tour-next { padding: 6px 14px; border-radius: 8px; border: none; background: #0b1220; font-size: 12px; font-weight: 700; color: #fff; cursor: pointer; }
        </style>

        <div id="kosinPenghuniSpotlight" class="kosin-tour-spotlight"></div>
        <div id="kosinPenghuniTourCard" class="kosin-tour-card" role="dialog" aria-modal="true">
            <div class="kosin-tour-head">
                <span id="kosinPenghuniStep" class="kosin-tour-step">Langkah 1 / 7</span>
                <button type="button" onclick="endPenghuniTour()" class="kosin-tour-skip">Lewati</button>
            </div>
            <h4 id="kosinPenghuniTitle" class="kosin-tour-title"></h4>
            <p id="kosinPenghuniDesc" class="kosin-tour-desc"></p>
            <div class="kosin-tour-foot">
                <button type="button" id="kosinPenghuniPrev" onclick="stepPenghuniTour(-1)" class="kosin-tour-prev">Kembali</button>
                <button type="button" id="kosinPenghuniNext" onclick="stepPenghuniTour(1)" class="kosin-tour-next">Lanjut</button>
            </div>
        </div>

        <script>
        (function () {
            const storageKey = 'kosin_penghuni_tour_done_{{ $pAuth->id_penghuni }}';
            const steps = [
                {
                    href: @json(route('penghuni.beranda')),
                    title: '1. Beranda',
                    desc: 'Lihat ringkasan kamar aktif, status kontrak, tagihan belum lunas, dan pintasan aksi cepat.'
                },
                {
                    href: @json(route('penghuni.tagihan-sewa')),
                    title: '2. Tagihan Sewa',
                    desc: 'Lihat tagihan sewa bulanan dan bayar langsung atau unggah bukti pembayaran dari menu ini.'
                },
                {
                    href: @json(route('penghuni.pengaduan')),
                    title: '3. Pengaduan',
                    desc: 'Kirim laporan kerusakan atau keluhan kamar langsung ke pemilik kos.'
                },
                {
                    href: @json(route('penghuni.informasi-kamar')),
                    title: '4. Informasi Kamar & Ulasan',
                    desc: 'Cek detail kamar, fasilitas, peraturan kos, serta berikan rating bintang & ulasan Anda.'
                },
                {
                    href: @json(route('penghuni.riwayat-pembayaran')),
                    title: '5. Riwayat Pembayaran',
                    desc: 'Lacak seluruh catatan pembayaran yang sudah diverifikasi maupun yang sedang diproses.'
                },
                {
                    href: @json(route('penghuni.kontrak-sewa')),
                    title: '6. Kontrak Sewa',
                    desc: 'Pantau masa berlaku kontrak sewa Anda dan rincian biaya sewanya.'
                },
                {
                    href: @json(route('penghuni.notifikasi')),
                    title: '7. Notifikasi',
                    desc: 'Lihat semua pemberitahuan status booking, tagihan, dan tanggapan pengaduan.'
                },
                {
                    href: @json(route('penghuni.profil')),
                    title: '8. Profil Saya',
                    desc: 'Perbarui data diri, nomor WhatsApp, dan kata sandi akun Anda kapan saja.'
                }
            ];

            let currentIdx = 0;
            const spotlight = document.getElementById('kosinPenghuniSpotlight');
            const card = document.getElementById('kosinPenghuniTourCard');
            const stepEl = document.getElementById('kosinPenghuniStep');
            const titleEl = document.getElementById('kosinPenghuniTitle');
            const descEl = document.getElementById('kosinPenghuniDesc');
            const prevBtn = document.getElementById('kosinPenghuniPrev');
            const nextBtn = document.getElementById('kosinPenghuniNext');

            function findTarget(href) {
                if (window.innerWidth < 1024) {
                    return document.querySelector(`nav.kosin-mobile-dock a[href="${href}"]`)
                        || document.querySelector('.kosin-dock-menu-btn');
                }
                return document.querySelector(`aside nav a[href="${href}"], #sidebar nav a[href="${href}"]`);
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

            window.stepPenghuniTour = function (delta) {
                const next = currentIdx + delta;
                if (next >= steps.length) {
                    endPenghuniTour();
                    return;
                }
                if (next >= 0) {
                    currentIdx = next;
                    renderStep();
                }
            };

            window.endPenghuniTour = function () {
                spotlight.style.display = 'none';
                card.style.display = 'none';
                try { localStorage.setItem(storageKey, '1'); } catch (e) {}
            };

            window.startPenghuniTour = function () {
                currentIdx = 0;
                renderStep();
            };

            document.addEventListener('DOMContentLoaded', function () {
                const forceTour = new URLSearchParams(window.location.search).get('tour') === '1';
                let done = false;
                try { done = localStorage.getItem(storageKey) === '1'; } catch (e) {}
                if (forceTour || !done) {
                    setTimeout(window.startPenghuniTour, 450);
                }
            });
        })();
        </script>
    @endif

    <script src="{{ asset('js/penghuni.js') }}"></script>
@endsection
