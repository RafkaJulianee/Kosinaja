<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi & Pemberitahuan - Kosin Aja</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f4f7fb;
            --bg-surface: #ffffff;
            --bg-dark: #0b1120;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --border: #e5e7eb;
            --border-soft: #f1f5f9;
            --blue: #2563eb;
            --blue-soft: #eff6ff;
            --blue-badge-bg: #dbeafe;
            --green: #059669;
            --green-soft: #ecfdf5;
            --green-border: #bbf7d0;
            --red: #dc2626;
            --red-soft: #fee2e2;
            --sidebar-w: 236px;
            --radius-card: 16px;
            --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04);
            --transition: all 0.18s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
            cursor: pointer;
            border: none;
            background: none;
        }

        /* ==================== MOBILE BACKDROP ==================== */
        .mobile-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 40;
            display: none;
        }
        .mobile-backdrop.show {
            display: block;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-w);
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px 14px;
            z-index: 50;
            transition: transform 0.24s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 4px 6px 16px;
        }

        .brand-text {
            font-size: 16px;
            font-weight: 800;
            line-height: 1.05;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            text-align: left;
        }

        .brand-pill {
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 10px;
            font-weight: 700;
            line-height: 1.2;
            padding: 5px 10px;
            border-radius: 8px;
            text-align: left;
        }

        .room-mini-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 12px;
            margin-bottom: 16px;
            background: #ffffff;
        }

        .room-mini-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .pill-active-resident {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .nav-item-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-item svg {
            width: 16px;
            height: 16px;
            color: var(--text-light);
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: #f8fafc;
            color: var(--text-primary);
        }

        .nav-item:hover svg {
            color: var(--text-primary);
        }

        .nav-item.active {
            background: var(--bg-dark);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-item.active svg {
            color: #ffffff;
        }

        .nav-count-red {
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 6px;
            background: var(--red-soft);
            color: var(--red);
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-count-blue {
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--blue);
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-bottom {
            padding-top: 12px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .profile-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 6px;
        }

        .avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f1f5f9;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 11px;
            font-weight: 800;
        }

        .profile-mini-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .profile-mini-room {
            font-size: 11px;
            color: var(--text-muted);
        }

        .btn-keluar {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-keluar:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ==================== MAIN WRAPPER ==================== */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-toggle-btn {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 1px solid var(--border);
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        .breadcrumb a:hover {
            color: var(--blue);
        }

        .breadcrumb-current {
            color: var(--blue);
            font-weight: 700;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .btn-outline-top {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-primary);
            transition: var(--transition);
        }

        .btn-outline-top:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ==================== CONTENT ==================== */
        .content {
            padding: 22px 28px 32px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
        }

        .notif-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 22px;
            box-shadow: var(--shadow-card);
        }

        .notif-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .filter-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .tab-btn:hover {
            background: #f1f5f9;
            color: var(--text-primary);
        }

        .tab-btn.active {
            background: #f1f5f9;
            color: var(--text-primary);
            font-weight: 700;
        }

        .search-wrap {
            position: relative;
            width: 260px;
            max-width: 100%;
        }

        .search-wrap svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            pointer-events: none;
        }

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

        .search-input:focus {
            background: #ffffff;
            border-color: var(--blue);
        }

        /* ==================== NOTIFICATION LIST ==================== */
        .notif-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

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

        .notif-item:hover {
            border-color: #cbd5e1;
        }

        .notif-left {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            flex: 1;
        }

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

        .notif-title-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .notif-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .notif-item.unread .notif-title {
            font-weight: 800;
        }

        .notif-pill {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .pill-unread {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .pill-approved {
            background: var(--green-soft);
            color: var(--green);
        }

        .pill-read {
            background: #f1f5f9;
            color: var(--text-muted);
        }

        .notif-desc {
            font-size: 12.5px;
            color: var(--text-secondary);
            line-height: 1.45;
            margin-bottom: 6px;
        }

        .notif-time {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            color: var(--text-muted);
        }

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

        .notif-action-btn:hover {
            background: var(--bg-dark);
            border-color: var(--bg-dark);
            color: #ffffff;
        }

        .empty-state {
            display: none;
            text-align: center;
            padding: 36px 16px;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--bg-dark);
            color: #ffffff;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.25);
            display: none;
            align-items: center;
            gap: 8px;
            z-index: 200;
        }

        .toast.show {
            display: flex;
            animation: popUp 0.18s ease-out;
        }

        @keyframes popUp {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 960px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }
            .mobile-toggle-btn {
                display: inline-flex;
            }
        }

        @media (max-width: 680px) {
            .topbar {
                padding: 12px 16px;
                flex-wrap: wrap;
            }
            .content {
                padding: 16px;
            }
            .notif-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .notif-action-btn {
                width: 100%;
                justify-content: center;
            }
            .search-wrap {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Mobile Backdrop -->
    <div id="mobileBackdrop" class="mobile-backdrop" onclick="toggleSidebar(false)"></div>

    <!-- ==================== SIDEBAR ==================== -->
    <aside id="sidebar" class="sidebar">
        <div>
            <!-- Brand Header -->
            <div class="sidebar-brand">
                <div class="brand-text">Kosin<br>Aja</div>
                <div class="brand-pill">Portal<br>Penghuni</div>
            </div>

            <!-- Room Info Box -->
            <a href="{{ route('penghuni.informasi-kamar') }}" class="room-mini-card" style="display:block;" title="Lihat Informasi Kamar">
                <div class="room-mini-title">Kamar B-11 &bull; Kos Melati</div>
                <span class="pill-active-resident">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Penghuni Aktif</span>
                </span>
            </a>

            <!-- Menu Navigation -->
            <nav class="nav-list">
                <a href="{{ route('penghuni.beranda') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                        <span>Beranda</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.informasi-kamar') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2m4-4V7a2 2 0 012-2h6a2 2 0 012 2v2"/>
                        </svg>
                        <span>Informasi Kamar</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.kontrak-sewa') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Kontrak Sewa</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.tagihan-sewa') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span>Tagihan Sewa</span>
                    </span>
                    <span class="nav-count-red">1</span>
                </a>

                <a href="{{ route('penghuni.riwayat-pembayaran') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Riwayat Pembayaran</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.pengaduan') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                        </svg>
                        <span>Pengaduan</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.notifikasi') }}" class="nav-item active">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Notifikasi</span>
                    </span>
                    <span id="sidebarNotifBadge" class="nav-count-blue">2</span>
                </a>

                <a href="{{ route('penghuni.profil') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profil Saya</span>
                    </span>
                </a>
            </nav>
        </div>

        <!-- Bottom Profile & Logout -->
        <div class="sidebar-bottom">
            <a href="{{ route('penghuni.profil') }}" class="profile-mini">
                <div class="avatar-circle">RP</div>
                <div>
                    <div class="profile-mini-name">Raka Pratama</div>
                    <div class="profile-mini-room">Kamar B-11 &bull; Melati</div>
                </div>
            </a>

            <button type="button" class="btn-keluar" onclick="showToast('Simulasi keluar dari Portal Penghuni')">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="main-wrapper">

        <!-- TOP HEADER -->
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

        <!-- MAIN BODY -->
        <main class="content">
            <section class="notif-card">

                <!-- Toolbar -->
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

                <!-- Notifications List -->
                <div class="notif-list">
                    <!-- Item 1: Unread -->
                    <article class="notif-item unread" data-read="false" data-search="tagihan sewa bulan desember 2026 terbit tgh-2026-085 kamar b-11">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="6" width="20" height="12" rx="2"/>
                                    <path d="M16 12h4"/>
                                </svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Tagihan Sewa Bulan Desember 2026 Terbit</span>
                                    <span class="notif-pill pill-unread js-status-pill">Belum Dibaca</span>
                                </div>
                                <p class="notif-desc">Tagihan #TGH-2026-085 sebesar Rp 1.200.000 untuk Kamar B-11 jatuh tempo pada 05 Des 2026.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    <span>01 Des 2026 &bull; 07:00 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.tagihan-sewa') }}" class="notif-action-btn" onclick="markSingleRead(this)">
                            <span>Bayar Sekarang</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>

                    <!-- Item 2: Unread -->
                    <article class="notif-item unread" data-read="false" data-search="pengajuan booking kamar b-11 disetujui kontrak ktr-2026-021">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pengajuan Booking Kamar B-11 Disetujui</span>
                                    <span class="notif-pill pill-approved js-status-pill">Hasil Pengajuan</span>
                                </div>
                                <p class="notif-desc">Admin Kos Melati Residence telah menyetujui pengajuan sewa Anda. Kontrak #KTR-2026-021 kini aktif.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    <span>30 Nov 2026 &bull; 15:20 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.kontrak-sewa') }}" class="notif-action-btn" onclick="markSingleRead(this)">
                            <span>Lihat Kontrak</span>
                        </a>
                    </article>

                    <!-- Item 3: Read -->
                    <article class="notif-item" data-read="true" data-search="pengaduan adu-2026-011 selesai ditangani lampu kamar mandi redup">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                                </svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pengaduan #ADU-2026-011 Telah Selesai Ditangani</span>
                                    <span class="notif-pill pill-read js-status-pill">Sudah Dibaca</span>
                                </div>
                                <p class="notif-desc">Laporan Lampu Kamar Mandi Redup telah selesai diperbaiki oleh pengelola Kos Melati Residence.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    <span>19 Nov 2026 &bull; 11:00 WIB</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('penghuni.pengaduan') }}" class="notif-action-btn">
                            <span>Detail Laporan</span>
                        </a>
                    </article>

                    <!-- Item 4: Read -->
                    <article class="notif-item" data-read="true" data-search="pembayaran qris dana pay-s-2026-019 diverifikasi november 2026 lunas">
                        <div class="notif-left">
                            <span class="notif-icon-box">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <div>
                                <div class="notif-title-row">
                                    <span class="notif-title">Pembayaran QRIS DANA #PAY-S-2026-019 Diverifikasi</span>
                                    <span class="notif-pill pill-read js-status-pill">Sudah Dibaca</span>
                                </div>
                                <p class="notif-desc">Pembayaran sewa bulan November 2026 sebesar Rp 1.200.000 telah disetujui dan berstatus Lunas.</p>
                                <div class="notif-time">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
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

    <!-- TOAST -->
    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        let currentTab = 'all';

        function toggleSidebar(show) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobileBackdrop');
            if (show) {
                sidebar.classList.add('open');
                backdrop.classList.add('show');
            } else {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            }
        }

        function setNotifTab(tab, btn) {
            currentTab = tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterNotifications();
        }

        function filterNotifications() {
            const query = document.getElementById('notifSearchInput').value.trim().toLowerCase();
            const items = document.querySelectorAll('.notif-item');
            let visibleCount = 0;

            items.forEach(item => {
                const isRead = item.getAttribute('data-read') === 'true';
                const searchText = item.getAttribute('data-search') || '';
                const okTab =
                    currentTab === 'all' ||
                    (currentTab === 'unread' && !isRead) ||
                    (currentTab === 'read' && isRead);
                const okSearch = !query || searchText.includes(query);

                if (okTab && okSearch) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            document.getElementById('emptyNotifState').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        function updateCounters() {
            const items = document.querySelectorAll('.notif-item');
            let unread = 0;
            let read = 0;
            items.forEach(item => {
                if (item.getAttribute('data-read') === 'true') read++;
                else unread++;
            });

            document.getElementById('countAll').textContent = items.length;
            document.getElementById('countUnread').textContent = unread;
            document.getElementById('countRead').textContent = read;

            const badge = document.getElementById('sidebarNotifBadge');
            if (badge) {
                if (unread === 0) {
                    badge.style.display = 'none';
                } else {
                    badge.style.display = 'inline-flex';
                    badge.textContent = unread;
                }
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
            document.querySelectorAll('.notif-item').forEach(item => {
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

        let toastTimer;
        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toastText').textContent = msg;
            toast.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
    </script>
</body>
</html>
