<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pembayaran Sewa - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .breadcrumb { font-size: 12px; margin-bottom: 0; }
        .breadcrumb-current { color: var(--text-primary); font-weight: 700; }

        .page-header-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .page-title-wrap { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px; }
        .page-title { font-size: 20px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.02em; }
        .room-tag-pill { background: var(--blue-soft); color: var(--blue); font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 8px; }
        .page-subtitle { font-size: 12.5px; color: var(--text-muted); line-height: 1.45; }
        .page-header-actions { display: flex; align-items: center; gap: 10px; position: relative; }

        .period-dropdown {
            position: absolute;
            top: 44px;
            left: 0;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
            padding: 6px;
            min-width: 175px;
            z-index: 30;
            display: none;
        }

        .period-dropdown.open { display: block; }

        .period-option { width: 100%; text-align: left; padding: 8px 11px; border-radius: 8px; font-size: 12px; font-weight: 600; color: var(--text-secondary); }
        .period-option:hover, .period-option.active { background: var(--blue-soft); color: var(--blue); }

        .summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

        .stat-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 20px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 140px;
        }

        .stat-card.dark { background: var(--bg-dark-grad); border-color: #1e293b; color: #ffffff; }
        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .stat-label-upper { font-size: 10.5px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); }
        .stat-card.dark .stat-label-upper { color: #94a3b8; }

        .stat-icon-box {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-value { font-size: 27px; font-weight: 800; letter-spacing: -0.025em; line-height: 1.15; margin-bottom: 12px; }
        .stat-sub-green { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: var(--green); }
        .stat-card.dark .stat-sub-green { color: #34d399; }

        .pill-ref-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-badge-bg);
            color: var(--blue);
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 8px;
            width: fit-content;
        }

        .table-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 18px; flex-wrap: wrap; }
        .filter-tabs { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .tab-btn { padding: 8px 13px; border-radius: 9px; font-size: 12px; font-weight: 600; color: var(--text-secondary); transition: var(--transition); }
        .tab-btn:hover { background: #f1f5f9; color: var(--text-primary); }
        .tab-btn.active { background: var(--bg-dark); color: #ffffff; }

        .search-wrap { position: relative; width: 280px; max-width: 100%; }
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

        .table-wrap { border: 1px solid var(--border-soft); border-radius: 12px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 720px; }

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

        thead th:last-child { text-align: right; }
        tbody td { padding: 16px; border-bottom: 1px solid var(--border-soft); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #fafcff; }

        .pay-id { font-size: 13px; font-weight: 800; color: var(--text-primary); margin-bottom: 2px; }
        .pay-date, .ref-period { font-size: 11.5px; color: var(--text-muted); }
        .ref-tgh { font-size: 12.5px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px; }
        .pay-amount { font-size: 13.5px; font-weight: 800; color: var(--text-primary); }
        .method-status-stack { display: flex; flex-direction: column; align-items: flex-start; gap: 5px; }

        .pill-method-qris { display: inline-flex; align-items: center; gap: 5px; background: var(--blue-soft); color: var(--blue); font-size: 10.5px; font-weight: 700; padding: 3px 8px; border-radius: 6px; }
        .pill-status-ok { display: inline-flex; align-items: center; gap: 4px; background: var(--green-soft); color: var(--green); border: 1px solid var(--green-border); font-size: 10.5px; font-weight: 700; padding: 2px 8px; border-radius: 999px; }

        .action-cell { text-align: right; }

        .btn-bukti-row {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-badge-bg);
            color: var(--text-primary);
            font-size: 11.5px;
            font-weight: 700;
            padding: 8px 13px;
            border-radius: 9px;
            transition: var(--transition);
            text-align: left;
            line-height: 1.2;
        }

        .btn-bukti-row svg { color: var(--blue); flex-shrink: 0; }
        .btn-bukti-row:hover { background: var(--blue-badge-bg); }
        .empty-row-msg { text-align: center; padding: 28px 16px; font-size: 13px; color: var(--text-muted); }

        .table-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; flex-wrap: wrap; }
        .table-info { font-size: 12px; color: var(--text-muted); }
        .pagination { display: flex; align-items: center; gap: 6px; }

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
        }

        .page-btn.active { background: var(--bg-dark); border-color: var(--bg-dark); color: #ffffff; }

        .security-banner {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: var(--shadow-card);
        }

        .security-banner-left { display: flex; align-items: center; gap: 12px; }
        .shield-circle { width: 36px; height: 36px; border-radius: 50%; background: var(--blue-soft); color: var(--blue); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .security-title { font-size: 12.5px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px; }
        .security-desc { font-size: 11.5px; color: var(--text-muted); }

        .btn-help-link { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; color: var(--blue); transition: var(--transition); }
        .btn-help-link:hover { color: #1d4ed8; transform: translateX(2px); }

        .modal-card.receipt-wide { max-width: 780px; }
        .modal-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .receipt-grid { display: grid; grid-template-columns: 0.92fr 1.25fr; gap: 18px; }
        .proof-panel { border: 1px solid var(--border); border-radius: 14px; padding: 14px; background: #f8fafc; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; }
        .proof-panel-head { display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--text-muted); }
        .dana-slip { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; font-size: 11.5px; }
        .dana-slip-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .dana-badge { background: #0284c7; color: #ffffff; font-weight: 800; font-size: 10px; padding: 3px 7px; border-radius: 5px; }
        .dana-total-box { text-align: center; padding: 10px 0 12px; border-bottom: 1px dashed var(--border); margin-bottom: 10px; }
        .dana-total-val { font-size: 20px; font-weight: 800; color: var(--text-primary); margin: 2px 0; }
        .slip-kv { display: flex; justify-content: space-between; gap: 8px; padding: 4px 0; font-size: 11px; }
        .slip-kv span:first-child { color: var(--text-muted); }
        .slip-kv strong { color: var(--text-primary); text-align: right; }
        .proof-actions-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .btn-proof-sm { padding: 7px 10px; border-radius: 8px; border: 1px solid var(--border); background: #ffffff; font-size: 11.5px; font-weight: 600; color: var(--text-primary); display: inline-flex; align-items: center; justify-content: center; gap: 5px; }

        .kwitansi-panel { display: flex; flex-direction: column; gap: 12px; }
        .kwitansi-head { display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--text-muted); }
        .salinan-pill { background: var(--blue-soft); color: var(--blue); font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 6px; }
        .kwitansi-kv-list { display: flex; flex-direction: column; gap: 7px; font-size: 12px; }
        .kwitansi-kv { display: flex; justify-content: space-between; gap: 10px; }
        .kwitansi-kv span:first-child { color: var(--text-muted); }
        .kwitansi-kv strong { color: var(--text-primary); text-align: right; }
        .kwitansi-breakdown { background: #f8fafc; border: 1px solid var(--border-soft); border-radius: 10px; padding: 10px 12px; display: flex; flex-direction: column; gap: 6px; font-size: 11.5px; }
        .kwitansi-total-row { display: flex; align-items: center; justify-content: space-between; padding-top: 8px; border-top: 1px solid var(--border-soft); }
        .kwitansi-note-green { background: var(--green-soft); border: 1px solid var(--green-border); border-radius: 10px; padding: 10px 12px; font-size: 11px; line-height: 1.45; color: var(--green); }

        @media (max-width: 1080px) { .summary-grid { grid-template-columns: 1fr; } }
        @media (max-width: 720px) {
            .receipt-grid { grid-template-columns: 1fr; }
            .search-wrap { width: 100%; }
        }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'riwayat-pembayaran'])

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-toggle-btn" onclick="toggleSidebar(true)" aria-label="Buka Sidebar">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="breadcrumb">
                    <a href="{{ route('penghuni.beranda') }}">Beranda</a>
                    <span>&gt;</span>
                    <span class="breadcrumb-current">Riwayat Pembayaran</span>
                </div>
            </div>

            <div class="topbar-actions">
                <button type="button" class="btn-outline-top" onclick="downloadRekap()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Unduh Rekap Transaksi</span>
                </button>

                <a href="{{ route('penghuni.profil') }}" class="avatar-circle" title="Profil Penghuni">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </a>
            </div>
        </header>

        <main class="content">
            <div class="page-header-row">
                <div>
                    <div class="page-title-wrap">
                        <h1 class="page-title">Riwayat Pembayaran Sewa</h1>
                        <span class="room-tag-pill">Kamar B-11</span>
                    </div>
                    <p class="page-subtitle">Arsip seluruh transaksi pembayaran kos, bukti setor resmi, dan status verifikasi bendahara pengelola.</p>
                </div>

                <div class="page-header-actions">
                    <button type="button" class="btn-outline-top" onclick="togglePeriodMenu()">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span id="periodLabel">Filter Periode</span>
                    </button>

                    <div id="periodDropdown" class="period-dropdown">
                        <button type="button" class="period-option active" onclick="setPeriodFilter('all', 'Filter Periode', this)">Semua Periode (2026)</button>
                        <button type="button" class="period-option" onclick="setPeriodFilter('nov', 'November 2026', this)">November 2026</button>
                        <button type="button" class="period-option" onclick="setPeriodFilter('okt', 'Oktober 2026', this)">Oktober 2026</button>
                    </div>

                    <button type="button" class="btn-dark-top" onclick="window.print()">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh Semua Kwitansi</span>
                    </button>
                </div>
            </div>

            <section class="summary-grid">
                <div class="stat-card dark">
                    <div>
                        <div class="stat-top"><span class="stat-label-upper">Total Pembayaran Terverifikasi</span></div>
                        <div class="stat-value">Rp 2.400.000</div>
                    </div>
                    <span class="stat-sub-green">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>2 Transaksi Lunas &bull; QRIS DANA</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label-upper">Menunggu Verifikasi</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">0 Transaksi</div>
                    </div>
                    <span class="stat-sub-green">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Semua bukti transfer telah diproses</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label-upper">Pembayaran Terakhir</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                            </span>
                        </div>
                        <div class="stat-value">04 Nov 2026</div>
                    </div>
                    <span class="pill-ref-tag"><span># Tagihan #TGH-2026-052</span></span>
                </div>
            </section>

            <section class="card-surface">
                <div class="table-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="tab-btn active" onclick="setStatusTab('all', this)">Semua Riwayat (2)</button>
                        <button type="button" class="tab-btn" onclick="setStatusTab('approved', this)">Disetujui (2)</button>
                        <button type="button" class="tab-btn" onclick="setStatusTab('pending', this)">Menunggu (0)</button>
                        <button type="button" class="tab-btn" onclick="setStatusTab('rejected', this)">Ditolak (0)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
                        <input id="historySearchInput" type="text" class="search-input" placeholder="Cari ID pembayaran atau nomor tagihan..." oninput="filterHistory()">
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID Pembayaran &amp; Tanggal</th>
                                <th>Referensi Tagihan</th>
                                <th>Jumlah Bayar</th>
                                <th>Metode &amp; Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="history-row" data-status="approved" data-period="nov" data-search="pay-s-2026-019 tgh-2026-052 november nov 2026">
                                <td>
                                    <div class="pay-id">#PAY-S-2026-019</div>
                                    <div class="pay-date">04 Nov 2026, 11:20 WIB</div>
                                </td>
                                <td>
                                    <div class="ref-tgh">#TGH-2026-052</div>
                                    <div class="ref-period">Sewa November 2026</div>
                                </td>
                                <td><div class="pay-amount">Rp 1.200.000</div></td>
                                <td>
                                    <div class="method-status-stack">
                                        <span class="pill-method-qris"><span>QRIS DANA</span></span>
                                        <span class="pill-status-ok"><span>&#10003; Disetujui</span></span>
                                    </div>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-bukti-row" onclick="openReceiptDetail('#PAY-S-2026-019', '#TGH-2026-052', '#KWI-2026-019', 'Sewa Bulan November 2026', '04 Nov 2026, 11:20 WIB', '04 Nov 2026, 13:05 WIB', 'DANAPAY2026110488192')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Bukti &amp;<br>Kwitansi</span>
                                    </button>
                                </td>
                            </tr>

                            <tr class="history-row" data-status="approved" data-period="okt" data-search="pay-s-2026-008 tgh-2026-024 oktober okt 2026">
                                <td>
                                    <div class="pay-id">#PAY-S-2026-008</div>
                                    <div class="pay-date">03 Okt 2026, 09:45 WIB</div>
                                </td>
                                <td>
                                    <div class="ref-tgh">#TGH-2026-024</div>
                                    <div class="ref-period">Sewa Oktober 2026</div>
                                </td>
                                <td><div class="pay-amount">Rp 1.200.000</div></td>
                                <td>
                                    <div class="method-status-stack">
                                        <span class="pill-method-qris"><span>QRIS DANA</span></span>
                                        <span class="pill-status-ok"><span>&#10003; Disetujui</span></span>
                                    </div>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-bukti-row" onclick="openReceiptDetail('#PAY-S-2026-008', '#TGH-2026-024', '#KWI-2026-011', 'Sewa Bulan Oktober 2026', '03 Okt 2026, 09:45 WIB', '03 Okt 2026, 10:15 WIB', 'DANAPAY2026100355104')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Bukti &amp;<br>Kwitansi</span>
                                    </button>
                                </td>
                            </tr>

                            <tr id="emptyHistoryRow" style="display:none;">
                                <td colspan="5" class="empty-row-msg">Tidak ada transaksi pembayaran yang sesuai dengan filter.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <div id="historyInfoText" class="table-info">Menampilkan 1&ndash;2 dari 2 transaksi pembayaran sewa</div>
                    <div class="pagination">
                        <button type="button" class="page-btn" onclick="showToast('Halaman pertama')">&lt;</button>
                        <button type="button" class="page-btn active">1</button>
                        <button type="button" class="page-btn" onclick="showToast('Semua transaksi sudah ditampilkan')">&gt;</button>
                    </div>
                </div>
            </section>

            <section class="security-banner">
                <div class="security-banner-left">
                    <div class="shield-circle">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <div class="security-title">Semua kwitansi sah dan terenkripsi digital</div>
                        <div class="security-desc">Dokumen tanda terima dilengkapi stempel verifikasi pengelola kos untuk keperluan administrasi dan klaim.</div>
                    </div>
                </div>

                <button type="button" class="btn-help-link" onclick="openModal('helpPaymentModal')">
                    <span>Pusat Bantuan Pembayaran</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </section>
        </main>
    </div>

    <!-- MODAL: DETAIL BUKTI & KWITANSI PEMBAYARAN -->
    <div id="receiptDetailModal" class="modal-overlay" onclick="handleBackdropClose(event, 'receiptDetailModal')">
        <div class="modal-card receipt-wide">
            <div class="modal-header">
                <div>
                    <div class="modal-title-row">
                        <span class="modal-title">Detail Bukti &amp; Kwitansi Pembayaran</span>
                        <span class="pill-status-ok">&#10003; Disetujui &amp; Lunas</span>
                        <span class="pill-method-qris">QRIS DANA</span>
                    </div>
                    <div id="modalPayMeta" class="modal-subtitle">ID Pembayaran <strong>#PAY-S-2026-019</strong> &bull; Tagihan <strong>#TGH-2026-052</strong></div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('receiptDetailModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="modal-body">
                <div class="receipt-grid">
                    <div class="proof-panel">
                        <div>
                            <div class="proof-panel-head" style="margin-bottom:10px;">
                                <span>Bukti Transfer Terlampir</span>
                                <span style="color:var(--blue);">PNG &bull; 428 KB</span>
                            </div>

                            <div class="dana-slip">
                                <div class="dana-slip-top">
                                    <div style="display:flex;align-items:center;gap:6px;">
                                        <span class="dana-badge">DANA</span>
                                        <span style="font-size:10px;font-weight:700;color:var(--text-secondary);">QRIS DOMPET DIGITAL</span>
                                    </div>
                                    <span style="color:var(--green);font-weight:700;font-size:10.5px;">&#10003; Berhasil</span>
                                </div>

                                <div class="dana-total-box">
                                    <div style="font-size:10px;color:var(--text-muted);">Total Bayar Transaksi</div>
                                    <div class="dana-total-val">Rp 1.200.000</div>
                                    <div id="slipPayTime" style="font-size:10px;color:var(--text-muted);">04 Nov 2026, 11:20 WIB</div>
                                </div>

                                <div class="slip-kv"><span>Merchant Penerima:</span><strong>Kos Melati Residence</strong></div>
                                <div class="slip-kv"><span>Sumber Pembayaran:</span><strong>Saldo DANA (0812-****-8819)</strong></div>
                                <div class="slip-kv"><span>ID Transaksi DANA:</span><strong id="slipTxId">DANAPAY2026110488192</strong></div>
                            </div>
                        </div>

                        <div class="proof-actions-row">
                            <button type="button" class="btn-proof-sm" onclick="showToast('Menampilkan pratinjau ukuran penuh bukti transfer')">Perbesar Bukti</button>
                            <button type="button" class="btn-proof-sm" onclick="showToast('Mengunduh foto bukti transfer (PNG)...')">Unduh Foto</button>
                        </div>
                    </div>

                    <div class="kwitansi-panel">
                        <div class="kwitansi-head">
                            <span>Rincian Kwitansi Resmi Kosin Aja</span>
                            <span class="salinan-pill">SALINAN SAH #1</span>
                        </div>

                        <div class="kwitansi-kv-list">
                            <div class="kwitansi-kv"><span>Nomor Kwitansi</span><strong id="kwiNumber">#KWI-2026-019</strong></div>
                            <div class="kwitansi-kv"><span>Nama Penghuni</span><strong>Raka Pratama</strong></div>
                            <div class="kwitansi-kv"><span>Unit Kamar &amp; Kontrak</span><strong>Kamar B-11 (Lantai 2) &bull; #KTR-2026-021</strong></div>
                            <div class="kwitansi-kv"><span>Periode Tagihan</span><strong id="kwiPeriod">Sewa Bulan November 2026</strong></div>
                            <div class="kwitansi-kv"><span>Tanggal Bayar</span><strong id="kwiPayDate">04 Nov 2026, 11:20 WIB</strong></div>
                            <div class="kwitansi-kv"><span>Tanggal Diverifikasi</span><strong id="kwiVerifyDate">04 Nov 2026, 13:05 WIB</strong></div>
                        </div>

                        <div class="kwitansi-breakdown">
                            <div class="kwitansi-kv"><span>Sewa Pokok Kamar Standar B</span><strong>Rp 1.150.000</strong></div>
                            <div class="kwitansi-kv"><span>Iuran Kebersihan &amp; Wi-Fi</span><strong>Rp 50.000</strong></div>
                            <div class="kwitansi-kv"><span>Biaya Layanan Gerbang QRIS</span><strong style="color:var(--green);">Rp 0 (Gratis)</strong></div>
                        </div>

                        <div class="kwitansi-total-row">
                            <div>
                                <div style="font-size:11px;font-weight:800;text-transform:uppercase;">Total Nominal Lunas</div>
                                <div style="font-size:10.5px;color:var(--text-muted);">Lunas melalui DANA QRIS</div>
                            </div>
                            <div style="font-size:20px;font-weight:800;color:var(--blue);">Rp 1.200.000</div>
                        </div>

                        <div class="kwitansi-note-green">
                            Pembayaran ini telah diverifikasi secara sah oleh pengelola <strong>Kos Melati Residence</strong>. Dokumen kwitansi elektronik tersimpan dengan tanda tangan digital terenkripsi pada sistem cloud Kosin Aja.
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="justify-content:space-between;">
                <button type="button" class="btn-cancel" onclick="closeModal('receiptDetailModal')">Tutup</button>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn-cancel" onclick="showToast('Tautan kwitansi disalin ke clipboard')">Bagikan</button>
                    <button type="button" class="btn-primary-dark" onclick="window.print()">Cetak / Unduh Kwitansi PDF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: PUSAT BANTUAN PEMBAYARAN -->
    <div id="helpPaymentModal" class="modal-overlay" onclick="handleBackdropClose(event, 'helpPaymentModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Pusat Bantuan Pembayaran</div>
                    <div class="modal-subtitle">Informasi verifikasi dan bukti setor Kos Melati Residence.</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('helpPaymentModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="modal-body" style="font-size:12.5px;color:var(--text-secondary);line-height:1.55;">
                <p><strong>1. Berapa lama proses verifikasi QRIS DANA?</strong><br>Admin Kos memverifikasi bukti transfer maksimal 1&times;24 jam kerja setelah diunggah.</p>
                <p><strong>2. Apakah kwitansi digital ini sah untuk klaim kantor/orang tua?</strong><br>Ya, setiap kwitansi dilengkapi nomor unik dan stempel verifikasi digital pengelola kos.</p>
                <p><strong>3. Butuh bantuan langsung?</strong><br>Hubungi Pengelola Kos (Budi Santoso) di <strong>0812-3456-7890</strong>.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-primary-dark" onclick="closeModal('helpPaymentModal')">Mengerti</button>
            </div>
        </div>
    </div>

    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script src="{{ asset('js/penghuni.js') }}"></script>
    <script>
        let currentStatusTab = 'all';
        let currentPeriod = 'all';

        function togglePeriodMenu() {
            document.getElementById('periodDropdown').classList.toggle('open');
        }

        function setPeriodFilter(period, label, btn) {
            currentPeriod = period;
            document.getElementById('periodLabel').textContent = label;
            document.querySelectorAll('.period-option').forEach((o) => o.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('periodDropdown').classList.remove('open');
            filterHistory();
        }

        function setStatusTab(status, btn) {
            currentStatusTab = status;
            document.querySelectorAll('.tab-btn').forEach((t) => t.classList.remove('active'));
            btn.classList.add('active');
            filterHistory();
        }

        function filterHistory() {
            const query = document.getElementById('historySearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('.history-row');
            let visibleCount = 0;

            rows.forEach((row) => {
                const okStatus = currentStatusTab === 'all' || row.getAttribute('data-status') === currentStatusTab;
                const okPeriod = currentPeriod === 'all' || row.getAttribute('data-period') === currentPeriod;
                const okQuery = !query || (row.getAttribute('data-search') || '').includes(query);

                const show = okStatus && okPeriod && okQuery;
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('emptyHistoryRow').style.display = visibleCount === 0 ? '' : 'none';
            document.getElementById('historyInfoText').textContent =
                visibleCount === 0 ? 'Tidak ada transaksi yang sesuai' : `Menampilkan 1\u2013${visibleCount} dari ${visibleCount} transaksi pembayaran sewa`;
        }

        function openReceiptDetail(payId, tghId, kwiId, period, payDate, verifyDate, txId) {
            document.getElementById('modalPayMeta').innerHTML = `ID Pembayaran <strong>${payId}</strong> &bull; Tagihan <strong>${tghId}</strong>`;
            document.getElementById('slipPayTime').textContent = payDate;
            document.getElementById('slipTxId').textContent = txId;
            document.getElementById('kwiNumber').textContent = kwiId;
            document.getElementById('kwiPeriod').textContent = period;
            document.getElementById('kwiPayDate').textContent = payDate;
            document.getElementById('kwiVerifyDate').textContent = verifyDate;
            openModal('receiptDetailModal');
        }

        function downloadRekap() {
            showToast('Mengunduh Rekap Transaksi Kamar B-11 (2026)...');
            setTimeout(() => window.print(), 350);
        }

        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('periodDropdown');
            if (dropdown && !e.target.closest('.page-header-actions')) {
                dropdown.classList.remove('open');
            }
        });
    </script>
</body>
</html>
