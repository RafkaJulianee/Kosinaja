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
        $pAuth = \Illuminate\Support\Facades\Auth::guard('penghuni')->user();
        $pTagihanDot = $pAuth ? \App\Models\Tagihan::whereHas('kontrakSewa.booking', fn($q) => $q->where('id_penghuni', $pAuth->id_penghuni))->whereIn('status', ['belum_bayar', 'terlambat'])->exists() : false;
        $pNotifDot = $pAuth ? \App\Models\Notifikasi::where('id_penghuni', $pAuth->id_penghuni)->where('status', 'belum_dibaca')->exists() : false;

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

    <script src="{{ asset('js/penghuni.js') }}"></script>
@endsection
