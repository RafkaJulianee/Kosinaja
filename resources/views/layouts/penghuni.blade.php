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
    <x-sidebar.penghuni :active="trim($__env->yieldContent('active_menu', 'beranda'))" />

    <div class="main-wrapper">
        @yield('content')
    </div>

    @yield('overlays')

    <x-penghuni.toast />

    <script src="{{ asset('js/penghuni.js') }}"></script>
@endsection
