@extends('layouts.dashboard')

{{--
    Layout Portal Admin Super.

    Cara pakai di halaman:
        @extends('layouts.admin-super')
        @section('title', 'Judul Halaman - Kosin Aja')
        @section('active_menu', 'admin-kos')   (kunci menu sidebar yang aktif)
        @section('content')
            <x-admin-super.topbar title="..." eyebrow="..."> ...aksi kanan... </x-admin-super.topbar>
            <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto"> ... </main>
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
        $asBadges = \Illuminate\Support\Facades\Cache::remember('kosin_badges_admin_super', 15, function () {
            $hasPengaduanSistem = \Illuminate\Support\Facades\Cache::remember(
                'kosin_schema_tb_pengaduan_sistem',
                600,
                fn () => \Illuminate\Support\Facades\Schema::hasTable('tb_pengaduan_sistem')
            );

            return [
                'pending_langganan' => \App\Models\PembayaranLangganan::where('status', 'menunggu_verifikasi')->count(),
                'pending_mitra' => \App\Models\AdminKos::where('status_akun', 'pending')->count(),
                'pending_pengaduan' => $hasPengaduanSistem
                    ? \App\Models\PengaduanSistem::where('status', 'menunggu')->count()
                    : 0,
                'unread_notif' => \App\Models\Notifikasi::whereNotNull('id_admin_super')->where('status', 'belum_dibaca')->count(),
            ];
        });
        $asPendingDot = $asBadges['pending_langganan'] > 0;
        $asPendingMitraDot = $asBadges['pending_mitra'] > 0;
        $asPengaduanDot = $asBadges['pending_pengaduan'] > 0;
        $asNotifDot = $asBadges['unread_notif'] > 0;

        $dockItems = [
            ['label' => 'Dashboard', 'short' => 'Beranda', 'href' => route('admin-super.dashboard'), 'active' => $activeMenu === 'dashboard', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>'],
            ['label' => 'Data Admin Kos', 'short' => 'Mitra', 'href' => route('admin-super.admin-kos.index'), 'active' => $activeMenu === 'admin-kos', 'dot' => $asPendingMitraDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14"/></svg>'],
            ['label' => 'Paket Berlangganan', 'short' => 'Paket', 'href' => route('admin-super.paket-langganan.index'), 'active' => $activeMenu === 'paket-langganan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5"/></svg>'],
            ['label' => 'Verifikasi Pembayaran', 'short' => 'Verif', 'href' => route('admin-super.verifikasi-pembayaran.index'), 'active' => $activeMenu === 'verifikasi-pembayaran', 'dot' => $asPendingDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
            ['label' => 'Transaksi Langganan', 'short' => 'Transaksi', 'href' => route('admin-super.transaksi-langganan'), 'active' => $activeMenu === 'transaksi-langganan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="5" width="18" height="14" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
            ['label' => 'Laporan Keuangan', 'short' => 'Laporan', 'href' => route('admin-super.laporan-pendapatan'), 'active' => $activeMenu === 'laporan-keuangan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 14l4-4 4 3 5-6"/></svg>'],
            ['label' => 'Pengaduan Mitra', 'short' => 'Aduan', 'href' => route('admin-super.pengaduan.index'), 'active' => $activeMenu === 'pengaduan', 'dot' => $asPengaduanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>'],
            ['label' => 'Notifikasi', 'short' => 'Notif', 'href' => route('admin-super.notifikasi'), 'active' => $activeMenu === 'notifikasi', 'dot' => $asNotifDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>'],
            ['label' => 'Pengaturan Platform', 'short' => 'Atur', 'href' => route('admin-super.pengaturan-platform'), 'active' => $activeMenu === 'pengaturan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9c.26.6.77 1.02 1.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>'],
            ['label' => 'Profil Admin Super', 'short' => 'Profil', 'href' => route('admin-super.profil'), 'active' => $activeMenu === 'profil', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>'],
        ];
    @endphp

    <x-sidebar.admin-super :active="$activeMenu" />

    <div class="flex-1 min-w-0 flex flex-col pb-24 lg:pb-0">
        @yield('content')
    </div>

    <x-ui.mobile-dock :items="$dockItems" />

    @yield('overlays')

    <x-ui.toast />

    <script src="{{ asset('js/app-shell.js') }}"></script>
@endsection
