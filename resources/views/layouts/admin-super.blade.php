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
    <x-sidebar.admin-super :active="trim($__env->yieldContent('active_menu', 'dashboard'))" />

    <div class="flex-1 min-w-0 flex flex-col">
        @yield('content')
    </div>

    @yield('overlays')

    <x-ui.toast />

    <script src="{{ asset('js/app-shell.js') }}"></script>
@endsection
