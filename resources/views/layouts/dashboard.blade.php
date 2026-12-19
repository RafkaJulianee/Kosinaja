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

    {{-- Browser Notification (Pop-up Notifikasi Perangkat) --}}
    <x-ui.browser-notify />

    {{-- Live Auto-Sync: perbarui data & badge sidebar otomatis tanpa refresh --}}
    <script>
    (function () {
        const POLL_INTERVAL_MS = 12000;
        let lastMainHash = '';

        function isUserBusy() {
            const active = document.activeElement;
            if (active && ['INPUT', 'TEXTAREA', 'SELECT'].includes(active.tagName)) {
                return true;
            }
            if (document.querySelector('.kosin-confirm-backdrop.is-open, .fixed.flex[role="dialog"], #bayarModal.flex, #invoice-modal.flex')) {
                return true;
            }
            return false;
        }

        async function syncLiveData() {
            if (document.hidden || isUserBusy()) return;

            const currentMain = document.querySelector('main, .main-wrapper');
            if (!currentMain || currentMain.hasAttribute('data-no-autosync')) return;
            // Jangan timpa halaman form create/edit
            if (currentMain.querySelector('form input[type="file"], form textarea, form input[name="nama"]')) return;

            try {
                const res = await fetch(window.location.href, {
                    headers: { 'X-Kosin-AutoSync': '1' },
                    credentials: 'same-origin',
                });
                if (!res.ok || res.redirected) return;

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');

                const nextMain = doc.querySelector('main, .main-wrapper');
                if (nextMain && nextMain.innerHTML !== currentMain.innerHTML) {
                    const nextHash = nextMain.innerHTML.length + ':' + nextMain.innerHTML.slice(0, 120);
                    if (nextHash !== lastMainHash) {
                        currentMain.innerHTML = nextMain.innerHTML;
                        lastMainHash = nextHash;
                    }
                }

                const currentNav = document.querySelector('aside nav, #sidebar nav');
                const nextNav = doc.querySelector('aside nav, #sidebar nav');
                if (currentNav && nextNav && nextNav.innerHTML !== currentNav.innerHTML) {
                    currentNav.innerHTML = nextNav.innerHTML;
                }
            } catch (e) {}
        }

        setInterval(syncLiveData, POLL_INTERVAL_MS);
    })();
    </script>

    {{-- Script khusus halaman: @push('scripts') ... @endpush --}}
    @stack('scripts')
</body>
</html>
