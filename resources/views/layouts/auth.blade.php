<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B1220">
    <title>@yield('title', 'Masuk - Kosin Aja | Portal Masuk Terpadu')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo/Logo Doang putih.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#161F33',
                            900: '#0C1222',
                            950: '#070B14',
                        },
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        }
                    }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-system.css') }}?v=1">
    @stack('styles')
</head>
<body class="min-h-screen bg-white text-navy-900 antialiased selection:bg-brand-600 selection:text-white">

    @yield('content')

    <script src="{{ asset('js/form-enhancer.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
