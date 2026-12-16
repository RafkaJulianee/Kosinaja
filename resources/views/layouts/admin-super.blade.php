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
        $asPendingDot = \App\Models\PembayaranLangganan::where('status', 'menunggu_verifikasi')->exists();

        $dockItems = [
            ['label' => 'Dashboard', 'short' => 'Dashboard', 'href' => route('admin-super.dashboard'), 'active' => $activeMenu === 'dashboard', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>'],
            ['label' => 'Data Admin Kos', 'short' => 'Mitra Kos', 'href' => route('admin-super.admin-kos.index'), 'active' => $activeMenu === 'admin-kos', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14"/></svg>'],
            ['label' => 'Paket Berlangganan', 'short' => 'Paket', 'href' => route('admin-super.paket-langganan.index'), 'active' => $activeMenu === 'paket-langganan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9 4.5 9-4.5"/></svg>'],
            ['label' => 'Verifikasi Pembayaran', 'short' => 'Verifikasi', 'href' => route('admin-super.verifikasi-pembayaran.index'), 'active' => $activeMenu === 'verifikasi-pembayaran', 'dot' => $asPendingDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
            ['label' => 'Transaksi Langganan', 'short' => 'Transaksi', 'href' => route('admin-super.transaksi-langganan'), 'active' => $activeMenu === 'transaksi-langganan', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="5" width="18" height="14" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>'],
            ['label' => 'Menu Lainnya', 'short' => 'Lainnya', 'action' => 'toggleSidebar(true)', 'active' => in_array($activeMenu, ['notifikasi', 'pengaturan']), 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>'],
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
