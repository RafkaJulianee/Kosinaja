<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan Sewa - Kosin Aja</title>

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
            --red-soft: #fef2f2;
            --red-border: #fecaca;
            --amber: #f59e0b;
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
            background: #fee2e2;
            color: var(--red);
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .nav-item.active .nav-count-red {
            background: var(--blue);
            color: #ffffff;
            border-radius: 999px;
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
            gap: 7px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .breadcrumb a:hover {
            color: var(--blue);
        }

        .breadcrumb-sep {
            color: var(--text-light);
        }

        .breadcrumb-current {
            color: var(--text-primary);
            font-weight: 700;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-dark-top {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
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
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .stat-card.dark .stat-label {
            color: #94a3b8;
        }

        .stat-icon {
            color: var(--text-light);
            flex-shrink: 0;
        }

        .stat-card.dark .stat-icon {
            color: #94a3b8;
        }

        .stat-icon.blue {
            color: var(--blue);
        }

        .stat-value {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .chip-due-amber {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(245, 158, 11, 0.14);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: #fbbf24;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            width: fit-content;
        }

        .chip-due-blue {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(37, 99, 235, 0.22);
            border: 1px solid rgba(96, 165, 250, 0.4);
            color: #93c5fd;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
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
            color: #d97706;
        }

        .pill-kos-blue {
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
            min-width: 720px;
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

        .bill-id {
            font-size: 13px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .bill-ref {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .date-main {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .date-main.red {
            color: var(--red);
        }

        .date-main.green {
            color: var(--green);
        }

        .date-main.amber {
            color: #d97706;
        }

        .date-sub {
            font-size: 11px;
            color: var(--text-muted);
        }

        .bill-amount {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--text-primary);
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

        .pill-unpaid {
            background: var(--red-soft);
            color: var(--red);
            border: 1px solid var(--red-border);
        }

        .pill-paid {
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
        }

        .pill-pending {
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-badge-bg);
        }

        .action-cell {
            text-align: right;
        }

        .btn-pay-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 9px;
            transition: var(--transition);
        }

        .btn-pay-row:hover {
            background: #1e293b;
        }

        .btn-pdf-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 600;
            padding: 7px 13px;
            border-radius: 9px;
            transition: var(--transition);
        }

        .btn-pdf-row:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .empty-row-msg {
            text-align: center;
            padding: 28px 16px;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Table Footer */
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

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-secondary);
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .page-btn:hover {
            background: #f8fafc;
        }

        .page-btn.active {
            background: var(--bg-dark);
            border-color: var(--bg-dark);
            color: #ffffff;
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

        .modal-card.wide {
            max-width: 680px;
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
            gap: 14px;
        }

        .qris-grid {
            display: grid;
            grid-template-columns: 210px 1fr;
            gap: 18px;
            align-items: start;
        }

        .qris-box {
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px;
            text-align: center;
            background: #f8fafc;
        }

        .qris-amount {
            font-size: 15px;
            font-weight: 800;
            color: var(--blue);
            margin-top: 8px;
        }

        .dropzone {
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .dropzone.dragover,
        .dropzone:hover {
            border-color: var(--blue);
            background: #f5f8ff;
        }

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 5px;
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

        .field-input:focus {
            background: #ffffff;
            border-color: var(--blue);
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
            .qris-grid {
                grid-template-columns: 1fr;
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

                <a href="{{ route('penghuni.kontrak-sewa') }}" class="nav-item">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Kontrak Sewa</span>
                    </span>
                </a>

                <a href="{{ route('penghuni.tagihan-sewa') }}" class="nav-item active">
                    <span class="nav-item-left">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        <span>Tagihan Sewa</span>
                    </span>
                    <span id="sidebarBillBadge" class="nav-count-red">1</span>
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
                <div class="avatar-circle">RP</div>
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
                <div class="breadcrumb">
                    <a href="{{ route('penghuni.beranda') }}">Beranda</a>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-current">Tagihan Sewa</span>
                </div>
            </div>

            <div class="topbar-actions">
                <button type="button" class="btn-dark-top" onclick="openModal('qrisModal')">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6"/>
                    </svg>
                    <span>Bayar Tagihan Aktif (QRIS)</span>
                </button>

                <a href="{{ route('penghuni.profil') }}" class="avatar-circle" title="Profil Penghuni">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </a>
            </div>
        </header>

        <!-- MAIN BODY -->
        <main class="content">

            <!-- SUMMARY CARDS -->
            <section class="summary-grid">
                <!-- Card 1: Dark -->
                <div class="stat-card dark">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Total Tagihan Belum Dibayar</span>
                            <svg class="stat-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="6" width="20" height="12" rx="2"/>
                                <path d="M16 12h4"/>
                            </svg>
                        </div>
                        <div id="unpaidTotalValue" class="stat-value">Rp 1.200.000</div>
                    </div>
                    <span id="heroDueChip" class="chip-due-amber">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                        <span id="heroDueText">Jatuh Tempo: 05 Des 2026</span>
                    </span>
                </div>

                <!-- Card 2: Pending Verification -->
                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Menunggu Verifikasi Admin</span>
                            <svg class="stat-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 2h12M6 22h12M8 2v4l4 4 4-4V2M8 22v-4l4-4 4 4v4"/>
                            </svg>
                        </div>
                        <div id="pendingCountValue" class="stat-value">0 Tagihan</div>
                    </div>
                    <span id="pendingStatusText" class="stat-status-green">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Tidak ada bukti transfer tertunda</span>
                    </span>
                </div>

                <!-- Card 3: Payment Method -->
                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Metode Pembayaran Resmi Kos</span>
                            <svg class="stat-icon blue" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6"/>
                            </svg>
                        </div>
                        <div class="stat-value">QRIS DANA</div>
                    </div>
                    <span class="pill-kos-blue">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Kos Melati Residence</span>
                    </span>
                </div>
            </section>

            <!-- BILLS TABLE CARD -->
            <section id="riwayat" class="table-card">
                <div class="table-toolbar">
                    <div class="filter-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-filter="all" onclick="applyStatusFilter('all', this)">Semua Tagihan (<span id="countAll">3</span>)</button>
                        <button type="button" class="tab-btn" data-filter="unpaid" onclick="applyStatusFilter('unpaid', this)">Belum Bayar (<span id="countUnpaid">1</span>)</button>
                        <button type="button" class="tab-btn" data-filter="pending" onclick="applyStatusFilter('pending', this)">Menunggu Verifikasi (<span id="countPending">0</span>)</button>
                        <button type="button" class="tab-btn" data-filter="paid" onclick="applyStatusFilter('paid', this)">Lunas (<span id="countPaid">2</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="billSearchInput" type="text" class="search-input" placeholder="Cari nomor tagihan atau bulan..." oninput="filterBills()">
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Tagihan &amp; Kontrak</th>
                                <th>Tanggal Terbit &amp; Jatuh Tempo</th>
                                <th>Jumlah Tagihan</th>
                                <th>Status Tagihan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="billsTableBody">
                            <!-- Row 1: Desember 2026 -->
                            <tr class="bill-row" data-status="unpaid" data-search="tgh-2026-085 ktr-2026-021 desember des 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-085</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div id="row1DateMain" class="date-main red">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                        <span>Jatuh Tempo: 05 Des 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Des 2026</div>
                                </td>
                                <td>
                                    <div class="bill-amount">Rp 1.200.000</div>
                                </td>
                                <td id="row1StatusCell">
                                    <span class="pill-status pill-unpaid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" d="M12 8v4M12 16h.01"/>
                                        </svg>
                                        <span>Belum Bayar</span>
                                    </span>
                                </td>
                                <td id="row1ActionCell" class="action-cell">
                                    <button type="button" class="btn-pay-row" onclick="openModal('qrisModal')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6"/>
                                        </svg>
                                        <span>Bayar QRIS DANA</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 2: November 2026 -->
                            <tr class="bill-row" data-status="paid" data-search="tgh-2026-052 ktr-2026-021 november nov 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-052</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="date-main green">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Dibayar: 04 Nov 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Nov 2026</div>
                                </td>
                                <td>
                                    <div class="bill-amount">Rp 1.200.000</div>
                                </td>
                                <td>
                                    <span class="pill-status pill-paid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Lunas</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-pdf-row" onclick="openReceipt('#KWI-2026-019', '#TGH-2026-052', 'Sewa Bulan November 2026', '04 Nov 2026, 11:20 WIB')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>Kwitansi PDF</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 3: Oktober 2026 -->
                            <tr class="bill-row" data-status="paid" data-search="tgh-2026-024 ktr-2026-021 oktober okt 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-024</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="date-main green">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Dibayar: 03 Okt 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Okt 2026</div>
                                </td>
                                <td>
                                    <div class="bill-amount">Rp 1.200.000</div>
                                </td>
                                <td>
                                    <span class="pill-status pill-paid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Lunas</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-pdf-row" onclick="openReceipt('#KWI-2026-011', '#TGH-2026-024', 'Sewa Bulan Oktober 2026', '03 Okt 2026, 09:45 WIB')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>Kwitansi PDF</span>
                                    </button>
                                </td>
                            </tr>

                            <tr id="emptyFilterRow" style="display:none;">
                                <td colspan="5" class="empty-row-msg">Tidak ada tagihan yang sesuai dengan filter atau pencarian.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div id="tableInfoText" class="table-info">Menampilkan 1&ndash;3 dari 3 tagihan sewa Kamar B-11</div>
                    <div class="pagination">
                        <button type="button" class="page-btn" onclick="showToast('Halaman pertama')">&lt;</button>
                        <button type="button" class="page-btn active">1</button>
                        <button type="button" class="page-btn" onclick="showToast('Semua tagihan sudah ditampilkan')">&gt;</button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ==================== MODAL: BAYAR QRIS DANA ==================== -->
    <div id="qrisModal" class="modal-overlay" onclick="handleBackdropClose(event, 'qrisModal')">
        <div class="modal-card wide">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Pembayaran Tagihan via QRIS DANA</div>
                    <div class="modal-subtitle">Tagihan #TGH-2026-085 &bull; Sewa Bulan Desember 2026 (Kamar B-11)</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('qrisModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form onsubmit="submitQrisProof(event)">
                <div class="modal-body">
                    <div class="qris-grid">
                        <div class="qris-box">
                            <div style="font-size:11px;font-weight:700;color:var(--blue);margin-bottom:8px;">QRIS DANA &bull; KOS MELATI</div>
                            <svg width="140" height="140" viewBox="0 0 120 120" fill="none" style="background:#fff;padding:8px;border-radius:10px;border:1px solid #e2e8f0;">
                                <rect x="8" y="8" width="32" height="32" rx="4" stroke="#0f172a" stroke-width="6"/>
                                <rect x="18" y="18" width="12" height="12" fill="#0f172a"/>
                                <rect x="80" y="8" width="32" height="32" rx="4" stroke="#0f172a" stroke-width="6"/>
                                <rect x="90" y="18" width="12" height="12" fill="#0f172a"/>
                                <rect x="8" y="80" width="32" height="32" rx="4" stroke="#0f172a" stroke-width="6"/>
                                <rect x="18" y="90" width="12" height="12" fill="#0f172a"/>
                                <rect x="52" y="12" width="14" height="14" fill="#0f172a"/>
                                <rect x="52" y="48" width="16" height="16" fill="#2563eb"/>
                                <rect x="12" y="52" width="14" height="14" fill="#0f172a"/>
                                <rect x="82" y="52" width="14" height="14" fill="#0f172a"/>
                                <rect x="52" y="82" width="14" height="14" fill="#0f172a"/>
                                <rect x="82" y="82" width="24" height="24" fill="#0f172a"/>
                            </svg>
                            <div class="qris-amount">Rp 1.200.000</div>
                        </div>

                        <div>
                            <label class="field-label">Unggah Bukti Transfer QRIS DANA</label>
                            <label id="dropzoneArea" class="dropzone" for="buktiInput" style="display:block;margin-bottom:12px;">
                                <input id="buktiInput" type="file" accept="image/png,image/jpeg" style="display:none;" onchange="handleBuktiSelected(this.files[0])" required>
                                <div style="font-size:12.5px;font-weight:700;color:var(--text-primary);margin-bottom:3px;">Klik atau seret foto bukti bayar ke sini</div>
                                <div style="font-size:11px;color:var(--text-muted);">Format JPG/PNG (Maks. 5 MB)</div>
                                <div id="selectedFileText" style="display:none;margin-top:8px;font-size:11.5px;font-weight:700;color:var(--blue);"></div>
                            </label>

                            <label class="field-label" for="catatanTransfer">Catatan (Opsional)</label>
                            <input id="catatanTransfer" type="text" class="field-input" placeholder="Contoh: Transfer via DANA a.n. Raka Pratama">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('qrisModal')">Batal</button>
                    <button type="submit" class="btn-primary-dark">Kirim Bukti Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: KWITANSI PDF ==================== -->
    <div id="receiptModal" class="modal-overlay" onclick="handleBackdropClose(event, 'receiptModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Kwitansi Pembayaran Resmi</div>
                    <div id="receiptSub" class="modal-subtitle">Nomor #KWI-2026-019 &bull; Tagihan #TGH-2026-052</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('receiptModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12.5px;">
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Penghuni</span>
                        <strong>Raka Pratama (Kamar B-11)</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Periode</span>
                        <strong id="receiptPeriod">Sewa Bulan November 2026</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;">
                        <span style="color:var(--text-muted);">Tanggal Bayar</span>
                        <strong id="receiptDate">04 Nov 2026, 11:20 WIB</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding-top:8px;border-top:1px solid var(--border);">
                        <span style="font-weight:700;">Total Lunas (QRIS DANA)</span>
                        <strong style="color:var(--blue);font-size:15px;">Rp 1.200.000</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('receiptModal')">Tutup</button>
                <button type="button" class="btn-primary-dark" onclick="window.print()">Cetak / Unduh PDF</button>
            </div>
        </div>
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
                        <input id="pengaduanJudul" type="text" class="field-input" placeholder="Contoh: AC Kamar Tidak Dingin / Keran Bocor" required>
                    </div>
                    <div>
                        <label class="field-label" for="pengaduanDetail">Deskripsi Detail Kerusakan</label>
                        <textarea id="pengaduanDetail" rows="3" class="field-input" placeholder="Jelaskan kondisi kerusakan secara singkat..." required></textarea>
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
                    <div style="font-size:12.5px;font-weight:700;margin-bottom:3px;">Kontrak Digital #KTR-2026-021 Terbit</div>
                    <div style="font-size:11.5px;color:var(--text-secondary);">Surat perjanjian sewa Kamar B-11 telah terverifikasi digital.</div>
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
                    <div class="modal-title">Profil Penghuni</div>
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
                    <strong>Raka Pratama</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-soft);font-size:12.5px;">
                    <span style="color:var(--text-muted);">Unit Kamar</span>
                    <strong>Kamar B-11 &bull; Kos Melati Residence</strong>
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
        let currentFilter = 'all';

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

        function applyStatusFilter(status, btnEl) {
            currentFilter = status;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            if (btnEl) {
                btnEl.classList.add('active');
            } else {
                const targetBtn = document.querySelector(`.tab-btn[data-filter="${status}"]`);
                if (targetBtn) targetBtn.classList.add('active');
            }
            filterBills();
        }

        function filterBills() {
            const query = document.getElementById('billSearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('.bill-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                const rowText = row.getAttribute('data-search') || '';
                const matchesStatus = currentFilter === 'all' || rowStatus === currentFilter;
                const matchesSearch = !query || rowText.includes(query);

                if (matchesStatus && matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('emptyFilterRow').style.display = visibleCount === 0 ? '' : 'none';
            document.getElementById('tableInfoText').textContent =
                visibleCount === 0
                    ? 'Tidak ada tagihan yang ditampilkan'
                    : `Menampilkan 1\u2013${visibleCount} dari ${visibleCount} tagihan sewa Kamar B-11`;
        }

        const dropzone = document.getElementById('dropzoneArea');
        const buktiInput = document.getElementById('buktiInput');

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });
        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                buktiInput.files = e.dataTransfer.files;
                handleBuktiSelected(e.dataTransfer.files[0]);
            }
        });

        function handleBuktiSelected(file) {
            if (!file) return;
            const fileText = document.getElementById('selectedFileText');
            if (file.size > 5 * 1024 * 1024) {
                showToast('Ukuran file melebihi batas maksimal 5 MB');
                buktiInput.value = '';
                fileText.style.display = 'none';
                return;
            }
            fileText.textContent = `File dipilih: ${file.name}`;
            fileText.style.display = 'block';
        }

        function submitQrisProof(event) {
            event.preventDefault();

            const row1 = document.querySelector('.bill-row');
            row1.setAttribute('data-status', 'pending');

            document.getElementById('row1DateMain').className = 'date-main amber';
            document.getElementById('row1DateMain').innerHTML = '<span>Diunggah: Hari ini</span>';

            document.getElementById('row1StatusCell').innerHTML =
                '<span class="pill-status pill-pending">&bull; Menunggu Verifikasi</span>';

            document.getElementById('row1ActionCell').innerHTML =
                '<button type="button" class="btn-pdf-row" onclick="showToast(\'Bukti pembayaran sedang diperiksa Admin Kos\')">Menunggu Admin</button>';

            document.getElementById('unpaidTotalValue').textContent = 'Rp 0';
            document.getElementById('heroDueChip').className = 'chip-due-blue';
            document.getElementById('heroDueText').textContent = 'Menunggu Verifikasi Admin';

            document.getElementById('pendingCountValue').textContent = '1 Tagihan';
            const pendingText = document.getElementById('pendingStatusText');
            pendingText.className = 'stat-status-amber';
            pendingText.innerHTML = '<span>&bull; Sedang diperiksa pengelola</span>';

            document.getElementById('countUnpaid').textContent = '0';
            document.getElementById('countPending').textContent = '1';
            document.getElementById('sidebarBillBadge').style.display = 'none';

            filterBills();
            closeModal('qrisModal');
            showToast('Bukti pembayaran QRIS DANA berhasil dikirim ke Admin Kos');
        }

        function openReceipt(kwi, tgh, period, date) {
            document.getElementById('receiptSub').textContent = `Nomor ${kwi} \u2022 Tagihan ${tgh}`;
            document.getElementById('receiptPeriod').textContent = period;
            document.getElementById('receiptDate').textContent = date;
            openModal('receiptModal');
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

        document.addEventListener('DOMContentLoaded', () => {
            if (window.location.hash === '#riwayat') {
                applyStatusFilter('paid');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal('qrisModal');
                closeModal('receiptModal');
                closeModal('complaintModal');
                closeModal('notificationModal');
                closeModal('profileModal');
            }
        });
    </script>
</body>
</html>
