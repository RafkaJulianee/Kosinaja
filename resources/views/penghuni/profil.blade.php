<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengelola Profil Penghuni - Kosin Aja</title>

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
            --shadow-modal: 0 24px 48px rgba(15, 23, 42, 0.24);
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
            background: #f8fafc;
        }

        .room-mini-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 3px;
        }

        .room-mini-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .pill-active-mini {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
        }

        .room-mini-sub {
            font-size: 11px;
            color: var(--text-muted);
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
            border-radius: 6px;
            background: var(--blue-badge-bg);
            color: var(--blue);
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
            background: var(--bg-dark);
            color: #ffffff;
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
            color: var(--text-secondary);
            font-weight: 600;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        /* ==================== CONTENT ==================== */
        .content {
            padding: 20px 28px 34px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .subaction-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .subaction-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .btn-dark-save {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-dark-save:hover {
            background: #1e293b;
        }

        /* 2-COLUMN PROFILE GRID */
        .profile-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.35fr;
            gap: 20px;
            align-items: start;
        }

        .card-surface {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 22px;
            box-shadow: var(--shadow-card);
        }

        /* ==================== LEFT CARD: SUMMARY ==================== */
        .profile-hero {
            text-align: center;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
            margin-bottom: 14px;
        }

        .avatar-square-wrap {
            position: relative;
            width: 64px;
            height: 64px;
            margin: 4px auto 12px;
        }

        .avatar-square {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: -0.02em;
        }

        .avatar-verified-dot {
            position: absolute;
            right: -4px;
            bottom: -4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--blue);
            color: #ffffff;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-hero-name {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .profile-hero-id {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .pill-account-active {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-badge-bg);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .summary-kv-list {
            display: flex;
            flex-direction: column;
        }

        .summary-kv-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-soft);
            font-size: 12.5px;
        }

        .summary-kv-row:last-child {
            border-bottom: none;
        }

        .summary-kv-left {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .summary-kv-left svg {
            color: var(--text-light);
            flex-shrink: 0;
        }

        .summary-kv-val {
            font-weight: 700;
            color: var(--text-primary);
            text-align: right;
        }

        .summary-kv-link {
            font-weight: 700;
            color: var(--blue);
        }

        .summary-kv-link:hover {
            text-decoration: underline;
        }

        .legal-name-note {
            margin-top: 14px;
            background: #f5f8ff;
            border: 1px solid #e4ecfd;
            border-radius: 12px;
            padding: 13px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .legal-name-note svg {
            color: var(--blue);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .legal-note-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .legal-note-desc {
            font-size: 11.5px;
            line-height: 1.5;
            color: var(--text-secondary);
        }

        /* ==================== RIGHT CARD: EDIT FORM ==================== */
        .section-heading {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .section-sub {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.45;
            margin-bottom: 16px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .field-group {
            margin-bottom: 14px;
        }

        .field-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .field-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .field-hint-muted {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .field-hint-blue {
            font-size: 11px;
            font-weight: 700;
            color: var(--blue);
        }

        .field-hint-green {
            font-size: 11px;
            font-weight: 700;
            color: var(--green);
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-left-icon {
            position: absolute;
            left: 12px;
            color: var(--text-light);
            pointer-events: none;
            display: flex;
        }

        .input-right-btn {
            position: absolute;
            right: 10px;
            color: var(--text-muted);
            display: flex;
            padding: 4px;
            border-radius: 6px;
        }

        .input-right-btn:hover {
            color: var(--text-primary);
            background: #e2e8f0;
        }

        .field-control {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-primary);
            outline: none;
            transition: var(--transition);
        }

        .field-control.has-right-btn {
            padding-right: 38px;
        }

        .field-control:focus {
            background: #ffffff;
            border-color: var(--blue);
        }

        .field-control[readonly] {
            background: #f1f5f9;
            color: var(--text-secondary);
            cursor: default;
        }

        .form-divider {
            height: 1px;
            background: var(--border-soft);
            margin: 18px 0 18px;
        }

        .password-hint-box {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .password-hint-box svg {
            color: var(--blue);
            flex-shrink: 0;
        }

        .form-actions-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border-soft);
        }

        .btn-cancel {
            padding: 9px 16px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: #f8fafc;
        }

        .btn-primary-dark {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 9px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary-dark:hover {
            background: #1e293b;
        }

        /* ==================== MODALS ==================== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 100;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 18px;
            width: 100%;
            max-width: 480px;
            box-shadow: var(--shadow-modal);
            overflow: hidden;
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

        .modal-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .modal-subtitle {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .modal-close:hover {
            background: #f1f5f9;
            color: var(--text-primary);
        }

        .modal-body {
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .field-input {
            width: 100%;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-primary);
            outline: none;
        }

        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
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

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1080px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }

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
            }
            .content {
                padding: 16px;
            }
            .form-grid-2 {
                grid-template-columns: 1fr;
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
            <div class="room-mini-card">
                <div class="room-mini-header">
                    <span class="room-mini-title">Kamar B-11</span>
                    <span class="pill-active-mini">
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Aktif</span>
                    </span>
                </div>
                <div class="room-mini-sub">Kos Melati Residence</div>
            </div>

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

                <a href="{{ route('penghuni.notifikasi') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span>Notifikasi</span>
                    </span>
                    <span id="sidebarNotifBadge" class="nav-count-blue">2</span>
                </a>

                <a href="{{ route('penghuni.profil') }}" class="nav-item active">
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
            <div class="profile-mini">
                <div class="avatar-circle">RP</div>
                <div>
                    <div class="profile-mini-name">Raka Pratama</div>
                    <div class="profile-mini-room">Kamar B-11 &bull; Melati</div>
                </div>
            </div>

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
                        <span class="breadcrumb-current">Profil Saya</span>
                    </div>
                    <h1 class="topbar-title">Mengelola Profil Penghuni</h1>
                </div>
            </div>

            <button type="button" class="avatar-circle" onclick="showToast('Akun aktif: Raka Pratama (#PGH-021)')" title="Profil Penghuni">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </button>
        </header>

        <!-- MAIN BODY -->
        <main class="content">

            <!-- Subaction Row -->
            <div class="subaction-bar">
                <div class="subaction-label">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10a2.5 2.5 0 100-5 2.5 2.5 0 000 5zm-4.5 7.5a5.5 5.5 0 019 0"/>
                    </svg>
                    <span>Informasi Akun &amp; Kredensial Penghuni Aktif</span>
                </div>

                <button type="button" class="btn-dark-save" onclick="document.getElementById('profileForm').requestSubmit()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h11l3 3v13a2 2 0 01-2 2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-8H7v8M7 3v4h8"/>
                    </svg>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>

            <!-- 2-COLUMN PROFILE GRID -->
            <div class="profile-grid">

                <!-- LEFT CARD: PROFILE SUMMARY -->
                <section class="card-surface">
                    <div class="profile-hero">
                        <div class="avatar-square-wrap">
                            <div class="avatar-square">RP</div>
                            <span class="avatar-verified-dot" title="Akun Terverifikasi">
                                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                        </div>
                        <div class="profile-hero-name">Raka Pratama</div>
                        <div class="profile-hero-id">ID Penghuni: #PGH-021</div>
                        <span class="pill-account-active">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Status Akun: Aktif</span>
                        </span>
                    </div>

                    <div class="summary-kv-list">
                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                                </svg>
                                <span>Properti Kos</span>
                            </span>
                            <span class="summary-kv-val">Kos Melati Residence</span>
                        </div>

                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2"/>
                                </svg>
                                <span>Unit Kamar Aktif</span>
                            </span>
                            <span class="summary-kv-val">Kamar B-11</span>
                        </div>

                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                                <span>Nomor Kontrak</span>
                            </span>
                            <a href="{{ route('penghuni.kontrak-sewa') }}" class="summary-kv-link">#KTR-2026-021</a>
                        </div>

                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                </svg>
                                <span>Masa Sewa</span>
                            </span>
                            <span class="summary-kv-val">05 Des 2026 &ndash; 05 Jan 2027</span>
                        </div>
                    </div>

                    <div class="legal-name-note">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 16v-4M12 8h.01"/>
                        </svg>
                        <div>
                            <div class="legal-note-title">Perubahan Nama Legal</div>
                            <div class="legal-note-desc">Untuk perubahan identitas resmi sesuai KTP, silakan hubungi pengelola via <button type="button" style="color:var(--blue);font-weight:700;text-decoration:underline;" onclick="openModal('complaintModal')">menu Pengaduan</button>.</div>
                        </div>
                    </div>
                </section>

                <!-- RIGHT CARD: ACCOUNT & SECURITY FORM -->
                <section class="card-surface">
                    <form id="profileForm" onsubmit="saveProfile(event)">
                        <h2 class="section-heading">Informasi Pribadi &amp; Keamanan Akun</h2>
                        <p class="section-sub">Perbarui data kontak aktif Anda untuk keperluan kontrak sewa dan notifikasi tagihan.</p>

                        <div class="field-group">
                            <div class="field-label-row">
                                <label class="field-label" for="namaLengkap">Nama Lengkap</label>
                                <span class="field-hint-muted">Sesuai KTP</span>
                            </div>
                            <div class="input-icon-wrap">
                                <span class="input-left-icon">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <circle cx="9" cy="12" r="2"/>
                                        <path stroke-linecap="round" d="M14 10h4M14 14h3"/>
                                    </svg>
                                </span>
                                <input id="namaLengkap" type="text" class="field-control" value="Raka Pratama" readonly onclick="showToast('Hubungi pengelola via Pengaduan untuk perubahan nama legal')">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="emailInput">Alamat Email</label>
                                    <span class="field-hint-blue">Terverifikasi</span>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                                        </svg>
                                    </span>
                                    <input id="emailInput" type="email" class="field-control" value="raka.p@gmail.com" required>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="phoneInput">Nomor HP / WhatsApp</label>
                                    <span class="field-hint-green">Aktif</span>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </span>
                                    <input id="phoneInput" type="tel" class="field-control" value="0857-2211-8899" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-divider"></div>

                        <h2 class="section-heading">Ubah Kata Sandi (Opsional)</h2>
                        <p class="section-sub">Biarkan bidang kata sandi tetap kosong bila Anda tidak bermaksud memperbaruinya.</p>

                        <div class="form-grid-2">
                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="newPassword">Password Baru</label>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="5" y="11" width="14" height="10" rx="2"/>
                                            <path stroke-linecap="round" d="M8 11V7a4 4 0 118 0v4"/>
                                        </svg>
                                    </span>
                                    <input id="newPassword" type="password" class="field-control has-right-btn" placeholder="Kosongkan jika tidak diubah">
                                    <button type="button" class="input-right-btn" onclick="togglePassword('newPassword')" aria-label="Tampilkan Password">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="confirmPassword">Konfirmasi Password Baru</label>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2 2"/>
                                        </svg>
                                    </span>
                                    <input id="confirmPassword" type="password" class="field-control has-right-btn" placeholder="Ulangi password baru">
                                    <button type="button" class="input-right-btn" onclick="togglePassword('confirmPassword')" aria-label="Tampilkan Konfirmasi Password">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="password-hint-box">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Gunakan minimal 8 karakter dengan perpaduan huruf, angka, dan simbol.</span>
                        </div>

                        <div class="form-actions-footer">
                            <button type="button" class="btn-cancel" onclick="resetProfileForm()">Batal</button>
                            <button type="submit" class="btn-primary-dark">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
                </section>

            </div>
        </main>
    </div>

    <!-- ==================== MODAL: PENGADUAN ==================== -->
    <div id="complaintModal" class="modal-overlay" onclick="handleBackdropClose(event, 'complaintModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Ajukan Pengaduan &amp; Laporan Kerusakan</div>
                    <div class="modal-subtitle">Kamar B-11 &bull; Kos Melati Residence</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('complaintModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="complaintForm" onsubmit="submitComplaint(event)">
                <div class="modal-body">
                    <div>
                        <label class="field-label" for="pengaduanJudul">Judul Pengaduan</label>
                        <input id="pengaduanJudul" type="text" class="field-input" placeholder="Contoh: Permohonan Perubahan Nama Legal / Kerusakan" required>
                    </div>
                    <div>
                        <label class="field-label" for="pengaduanDetail">Deskripsi Detail</label>
                        <textarea id="pengaduanDetail" rows="3" class="field-input" placeholder="Tuliskan detail pengaduan atau permohonan Anda..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('complaintModal')">Batal</button>
                    <button type="submit" class="btn-primary-dark">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: NOTIFIKASI ==================== -->
    <div id="notificationModal" class="modal-overlay" onclick="handleBackdropClose(event, 'notificationModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Notifikasi Penghuni</div>
                    <div class="modal-subtitle">Pemberitahuan tagihan dan informasi Kos Melati Residence.</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('notificationModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="background:#f5f8ff;border:1px solid #e4ecfd;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:12.5px;font-weight:700;margin-bottom:3px;">Tagihan Sewa Desember 2026</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);">Tagihan sebesar Rp 1.200.000 jatuh tempo pada 05 Desember 2026.</div>
                </div>
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:12px;padding:12px 14px;">
                    <div style="font-size:12.5px;font-weight:700;margin-bottom:3px;">Kontrak Digital #KTR-2026-021 Aktif</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);">Masa sewa aktif berlaku hingga 05 Januari 2027.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('notificationModal')">Tutup</button>
                <button type="button" class="btn-primary-dark" onclick="markAllNotificationsRead()">Tandai Semua Dibaca</button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        const initialEmail = 'raka.p@gmail.com';
        const initialPhone = '0857-2211-8899';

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

        function closeMobileSidebar() {
            if (window.innerWidth <= 960) {
                toggleSidebar(false);
            }
        }

        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        function handleBackdropClose(event, id) {
            if (event.target.id === id) {
                closeModal(id);
            }
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function resetProfileForm() {
            document.getElementById('emailInput').value = initialEmail;
            document.getElementById('phoneInput').value = initialPhone;
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            showToast('Perubahan formulir dibatalkan');
        }

        function saveProfile(event) {
            event.preventDefault();
            const pw = document.getElementById('newPassword').value;
            const confirmPw = document.getElementById('confirmPassword').value;

            if (pw || confirmPw) {
                if (pw.length < 8) {
                    showToast('Password baru minimal 8 karakter');
                    return;
                }
                if (pw !== confirmPw) {
                    showToast('Konfirmasi password baru tidak cocok');
                    return;
                }
            }

            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            showToast('Perubahan profil penghuni berhasil disimpan');
        }

        function submitComplaint(event) {
            event.preventDefault();
            const title = document.getElementById('pengaduanJudul').value.trim();
            document.getElementById('complaintForm').reset();
            closeModal('complaintModal');
            showToast(`Laporan "${title}" berhasil dikirim ke Admin Kos`);
        }

        function markAllNotificationsRead() {
            const badge = document.getElementById('sidebarNotifBadge');
            if (badge) badge.style.display = 'none';
            closeModal('notificationModal');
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

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal('complaintModal');
                closeModal('notificationModal');
            }
        });
    </script>
</body>
</html>
