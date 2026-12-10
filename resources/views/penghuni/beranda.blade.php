<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Penghuni - Kosin Aja</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #f4f7fb;
            --bg-surface: #ffffff;
            --bg-dark: #090e1c;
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
            --green-dot: #10b981;
            --green-soft: #ecfdf5;
            --red: #dc2626;
            --red-soft: #fee2e2;
            --amber: #f59e0b;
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
            font-size: 10.5px;
            font-weight: 700;
            line-height: 1.15;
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
            gap: 6px;
            background: var(--green-soft);
            color: var(--green);
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
        }

        .pill-active-resident .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green-dot);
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
            padding-left: 16px;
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

        .topbar-eyebrow {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        .topbar-title {
            font-size: 17px;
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
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--transition);
        }

        .btn-outline-top:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-dark-top {
            padding: 9px 16px;
            border-radius: 10px;
            background: #0b1120;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: var(--transition);
        }

        .btn-dark-top:hover {
            background: #1e293b;
        }

        /* ==================== DASHBOARD CONTENT ==================== */
        .content {
            padding: 22px 26px 32px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px 22px;
            box-shadow: var(--shadow-card);
        }

        /* Row 1: 3 Cards */
        .row-top-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .stat-card {
            border-radius: var(--radius-card);
            padding: 20px 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 138px;
        }

        .stat-card.dark {
            background: var(--bg-dark-grad);
            color: #ffffff;
            border: 1px solid #162036;
        }

        .stat-card.light {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-card);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .stat-label {
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .stat-card.dark .stat-label {
            color: #94a3b8;
        }

        .stat-icon-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.dark-box {
            background: rgba(255, 255, 255, 0.09);
            color: #cbd5e1;
        }

        .stat-icon-box.blue-box {
            background: var(--blue-soft);
            color: var(--blue);
        }

        .stat-icon-box.gray-box {
            background: #f1f5f9;
            color: var(--text-secondary);
        }

        .stat-value {
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -0.03em;
            margin: 10px 0 12px;
            line-height: 1.1;
        }

        .chip-due-amber {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 4px 10px;
            border-radius: 7px;
            background: rgba(245, 158, 11, 0.14);
            border: 1px solid rgba(245, 158, 11, 0.25);
            color: #fbbf24;
            font-size: 11px;
            font-weight: 600;
        }

        .chip-due-blue {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 4px 10px;
            border-radius: 7px;
            background: rgba(37, 99, 235, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.35);
            color: #93c5fd;
            font-size: 11px;
            font-weight: 600;
        }

        .chip-active-green {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            padding: 4px 10px;
            border-radius: 7px;
            background: var(--green-soft);
            color: var(--green);
            font-size: 11px;
            font-weight: 600;
        }

        .status-text-green {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--green);
        }

        .status-text-amber {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #d97706;
        }

        /* Row 2: Stepper + Kontak */
        .row-middle {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 18px;
            align-items: stretch;
        }

        .card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .card-title {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .card-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
            line-height: 1.4;
        }

        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--green-soft);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Horizontal Stepper */
        .stepper-wrap {
            margin: 30px 0 26px;
            padding: 0 28px;
        }

        .stepper-track {
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
        }

        .stepper-line {
            position: absolute;
            top: 14px;
            left: 16.66%;
            right: 16.66%;
            height: 2px;
            background: var(--green-dot);
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .step-marker {
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .step-check-sm {
            width: 18px;
            height: 18px;
            background: #ffffff;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
        }

        .step-check-lg {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--green-dot);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 4px #ffffff;
        }

        .step-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .step-desc {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Contract Document Banner */
        .contract-banner {
            background: #f1f6fe;
            border-radius: 12px;
            padding: 13px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .contract-banner-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .contract-shield-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #ffffff;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .link-blue {
            font-size: 12px;
            font-weight: 700;
            color: var(--blue);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .link-blue:hover {
            text-decoration: underline;
        }

        /* Contact Card */
        .contact-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .contact-info-box {
            margin: 16px 0;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .contact-row {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .contact-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e2e8f0;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-label {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-light);
        }

        .contact-value {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-top: 1px;
        }

        .btn-whatsapp {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #d1fae5;
            background: #f0fdf4;
            color: var(--green);
            font-size: 12.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-whatsapp:hover {
            background: #dcfce7;
        }

        /* Row 3: Daftar Tagihan Sewa Terbaru */
        .table-wrap {
            margin-top: 16px;
            width: 100%;
            overflow-x: auto;
        }

        table.bill-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 680px;
        }

        .bill-table thead th {
            padding: 11px 14px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .bill-table thead th:last-child {
            text-align: right;
        }

        .bill-table tbody td {
            padding: 15px 14px;
            border-bottom: 1px solid var(--border-soft);
            font-size: 13px;
            vertical-align: middle;
        }

        .bill-table tbody tr:last-child td {
            border-bottom: none;
        }

        .bill-table tbody td:last-child {
            text-align: right;
        }

        .cell-title {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 13px;
        }

        .cell-sub {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .cell-sub.danger {
            color: var(--red);
            font-weight: 500;
        }

        .pill-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .pill-unpaid {
            background: var(--red-soft);
            color: var(--red);
        }

        .pill-pending {
            background: var(--blue-badge-bg);
            color: var(--blue);
        }

        .pill-paid {
            background: var(--green-soft);
            color: var(--green);
        }

        .btn-qris-row {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 9px;
            background: #0b1120;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-qris-row:hover {
            background: #1e293b;
        }

        .btn-pdf-row {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12px;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-pdf-row:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* ==================== MODAL OVERLAY & QRIS MODAL ==================== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.52);
            backdrop-filter: blur(2px);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal-qris-box {
            width: 100%;
            max-width: 720px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: var(--shadow-modal);
            overflow: hidden;
            animation: popUp 0.18s ease-out;
        }

        .modal-std-box {
            width: 100%;
            max-width: 480px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: var(--shadow-modal);
            overflow: hidden;
            animation: popUp 0.18s ease-out;
        }

        @keyframes popUp {
            from { opacity: 0; transform: scale(0.97) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-head {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .modal-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .modal-subtitle {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .modal-close-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-secondary);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .modal-close-btn:hover {
            background: #f8fafc;
            color: var(--text-primary);
        }

        .modal-qris-body {
            padding: 20px 24px 14px;
            display: grid;
            grid-template-columns: 235px 1fr;
            gap: 24px;
            align-items: start;
        }

        .qris-panel {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 16px 14px;
            text-align: center;
        }

        .qris-pill {
            display: inline-block;
            background: var(--blue-soft);
            color: var(--blue);
            font-size: 10.5px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 7px;
            margin-bottom: 10px;
        }

        .qris-merchant {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .qris-code-wrap {
            background: #ffffff;
            padding: 12px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-soft);
        }

        .qris-amount {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-primary);
            margin-top: 14px;
            letter-spacing: -0.02em;
        }

        .qris-caption {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .summary-heading {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .summary-grid {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 18px;
        }

        .summary-row {
            display: grid;
            grid-template-columns: 125px 1fr;
            font-size: 12px;
            align-items: center;
        }

        .summary-key {
            color: var(--text-muted);
        }

        .summary-val {
            font-weight: 700;
            color: var(--text-primary);
        }

        .upload-heading {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .dropzone {
            border: 1.5px dashed #cbd5e1;
            border-radius: 11px;
            background: #fafcff;
            padding: 16px 14px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            display: block;
        }

        .dropzone:hover,
        .dropzone.dragover {
            border-color: var(--blue);
            background: var(--blue-soft);
        }

        .dropzone-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--blue);
        }

        .dropzone-sub {
            font-size: 10.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .preview-file-chip {
            margin-top: 8px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--green);
            display: none;
        }

        .info-callout {
            margin-top: 12px;
            background: #eff6ff;
            border-radius: 10px;
            padding: 11px 13px;
            font-size: 11.5px;
            line-height: 1.45;
            color: var(--blue);
        }

        .modal-note {
            padding: 4px 24px 16px;
            font-size: 11px;
            color: var(--text-muted);
        }

        .modal-foot {
            padding: 14px 24px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn-modal-cancel {
            padding: 9px 16px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-primary);
            font-size: 12.5px;
            font-weight: 600;
        }

        .btn-modal-cancel:hover {
            background: #f8fafc;
        }

        .btn-modal-submit {
            padding: 10px 18px;
            border-radius: 9px;
            background: #0b1120;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
        }

        .btn-modal-submit:hover {
            background: #1e293b;
        }

        /* Form inside standard modal */
        .std-body {
            padding: 18px 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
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
        }

        .field-input:focus {
            background: #ffffff;
            border-color: var(--blue);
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
        @media (max-width: 1100px) {
            .row-top-cards {
                grid-template-columns: 1fr;
            }
            .row-middle {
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
            .topbar-left {
                padding-left: 0;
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
            .modal-qris-body {
                grid-template-columns: 1fr;
            }
            .stepper-wrap {
                padding: 0 4px;
            }
            .btn-outline-top span {
                display: none;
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
                <div class="room-mini-title">Kamar B-11 • Kos Melati</div>
                <span class="pill-active-resident">
                    <span class="dot"></span>
                    Penghuni Aktif
                </span>
            </div>

            <!-- Menu Navigation -->
            <nav class="nav-list">
                <a href="{{ route('penghuni.beranda') }}" class="nav-item active">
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
                    <span class="nav-count-blue">2</span>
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
                    <div class="topbar-eyebrow">PORTAL PENGHUNI • KOS MELATI RESIDENCE</div>
                    <h1 class="topbar-title">Selamat Datang, Raka Pratama</h1>
                </div>
            </div>

            <div class="topbar-actions">
                <button type="button" class="btn-outline-top" onclick="openModal('complaintModal')">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                    </svg>
                    <span>Ajukan Keluhan</span>
                </button>

                <button type="button" class="btn-dark-top" onclick="openModal('qrisModal')">
                    <span>Bayar Tagihan QRIS</span>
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

            <!-- ROW 1: 3 SUMMARY CARDS -->
            <section class="row-top-cards">
                <!-- Card 1: Dark Tagihan Bulan Ini -->
                <div class="stat-card dark">
                    <div class="stat-top">
                        <span class="stat-label">TAGIHAN BULAN INI (DES 2026)</span>
                        <span class="stat-icon-box dark-box">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                    </div>

                    <div class="stat-value">Rp 1.200.000</div>

                    <div id="heroDueChip" class="chip-due-amber">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                        <span id="heroDueText">Jatuh Tempo: 05 Des 2026</span>
                    </div>
                </div>

                <!-- Card 2: Unit Kamar & Kontrak Aktif -->
                <div class="stat-card light">
                    <div class="stat-top">
                        <span class="stat-label">UNIT KAMAR & KONTRAK AKTIF</span>
                        <span class="stat-icon-box blue-box">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2m4-4V7a2 2 0 012-2h6a2 2 0 012 2v2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="stat-value">Kamar B-11</div>

                    <div class="chip-active-green">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Aktif s/d 05 Jan 2027</span>
                    </div>
                </div>

                <!-- Card 3: Status Pengaduan Terakhir -->
                <div class="stat-card light">
                    <div class="stat-top">
                        <span class="stat-label">STATUS PENGADUAN TERAKHIR</span>
                        <span class="stat-icon-box gray-box">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                            </svg>
                        </span>
                    </div>

                    <div id="complaintCountValue" class="stat-value">0 Keluhan Aktif</div>

                    <div id="complaintStatusLine" class="status-text-green">
                        <span>●</span>
                        <span>Semua fasilitas kamar berfungsi normal</span>
                    </div>
                </div>
            </section>

            <!-- ROW 2: STEPPER + INFORMASI KONTAK PENGELOLA KOS -->
            <section class="row-middle">
                <!-- Left Card: Status Pengajuan Sewa & Kontrak Digital -->
                <div class="card" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div class="card-head">
                            <div>
                                <h2 class="card-title">Status Pengajuan Sewa & Kontrak Digital</h2>
                                <p class="card-subtitle">Progres administrasi sewa kamar di Kos Melati Residence</p>
                            </div>
                            <span class="badge-verified">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Terverifikasi
                            </span>
                        </div>

                        <!-- Stepper -->
                        <div class="stepper-wrap">
                            <div class="stepper-track">
                                <div class="stepper-line"></div>

                                <!-- Step 1 -->
                                <div class="step-item">
                                    <div class="step-marker">
                                        <span class="step-check-sm">✓</span>
                                    </div>
                                    <div class="step-title">1. Booking Kamar</div>
                                    <div class="step-desc">Selesai, 01 Des 2026</div>
                                </div>

                                <!-- Step 2 -->
                                <div class="step-item">
                                    <div class="step-marker">
                                        <span class="step-check-sm">✓</span>
                                    </div>
                                    <div class="step-title">2. Disetujui Admin</div>
                                    <div class="step-desc">Oleh Budi Santoso</div>
                                </div>

                                <!-- Step 3 -->
                                <div class="step-item">
                                    <div class="step-marker">
                                        <span class="step-check-lg">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="step-title">3. Kontrak Sewa Aktif</div>
                                    <div class="step-desc">#KTR-2026-021</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Banner -->
                    <div class="contract-banner">
                        <div class="contract-banner-left">
                            <span class="contract-shield-icon">
                                <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2L4 5v6.09c0 5.05 3.41 9.76 8 10.91 4.59-1.15 8-5.86 8-10.91V5l-8-3zm-1.06 13.54L7.4 12l1.41-1.41 2.12 2.12 4.24-4.24 1.41 1.41-5.64 5.66z"/>
                                </svg>
                            </span>
                            <span>Dokumen Sah Tersimpan & Dilindungi</span>
                        </div>
                        <button type="button" class="link-blue" onclick="openModal('contractModal')">
                            <span>Lihat Dokumen Kontrak Sewa</span>
                            <span>→</span>
                        </button>
                    </div>
                </div>

                <!-- Right Card: Informasi Kontak Pengelola Kos -->
                <div class="card contact-card">
                    <div>
                        <h2 class="card-title">Informasi Kontak Pengelola Kos</h2>
                        <p class="card-subtitle">Hubungi pemilik jika butuh bantuan cepat terkait fasilitas.</p>

                        <div class="contact-info-box">
                            <div class="contact-row">
                                <div class="contact-icon">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="contact-label">PENGELOLA / PEMILIK</div>
                                    <div class="contact-value">Budi Santoso (Owner)</div>
                                </div>
                            </div>

                            <div class="contact-row">
                                <div class="contact-icon">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="contact-label">LOKASI PROPERTI</div>
                                    <div class="contact-value">Kos Melati Residence (Kawali)</div>
                                </div>
                            </div>

                            <div class="contact-row">
                                <div class="contact-icon">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="contact-label">JAM OPERASIONAL KANTOR</div>
                                    <div class="contact-value">07.00 – 21.00 WIB</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn-whatsapp" onclick="showToast('Membuka chat WhatsApp dengan Budi Santoso...')">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        <span>Hubungi Admin via WhatsApp</span>
                    </button>
                </div>
            </section>

            <!-- ROW 3: DAFTAR TAGIHAN SEWA TERBARU -->
            <section id="daftarTagihanCard" class="card">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Daftar Tagihan Sewa Terbaru</h2>
                        <p class="card-subtitle">Kewajiban sewa bulanan dan status pembayaran kamar Anda</p>
                    </div>
                    <button type="button" class="link-blue" onclick="showToast('Menampilkan seluruh tagihan sewa kamar B-11')">
                        <span>Lihat Semua Tagihan</span>
                        <span>→</span>
                    </button>
                </div>

                <div class="table-wrap">
                    <table class="bill-table">
                        <thead>
                            <tr>
                                <th>NO. TAGIHAN & KONTRAK</th>
                                <th>PERIODE & JATUH TEMPO</th>
                                <th>JUMLAH TAGIHAN</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="billTableBody">
                            <!-- Row 1 -->
                            <tr>
                                <td>
                                    <div class="cell-title">#TGH-2026-085</div>
                                    <div class="cell-sub">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="cell-title">Desember 2026</div>
                                    <div class="cell-sub danger">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                        </svg>
                                        <span>Jatuh tempo 05 Des 2026</span>
                                    </div>
                                </td>
                                <td><span class="cell-title">Rp 1.200.000</span></td>
                                <td id="row1StatusCell">
                                    <span class="pill-status pill-unpaid">! Belum Bayar</span>
                                </td>
                                <td id="row1ActionCell">
                                    <button type="button" class="btn-qris-row" onclick="openModal('qrisModal')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m2-3h2v6h-6v-2"/>
                                        </svg>
                                        <span>Bayar via QRIS DANA</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr>
                                <td>
                                    <div class="cell-title">#TGH-2026-052</div>
                                    <div class="cell-sub">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="cell-title">November 2026</div>
                                    <div class="cell-sub">Dibayar pada 04 Nov 2026</div>
                                </td>
                                <td><span class="cell-title">Rp 1.200.000</span></td>
                                <td>
                                    <span class="pill-status pill-paid">✓ Lunas</span>
                                </td>
                                <td>
                                    <button type="button" class="btn-pdf-row" onclick="openModal('receiptModal')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>Kwitansi PDF</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <!-- ==================== MODAL 1: BAYAR QRIS DANA ==================== -->
    <div id="qrisModal" class="modal-overlay" onclick="handleBackdropClose(event, 'qrisModal')">
        <div class="modal-qris-box">
            <div class="modal-head">
                <div>
                    <h3 class="modal-title">Bayar QRIS DANA</h3>
                    <p class="modal-subtitle">Selesaikan tagihan sewa dan kirim bukti pembayaran untuk diverifikasi.</p>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeModal('qrisModal')" aria-label="Tutup">&times;</button>
            </div>

            <form id="qrisPaymentForm" onsubmit="submitQrisProof(event)">
                <div class="modal-qris-body">
                    <!-- Left QRIS Panel -->
                    <div class="qris-panel">
                        <span class="qris-pill">QRIS DANA</span>
                        <div class="qris-merchant">Kos Melati Residence</div>
                        <div class="qris-code-wrap">
                            <!-- Crisp SVG QR Code Preview -->
                            <svg width="146" height="146" viewBox="0 0 29 29" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
                                <rect width="29" height="29" fill="#ffffff"/>
                                <!-- Top-Left Finder -->
                                <path fill="#0b1120" d="M0,0 h7v7h-7z M1,1 v5h5v-5z M2,2 h3v3h-3z"/>
                                <!-- Top-Right Finder -->
                                <path fill="#0b1120" d="M22,0 h7v7h-7z M23,1 v5h5v-5z M24,2 h3v3h-3z"/>
                                <!-- Bottom-Left Finder -->
                                <path fill="#0b1120" d="M0,22 h7v7h-7z M1,23 v5h5v-5z M2,24 h3v3h-3z"/>
                                <!-- Data Matrix Pattern -->
                                <path fill="#0b1120" d="
                                    M9,0 h2v1h-2z M13,0 h3v2h-3z M18,0 h2v1h-2z
                                    M8,2 h3v2h-3z M12,3 h2v2h-2z M16,2 h4v1h-4z
                                    M9,5 h2v3h-2z M13,6 h2v2h-2z M17,5 h3v2h-3z
                                    M0,8 h2v2h-2z M4,8 h3v2h-3z M9,9 h4v2h-4z M15,8 h2v3h-2z M19,9 h3v2h-3z M24,8 h3v2h-3z
                                    M1,11 h3v2h-3z M6,11 h2v3h-2z M11,12 h3v2h-3z M16,12 h2v2h-2z M20,11 h4v2h-4z M26,11 h3v2h-3z
                                    M0,14 h2v3h-2z M3,15 h3v2h-3z M8,14 h2v3h-2z M12,15 h4v2h-4z M18,14 h3v2h-3z M23,14 h2v3h-2z M27,15 h2v2h-2z
                                    M1,18 h4v2h-4z M7,18 h3v2h-3z M12,18 h2v3h-2z M16,18 h3v2h-3z M20,18 h4v4h-4z M26,18 h3v2h-3z
                                    M8,21 h3v2h-3z M13,22 h3v2h-3z M18,21 h2v3h-2z M25,21 h2v3h-2z
                                    M9,24 h2v3h-2z M13,25 h2v4h-2z M17,24 h4v2h-4z M22,25 h3v2h-3z M26,24 h3v3h-3z
                                    M8,27 h4v2h-4z M16,27 h3v2h-3z M21,28 h3v1h-3z M26,28 h3v1h-3z
                                "/>
                            </svg>
                        </div>
                        <div class="qris-amount">Rp1.200.000</div>
                        <div class="qris-caption">Pratinjau QRIS • simulasi, bukan pembayaran</div>
                    </div>

                    <!-- Right Details & Upload -->
                    <div>
                        <div class="summary-heading">Ringkasan tagihan sewa</div>
                        <div class="summary-grid">
                            <div class="summary-row">
                                <span class="summary-key">Nomor tagihan</span>
                                <span class="summary-val">#TGH-2026-085</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-key">Nama penghuni</span>
                                <span class="summary-val">Raka Pratama</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-key">Kamar / kontrak</span>
                                <span class="summary-val">B-11 / #KTR-2026-021</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-key">Periode sewa</span>
                                <span class="summary-val">Desember 2026</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-key">Jatuh tempo</span>
                                <span class="summary-val">05 Desember 2026</span>
                            </div>
                        </div>

                        <div class="upload-heading">Bukti pembayaran</div>
                        <label id="dropzoneArea" class="dropzone" for="buktiInput">
                            <input type="file" id="buktiInput" accept="image/png,image/jpeg" style="display:none;" onchange="handleBuktiSelected(this.files[0])">
                            <div class="dropzone-title">Pilih atau letakkan bukti pembayaran</div>
                            <div class="dropzone-sub">JPG atau PNG • maksimal 5 MB</div>
                            <div id="selectedFileText" class="preview-file-chip"></div>
                        </label>

                        <div class="info-callout">
                            Bukti pembayaran akan diperiksa Admin Kos.<br>
                            Status tagihan diperbarui setelah disetujui.
                        </div>
                    </div>
                </div>

                <div class="modal-note">
                    Prototipe interaksi — unggahan dan pembayaran tidak diproses.
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn-modal-cancel" onclick="closeModal('qrisModal')">Batal</button>
                    <button type="submit" class="btn-modal-submit">Kirim Bukti Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL 2: AJUKAN KELUHAN ==================== -->
    <div id="complaintModal" class="modal-overlay" onclick="handleBackdropClose(event, 'complaintModal')">
        <div class="modal-std-box">
            <div class="modal-head">
                <div>
                    <h3 class="modal-title">Ajukan Keluhan Fasilitas</h3>
                    <p class="modal-subtitle">Laporkan kendala pada Kamar B-11 ke pengelola kos.</p>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeModal('complaintModal')">&times;</button>
            </div>
            <form id="complaintForm" onsubmit="submitComplaint(event)">
                <div class="std-body">
                    <div>
                        <label class="field-label" for="keluhanKategori">Kategori Fasilitas</label>
                        <select id="keluhanKategori" class="field-input">
                            <option value="AC & Kelistrikan">AC & Kelistrikan</option>
                            <option value="Air & Kamar Mandi">Air & Kamar Mandi</option>
                            <option value="Wi-Fi & Internet">Wi-Fi & Internet</option>
                            <option value="Pintu & Furniture">Pintu & Furniture</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="keluhanJudul">Judul Keluhan</label>
                        <input id="keluhanJudul" type="text" class="field-input" placeholder="Contoh: Lampu kamar mandi redup" required>
                    </div>
                    <div>
                        <label class="field-label" for="keluhanDetail">Keterangan Tambahan</label>
                        <textarea id="keluhanDetail" rows="3" class="field-input" placeholder="Jelaskan kendala secara singkat..." required></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-modal-cancel" onclick="closeModal('complaintModal')">Batal</button>
                    <button type="submit" class="btn-modal-submit">Kirim Keluhan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL 3: DOKUMEN KONTRAK SEWA ==================== -->
    <div id="contractModal" class="modal-overlay" onclick="handleBackdropClose(event, 'contractModal')">
        <div class="modal-std-box">
            <div class="modal-head">
                <div>
                    <h3 class="modal-title">Dokumen Kontrak Sewa Digital</h3>
                    <p class="modal-subtitle">Nomor Kontrak #KTR-2026-021 • Terverifikasi</p>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeModal('contractModal')">&times;</button>
            </div>
            <div class="std-body">
                <div class="summary-grid" style="margin-bottom:0; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid var(--border-soft);">
                    <div class="summary-row">
                        <span class="summary-key">Penghuni</span>
                        <span class="summary-val">Raka Pratama</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Unit Kamar</span>
                        <span class="summary-val">Kamar B-11 (Kos Melati Residence)</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Pengelola Kos</span>
                        <span class="summary-val">Budi Santoso (Owner)</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Masa Berlaku</span>
                        <span class="summary-val">05 Des 2026 s/d 05 Jan 2027</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Biaya Sewa</span>
                        <span class="summary-val">Rp 1.200.000 / bulan</span>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('contractModal')">Tutup</button>
                <button type="button" class="btn-modal-submit" onclick="closeModal('contractModal'); showToast('Simulasi unduh kontrak #KTR-2026-021.pdf')">Unduh PDF</button>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL 4: KWITANSI PDF ==================== -->
    <div id="receiptModal" class="modal-overlay" onclick="handleBackdropClose(event, 'receiptModal')">
        <div class="modal-std-box">
            <div class="modal-head">
                <div>
                    <h3 class="modal-title">Kwitansi Pembayaran #TGH-2026-052</h3>
                    <p class="modal-subtitle">Pembayaran terverifikasi Lunas • 04 Nov 2026</p>
                </div>
                <button type="button" class="modal-close-btn" onclick="closeModal('receiptModal')">&times;</button>
            </div>
            <div class="std-body">
                <div class="summary-grid" style="margin-bottom:0; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid var(--border-soft);">
                    <div class="summary-row">
                        <span class="summary-key">No. Tagihan</span>
                        <span class="summary-val">#TGH-2026-052</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Periode Sewa</span>
                        <span class="summary-val">November 2026</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Metode</span>
                        <span class="summary-val">QRIS DANA</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Nominal</span>
                        <span class="summary-val">Rp 1.200.000</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Status</span>
                        <span class="summary-val" style="color:var(--green);">Lunas</span>
                    </div>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('receiptModal')">Tutup</button>
                <button type="button" class="btn-modal-submit" onclick="closeModal('receiptModal'); showToast('Mengunduh Kwitansi #TGH-2026-052.pdf')">Download PDF</button>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div id="toast" class="toast">
        <span style="color:#10b981;">●</span>
        <span id="toastText">Notifikasi</span>
    </div>

    <!-- ==================== VANILLA JS ==================== -->
    <script>
        let keluhanCount = 0;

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

        function selectNav(el) {
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');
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

        // Drag & drop + file picker for QRIS proof
        const dropzone = document.getElementById('dropzoneArea');
        const buktiInput = document.getElementById('buktiInput');

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('dragover');
        });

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
            const maxBytes = 5 * 1024 * 1024;
            if (file.size > maxBytes) {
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

            // Update UI simulation (Frontend only)
            document.getElementById('row1StatusCell').innerHTML =
                '<span class="pill-status pill-pending">• Menunggu Verifikasi</span>';

            document.getElementById('row1ActionCell').innerHTML =
                '<button type="button" class="btn-pdf-row" onclick="showToast(\'Bukti pembayaran sedang diperiksa Admin Kos\')">Menunggu Admin</button>';

            const heroChip = document.getElementById('heroDueChip');
            heroChip.className = 'chip-due-blue';
            document.getElementById('heroDueText').textContent = 'Menunggu Verifikasi Admin';

            document.getElementById('sidebarBillBadge').style.display = 'none';

            closeModal('qrisModal');
            showToast('Simulasi berhasil: Bukti pembayaran dikirim ke Admin Kos');
        }

        function submitComplaint(event) {
            event.preventDefault();
            const title = document.getElementById('keluhanJudul').value.trim();

            keluhanCount += 1;
            document.getElementById('complaintCountValue').textContent = `${keluhanCount} Keluhan Aktif`;

            const statusLine = document.getElementById('complaintStatusLine');
            statusLine.className = 'status-text-amber';
            statusLine.innerHTML = `<span>●</span><span>Keluhan terbaru: ${title}</span>`;

            document.getElementById('complaintForm').reset();
            closeModal('complaintModal');
            showToast('Simulasi keluhan berhasil diajukan ke pengelola');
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
