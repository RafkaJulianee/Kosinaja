<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B1120">
    <title>@yield('title', 'KosinAja - Temukan Kos Nyaman & Kelola Properti Lebih Mudah')</title>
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
                            800: '#111827',
                            900: '#0B1120',
                            950: '#070B14',
                        },
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        }
                    },
                    boxShadow: {
                        'soft': '0 14px 40px -12px rgba(15, 23, 42, 0.08)',
                        'float': '0 20px 50px -15px rgba(15, 23, 42, 0.14)',
                        'card': '0 10px 30px -10px rgba(15, 23, 42, 0.07)',
                    }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-system.css') }}?v=1">
    <style>
        html, body { max-width: 100%; overflow-x: clip; -webkit-tap-highlight-color: transparent; }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-brand-600 selection:text-white">

    @yield('content')

    <script src="{{ asset('js/landing.js') }}"></script>
    <script src="{{ asset('js/form-enhancer.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
