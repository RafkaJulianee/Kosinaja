<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan & Laporan Kerusakan - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .breadcrumb-current { color: var(--blue); font-weight: 700; }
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
        .stat-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 8px; }
        .stat-label { font-size: 12px; font-weight: 500; color: var(--text-muted); }
        .stat-card.dark .stat-label { color: #cbd5e1; }

        .stat-icon-box { width: 30px; height: 30px; border-radius: 8px; background: var(--blue-soft); color: var(--blue); display: flex; align-items: center; justify-content: center; }
        .stat-card.dark .stat-icon-box { background: rgba(255, 255, 255, 0.08); color: #cbd5e1; }

        .stat-value-row { display: flex; align-items: baseline; gap: 7px; margin-bottom: 12px; }
        .stat-value-num { font-size: 30px; font-weight: 800; letter-spacing: -0.025em; line-height: 1.1; }
        .stat-value-unit { font-size: 13.5px; font-weight: 500; color: var(--text-muted); }
        .stat-card.dark .stat-value-unit { color: #cbd5e1; }
        .stat-value-room { font-size: 25px; font-weight: 800; letter-spacing: -0.02em; line-height: 1.15; margin-bottom: 12px; }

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

        .stat-status-green { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: var(--green); }
        .stat-status-amber { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: var(--amber); }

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

        .pill-contract-blue:hover { background: var(--blue-badge-bg); }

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
        table { width: 100%; border-collapse: collapse; min-width: 740px; }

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

        .report-id { font-size: 13px; font-weight: 800; color: var(--text-primary); margin-bottom: 2px; }
        .report-date { font-size: 11.5px; color: var(--text-muted); }
        .report-title { font-size: 13px; font-weight: 700; color: var(--text-primary); margin-bottom: 3px; }
        .report-desc { font-size: 11.5px; color: var(--text-muted); max-width: 340px; line-height: 1.4; }

        .pill-photo { display: inline-flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid var(--border); color: var(--text-secondary); font-size: 11.5px; font-weight: 600; padding: 5px 10px; border-radius: 8px; }
        .pill-status { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px; }
        .pill-done { background: var(--green-soft); color: var(--green); border: 1px solid var(--green-border); }
        .pill-new { background: var(--blue-soft); color: var(--blue); border: 1px solid var(--blue-badge-bg); }

        .action-cell { text-align: right; }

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

        .btn-view-row:hover { background: #f8fafc; border-color: #cbd5e1; }
        .empty-row-msg { text-align: center; padding: 28px 16px; font-size: 13px; color: var(--text-muted); }

        .table-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 16px; flex-wrap: wrap; }
        .table-info { font-size: 12px; color: var(--text-muted); }
        .page-pill { background: #ffffff; border: 1px solid var(--border); color: var(--text-primary); font-size: 11.5px; font-weight: 700; padding: 5px 12px; border-radius: 8px; }

        .modal-title-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .modal-room-pill { background: var(--blue-soft); color: var(--blue); font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 6px; }
        .req-star { color: var(--red); }

        .upload-box { border: 1.5px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; padding: 18px 16px; text-align: center; cursor: pointer; transition: var(--transition); display: block; }
        .upload-box:hover { border-color: var(--blue); background: #f5f8ff; }

        .response-box { background: var(--green-soft); border: 1px solid var(--green-border); border-radius: 12px; padding: 13px 14px; }
        .response-box-title { font-size: 12px; font-weight: 800; color: var(--green); margin-bottom: 4px; }
        .response-box-text { font-size: 12px; color: var(--text-primary); line-height: 1.5; }

        @media (max-width: 1080px) { .summary-grid { grid-template-columns: 1fr; } }
        @media (max-width: 680px) { .search-wrap { width: 100%; } }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'pengaduan'])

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
                        <span class="breadcrumb-current">Pengaduan</span>
                    </div>
                    <h1 class="topbar-title">Pengaduan &amp; Laporan Kerusakan</h1>
                </div>
            </div>

            <button type="button" class="btn-dark-top" onclick="openModal('newComplaintModal')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>+ Ajukan Pengaduan Baru</span>
            </button>
        </header>

        <main class="content">
            <section class="summary-grid">
                <div class="stat-card dark">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Total Pengaduan Saya</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </span>
                        </div>
                        <div class="stat-value-row">
                            <span id="totalReportCount" class="stat-value-num">2</span>
                            <span class="stat-value-unit">Laporan</span>
                        </div>
                    </div>
                    <span class="chip-dark-green">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>2 Selesai Ditangani</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Sedang Diproses</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                            </span>
                        </div>
                        <div class="stat-value-row">
                            <span id="activeReportCount" class="stat-value-num">0</span>
                            <span class="stat-value-unit">Laporan</span>
                        </div>
                    </div>
                    <span id="activeReportStatus" class="stat-status-green">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Tidak ada kendala fasilitas berjalan</span>
                    </span>
                </div>

                <div class="stat-card">
                    <div>
                        <div class="stat-top">
                            <span class="stat-label">Kamar Terdaftar</span>
                            <span class="stat-icon-box">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2"/></svg>
                            </span>
                        </div>
                        <div class="stat-value-room">Kamar B-11</div>
                    </div>
                    <a href="{{ route('penghuni.kontrak-sewa') }}" class="pill-contract-blue">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Kontrak #KTR-2026-021</span>
                    </a>
                </div>
            </section>

            <section class="card-surface">
                <div class="table-toolbar">
                    <div class="filter-tabs">
                        <button type="button" class="tab-btn active" onclick="setComplaintTab('all', this)">Semua Pengaduan (<span id="tabAllCount">2</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('new', this)">Baru (<span id="tabNewCount">0</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('process', this)">Diproses (<span id="tabProcessCount">0</span>)</button>
                        <button type="button" class="tab-btn" onclick="setComplaintTab('done', this)">Selesai (<span id="tabDoneCount">2</span>)</button>
                    </div>

                    <div class="search-wrap">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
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
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/></svg>
                                        <span>1 Foto</span>
                                    </span>
                                </td>
                                <td><span class="pill-status pill-done">&#10003; Selesai</span></td>
                                <td class="action-cell">
                                    <button type="button" class="btn-view-row" onclick="openResponseModal('#ADU-2026-011', 'Lampu Kamar Mandi Redup', '18 Nov 2026, 09:40', 'Selesai', 'Teknisi kos telah mengganti lampu LED 12W baru di kamar mandi Kamar B-11 pada 18 Nov 2026 pukul 14:30 WIB.')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        <span>Lihat<br>Tanggapan</span>
                                    </button>
                                </td>
                            </tr>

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
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/></svg>
                                        <span>2 Foto</span>
                                    </span>
                                </td>
                                <td><span class="pill-status pill-done">&#10003; Selesai</span></td>
                                <td class="action-cell">
                                    <button type="button" class="btn-view-row" onclick="openResponseModal('#ADU-2026-004', 'Keran Air Wastafel Menetes', '04 Okt 2026, 14:15', 'Selesai', 'Seal karet keran wastafel sudah diganti dan diuji tidak ada kebocoran lagi pada 05 Okt 2026.')">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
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

    <!-- MODAL: AJUKAN PENGADUAN BARU -->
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
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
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

    <!-- MODAL: LIHAT TANGGAPAN -->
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
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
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

    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script src="{{ asset('js/penghuni.js') }}"></script>
    <script>
        let currentTab = 'all';
        let totalCount = 2;
        let newCount = 0;

        function setComplaintTab(status, btn) {
            currentTab = status;
            document.querySelectorAll('.tab-btn').forEach((t) => t.classList.remove('active'));
            btn.classList.add('active');
            filterComplaints();
        }

        function filterComplaints() {
            const query = document.getElementById('complaintSearchInput').value.trim().toLowerCase();
            const rows = document.querySelectorAll('.complaint-row');
            let visibleCount = 0;

            rows.forEach((row) => {
                const okStatus = currentTab === 'all' || row.getAttribute('data-status') === currentTab;
                const okSearch = !query || (row.getAttribute('data-search') || '').includes(query);
                const show = okStatus && okSearch;
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('emptyComplaintRow').style.display = visibleCount === 0 ? '' : 'none';
            document.getElementById('complaintInfoText').textContent =
                visibleCount === 0 ? 'Tidak ada laporan pengaduan yang sesuai' : `Menampilkan ${visibleCount} dari ${totalCount} laporan pengaduan`;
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
                <td><div class="report-id">${newId}</div><div class="report-date">Hari ini</div></td>
                <td><div class="report-title"></div><div class="report-desc"></div></td>
                <td><span class="pill-photo">${hasPhoto ? '1 Foto' : 'Tanpa Foto'}</span></td>
                <td><span class="pill-status pill-new">Baru</span></td>
                <td class="action-cell"><button type="button" class="btn-view-row"><span>Lihat<br>Tanggapan</span></button></td>
            `;
            tr.querySelector('.report-title').textContent = title;
            tr.querySelector('.report-desc').textContent = desc;
            tr.querySelector('.btn-view-row').addEventListener('click', () => {
                openResponseModal(newId, title, 'Hari ini', 'Baru', 'Laporan Anda telah diterima dan sedang menunggu penjadwalan teknisi oleh Admin Kos.');
            });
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
    </script>
</body>
</html>
