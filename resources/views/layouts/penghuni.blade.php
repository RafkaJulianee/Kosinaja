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
@endsection

@section('shell')
    @php
        $activeMenu = trim($__env->yieldContent('active_menu', 'beranda'));
    @endphp

    <x-sidebar.penghuni :active="$activeMenu" />

    <div class="main-wrapper">
        @yield('content')
    </div>

    {{-- Mobile Bottom Navigation Bar (<= 960px) --}}
    <nav class="mobile-bottom-nav" aria-label="Navigasi Cepat Mobile">
        <a href="{{ route('penghuni.beranda') }}" class="mobile-nav-item {{ $activeMenu === 'beranda' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span>Beranda</span>
        </a>

        <a href="{{ route('penghuni.informasi-kamar') }}" class="mobile-nav-item {{ $activeMenu === 'informasi-kamar' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Kamar</span>
        </a>

        <a href="{{ route('penghuni.tagihan-sewa') }}" class="mobile-nav-item {{ $activeMenu === 'tagihan-sewa' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
            <span>Tagihan</span>
        </a>

        <a href="{{ route('penghuni.pengaduan') }}" class="mobile-nav-item {{ $activeMenu === 'pengaduan' ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
            </svg>
            <span>Keluhan</span>
        </a>

        <button type="button" onclick="toggleSidebar(true)" class="mobile-nav-item {{ in_array($activeMenu, ['kontrak-sewa', 'riwayat-pembayaran', 'notifikasi', 'profil']) ? 'active' : '' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span>Lainnya</span>
        </button>
    </nav>

    @yield('overlays')

    <x-penghuni.toast />

    <script src="{{ asset('js/penghuni.js') }}"></script>
@endsection
