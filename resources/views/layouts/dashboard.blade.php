<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kosin Aja')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo/Logo Doang putih.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Aset khusus layout role (CSS framework, stylesheet dasar) --}}
    @yield('head_assets')

    {{-- Style khusus halaman: @push('styles') ... @endpush --}}
    @stack('styles')
</head>
<body class="@yield('body_class')">

    {{-- Kerangka halaman (sidebar + area konten) dibangun oleh layout role --}}
    @yield('shell')

    {{-- Modal Konfirmasi Global Berdesain --}}
    <x-ui.confirm-modal />

    {{-- Script khusus halaman: @push('scripts') ... @endpush --}}
    @stack('scripts')
</body>
</html>
