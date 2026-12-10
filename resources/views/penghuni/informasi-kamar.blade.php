<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kamar & Tata Tertib Kos - Kosin Aja</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f4f7fb;
            --bg-surface: #ffffff;
            --bg-dark: #090e1c;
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
            background: #0b1120;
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
            background: #0b1120;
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

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-outline-top {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-primary);
            transition: var(--transition);
        }

        .btn-outline-top svg {
            color: var(--blue);
        }

        .btn-outline-top:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ==================== CONTENT GRID ==================== */
        .content {
            padding: 22px 28px 32px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
        }

        .room-layout-grid {
            display: grid;
            grid-template-columns: 1fr 1.24fr;
            gap: 20px;
            align-items: start;
        }

        .card-surface {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
        }

        /* ==================== LEFT CARD: ROOM PROFILE ==================== */
        .room-photo-wrap {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 220px;
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            margin-bottom: 16px;
        }

        .room-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .badge-verified-overlay {
            position: absolute;
            top: 12px;
            left: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(4px);
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 999px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
        }

        .badge-verified-overlay svg {
            color: var(--blue);
            flex-shrink: 0;
        }

        .room-heading-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .room-title {
            font-size: 16.5px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.015em;
            line-height: 1.3;
            margin-bottom: 4px;
        }

        .room-address {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .room-address svg {
            color: var(--text-light);
            flex-shrink: 0;
        }

        .pill-status-terisi {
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

        .info-stack {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info-box {
            background: #f5f8ff;
            border: 1px solid #ebf1fe;
            border-radius: 12px;
            padding: 13px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .info-box-label {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .info-box-price {
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .price-amount {
            font-size: 19px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .price-unit {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .info-box-value {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .info-box-value svg {
            color: var(--blue);
            flex-shrink: 0;
        }

        .pill-due-date {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #e8f0fe;
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .pill-soft-tag {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .spec-box {
            background: #f2f6ff;
            border: 1px solid #e4ecfd;
            border-radius: 12px;
            padding: 14px 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 2px;
        }

        .spec-icon {
            color: var(--blue);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .spec-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 3px;
        }

        .spec-desc {
            font-size: 12px;
            line-height: 1.5;
            color: var(--text-secondary);
        }

        .spec-desc strong {
            color: var(--text-primary);
            font-weight: 700;
        }

        /* ==================== RIGHT COLUMN ==================== */
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.015em;
            margin-bottom: 4px;
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .pill-blue-tag {
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 8px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Facilities Grid */
        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .facility-item {
            background: #f8fafc;
            border: 1px solid #eef2f6;
            border-radius: 11px;
            padding: 12px 13px;
            display: flex;
            align-items: center;
            gap: 11px;
            transition: var(--transition);
        }

        .facility-item:hover {
            background: #f1f5f9;
            border-color: #e2e8f0;
        }

        .facility-check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--green-soft);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .facility-name {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.25;
            margin-bottom: 2px;
        }

        .facility-detail {
            font-size: 11px;
            color: var(--text-muted);
            line-height: 1.3;
        }

        /* Rules List */
        .rules-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .rule-item {
            background: #f5f8ff;
            border: 1px solid #ebf1fe;
            border-radius: 11px;
            padding: 12px 14px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .rule-num {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            background: #0f172a;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .rule-title {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.35;
            margin-bottom: 3px;
        }

        .rule-desc {
            font-size: 11.5px;
            color: var(--text-muted);
            line-height: 1.45;
        }

        .rules-footer {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .rules-footer-left {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .rules-footer-left svg {
            color: var(--text-light);
            flex-shrink: 0;
        }

        .btn-link-admin {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--blue);
            transition: var(--transition);
        }

        .btn-link-admin:hover {
            color: #1d4ed8;
            transform: translateX(2px);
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
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .modal-subtitle {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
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

        .field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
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
            transition: var(--transition);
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
            background: #0b1120;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary-dark:hover {
            background: #1e293b;
        }

        .admin-contact-card {
            background: #f5f8ff;
            border: 1px solid #e4ecfd;
            border-radius: 12px;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .admin-contact-name {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .admin-contact-role {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .admin-phone-pill {
            background: var(--green-soft);
            color: var(--green);
            border: 1px solid var(--green-border);
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
        }

        /* Toast */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0b1120;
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
            .room-layout-grid {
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
            .facilities-grid {
                grid-template-columns: 1fr;
            }
            .btn-outline-top span {
                display: none;
            }
            .room-heading-row {
                flex-direction: column;
                align-items: flex-start;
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

                <a href="{{ route('penghuni.informasi-kamar') }}" class="nav-item active">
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
                        <span class="breadcrumb-current">Informasi Kamar</span>
                    </div>
                    <h1 class="topbar-title">Informasi Kamar &amp; Tata Tertib Kos</h1>
                </div>
            </div>

            <div class="topbar-actions">
                <button type="button" class="btn-outline-top" onclick="openModal('damageModal')">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                    </svg>
                    <span>Laporkan Kerusakan Kamar</span>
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
            <div class="room-layout-grid">

                <!-- LEFT CARD: DETAIL KAMAR -->
                <section class="card-surface">
                    <div class="room-photo-wrap">
                        <img
                            src="https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=960&q=80"
                            alt="Foto Kamar B-11 Kos Melati Residence"
                            class="room-photo"
                            onerror="this.style.display='none'"
                        >
                        <div class="badge-verified-overlay">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Unit Terverifikasi</span>
                        </div>
                    </div>

                    <div class="room-heading-row">
                        <div>
                            <h2 class="room-title">Kamar B-11 &mdash; Kos Melati Residence</h2>
                            <div class="room-address">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Jl. Talagasari No. 35, Kawali, Kab. Ciamis</span>
                            </div>
                        </div>

                        <span class="pill-status-terisi">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Status: Terisi (Aktif)</span>
                        </span>
                    </div>

                    <div class="info-stack">
                        <!-- Harga Sewa Bulanan -->
                        <div class="info-box">
                            <div>
                                <div class="info-box-label">Harga Sewa Bulanan</div>
                                <div class="info-box-price">
                                    <span class="price-amount">Rp 1.200.000</span>
                                    <span class="price-unit">/ bulan</span>
                                </div>
                            </div>
                            <span class="pill-due-date">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                </svg>
                                <span>Jatuh Tempo: Tgl 5</span>
                            </span>
                        </div>

                        <!-- Kapasitas Kamar -->
                        <div class="info-box">
                            <div>
                                <div class="info-box-label">Kapasitas Kamar</div>
                                <div class="info-box-value">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span>Maksimal 1 Orang</span>
                                </div>
                            </div>
                            <span class="pill-soft-tag">Single Occupancy</span>
                        </div>

                        <!-- Tanggal Mulai Huni -->
                        <div class="info-box">
                            <div>
                                <div class="info-box-label">Tanggal Mulai Huni</div>
                                <div class="info-box-value">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                    <span>05 Desember 2026</span>
                                </div>
                            </div>
                            <span class="pill-soft-tag">Periode Aktif</span>
                        </div>

                        <!-- Spesifikasi Bangunan -->
                        <div class="spec-box">
                            <svg class="spec-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 16v-4M12 8h.01"/>
                            </svg>
                            <div>
                                <div class="spec-title">Spesifikasi Bangunan</div>
                                <div class="spec-desc">
                                    Tipe Kamar: <strong>Standar Deluxe</strong> (Lantai 2, Ventilasi Jendela Luar, Pencahayaan Alami Optimal).
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- RIGHT COLUMN: FASILITAS & PERATURAN -->
                <div class="right-column">

                    <!-- CARD 1: FASILITAS YANG TERSEDIA -->
                    <section class="card-surface">
                        <div class="card-header-row">
                            <div>
                                <h2 class="card-title">Fasilitas yang Tersedia</h2>
                                <p class="card-subtitle">Fasilitas unit dan fasilitas bersama yang dapat dinikmati penghuni Kamar B-11.</p>
                            </div>
                            <span class="pill-blue-tag">Termasuk Biaya Sewa</span>
                        </div>

                        <div class="facilities-grid">
                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">Wi-Fi 100 Mbps</div>
                                    <div class="facility-detail">Fiber Optic Unlimited</div>
                                </div>
                            </div>

                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">Kamar Mandi Dalam</div>
                                    <div class="facility-detail">Shower &amp; Kloset Duduk</div>
                                </div>
                            </div>

                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">Kasur &amp; Lemari</div>
                                    <div class="facility-detail">Springbed 120&times;200 &amp; 2 Pintu</div>
                                </div>
                            </div>

                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">Parkir Motor Beratap</div>
                                    <div class="facility-detail">Akses Gerbang Sensor</div>
                                </div>
                            </div>

                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">Dapur Bersama</div>
                                    <div class="facility-detail">Kompor Gas &amp; Kulkas</div>
                                </div>
                            </div>

                            <div class="facility-item">
                                <span class="facility-check">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="facility-name">CCTV 24 Jam</div>
                                    <div class="facility-detail">Koridor &amp; Area Parkir</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- CARD 2: PERATURAN & TATA TERTIB KOS -->
                    <section class="card-surface">
                        <div class="card-header-row">
                            <div>
                                <h2 class="card-title">Peraturan &amp; Tata Tertib Kos</h2>
                                <p class="card-subtitle">Tata tertib kenyamanan dan keamanan bersama di lingkungan Kos Melati Residence.</p>
                            </div>
                            <span class="pill-blue-tag">Wajib Dipatuhi</span>
                        </div>

                        <div class="rules-list">
                            <div class="rule-item">
                                <span class="rule-num">1</span>
                                <div>
                                    <div class="rule-title">Jam malam tamu berkunjung maksimal pukul 22.00 WIB.</div>
                                    <div class="rule-desc">Tamu lawan jenis dilarang menginap di dalam area kamar demi kenyamanan bersama.</div>
                                </div>
                            </div>

                            <div class="rule-item">
                                <span class="rule-num">2</span>
                                <div>
                                    <div class="rule-title">Dilarang merokok dan membawa hewan peliharaan di kamar.</div>
                                    <div class="rule-desc">Area merokok khusus tersedia di teras luar lantai 1 dengan asbak yang telah disediakan.</div>
                                </div>
                            </div>

                            <div class="rule-item">
                                <span class="rule-num">3</span>
                                <div>
                                    <div class="rule-title">Pembayaran sewa bulanan maksimal tanggal 5 setiap bulan.</div>
                                    <div class="rule-desc">Pembayaran praktis via QRIS DANA di portal ini. Kwitansi digital otomatis terbit setelah verifikasi.</div>
                                </div>
                            </div>

                            <div class="rule-item">
                                <span class="rule-num">4</span>
                                <div>
                                    <div class="rule-title">Wajib menjaga kebersihan dan mematikan alat listrik.</div>
                                    <div class="rule-desc">Mohon matikan AC, lampu, dan peralatan elektronik saat meninggalkan kamar atau bepergian.</div>
                                </div>
                            </div>
                        </div>

                        <div class="rules-footer">
                            <div class="rules-footer-left">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                                </svg>
                                <span>Butuh bantuan pengelola kos?</span>
                            </div>
                            <button type="button" class="btn-link-admin" onclick="openModal('adminModal')">
                                <span>Hubungi Admin Kos</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </section>

                </div>
            </div>
        </main>
    </div>

    <!-- ==================== MODAL: LAPORKAN KERUSAKAN KAMAR ==================== -->
    <div id="damageModal" class="modal-overlay" onclick="handleBackdropClose(event, 'damageModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Laporkan Kerusakan Kamar</div>
                    <div class="modal-subtitle">Unit Kamar B-11 &bull; Kos Melati Residence</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('damageModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="damageForm" onsubmit="submitDamageReport(event)">
                <div class="modal-body">
                    <div>
                        <label class="field-label" for="kerusakanKategori">Kategori Kerusakan</label>
                        <select id="kerusakanKategori" class="field-input" required>
                            <option value="Kamar Mandi & Air">Kamar Mandi &amp; Air</option>
                            <option value="Listrik & Penerangan">Listrik &amp; Penerangan</option>
                            <option value="Furnitur (Kasur / Lemari)">Furnitur (Kasur / Lemari)</option>
                            <option value="Wi-Fi & Jaringan">Wi-Fi &amp; Jaringan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="kerusakanJudul">Ringkasan Masalah</label>
                        <input id="kerusakanJudul" type="text" class="field-input" placeholder="Contoh: Keran shower bocor di kamar mandi" required>
                    </div>
                    <div>
                        <label class="field-label" for="kerusakanDetail">Detail Lokasi &amp; Keterangan</label>
                        <textarea id="kerusakanDetail" rows="3" class="field-input" placeholder="Jelaskan kondisi kerusakan agar teknisi mudah menindaklanjuti..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('damageModal')">Batal</button>
                    <button type="submit" class="btn-primary-dark">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: HUBUNGI ADMIN KOS ==================== -->
    <div id="adminModal" class="modal-overlay" onclick="handleBackdropClose(event, 'adminModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Hubungi Admin Kos</div>
                    <div class="modal-subtitle">Layanan bantuan penghuni Kos Melati Residence</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('adminModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form id="adminForm" onsubmit="submitAdminMessage(event)">
                <div class="modal-body">
                    <div class="admin-contact-card">
                        <div>
                            <div class="admin-contact-name">Budi Santoso</div>
                            <div class="admin-contact-role">Pemilik &amp; Pengelola Kos Melati</div>
                        </div>
                        <span class="admin-phone-pill">0812-3456-7890</span>
                    </div>
                    <div>
                        <label class="field-label" for="pesanAdmin">Pesan untuk Pengelola</label>
                        <textarea id="pesanAdmin" rows="3" class="field-input" placeholder="Tulis pertanyaan atau keperluan Anda terkait Kamar B-11..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('adminModal')">Tutup</button>
                    <button type="submit" class="btn-primary-dark">Kirim Pesan</button>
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
                <a href="{{ route('penghuni.kontrak-sewa') }}" class="btn-primary-dark">Lihat Kontrak Sewa</a>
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
            if (badge) badge.style.display = 'none';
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

        function submitDamageReport(event) {
            event.preventDefault();
            const title = document.getElementById('kerusakanJudul').value.trim();
            document.getElementById('damageForm').reset();
            closeModal('damageModal');
            showToast(`Laporan kerusakan "${title}" berhasil dikirim ke pengelola`);
        }

        function submitAdminMessage(event) {
            event.preventDefault();
            document.getElementById('adminForm').reset();
            closeModal('adminModal');
            showToast('Pesan berhasil dikirim ke Admin Kos (Budi Santoso)');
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
                closeModal('damageModal');
                closeModal('adminModal');
                closeModal('notificationModal');
                closeModal('profileModal');
            }
        });
    </script>
</body>
</html>
