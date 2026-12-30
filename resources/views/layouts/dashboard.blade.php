<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B1220">
    <title>@yield('title', 'Kosin Aja')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo/Logo Doang putih.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Aset khusus layout role (CSS framework, stylesheet dasar) --}}
    @yield('head_assets')

    {{-- Style khusus halaman: @push('styles') ... @endpush --}}
    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/mobile-system.css') }}?v=4">

    <style>
        html, body {
            max-width: 100%;
            overflow-x: clip;
            -webkit-tap-highlight-color: transparent;
        }
        @media (max-width: 1023px) {
            body {
                overscroll-behavior-y: contain;
            }
            .overflow-x-auto {
                -webkit-overflow-scrolling: touch;
            }
            input, select, textarea {
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="@yield('body_class')">

    {{-- Kerangka halaman (sidebar + area konten) dibangun oleh layout role --}}
    @yield('shell')

    {{-- Modal Konfirmasi Global Berdesain --}}
    <x-ui.confirm-modal />

    {{-- Browser Notification (Pop-up Notifikasi Perangkat) --}}
    <x-ui.browser-notify />

    <script src="{{ asset('js/form-enhancer.js') }}?v=1" defer></script>

    {{-- Live Auto-Sync: perbarui data & badge sidebar otomatis tanpa refresh --}}
    <script>
    (function () {
        const POLL_INTERVAL_MS = 60000;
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

    {{-- Auto Pagination untuk seluruh tabel (otomatis 10 data per halaman) --}}
    <style>
        .kosin-auto-pager {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
            background: #ffffff;
        }
        .kosin-auto-pager-btns {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
        }
        .kosin-pager-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .kosin-pager-btn:hover:not(:disabled) {
            background: #f1f5f9;
        }
        .kosin-pager-btn.is-active {
            background: #0b1220;
            border-color: #0b1220;
            color: #ffffff;
        }
        .kosin-pager-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }
    </style>
    <script>
    (function () {
        const PER_PAGE = 10;

        function initTablePagination(table) {
            if (table.hasAttribute('data-no-paginate') || table.dataset.kosinPaged === '1') return;
            const tbody = table.querySelector('tbody');
            if (!tbody) return;
            const rows = Array.from(tbody.querySelectorAll(':scope > tr')).filter((tr) => !tr.querySelector('td[colspan]'));
            if (rows.length <= PER_PAGE) return;

            const section = table.closest('section, .card-surface, .table-wrap, div.overflow-x-auto')?.parentElement || table.parentElement;
            if (section && section.querySelector('nav[role="navigation"], .pagination, .kosin-auto-pager')) return;

            table.dataset.kosinPaged = '1';
            let currentPage = 1;
            const totalPages = Math.ceil(rows.length / PER_PAGE);

            const pager = document.createElement('div');
            pager.className = 'kosin-auto-pager';

            const host = table.closest('.overflow-x-auto') || table;
            host.insertAdjacentElement('afterend', pager);

            function render() {
                const start = (currentPage - 1) * PER_PAGE;
                const end = start + PER_PAGE;
                rows.forEach((tr, idx) => {
                    tr.style.display = (idx >= start && idx < end) ? '' : 'none';
                });

                const shownEnd = Math.min(end, rows.length);
                let html = `<span>Menampilkan <strong>${start + 1}–${shownEnd}</strong> dari <strong>${rows.length}</strong> data</span>`;
                html += `<div class="kosin-auto-pager-btns">`;
                html += `<button type="button" class="kosin-pager-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>`;
                for (let p = 1; p <= totalPages; p++) {
                    html += `<button type="button" class="kosin-pager-btn ${p === currentPage ? 'is-active' : ''}" data-page="${p}">${p}</button>`;
                }
                html += `<button type="button" class="kosin-pager-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>`;
                html += `</div>`;
                pager.innerHTML = html;

                pager.querySelectorAll('.kosin-pager-btn').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const target = Number(btn.dataset.page);
                        if (target >= 1 && target <= totalPages) {
                            currentPage = target;
                            render();
                        }
                    });
                });
            }

            render();
        }

        function runAutoPagination() {
            document.querySelectorAll('table').forEach(initTablePagination);
        }

        document.addEventListener('DOMContentLoaded', runAutoPagination);
    })();
    </script>

    {{-- Script khusus halaman: @push('scripts') ... @endpush --}}
    @stack('scripts')
</body>
</html>
