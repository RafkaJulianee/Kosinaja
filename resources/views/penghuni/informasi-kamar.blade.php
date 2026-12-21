@extends('layouts.penghuni')

@section('title', 'Informasi Kamar & Tata Tertib Kos - Kosin Aja')
@section('active_menu', 'informasi-kamar')

@push('styles')
    <style>
        .btn-outline-top svg { color: var(--blue); }

        .room-layout-grid {
            display: grid;
            grid-template-columns: 1fr 1.24fr;
            gap: 20px;
            align-items: start;
        }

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

        .badge-verified-overlay svg { color: var(--blue); flex-shrink: 0; }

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

        .room-address svg { color: var(--text-light); flex-shrink: 0; }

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

        .info-stack { display: flex; flex-direction: column; gap: 10px; }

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

        .info-box-price { display: flex; align-items: baseline; gap: 4px; }
        .price-amount { font-size: 19px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.02em; }
        .price-unit { font-size: 12px; font-weight: 500; color: var(--text-muted); }

        .info-box-value {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .info-box-value svg { color: var(--blue); flex-shrink: 0; }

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

        .spec-icon { color: var(--blue); flex-shrink: 0; margin-top: 1px; }
        .spec-title { font-size: 12.5px; font-weight: 700; color: var(--text-primary); margin-bottom: 3px; }
        .spec-desc { font-size: 12px; line-height: 1.5; color: var(--text-secondary); }

        .right-column { display: flex; flex-direction: column; gap: 20px; }

        .card-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .card-title { font-size: 16px; font-weight: 800; color: var(--text-primary); letter-spacing: -0.015em; margin-bottom: 4px; }
        .card-subtitle { font-size: 12px; color: var(--text-muted); line-height: 1.45; }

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

        .facilities-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }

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

        .facility-item:hover { background: #f1f5f9; border-color: #e2e8f0; }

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

        .facility-name { font-size: 12.5px; font-weight: 700; color: var(--text-primary); line-height: 1.25; margin-bottom: 2px; }
        .facility-detail { font-size: 11px; color: var(--text-muted); line-height: 1.3; }

        .rules-list { display: flex; flex-direction: column; gap: 10px; }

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

        .rule-title { font-size: 12.5px; font-weight: 700; color: var(--text-primary); line-height: 1.35; margin-bottom: 3px; }
        .rule-desc { font-size: 11.5px; color: var(--text-muted); line-height: 1.45; }

        .rules-footer {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .rules-footer-left { display: flex; align-items: center; gap: 7px; font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .rules-footer-left svg { color: var(--text-light); flex-shrink: 0; }

        .btn-link-admin {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--blue);
            transition: var(--transition);
        }

        .btn-link-admin:hover { color: #1d4ed8; transform: translateX(2px); }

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

        .admin-contact-name { font-size: 13.5px; font-weight: 700; color: var(--text-primary); }
        .admin-contact-role { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
        .admin-phone-pill { background: var(--green-soft); color: var(--green); border: 1px solid var(--green-border); font-size: 11.5px; font-weight: 700; padding: 5px 10px; border-radius: 8px; }

        @media (max-width: 1120px) { .room-layout-grid { grid-template-columns: 1fr; } }
        @media (max-width: 680px) {
            .facilities-grid { grid-template-columns: 1fr; }
            .room-heading-row { flex-direction: column; align-items: flex-start; }
        }
    </style>
@endpush

@section('content')
@php
    $pKamar = $kontrakAktif?->booking?->kamar;
    $pKos = $pKamar?->kos;
    $pNamaKos = $pKos?->nama_kos ?? 'Belum Ada Kos Aktif';
    $pNamaKamar = $pKamar?->nama_kamar ?? 'Belum Ada Kamar';
    $pAlamat = $pKos?->alamat ?? '-';
    $pHarga = $pKamar ? (int) $pKamar->harga : 0;
    $pKapasitas = $pKamar?->kapasitas ?? 1;
    $pAdminNama = $pKos?->adminKos?->nama ?? 'Pengelola Kos';
    $pAdminHp = $pKos?->adminKos?->no_hp ?? '-';
    $pFoto = ($pKamar && $pKamar->fotoKamar->isNotEmpty())
        ? url('media/' . $pKamar->fotoKamar->first()->path_foto)
        : (($pKos && $pKos->gambar)
            ? url('media/' . $pKos->gambar)
            : '{{ $pFoto }}');
    $pFasilitas = $pKos?->fasilitas ?? collect();
    $pPeraturan = $pKos?->peraturan ?? collect();
@endphp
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

        <main class="content">
            <div class="room-layout-grid">
                <!-- LEFT CARD: DETAIL KAMAR -->
                <section class="card-surface">
                    <div class="room-photo-wrap">
                        <img
                            src="{{ $pFoto }}"
                            alt="Foto {{ $pNamaKamar }} {{ $pNamaKos }}"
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
                            <h2 class="room-title">{{ $pNamaKamar }} &mdash; {{ $pNamaKos }}</h2>
                            <div class="room-address">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>{{ $pAlamat }}</span>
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
                        <div class="info-box">
                            <div>
                                <div class="info-box-label">Harga Sewa Bulanan</div>
                                <div class="info-box-price">
                                    <span class="price-amount">Rp {{ number_format($pHarga, 0, ",", ".") }}</span>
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
                    <section class="card-surface">
                        <div class="card-header-row">
                            <div>
                                <h2 class="card-title">Fasilitas yang Tersedia</h2>
                                <p class="card-subtitle">Fasilitas unit dan fasilitas bersama yang dapat dinikmati penghuni {{ $pNamaKamar }}.</p>
                            </div>
                            <span class="pill-blue-tag">Termasuk Biaya Sewa</span>
                        </div>

                        <div class="facilities-grid">
                            @forelse ($pFasilitas as $fas)
                                <div class="facility-item">
                                    <span class="facility-check">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <div>
                                        <div class="facility-name">{{ $fas->nama_fasilitas }}</div>
                                        <div class="facility-detail">Tersedia di {{ $pNamaKos }}</div>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size:13px;color:#64748b;">Belum ada daftar fasilitas yang ditambahkan pengelola.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="card-surface">
                        <div class="card-header-row">
                            <div>
                                <h2 class="card-title">Peraturan &amp; Tata Tertib Kos</h2>
                                <p class="card-subtitle">Tata tertib kenyamanan dan keamanan bersama di lingkungan {{ $pNamaKos }}.</p>
                            </div>
                            <span class="pill-blue-tag">Wajib Dipatuhi</span>
                        </div>

                        <div class="rules-list">
                            @forelse ($pPeraturan as $idx => $per)
                                <div class="rule-item">
                                    <span class="rule-num">{{ $idx + 1 }}</span>
                                    <div>
                                        <div class="rule-title">{{ $per->nama_peraturan }}</div>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size:13px;color:#64748b;">Belum ada peraturan khusus yang ditambahkan pengelola.</p>
                            @endforelse
                        </div>
                    </section>

                    @if ($pKos)
                        <section id="ulasan-saya" class="card-surface">
                            <div class="card-header-row" style="align-items:flex-start;">
                                <div>
                                    <h2 class="card-title">Beri Ulasan &amp; Rating Kos</h2>
                                    <p class="card-subtitle">Ulasan &amp; bintang Anda otomatis tampil di halaman <strong>Detail Kos</strong> dan <strong>Landing Page</strong>.</p>
                                </div>
                                <span style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;border-radius:999px;background:#fffbeb;border:1px solid #fde68a;color:#b45309;font-size:11.5px;font-weight:700;white-space:nowrap;">
                                    &#9733; {{ number_format((float) ($ratingAvg ?? 0), 1) }} ({{ $ulasanCount ?? 0 }})
                                </span>
                            </div>

                            @if (session('success'))
                                <div style="margin-bottom:12px;padding:10px 14px;border-radius:10px;background:#ecfdf5;border:1px solid #bbf7d0;color:#047857;font-size:12.5px;font-weight:600;">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div style="margin-bottom:12px;padding:10px 14px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:12.5px;font-weight:600;">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('penghuni.ulasan.store') }}" style="display:flex;flex-direction:column;gap:14px;">
                                @csrf
                                @php $currentRating = (int) old('rating', $existingReview?->rating ?? 5); @endphp
                                <input type="hidden" name="rating" id="kamarRatingInput" value="{{ $currentRating }}">

                                <div>
                                    <span style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:6px;">Pilih Rating Bintang</span>
                                    <div id="kamarStarPicker" style="display:flex;align-items:center;gap:4px;flex-wrap:wrap;">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <button type="button" data-star="{{ $s }}" aria-label="{{ $s }} Bintang" style="padding:3px;cursor:pointer;background:none;border:none;">
                                                <svg width="28" height="28" viewBox="0 0 20 20" fill="{{ $s <= $currentRating ? '#fbbf24' : '#e2e8f0' }}">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            </button>
                                        @endfor
                                        <span id="kamarRatingText" style="margin-left:6px;font-size:12px;font-weight:700;color:#475569;">{{ $currentRating }} / 5 Bintang</span>
                                    </div>
                                </div>

                                <div>
                                    <label for="kamarKomentar" class="field-label" style="margin-bottom:6px;display:block;">Ulasan Anda</label>
                                    <textarea id="kamarKomentar" name="komentar" rows="3" required class="field-input" placeholder="Ceritakan pengalaman tinggal Anda (kenyamanan kamar, kebersihan, fasilitas, keramahan pemilik)...">{{ old('komentar', $existingReview?->komentar ?? '') }}</textarea>
                                </div>

                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                                    <a href="{{ route('public.detail-kos', $pKos->id_kos) }}#ulasan-kos" target="_blank" class="btn-link-admin">
                                        Lihat di Detail Kos &rarr;
                                    </a>
                                    <button type="submit" class="btn-primary-dark">
                                        {{ $existingReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                    </button>
                                </div>
                            </form>
                        </section>
                    @endif
                </div>
            </div>
        </main>
@endsection

@section('overlays')
    <!-- MODAL: LAPORKAN KERUSAKAN KAMAR -->
    <div id="damageModal" class="modal-overlay" onclick="handleBackdropClose(event, 'damageModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Laporkan Kerusakan Kamar</div>
                    <div class="modal-subtitle">Unit {{ $pNamaKamar }} &bull; {{ $pNamaKos }}</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('damageModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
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

    <!-- MODAL: HUBUNGI ADMIN KOS -->
    <div id="adminModal" class="modal-overlay" onclick="handleBackdropClose(event, 'adminModal')">
        <div class="modal-card">
            <div class="modal-header">
                <div>
                    <div class="modal-title">Hubungi Admin Kos</div>
                    <div class="modal-subtitle">Layanan bantuan penghuni {{ $pNamaKos }}</div>
                </div>
                <button type="button" class="modal-close" onclick="closeModal('adminModal')" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="adminForm" onsubmit="submitAdminMessage(event)">
                <div class="modal-body">
                    <div class="admin-contact-card">
                        <div>
                            <div class="admin-contact-name">{{ $pAdminNama }}</div>
                            <div class="admin-contact-role">Pemilik &amp; Pengelola Kos Melati</div>
                        </div>
                        <span class="admin-phone-pill">0812-3456-7890</span>
                    </div>
                    <div>
                        <label class="field-label" for="pesanAdmin">Pesan untuk Pengelola</label>
                        <textarea id="pesanAdmin" rows="3" class="field-input" placeholder="Tulis pertanyaan atau keperluan Anda terkait {{ $pNamaKamar }}..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('adminModal')">Tutup</button>
                    <button type="submit" class="btn-primary-dark">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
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
            showToast('Pesan berhasil dikirim ke Admin Kos ({{ $pAdminNama }})');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const picker = document.getElementById('kamarStarPicker');
            const input = document.getElementById('kamarRatingInput');
            const label = document.getElementById('kamarRatingText');
            if (!picker || !input) return;

            picker.querySelectorAll('button[data-star]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = Number(btn.dataset.star);
                    input.value = val;
                    if (label) label.textContent = `${val} / 5 Bintang`;
                    picker.querySelectorAll('button[data-star] svg').forEach((svg, idx) => {
                        svg.setAttribute('fill', idx < val ? '#fbbf24' : '#e2e8f0');
                    });
                });
            });
        });
    </script>
@endpush
