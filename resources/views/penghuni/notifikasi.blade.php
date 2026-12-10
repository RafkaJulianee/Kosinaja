<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi & Pemberitahuan - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .breadcrumb-current { color: var(--blue); font-weight: 700; }

        .notif-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .filter-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        .tab-btn {
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .tab-btn:hover { background: #f1f5f9; color: var(--text-primary); }
        .tab-btn.active { background: #f1f5f9; color: var(--text-primary); font-weight: 700; }

        .search-wrap { position: relative; width: 260px; max-width: 100%; }
        .search-wrap svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--text-light); pointer-events: none; }

        .search-input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12px;
            color: var(--text-primary);
            outline: none;
            transition: var(--transition);
        }

        .search-input:focus { background: #ffffff; border-color: var(--blue); }

        .notif-list { display: flex; flex-direction: column; gap: 12px; }

        .notif-item {
            border: 1px solid var(--border-soft);
            background: #fafcff;
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            transition: var(--transition);
        }

        .notif-item.unread {
            background: #ffffff;
            border-color: #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .notif-item:hover { border-color: #cbd5e1; }
        .notif-left { display: flex; align-items: flex-start; gap: 14px; flex: 1; }

        .notif-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .notif-item.unread .notif-icon-box {
            background: var(--blue-soft);
            border-color: var(--blue-badge-bg);
            color: var(--blue);
        }

        .notif-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px; }
        .notif-title { font-size: 13.5px; font-weight: 700; color: var(--text-primary); }
        .notif-item.unread .notif-title { font-weight: 800; }

        .notif-pill { font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 6px; }
        .pill-unread { background: var(--blue-soft); color: var(--blue); }
        .pill-approved { background: var(--green-soft); color: var(--green); }
        .pill-read { background: #f1f5f9; color: var(--text-muted); }

        .notif-desc { font-size: 12.5px; color: var(--text-secondary); line-height: 1.45; margin-bottom: 6px; }
        .notif-time { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; color: var(--text-muted); }

        .notif-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 13px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .notif-action-btn:hover { background: var(--bg-dark); border-color: var(--bg-dark); color: #ffffff; }
        .empty-state { display: none; text-align: center; padding: 36px 16px; font-size: 13px; color: var(--text-muted); }

        @media (max-width: 680px) {
            .notif-item { flex-direction: column; align-items: flex-start; }
            .notif-action-btn { width: 100%; justify-content: center; }
            .search-wrap { width: 100%; }
        }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'notifikasi'])

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-toggle-btn" onclick="toggleSidebar(true)" aria-label="Buka Sidebar">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <div class="breadcrumb">
                        <a href="{{ route('penghuni.beranda') }}">Beranda</a>
                        <span>&gt;</span>
                        <span class="breadcrumb-current">Notifikasi</span>
                    </div>
                    <h1 class="topbar-title">Notifikasi &amp; Pemberitahuan</h1>
                </div>
            </div>

            <button type="button" class="btn-outline-top" onclick="markAllRead()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 13l3 3 7-7M3 13l3 3"/>
                </svg>
                <span>Tandai Semua Dibaca</span>
            </button>
        </header>

        <main class="content">
            <section class="card-surface">
                <div class="notif-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="tab-btn active" onclick="setNotifTab('all', this)">Semua Notifikasi (<span id="countAll">4</span>)</button>
                        <button type="button" class="tab-btn" onclick="setNotifTab('unread', this)">Belum Dibaca (<span id="countUnread">2</span>)</button>
                        <button type="button" class="tab-btn" onclick="setNotifTab('read', this)">Sudah Dibaca (<span id="countRead">2</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="notifSearchInput" type="text" class="search-input" placeholder="Cari pemberitahuan..." oninput="filterNotifications()">
                    </div>
                </div>

                <div class="notif-list">
                    <article class="notif-item unread" data-read="false" data-search="tagihan sewa bulan desember 2026 terbit tgh-2026-085 kamar b-11">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M16 12h4"/></svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Tagihan Sewa Bulan Desember 2026 Terbit</span>
                                    <span class="notif-pill pill-unread js-status-pill">Belum Dibaca</span>
                                </div>
                                <p class="notif-desc">Tagihan #TGH-2026-085 sebesar Rp 1.200.000 untuk Kamar B-11 jatuh tempo pada 05 Des 2026.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>01 Des 2026 &bull; 07:00 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.tagihan-sewa') }}" class="notif-action-btn" onclick="markSingleRead(this)">
                            <span>Bayar Sekarang</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <article class="notif-item unread" data-read="false" data-search="pengajuan booking kamar b-11 disetujui kontrak ktr-2026-021">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pengajuan Booking Kamar B-11 Disetujui</span>
                                    <span class="notif-pill pill-approved js-status-pill">Hasil Pengajuan</span>
                                </div>
                                <p class="notif-desc">Admin Kos Melati Residence telah menyetujui pengajuan sewa Anda. Kontrak #KTR-2026-021 kini aktif.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>30 Nov 2026 &bull; 15:20 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.kontrak-sewa') }}" class="notif-action-btn" onclick="markSingleRead(this)">
                            <span>Lihat Kontrak</span>
                        </a>
                    </article>

                    <article class="notif-item" data-read="true" data-search="pengaduan adu-2026-011 selesai ditangani lampu kamar mandi redup">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pengaduan #ADU-2026-011 Telah Selesai Ditangani</span>
                                    <span class="notif-pill pill-read js-status-pill">Sudah Dibaca</span>
                                </div>
                                <p class="notif-desc">Laporan Lampu Kamar Mandi Redup telah selesai diperbaiki oleh pengelola Kos Melati Residence.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>19 Nov 2026 &bull; 11:00 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.pengaduan') }}" class="notif-action-btn">
                            <span>Detail Laporan</span>
                        </a>
                    </article>

                    <article class="notif-item" data-read="true" data-search="pembayaran qris dana pay-s-2026-019 diverifikasi november 2026 lunas">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pembayaran QRIS DANA #PAY-S-2026-019 Diverifikasi</span>
                                    <span class="notif-pill pill-read js-status-pill">Sudah Dibaca</span>
                                </div>
                                <p class="notif-desc">Pembayaran sewa bulan November 2026 sebesar Rp 1.200.000 telah disetujui dan berstatus Lunas.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    <span>04 Nov 2026 &bull; 13:05 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.riwayat-pembayaran') }}" class="notif-action-btn">
                            <span>Lihat Kwitansi</span>
                        </a>
                    </article>

                    <div id="emptyNotifState" class="empty-state">
                        Tidak ada pemberitahuan yang sesuai dengan filter atau pencarian.
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script src="{{ asset('js/penghuni.js') }}"></script>
    <script>
        let currentTab = 'all';

        function setNotifTab(tab, btn) {
            currentTab = tab;
            document.querySelectorAll('.tab-btn').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterNotifications();
        }

        function filterNotifications() {
            const query = document.getElementById('notifSearchInput').value.trim().toLowerCase();
            const items = document.querySelectorAll('.notif-item');
            let visibleCount = 0;

            items.forEach((item) => {
                const isRead = item.getAttribute('data-read') === 'true';
                const searchText = item.getAttribute('data-search') || '';
                const okTab = currentTab === 'all' || (currentTab === 'unread' && !isRead) || (currentTab === 'read' && isRead);
                const okSearch = !query || searchText.includes(query);

                const show = okTab && okSearch;
                item.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('emptyNotifState').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function updateCounters() {
            const items = document.querySelectorAll('.notif-item');
            let unread = 0;
            let read = 0;

            items.forEach((item) => {
                if (item.getAttribute('data-read') === 'true') read++;
                else unread++;
            });

            document.getElementById('countAll').textContent = items.length;
            document.getElementById('countUnread').textContent = unread;
            document.getElementById('countRead').textContent = read;

            const badge = document.getElementById('sidebarNotifBadge');
            if (badge) {
                badge.style.display = unread === 0 ? 'none' : 'inline-flex';
                badge.textContent = unread;
            }
        }

        function markSingleRead(el) {
            const item = el.closest('.notif-item');
            if (!item || item.getAttribute('data-read') === 'true') return;
            item.setAttribute('data-read', 'true');
            item.classList.remove('unread');
            const pill = item.querySelector('.js-status-pill');
            if (pill) {
                pill.className = 'notif-pill pill-read js-status-pill';
                pill.textContent = 'Sudah Dibaca';
            }
            updateCounters();
        }

        function markAllRead() {
            document.querySelectorAll('.notif-item').forEach((item) => {
                item.setAttribute('data-read', 'true');
                item.classList.remove('unread');
                const pill = item.querySelector('.js-status-pill');
                if (pill) {
                    pill.className = 'notif-pill pill-read js-status-pill';
                    pill.textContent = 'Sudah Dibaca';
                }
            });
            updateCounters();
            filterNotifications();
            showToast('Semua notifikasi telah ditandai sudah dibaca');
        }
    </script>
</body>
</html>
