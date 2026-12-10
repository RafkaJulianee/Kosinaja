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
    <x-sidebar.admin-kos :active="trim($__env->yieldContent('active_menu', 'dashboard'))" />

    <div class="flex-1 min-w-0 flex flex-col">
        @yield('content')
    </div>

    @yield('overlays')

    <x-ui.toast />

    <script src="{{ asset('js/app-shell.js') }}"></script>
@endsection
