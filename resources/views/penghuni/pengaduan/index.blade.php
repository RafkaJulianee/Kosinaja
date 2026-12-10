<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan & Laporan Kerusakan - Kosin Aja</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f4f7fb;
            --bg-surface: #ffffff;
            --bg-dark: #0b1120;
            --bg-dark-grad: linear-gradient(145deg, #0d1526 0%, #070b16 100%);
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
            --amber: #d97706;
            --amber-soft: #fef3c7;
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

        /* ==================== CONTENT ==================== */
        .content {
            padding: 22px 28px 32px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* TOP 3 SUMMARY CARDS */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 142px;
        }

        .stat-card.dark {
            background: var(--bg-dark-grad);
            border-color: #1e293b;
            color: #ffffff;
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .stat-card.dark .stat-label {
            color: #cbd5e1;
        }

        .stat-icon-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--blue-soft);
            color: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card.dark .stat-icon-box {
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
        }

        .stat-value-row {
            display: flex;
            align-items: baseline;
            gap: 7px;
            margin-bottom: 12px;
        }

        .stat-value-num {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.1;
        }

        .stat-value-unit {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .stat-card.dark .stat-value-unit {
            color: #cbd5e1;
        }

        .stat-value-room {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.15;
            margin-bottom: 12px;
        }

        .chip-dark-green {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.16);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #34d399;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
            width: fit-content;
        }

        .stat-status-green {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--green);
        }

        .stat-status-amber {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--amber);
        }

        .pill-contract-blue {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-badge-bg);
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            width: fit-content;
            transition: var(--transition);
        }

        .pill-contract-blue:hover {
            background: var(--blue-badge-bg);
        }

        /* ==================== TABLE CARD ==================== */
        .table-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
        }

        .table-toolbar {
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
            gap: 6px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }

        .tab-btn:hover {
            background: #f1f5f9;
            color: var(--text-primary);
        }

        .tab-btn.active {
            background: var(--bg-dark);
            color: #ffffff;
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

        .table-wrap {
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 740px;
        }

        thead th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-soft);
        }

        thead th:last-child {
            text-align: right;
        }

        tbody td {
            padding: 16px;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .report-id {
            font-size: 13px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .report-date {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .report-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .report-desc {
            font-size: 11.5px;
            color: var(--text-muted);
            max-width: 340px;
            line-height: 1.4;
        }

        .pill-photo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 11.5px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .pill-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .pill-done {
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
        }

        .pill-new {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-badge-bg);
        }

        .pill-process {
            background: var(--amber-soft);
            color: var(--amber);
            border: 1px solid #fde68a;
        }

        .action-cell {
            text-align: right;
        }

        .btn-view-row {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 700;
            padding: 7px 12px;
            border-radius: 9px;
            transition: var(--transition);
            text-align: left;
            line-height: 1.2;
        }

        .btn-view-row:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .empty-row-msg {
            text-align: center;
            padding: 28px 16px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .table-info {
            font-size: 12px;
            color: var(--text-muted);
        }

        .page-pill {
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 8px;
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
            max-width: 500px;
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
        }

        .field-input:focus {
            background: #ffffff;
            border-color: var(--blue);
        }

        .upload-box {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 18px 16px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            display: block;
        }

        .upload-box:hover {
            border-color: var(--blue);
            background: #f5f8ff;
        }

        .response-box {
            background: var(--green-soft);
            border: 1px solid var(--green-border);
            border-radius: 12px;
            padding: 13px 14px;
        }

        .response-box-title {
            font-size: 12px;
            font-weight: 800;
            color: var(--green);
            margin-bottom: 4px;
        }

        .response-box-text {
            font-size: 12px;
            color: var(--text-primary);
            line-height: 1.5;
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

        .btn-cancel {
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .btn-primary-dark {
            padding: 8px 16px;
            border-radius: 9px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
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
            .summary-grid {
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
                flex-wrap: wrap;
            }
            .content {
                padding: 16px;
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
            <div class="room-mini-card">
                <div class="room-mini-title">Kamar B-11 &bull; Kos Melati</div>
                <span class="pill-active-resident">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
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

                <a href="{{ route('penghuni.pengaduan') }}" class="nav-item active">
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
            <a href="{{ route('penghuni.profil') }}" class="profile-mini" title="Buka Profil Saya">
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
                        <span class="breadcrumb-current">Pengaduan</span>
                    </div>
                    <h1 class="topbar-title">Pengaduan &amp; Laporan Kerusakan</h1>
                </div>
            </div>

            <button type="button" class="btn-dark-top" onclick="openModal('newComplaintModal')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Ajukan Pengaduan Baru</span>
            </button>
        </header>

        <!-- MAIN BODY -->
        <main class="content">

            <!-- SUMMARY CARDS -->
            <section class="summary-grid">
                <!-- Card 1: Dark -->
                <div class="stat-card dark">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Total Pengaduan Saya</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value-row">
                            <span id="totalReportCount" class="stat-value-num">2</span>
                            <span class="stat-value-unit">Laporan</span>
                        </div>
                    </div>
                    <span class="chip-dark-green">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>2 Selesai Ditangani</span>
                    </span>
                </div>

                <!-- Card 2: In Progress -->
                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Sedang Diproses</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value-row">
                            <span id="activeReportCount" class="stat-value-num">0</span>
                            <span class="stat-value-unit">Laporan</span>
                        </div>
                    </div>
                    <span id="activeReportStatus" class="stat-status-green">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Tidak ada kendala fasilitas berjalan</span>
                    </span>
                </div>

                <!-- Card 3: Registered Room -->
                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Kamar Terdaftar</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2"/>
                                </svg>
                            </span>
                        </div>
                        <div class="stat-value-room">Kamar B-11</div>
                    </div>
                    <a href="{{ route('penghuni.kontrak-sewa') }}" class="pill-contract-blue">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Kontrak #KTR-2026-021</span>
                    </a>
                </div>
            </section>

            <!-- COMPLAINTS TABLE CARD -->
            <section class="table-card">
                <div class="table-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="tab-btn active" onclick="setComplaintTab('all', this)">Semua Pengaduan (<span id="tabAllCount">2</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('new', this)">Baru (<span id="tabNewCount">0</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('process', this)">Diproses (<span id="tabProcessCount">0</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('done', this)">Selesai (<span id="tabDoneCount">2</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="complaintSearchInput" type="text" class="search-input" placeholder="Cari judul pengaduan..." oninput="filterComplaints()">
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID &amp; Tanggal Laporan</th>
                                <th>Judul &amp; Deskripsi Keluhan</th>
                                <th>Lampiran Foto</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="complaintsTableBody">
                            <!-- Row 1 -->
                            <tr class="complaint-row" data-status="done" data-search="adu-2026-011 lampu kamar mandi redup led berkedip">
                                <td>
                                    <div class="report-id">#ADU-2026-011</div>
                                    <div class="report-date">18 Nov 2026, 09:40</div>
                                </td>
                                <td>
                                    <div class="report-title">Lampu Kamar Mandi Redup</div>
                                    <div class="report-desc">Lampu LED berkedip dan perlu penggantian unit baru segera...</div>
                                </td>
                                <td>
                                    <span class="pill-photo">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <circle cx="8.5" cy="10.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/>
                                        </svg>
                                        <span>1 Foto</span>
                                    </span>
                                </td>
                                <td>
                                    <span class="pill-status pill-done">
                                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Selesai</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-view-row" onclick="openResponseModal('#ADU-2026-011', 'Lampu Kamar Mandi Redup', '18 Nov 2026, 09:40', 'Selesai', 'Teknisi kos telah mengganti lampu LED 12W baru di kamar mandi Kamar B-11 pada 18 Nov 2026 pukul 14:30 WIB.')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Lihat<br>Tanggapan</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr class="complaint-row" data-status="done" data-search="adu-2026-004 keran air wastafel menetes karet seal longgar">
                                <td>
                                    <div class="report-id">#ADU-2026-004</div>
                                    <div class="report-date">04 Okt 2026, 14:15</div>
                                </td>
                                <td>
                                    <div class="report-title">Keran Air Wastafel Menetes</div>
                                    <div class="report-desc">Karet seal keran longgar sehingga air terus menetes di malam hari...</div>
                                </td>
                                <td>
                                    <span class="pill-photo">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <circle cx="8.5" cy="10.5" r="1.5"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/>
                                        </svg>
                                        <span>2 Foto</span>
                                    </span>
                                </td>
                                <td>
                                    <span class="pill-status pill-done">
                                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Selesai</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-view-row" onclick="openResponseModal('#ADU-2026-004', 'Keran Air Wastafel Menetes', '04 Okt 2026, 14:15', 'Selesai', 'Seal karet keran wastafel sudah diganti dan diuji tidak ada kebocoran lagi pada 05 Okt 2026.')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Lihat<br>Tanggapan</span>
                                    </button>
                                </td>
                            </tr>

                            <tr id="emptyComplaintRow" style="display:none;">
                                <td colspan="5" class="empty-row-msg">Tidak ada laporan pengaduan yang sesuai dengan filter atau pencarian.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div id="complaintInfoText" class="table-info">Menampilkan 2 dari 2 laporan pengaduan</div>
                    <span class="page-pill">Halaman 1</span>
                </div>
            </section>
        </main>
    </div>

    <!-- ==================== MODAL: AJUKAN PENGADUAN BARU ==================== -->
    <div id="newComplaintModal" class="modal-overlay" onclick="handleBackdropClose(event, 'newComplaintModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span class="modal-title">Ajukan Pengaduan &amp; Laporan Kerusakan</span>
                        <span class="modal-room-pill">Kamar B-11</span>
                    </div>
                    <div class="modal-subtitle">Laporkan kerusakan fasilitas kamar atau area kos agar segera ditindaklanjuti Admin Kos.</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('newComplaintModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="newComplaintForm" onsubmit="submitNewComplaint(event)">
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
                            <input id="fotoKerusakanInput" type="file" accept="image/png,image/jpeg" style="display:none;" onchange="handlePhotoSelected(this.files[0])">
                            <div id="uploadMainText" style="font-size:12.5px;font-weight:700;color:var(--text-primary);margin-bottom:2px;">Klik untuk unggah foto kerusakan</div>
                            <div style="font-size:11px;color:var(--text-muted);">Format JPG atau PNG (Maks. 5 MB)</div>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('newComplaintModal')">Batal</button>
                    <button type="submit" class="btn-primary-dark">Kirim Laporan Pengaduan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: LIHAT TANGGAPAN ==================== -->
    <div id="responseModal" class="modal-overlay" onclick="handleBackdropClose(event, 'responseModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span id="respTitle" class="modal-title">Tanggapan Pengelola Kos</span>
                        <span id="respStatusPill" class="pill-status pill-done">Selesai</span>
                    </div>
                    <div id="respMeta" class="modal-subtitle">#ADU-2026-011 &bull; 18 Nov 2026, 09:40</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('responseModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="response-box">
                    <div class="response-box-title">Catatan Penyelesaian Admin Kos (Budi Santoso)</div>
                    <div id="respBodyText" class="response-box-text"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-primary-dark" onclick="closeModal('responseModal')">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL: NOTIFIKASI ==================== -->
    <div id="notificationModal" class="modal-overlay" onclick="handleBackdropClose(event, 'notificationModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Notifikasi Penghuni</div>
                    <div class="modal-subtitle">Pemberitahuan tagihan dan tindak lanjut pengaduan.</div>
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
                    <div style="font-size:12.5px;font-weight:700;margin-bottom:3px;">Pengaduan #ADU-2026-011 Selesai</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);">Lampu kamar mandi Kamar B-11 telah diganti oleh teknisi kos.</div>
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
        let currentTab = 'all';
        let totalCount = 2;
        let newCount = 0;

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

        function setComplaintTab(status, btn) {
            currentTab = status;
            document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            filterComplaints();
        }

        function filterComplaints() {
            const query = document.getElementById('complaintSearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('.complaint-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                const search = row.getAttribute('data-search') || '';
                const okStatus = currentTab === 'all' || status === currentTab;
                const okSearch = !query || search.includes(query);

                if (okStatus && okSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('emptyComplaintRow').style.display = visibleCount === 0 ? '' : 'none';
            document.getElementById('complaintInfoText').textContent =
                visibleCount === 0
                    ? 'Tidak ada laporan pengaduan yang sesuai'
                    : `Menampilkan ${visibleCount} dari ${totalCount} laporan pengaduan`;
        }

        function openResponseModal(id, title, date, status, responseText) {
            document.getElementById('respTitle').textContent = title;
            document.getElementById('respMeta').textContent = `${id} \u2022 ${date}`;
            document.getElementById('respStatusPill').textContent = status;
            document.getElementById('respBodyText').textContent = responseText;
            openModal('responseModal');
        }

        function handlePhotoSelected(file) {
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                showToast('Ukuran foto melebihi batas maksimal 5 MB');
                document.getElementById('fotoKerusakanInput').value = '';
                return;
            }
            document.getElementById('uploadMainText').textContent = `Foto dipilih: ${file.name}`;
        }

        function submitNewComplaint(event) {
            event.preventDefault();
            const title = document.getElementById('pengaduanJudul').value.trim();
            const desc = document.getElementById('pengaduanDetail').value.trim();
            const hasPhoto = document.getElementById('fotoKerusakanInput').files.length > 0;

            totalCount += 1;
            newCount += 1;
            const newId = `#ADU-2026-0${11 + newCount}`;

            const tbody = document.getElementById('complaintsTableBody');
            const tr = document.createElement('tr');
            tr.className = 'complaint-row';
            tr.setAttribute('data-status', 'new');
            tr.setAttribute('data-search', `${newId.toLowerCase()} ${title.toLowerCase()} ${desc.toLowerCase()}`);
            tr.innerHTML = `
                <td>
                    <div class="report-id">${newId}</div>
                    <div class="report-date">Hari ini</div>
                </td>
                <td>
                    <div class="report-title"></div>
                    <div class="report-desc"></div>
                </td>
                <td><span class="pill-photo">${hasPhoto ? '1 Foto' : 'Tanpa Foto'}</span></td>
                <td><span class="pill-status pill-new">Baru</span></td>
                <td class="action-cell">
                    <button type="button" class="btn-view-row" onclick="openResponseModal('${newId}', '${title.replace(/'/g, "\\'")}', 'Hari ini', 'Baru', 'Laporan Anda telah diterima dan sedang menunggu penjadwalan teknisi oleh Admin Kos.')">
                        <span>Lihat<br>Tanggapan</span>
                    </button>
                </td>
            `;
            tr.querySelector('.report-title').textContent = title;
            tr.querySelector('.report-desc').textContent = desc;
            tbody.insertBefore(tr, tbody.firstChild);

            document.getElementById('totalReportCount').textContent = totalCount;
            document.getElementById('tabAllCount').textContent = totalCount;
            document.getElementById('tabNewCount').textContent = newCount;
            document.getElementById('activeReportCount').textContent = newCount;
            const statusEl = document.getElementById('activeReportStatus');
            statusEl.className = 'stat-status-amber';
            statusEl.innerHTML = `<span>&bull; ${newCount} laporan menunggu tindak lanjut</span>`;

            document.getElementById('newComplaintForm').reset();
            document.getElementById('uploadMainText').textContent = 'Klik untuk unggah foto kerusakan';
            closeModal('newComplaintModal');
            filterComplaints();
            showToast(`Pengaduan "${title}" berhasil dikirim ke Admin Kos`);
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
                closeModal('newComplaintModal');
                closeModal('responseModal');
                closeModal('notificationModal');
            }
        });
    </script>
</body>
</html>
