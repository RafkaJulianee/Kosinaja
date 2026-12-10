<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan Sewa - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .breadcrumb { font-size: 12.5px; margin-bottom: 0; }
        .breadcrumb-current { color: var(--text-primary); font-weight: 700; }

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
            min-height: 142px;
        }

        .stat-card.dark { background: var(--bg-dark-grad); border-color: #1e293b; color: #ffffff; }
        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .stat-label { font-size: 12px; font-weight: 500; color: var(--text-muted); }
        .stat-card.dark .stat-label { color: #94a3b8; }
        .stat-icon { color: var(--text-light); flex-shrink: 0; }
        .stat-card.dark .stat-icon { color: #94a3b8; }
        .stat-icon.blue { color: var(--blue); }
        .stat-value { font-size: 27px; font-weight: 800; letter-spacing: -0.025em; line-height: 1.15; margin-bottom: 14px; }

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

        .stat-status-green { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: var(--green); }
        .stat-status-amber { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: var(--amber); }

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

        .table-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 18px; flex-wrap: wrap; }
        .filter-tabs { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }

        .tab-btn { padding: 8px 13px; border-radius: 9px; font-size: 12px; font-weight: 600; color: var(--text-secondary); transition: var(--transition); }
        .tab-btn:hover { background: #f1f5f9; color: var(--text-primary); }
        .tab-btn.active { background: var(--bg-dark); color: #ffffff; }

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

        .bill-id { font-size: 13px; font-weight: 800; color: var(--text-primary); margin-bottom: 2px; }
        .bill-ref { font-size: 11.5px; color: var(--text-muted); }

        .date-main { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; margin-bottom: 3px; }
        .date-main.red { color: var(--red); }
        .date-main.green { color: var(--green); }
        .date-main.amber { color: var(--amber); }
        .date-sub { font-size: 11px; color: var(--text-muted); }
        .bill-amount { font-size: 13.5px; font-weight: 800; color: var(--text-primary); }

        .pill-status { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .pill-unpaid { background: var(--red-soft); color: var(--red); border: 1px solid var(--red-border); }
        .pill-paid { background: var(--green-soft); color: var(--green); border: 1px solid var(--green-border); }
        .pill-pending { background: var(--blue-soft); color: var(--blue); border: 1px solid var(--blue-badge-bg); }

        .action-cell { text-align: right; }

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

        .btn-pay-row:hover { background: #1e293b; }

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

        .btn-pdf-row:hover { background: #f8fafc; border-color: #cbd5e1; }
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

        .modal-card.wide { max-width: 680px; }
        .qris-grid { display: grid; grid-template-columns: 210px 1fr; gap: 18px; align-items: start; }
        .qris-box { border: 1px solid var(--border); border-radius: 14px; padding: 14px; text-align: center; background: #f8fafc; }
        .qris-amount { font-size: 15px; font-weight: 800; color: var(--blue); margin-top: 8px; }

        .dropzone {
            display: block;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 18px 14px;
            text-align: center;
            cursor: pointer;
            margin-bottom: 12px;
            transition: var(--transition);
        }

        .dropzone.dragover, .dropzone:hover { border-color: var(--blue); background: #f5f8ff; }

        @media (max-width: 1080px) { .summary-grid { grid-template-columns: 1fr; } }
        @media (max-width: 680px) {
            .qris-grid { grid-template-columns: 1fr; }
            .search-wrap { width: 100%; }
        }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'tagihan-sewa'])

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
                    <span>/</span>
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

        <main class="content">
            <section class="summary-grid">
                <div class="stat-card dark">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Total Tagihan Belum Dibayar</span>
                            <svg class="stat-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M16 12h4"/></svg>
                        </div>
                        <div id="unpaidTotalValue" class="stat-value">Rp 1.200.000</div>
                    </div>
                    <span id="heroDueChip" class="chip-due-amber">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                        <span id="heroDueText">Jatuh Tempo: 05 Des 2026</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Menunggu Verifikasi Admin</span>
                            <svg class="stat-icon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2h12M6 22h12M8 2v4l4 4 4-4V2M8 22v-4l4-4 4 4v4"/></svg>
                        </div>
                        <div id="pendingCountValue" class="stat-value">0 Tagihan</div>
                    </div>
                    <span id="pendingStatusText" class="stat-status-green">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tidak ada bukti transfer tertunda</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Metode Pembayaran Resmi Kos</span>
                            <svg class="stat-icon blue" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6"/></svg>
                        </div>
                        <div class="stat-value">QRIS DANA</div>
                    </div>
                    <span class="pill-kos-blue">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Kos Melati Residence</span>
                    </span>
                </div>
            </section>

            <section id="riwayat" class="card-surface">
                <div class="table-toolbar">
                    <div class="filter-tabs" role="tablist">
                        <button type="button" class="tab-btn active" data-filter="all" onclick="applyStatusFilter('all', this)">Semua Tagihan (<span id="countAll">3</span>)</button>
                        <button type="button" class="tab-btn" data-filter="unpaid" onclick="applyStatusFilter('unpaid', this)">Belum Bayar (<span id="countUnpaid">1</span>)</button>
                        <button type="button" class="tab-btn" data-filter="pending" onclick="applyStatusFilter('pending', this)">Menunggu Verifikasi (<span id="countPending">0</span>)</button>
                        <button type="button" class="tab-btn" data-filter="paid" onclick="applyStatusFilter('paid', this)">Lunas (<span id="countPaid">2</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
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
                        <tbody>
                            <tr class="bill-row" data-status="unpaid" data-search="tgh-2026-085 ktr-2026-021 desember des 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-085</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div id="row1DateMain" class="date-main red">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                                        <span>Jatuh Tempo: 05 Des 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Des 2026</div>
                                </td>
                                <td><div class="bill-amount">Rp 1.200.000</div></td>
                                <td id="row1StatusCell">
                                    <span class="pill-status pill-unpaid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4M12 16h.01"/></svg>
                                        <span>Belum Bayar</span>
                                    </span>
                                </td>
                                <td id="row1ActionCell" class="action-cell">
                                    <button type="button" class="btn-pay-row" onclick="openModal('qrisModal')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6"/></svg>
                                        <span>Bayar QRIS DANA</span>
                                    </button>
                                </td>
                            </tr>

                            <tr class="bill-row" data-status="paid" data-search="tgh-2026-052 ktr-2026-021 november nov 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-052</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="date-main green">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Dibayar: 04 Nov 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Nov 2026</div>
                                </td>
                                <td><div class="bill-amount">Rp 1.200.000</div></td>
                                <td>
                                    <span class="pill-status pill-paid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Lunas</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-pdf-row" onclick="openReceipt('#KWI-2026-019', '#TGH-2026-052', 'Sewa Bulan November 2026', '04 Nov 2026, 11:20 WIB')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Kwitansi PDF</span>
                                    </button>
                                </td>
                            </tr>

                            <tr class="bill-row" data-status="paid" data-search="tgh-2026-024 ktr-2026-021 oktober okt 2026">
                                <td>
                                    <div class="bill-id">#TGH-2026-024</div>
                                    <div class="bill-ref">Ref: #KTR-2026-021</div>
                                </td>
                                <td>
                                    <div class="date-main green">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Dibayar: 03 Okt 2026</span>
                                    </div>
                                    <div class="date-sub">Terbit: 01 Okt 2026</div>
                                </td>
                                <td><div class="bill-amount">Rp 1.200.000</div></td>
                                <td>
                                    <span class="pill-status pill-paid">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>Lunas</span>
                                    </span>
                                </td>
                                <td class="action-cell">
                                    <button type="button" class="btn-pdf-row" onclick="openReceipt('#KWI-2026-011', '#TGH-2026-024', 'Sewa Bulan Oktober 2026', '03 Okt 2026, 09:45 WIB')">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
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

    <!-- MODAL: BAYAR QRIS DANA -->
    <div id="qrisModal" class="modal-overlay" onclick="handleBackdropClose(event, 'qrisModal')">
        <div class="modal-card wide">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Pembayaran Tagihan via QRIS DANA</div>
                    <div class="modal-subtitle">Tagihan #TGH-2026-085 &bull; Sewa Bulan Desember 2026 (Kamar B-11)</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('qrisModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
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
                            <label id="dropzoneArea" class="dropzone" for="buktiInput">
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

    <!-- MODAL: KWITANSI PDF -->
    <div id="receiptModal" class="modal-overlay" onclick="handleBackdropClose(event, 'receiptModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Kwitansi Pembayaran Resmi</div>
                    <div id="receiptSub" class="modal-subtitle">Nomor #KWI-2026-019 &bull; Tagihan #TGH-2026-052</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('receiptModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:12px;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12.5px;">
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Penghuni</span><strong>Raka Pratama (Kamar B-11)</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Periode</span><strong id="receiptPeriod">Sewa Bulan November 2026</strong></div>
                    <div style="display:flex;justify-content:space-between;"><span style="color:var(--text-muted);">Tanggal Bayar</span><strong id="receiptDate">04 Nov 2026, 11:20 WIB</strong></div>
                    <div style="display:flex;justify-content:space-between;padding-top:8px;border-top:1px solid var(--border);"><span style="font-weight:700;">Total Lunas (QRIS DANA)</span><strong style="color:var(--blue);font-size:15px;">Rp 1.200.000</strong></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('receiptModal')">Tutup</button>
                <button type="button" class="btn-primary-dark" onclick="window.print()">Cetak / Unduh PDF</button>
            </div>
        </div>
    </div>

    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script src="{{ asset('js/penghuni.js') }}"></script>
    <script>
        let currentFilter = 'all';

        function applyStatusFilter(status, btnEl) {
            currentFilter = status;
            document.querySelectorAll('.tab-btn').forEach((b) => b.classList.remove('active'));
            const activeBtn = btnEl || document.querySelector(`.tab-btn[data-filter="${status}"]`);
            if (activeBtn) activeBtn.classList.add('active');
            filterBills();
        }

        function filterBills() {
            const query = document.getElementById('billSearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('.bill-row');
            let visibleCount = 0;

            rows.forEach((row) => {
                const okStatus = currentFilter === 'all' || row.getAttribute('data-status') === currentFilter;
                const okSearch = !query || (row.getAttribute('data-search') || '').includes(query);
                const show = okStatus && okSearch;
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('emptyFilterRow').style.display = visibleCount === 0 ? '' : 'none';
            document.getElementById('tableInfoText').textContent =
                visibleCount === 0 ? 'Tidak ada tagihan yang ditampilkan' : `Menampilkan 1\u2013${visibleCount} dari ${visibleCount} tagihan sewa Kamar B-11`;
        }

        const dropzone = document.getElementById('dropzoneArea');
        const buktiInput = document.getElementById('buktiInput');

        dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('dragover'); });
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
            document.getElementById('row1StatusCell').innerHTML = '<span class="pill-status pill-pending">&bull; Menunggu Verifikasi</span>';
            document.getElementById('row1ActionCell').innerHTML = '<button type="button" class="btn-pdf-row" onclick="showToast(\'Bukti pembayaran sedang diperiksa Admin Kos\')">Menunggu Admin</button>';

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

        document.addEventListener('DOMContentLoaded', () => {
            if (window.location.hash === '#riwayat') applyStatusFilter('paid');
        });
    </script>
</body>
</html>
