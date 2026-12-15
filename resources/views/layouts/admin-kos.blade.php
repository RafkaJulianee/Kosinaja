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
        $akBookingDot = $akUser ? \App\Models\Booking::whereHas('kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu')->exists() : false;
        $akTagihanDot = $akUser ? \App\Models\Tagihan::whereHas('kontrakSewa.booking.kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu_verifikasi')->exists() : false;
        $akPengaduanDot = $akUser ? \App\Models\Pengaduan::whereHas('kontrakSewa.booking.kamar.kos', fn($q) => $q->where('id_admin_kos', $akUser->id_admin_kos))->where('status', 'menunggu_penanganan')->exists() : false;

        $dockItems = [
            ['label' => 'Dashboard', 'short' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => $activeMenu === 'dashboard', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>'],
            ['label' => 'Profil & Fasilitas Kos', 'short' => 'Profil Kos', 'href' => route('admin.profil'), 'active' => $activeMenu === 'profil', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>'],
            ['label' => 'Data Kamar', 'short' => 'Kamar', 'href' => route('admin.kamar.index'), 'active' => $activeMenu === 'kamar', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 17v-6a2 2 0 012-2h16a2 2 0 012 2v6M2 14h20M4 9V7a2 2 0 012-2h12a2 2 0 012 2v2"/></svg>'],
            ['label' => 'Booking & Penghuni', 'short' => 'Booking', 'href' => route('admin.booking.index'), 'active' => $activeMenu === 'booking', 'dot' => $akBookingDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/></svg>'],
            ['label' => 'Kontrak Sewa', 'short' => 'Kontrak', 'href' => route('admin.kontrak.index'), 'active' => $activeMenu === 'kontrak', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>'],
            ['label' => 'Tagihan & Verifikasi', 'short' => 'Tagihan', 'href' => route('admin.tagihan.index'), 'active' => $activeMenu === 'tagihan', 'dot' => $akTagihanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>'],
            ['label' => 'Pengaduan', 'short' => 'Keluhan', 'href' => route('admin.pengaduan.index'), 'active' => $activeMenu === 'pengaduan', 'dot' => $akPengaduanDot, 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>'],
            ['label' => 'Menu Lainnya', 'short' => 'Lainnya', 'action' => 'toggleSidebar(true)', 'active' => $activeMenu === 'notifikasi', 'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>'],
        ];
    @endphp

    <x-sidebar.admin-kos :active="$activeMenu" />

    <div class="flex-1 min-w-0 flex flex-col pb-24 lg:pb-0">
        @yield('content')
    </div>

    <x-ui.mobile-dock :items="$dockItems" />

    @yield('overlays')

    <x-ui.toast />

    <script src="{{ asset('js/app-shell.js') }}"></script>
@endsection
