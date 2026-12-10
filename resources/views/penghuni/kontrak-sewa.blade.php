<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrak Sewa Digital - Kosin Aja</title>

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
            --green-dot: #10b981;
            --green-soft: #ecfdf5;
            --green-border: #bbf7d0;
            --red: #dc2626;
            --red-soft: #fee2e2;
            --sidebar-w: 236px;
            --radius-card: 16px;
            --radius-md: 12px;
            --radius-sm: 9px;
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
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .room-mini-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 12px;
            margin-bottom: 16px;
            background: #ffffff;
        }

        .room-mini-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 7px;
        }

        .room-mini-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .room-mini-kos {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-muted);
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

        .breadcrumb-sep {
            color: var(--text-light);
            font-size: 11px;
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

        .btn-dark-top {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-dark-top:hover {
            background: #1e293b;
        }

        /* ==================== CONTENT GRID ==================== */
        .content {
            padding: 22px 28px 32px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
        }

        .contract-layout-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.28fr;
            gap: 20px;
            align-items: stretch;
        }

        .card-surface {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
        }

        /* ==================== LEFT CARD: RINCIAN KONTRAK ==================== */
        .contract-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.015em;
            margin-bottom: 3px;
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        .pill-status-active {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .detail-rows {
            display: flex;
            flex-direction: column;
        }

        .detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-top: 1px solid var(--border-soft);
        }

        .detail-row-left {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .detail-row-left svg {
            color: var(--text-light);
            flex-shrink: 0;
        }

        .detail-row-val {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            text-align: right;
        }

        .total-sewa-box {
            margin-top: 10px;
            background: #f5f8ff;
            border: 1px solid #e4ecfd;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .total-sewa-left {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .total-sewa-left svg {
            color: var(--text-secondary);
        }

        .total-sewa-amount {
            font-size: 17.5px;
            font-weight: 800;
            color: var(--blue);
            letter-spacing: -0.02em;
        }

        .legal-note-box {
            margin-top: auto;
            padding-top: 24px;
        }

        .legal-note-inner {
            background: #f2f7ff;
            border: 1px solid #dce8fd;
            border-radius: 12px;
            padding: 13px 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12px;
            line-height: 1.5;
            color: var(--blue);
            font-weight: 500;
        }

        .legal-note-inner svg {
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ==================== RIGHT CARD: PRATINJAU PDF ==================== */
        .preview-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .preview-title-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .preview-title-wrap svg {
            color: var(--text-muted);
        }

        .pdf-filename-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .pdf-filename-pill svg {
            color: var(--red);
            flex-shrink: 0;
        }

        /* Paper Document */
        .paper-doc {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .doc-title-block {
            text-align: center;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-soft);
            margin-bottom: 18px;
        }

        .doc-main-title {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .doc-meta-line {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .doc-intro {
            font-size: 12.5px;
            color: var(--text-secondary);
            line-height: 1.65;
            margin-bottom: 12px;
        }

        .doc-parties {
            margin: 10px 0 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 5px;
            font-size: 12.5px;
            color: var(--text-secondary);
        }

        .doc-parties strong {
            color: var(--text-primary);
            font-weight: 700;
        }

        .doc-clauses-box {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 10px;
            padding: 15px 17px;
            margin: 16px 0 36px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12px;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        .doc-clauses-box strong {
            color: var(--text-primary);
            font-weight: 700;
        }

        .signatures-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            padding-top: 8px;
            text-align: center;
        }

        .sig-role {
            font-size: 11.5px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .sig-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.03em;
            padding: 4px 10px;
            border-radius: 6px;
            margin: 10px auto;
        }

        .sig-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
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
            max-width: 490px;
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

        .modal-title-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .modal-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .modal-room-pill {
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
        }

        .modal-subtitle {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .modal-close {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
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
            gap: 14px;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 6px;
        }

        .req-star {
            color: var(--red);
        }

        .field-input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--text-primary);
            outline: none;
            transition: var(--transition);
        }

        .field-input:focus {
            background: #ffffff;
            border-color: var(--blue);
        }

        .upload-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 20px 16px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .upload-box:hover {
            border-color: var(--blue);
            background: #f5f8ff;
        }

        .upload-icon-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--blue-badge-bg);
            color: var(--blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .upload-main-text {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .upload-sub-text {
            font-size: 11px;
            color: var(--text-muted);
        }

        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-cancel {
            padding: 9px 16px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .btn-primary-dark {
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
        @media (max-width: 1120px) {
            .contract-layout-grid {
                grid-template-columns: 1fr;
            }
            .legal-note-box {
                padding-top: 16px;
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
                flex-wrap: wrap;
            }
            .content {
                padding: 16px;
            }
            .paper-doc {
                padding: 20px 16px;
            }
            .signatures-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        /* ==================== PRINT STYLES ==================== */
        @media print {
            body {
                background: #ffffff;
            }
            .sidebar,
            .topbar,
            .left-contract-card,
            .preview-header-row,
            .toast,
            .modal-overlay {
                display: none !important;
            }
            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }
            .content {
                padding: 0;
            }
            .contract-layout-grid {
                display: block;
            }
            .card-surface {
                border: none;
                box-shadow: none;
                padding: 0;
            }
            .paper-doc {
                border: 1px solid #cbd5e1;
                box-shadow: none;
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
                    <span class="room-mini-kos">Kos Melati</span>
                </div>
                <span class="pill-active-resident">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Penghuni Aktif</span>
                </span>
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

                <a href="{{ route('penghuni.kontrak-sewa') }}" class="nav-item active">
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
            <div class="profile-mini">
                <div class="avatar-circle">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <div class="profile-mini-name">Raka Pratama</div>
                    <div class="profile-mini-room">Kamar B-11</div>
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
                        <span class="breadcrumb-sep">&gt;</span>
                        <span class="breadcrumb-current">Kontrak Sewa</span>
                    </div>
                    <h1 class="topbar-title">Kontrak Sewa Digital</h1>
                </div>
            </div>

            <div>
                <button type="button" class="btn-dark-top" onclick="downloadContractPdf()">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Unduh Dokumen PDF</span>
                </button>
            </div>
        </header>

        <!-- MAIN BODY -->
        <main class="content">
            <div class="contract-layout-grid">

                <!-- LEFT CARD: RINCIAN KONTRAK SEWA -->
                <section class="card-surface left-contract-card">
                    <div class="contract-header-row">
                        <div>
                            <h2 class="card-title">Rincian Kontrak Sewa</h2>
                            <p class="card-subtitle">Informasi legal masa hunian aktif Anda</p>
                        </div>
                        <span class="pill-status-active">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Status: Aktif</span>
                        </span>
                    </div>

                    <div class="detail-rows">
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                                </svg>
                                <span>Nomor Kontrak</span>
                            </span>
                            <span class="detail-row-val">#KTR-2026-021</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>Referensi Booking</span>
                            </span>
                            <span class="detail-row-val">#BKG-2026-019</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span>Properti &amp; Kamar</span>
                            </span>
                            <span class="detail-row-val">Kos Melati &bull; Kamar B-11</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                </svg>
                                <span>Tanggal Mulai Sewa</span>
                            </span>
                            <span class="detail-row-val">05 Desember 2026</span>
                        </div>

                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                </svg>
                                <span>Tanggal Berakhir Sewa</span>
                            </span>
                            <span class="detail-row-val">05 Januari 2027</span>
                        </div>
                    </div>

                    <div class="total-sewa-box">
                        <span class="total-sewa-left">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="6" width="20" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.5"/>
                            </svg>
                            <span>Total Biaya Sewa</span>
                        </span>
                        <span class="total-sewa-amount">Rp 1.200.000</span>
                    </div>

                    <div class="legal-note-box">
                        <div class="legal-note-inner">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 16v-4M12 8h.01"/>
                            </svg>
                            <span>
                                Kontrak sewa ini diterbitkan secara resmi oleh pengelola Kos Melati Residence setelah pengajuan booking disetujui.
                            </span>
                        </div>
                    </div>
                </section>

                <!-- RIGHT CARD: PRATINJAU SURAT PERJANJIAN SEWA (PDF) -->
                <section class="card-surface">
                    <div class="preview-header-row">
                        <div class="preview-title-wrap">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Pratinjau Surat Perjanjian Sewa (PDF)</span>
                        </div>

                        <span class="pdf-filename-pill">
                            <svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 2a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V7.414A2 2 0 0017.414 6L14 2.586A2 2 0 0012.586 2H4zm5 6a1 1 0 012 0v3.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414L9 11.586V8z"/>
                            </svg>
                            <span>Kontrak_KTR-2026-021_Raka.pdf</span>
                        </span>
                    </div>

                    <article class="paper-doc">
                        <div>
                            <div class="doc-title-block">
                                <h3 class="doc-main-title">SURAT PERJANJIAN SEWA MENYEWA KAMAR KOS</h3>
                                <div class="doc-meta-line">Nomor: #KTR-2026-021 &bull; Tanggal Terbit: 01 Desember 2026</div>
                            </div>

                            <p class="doc-intro">
                                Pada hari Minggu, 01 Desember 2026, telah dibuat dan disepakati perjanjian sewa kamar kos antara:
                            </p>

                            <div class="doc-parties">
                                <div><strong>Pihak Pertama:</strong> Budi Santoso (Pengelola Kos Melati Residence)</div>
                                <div><strong>Pihak Kedua:</strong> Raka Pratama (Penghuni Kamar B-11, NIK: 32730********)</div>
                            </div>

                            <p class="doc-intro">
                                Kedua belah pihak sepakat mengikatkan diri dalam ketentuan sewa menyewa dengan klausul sebagai berikut:
                            </p>

                            <div class="doc-clauses-box">
                                <p>
                                    <strong>Pasal 1 (Objek &amp; Durasi Sewa):</strong> Pihak Pertama menyewakan 1 (satu) unit Kamar B-11 berfasilitas lengkap kepada Pihak Kedua untuk masa sewa 05 Desember 2026 s/d 05 Januari 2027.
                                </p>
                                <p>
                                    <strong>Pasal 2 (Biaya Sewa &amp; Pembayaran):</strong> Total biaya sewa adalah Rp 1.200.000,- (Satu Juta Dua Ratus Ribu Rupiah) per bulan yang dibayarkan lunas melalui kanal QRIS DANA resmi.
                                </p>
                                <p>
                                    <strong>Pasal 3 (Tata Tertib &amp; Kewajiban):</strong> Penghuni wajib menjaga kebersihan fasilitas kamar, tidak merusak inventaris, dan mematuhi jam malam gerbang utama pukul 23:00 WIB.
                                </p>
                            </div>
                        </div>

                        <div class="signatures-grid">
                            <div>
                                <div class="sig-role">Pihak Pertama (Pengelola Kos)</div>
                                <div class="sig-badge">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>TERVERIFIKASI DIGITAL</span>
                                </div>
                                <div class="sig-name">Budi Santoso</div>
                            </div>

                            <div>
                                <div class="sig-role">Pihak Kedua (Penghuni)</div>
                                <div class="sig-badge">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>TERVERIFIKASI DIGITAL</span>
                                </div>
                                <div class="sig-name">Raka Pratama</div>
                            </div>
                        </div>
                    </article>
                </section>

            </div>
        </main>
    </div>

    <!-- ==================== MODAL: AJUKAN PENGADUAN ==================== -->
    <div id="complaintModal" class="modal-overlay" onclick="handleBackdropClose(event, 'complaintModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span class="modal-title">Ajukan Pengaduan &amp; Laporan Kerusakan</span>
                        <span class="modal-room-pill">Kamar B-11</span>
                    </div>
                    <div class="modal-subtitle">Laporkan kerusakan fasilitas kamar atau area kos agar segera ditindaklanjuti Admin Kos.</div>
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
                        <label class="field-label" for="pengaduanJudul">Judul Pengaduan <span class="req-star">*</span></label>
                        <input id="pengaduanJudul" type="text" class="field-input" placeholder="Contoh: AC Kamar Tidak Dingin / Keran Bocor" required>
                    </div>
                    <div>
                        <label class="field-label" for="pengaduanDetail">Deskripsi Detail Kerusakan <span class="req-star">*</span></label>
                        <textarea id="pengaduanDetail" rows="3" class="field-input" placeholder="Jelaskan kondisi kerusakan dan lokasi bagian yang bermasalah secara singkat..." required></textarea>
                    </div>
                    <div>
                        <label class="field-label">Upload Foto Bukti Kerusakan (Opsional)</label>
                        <label class="upload-box" for="fotoKerusakanInput">
                            <input id="fotoKerusakanInput" type="file" accept="image/png,image/jpeg" style="display: none;" onchange="handlePhotoSelected(this.files[0])">
                            <span class="upload-icon-circle">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                            </span>
                            <div id="uploadMainText" class="upload-main-text">Klik untuk unggah foto kerusakan</div>
                            <div class="upload-sub-text">Format JPG atau PNG (Maks. 5 MB)</div>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('complaintModal')">Batal</button>
                    <button type="submit" class="btn-primary-dark">Kirim Laporan Pengaduan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: NOTIFIKASI ==================== -->
    <div id="notificationModal" class="modal-overlay" onclick="handleBackdropClose(event, 'notificationModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span class="modal-title">Notifikasi Penghuni</span>
                        <span id="modalNotifBadge" class="modal-room-pill">2 Baru</span>
                    </div>
                    <div class="modal-subtitle">Pemberitahuan tagihan, kontrak, dan informasi Kos Melati Residence.</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('notificationModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="background:#f5f8ff;border:1px solid #e4ecfd;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:12.5px;font-weight:700;color:var(--text-primary);margin-bottom:3px;">Tagihan Sewa Desember 2026</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);line-height:1.45;">Tagihan sebesar Rp 1.200.000 jatuh tempo pada 05 Desember 2026. Segera lakukan pembayaran via QRIS DANA.</div>
                    <div style="font-size:10.5px;color:var(--blue);font-weight:600;margin-top:6px;">Hari ini &bull; Belum dibaca</div>
                </div>
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:12px;padding:12px 14px;">
                    <div style="font-size:12.5px;font-weight:700;color:var(--text-primary);margin-bottom:3px;">Kontrak Digital #KTR-2026-021 Terbit</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);line-height:1.45;">Surat perjanjian sewa Kamar B-11 telah ditandatangani secara digital oleh Budi Santoso.</div>
                    <div style="font-size:10.5px;color:var(--text-muted);font-weight:600;margin-top:6px;">01 Desember 2026</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('notificationModal')">Tutup</button>
                <button type="button" class="btn-primary-dark" onclick="markAllNotificationsRead()">Tandai Semua Dibaca</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL: PROFIL SAYA ==================== -->
    <div id="profileModal" class="modal-overlay" onclick="handleBackdropClose(event, 'profileModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span class="modal-title">Profil Penghuni</span>
                        <span class="modal-room-pill">Penghuni Aktif</span>
                    </div>
                    <div class="modal-subtitle">Informasi akun dan data hunian Anda di Kosin Aja.</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('profileModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft);font-size:12.5px;">
                    <span style="color:var(--text-muted);">Nama Lengkap</span>
                    <strong style="color:var(--text-primary);">Raka Pratama</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft);font-size:12.5px;">
                    <span style="color:var(--text-muted);">Unit Kamar</span>
                    <strong style="color:var(--text-primary);">Kamar B-11 &bull; Kos Melati Residence</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft);font-size:12.5px;">
                    <span style="color:var(--text-muted);">Nomor Telepon</span>
                    <strong style="color:var(--text-primary);">0812-****-8819</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:12.5px;">
                    <span style="color:var(--text-muted);">Nomor Kontrak</span>
                    <strong style="color:var(--blue);">#KTR-2026-021</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('profileModal')">Tutup</button>
                <a href="{{ route('penghuni.informasi-kamar') }}" class="btn-primary-dark">Lihat Detail Kamar</a>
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

        function markAllNotificationsRead() {
            const badge = document.getElementById('sidebarNotifBadge');
            const modalBadge = document.getElementById('modalNotifBadge');
            if (badge) badge.style.display = 'none';
            if (modalBadge) modalBadge.textContent = '0 Baru';
            closeModal('notificationModal');
            showToast('Semua notifikasi telah ditandai sudah dibaca');
        }

        function selectNav(el) {
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');
            closeMobileSidebar();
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

        function downloadContractPdf() {
            showToast('Menyiapkan dokumen Kontrak_KTR-2026-021_Raka.pdf...');
            setTimeout(() => {
                window.print();
            }, 350);
        }

        function handlePhotoSelected(file) {
            if (!file) return;
            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
                showToast('Ukuran foto melebihi batas maksimal 5 MB');
                document.getElementById('fotoKerusakanInput').value = '';
                return;
            }
            document.getElementById('uploadMainText').textContent = `Foto dipilih: ${file.name}`;
        }

        function submitComplaint(event) {
            event.preventDefault();
            const title = document.getElementById('pengaduanJudul').value.trim();
            document.getElementById('complaintForm').reset();
            document.getElementById('uploadMainText').textContent = 'Klik untuk unggah foto kerusakan';
            closeModal('complaintModal');
            showToast(`Laporan pengaduan "${title}" berhasil dikirim ke Admin Kos`);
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
                closeModal('profileModal');
            }
        });
    </script>
</body>
</html>
