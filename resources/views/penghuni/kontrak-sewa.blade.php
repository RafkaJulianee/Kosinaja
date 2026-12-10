<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrak Sewa Digital - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .contract-layout-grid {
            display: grid;
            grid-template-columns: 0.92fr 1.28fr;
            gap: 20px;
            align-items: stretch;
        }

        .contract-layout-grid .card-surface {
            display: flex;
            flex-direction: column;
        }

        .contract-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-title { font-size: 16px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.015em; margin-bottom: 3px; }
        .card-subtitle { font-size: 12px; color: var(--text-muted); }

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

        .detail-rows { display: flex; flex-direction: column; }

        .detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-top: 1px solid var(--border-soft);
        }

        .detail-row-left { display: flex; align-items: center; gap: 9px; font-size: 12.5px; color: var(--text-muted); font-weight: 500; }
        .detail-row-left svg { color: var(--text-light); flex-shrink: 0; }
        .detail-row-val { font-size: 13px; font-weight: 700; color: var(--text-primary); text-align: right; }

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

        .total-sewa-left { display: flex; align-items: center; gap: 9px; font-size: 12.5px; font-weight: 700; color: var(--text-primary); }
        .total-sewa-left svg { color: var(--text-secondary); }
        .total-sewa-amount { font-size: 17.5px; font-weight: 800; color: var(--blue); letter-spacing: -0.02em; }

        .legal-note-box { margin-top: auto; padding-top: 24px; }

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

        .legal-note-inner svg { flex-shrink: 0; margin-top: 2px; }

        .preview-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .preview-title-wrap { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: var(--text-primary); }
        .preview-title-wrap svg { color: var(--text-muted); }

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

        .pdf-filename-pill svg { color: var(--red); flex-shrink: 0; }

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

        .doc-title-block { text-align: center; padding-bottom: 16px; border-bottom: 1px solid var(--border-soft); margin-bottom: 18px; }
        .doc-main-title { font-size: 14.5px; font-weight: 800; color: var(--text-primary); letter-spacing: 0.02em; text-transform: uppercase; margin-bottom: 4px; }
        .doc-meta-line { font-size: 11.5px; color: var(--text-muted); }
        .doc-intro { font-size: 12.5px; color: var(--text-secondary); line-height: 1.65; margin-bottom: 12px; }
        .doc-parties { margin: 10px 0 14px 16px; display: flex; flex-direction: column; gap: 5px; font-size: 12.5px; color: var(--text-secondary); }
        .doc-parties strong { color: var(--text-primary); font-weight: 700; }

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

        .doc-clauses-box strong { color: var(--text-primary); font-weight: 700; }

        .signatures-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; padding-top: 8px; text-align: center; }
        .sig-role { font-size: 11.5px; color: var(--text-muted); font-weight: 500; }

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

        .sig-name { font-size: 13px; font-weight: 700; color: var(--text-primary); }

        @media (max-width: 1120px) {
            .contract-layout-grid { grid-template-columns: 1fr; }
            .legal-note-box { padding-top: 16px; }
        }

        @media (max-width: 680px) {
            .paper-doc { padding: 20px 16px; }
            .signatures-grid { grid-template-columns: 1fr; gap: 20px; }
        }

        @media print {
            body { background: #ffffff; }
            .sidebar, .topbar, .left-contract-card, .preview-header-row, .toast { display: none !important; }
            .main-wrapper { margin-left: 0; width: 100%; }
            .content { padding: 0; }
            .contract-layout-grid { display: block; }
            .card-surface { border: none; box-shadow: none; padding: 0; }
            .paper-doc { border: 1px solid #cbd5e1; box-shadow: none; }
        }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'kontrak-sewa'])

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
                        <span class="breadcrumb-current">Kontrak Sewa</span>
                    </div>
                    <h1 class="topbar-title">Kontrak Sewa Digital</h1>
                </div>
            </div>

            <button type="button" class="btn-dark-top" onclick="downloadContractPdf()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Unduh Dokumen PDF</span>
            </button>
        </header>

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
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            <span>Status: Aktif</span>
                        </span>
                    </div>

                    <div class="detail-rows">
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                <span>Nomor Kontrak</span>
                            </span>
                            <span class="detail-row-val">#KTR-2026-021</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Referensi Booking</span>
                            </span>
                            <span class="detail-row-val">#BKG-2026-019</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                <span>Properti &amp; Kamar</span>
                            </span>
                            <span class="detail-row-val">Kos Melati &bull; Kamar B-11</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                                <span>Tanggal Mulai Sewa</span>
                            </span>
                            <span class="detail-row-val">05 Desember 2026</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-row-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                                <span>Tanggal Berakhir Sewa</span>
                            </span>
                            <span class="detail-row-val">05 Januari 2027</span>
                        </div>
                    </div>

                    <div class="total-sewa-box">
                        <span class="total-sewa-left">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg>
                            <span>Total Biaya Sewa</span>
                        </span>
                        <span class="total-sewa-amount">Rp 1.200.000</span>
                    </div>

                    <div class="legal-note-box">
                        <div class="legal-note-inner">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg>
                            <span>Kontrak sewa ini diterbitkan secara resmi oleh pengelola Kos Melati Residence setelah pengajuan booking disetujui.</span>
                        </div>
                    </div>
                </section>

                <!-- RIGHT CARD: PRATINJAU SURAT PERJANJIAN SEWA (PDF) -->
                <section class="card-surface">
                    <div class="preview-header-row">
                        <div class="preview-title-wrap">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Pratinjau Surat Perjanjian Sewa (PDF)</span>
                        </div>

                        <span class="pdf-filename-pill">
                            <svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20"><path d="M4 2a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V7.414A2 2 0 0017.414 6L14 2.586A2 2 0 0012.586 2H4zm5 6a1 1 0 012 0v3.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 111.414-1.414L9 11.586V8z"/></svg>
                            <span>Kontrak_KTR-2026-021_Raka.pdf</span>
                        </span>
                    </div>

                    <article class="paper-doc">
                        <div>
                            <div class="doc-title-block">
                                <h3 class="doc-main-title">SURAT PERJANJIAN SEWA MENYEWA KAMAR KOS</h3>
                                <div class="doc-meta-line">Nomor: #KTR-2026-021 &bull; Tanggal Terbit: 01 Desember 2026</div>
                            </div>

                            <p class="doc-intro">Pada hari Minggu, 01 Desember 2026, telah dibuat dan disepakati perjanjian sewa kamar kos antara:</p>

                            <div class="doc-parties">
                                <div><strong>Pihak Pertama:</strong> Budi Santoso (Pengelola Kos Melati Residence)</div>
                                <div><strong>Pihak Kedua:</strong> Raka Pratama (Penghuni Kamar B-11, NIK: 32730********)</div>
                            </div>

                            <p class="doc-intro">Kedua belah pihak sepakat mengikatkan diri dalam ketentuan sewa menyewa dengan klausul sebagai berikut:</p>

                            <div class="doc-clauses-box">
                                <p><strong>Pasal 1 (Objek &amp; Durasi Sewa):</strong> Pihak Pertama menyewakan 1 (satu) unit Kamar B-11 berfasilitas lengkap kepada Pihak Kedua untuk masa sewa 05 Desember 2026 s/d 05 Januari 2027.</p>
                                <p><strong>Pasal 2 (Biaya Sewa &amp; Pembayaran):</strong> Total biaya sewa adalah Rp 1.200.000,- (Satu Juta Dua Ratus Ribu Rupiah) per bulan yang dibayarkan lunas melalui kanal QRIS DANA resmi.</p>
                                <p><strong>Pasal 3 (Tata Tertib &amp; Kewajiban):</strong> Penghuni wajib menjaga kebersihan fasilitas kamar, tidak merusak inventaris, dan mematuhi jam malam gerbang utama pukul 23:00 WIB.</p>
                            </div>
                        </div>

                        <div class="signatures-grid">
                            <div>
                                <div class="sig-role">Pihak Pertama (Pengelola Kos)</div>
                                <div class="sig-badge">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>TERVERIFIKASI DIGITAL</span>
                                </div>
                                <div class="sig-name">Budi Santoso</div>
                            </div>

                            <div>
                                <div class="sig-role">Pihak Kedua (Penghuni)</div>
                                <div class="sig-badge">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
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

    <div id="toast" class="toast" role="status" aria-live="polite">
        <svg width="16" height="16" fill="none" stroke="#10b981" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        <span id="toastText">Berhasil</span>
    </div>

    <script src="{{ asset('js/penghuni.js') }}"></script>
    <script>
        function downloadContractPdf() {
            showToast('Menyiapkan dokumen Kontrak_KTR-2026-021_Raka.pdf...');
            setTimeout(() => window.print(), 350);
        }
    </script>
</body>
</html>
