<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengelola Profil Penghuni - Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        .subaction-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .subaction-label { display: flex; align-items: center; gap: 7px; font-size: 12px; font-weight: 500; color: var(--text-muted); }

        .profile-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.35fr;
            gap: 20px;
            align-items: start;
        }

        .profile-hero {
            text-align: center;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-soft);
            margin-bottom: 14px;
        }

        .avatar-square-wrap { position: relative; width: 64px; height: 64px; margin: 4px auto 12px; }

        .avatar-square {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: var(--bg-dark);
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: -0.02em;
        }

        .avatar-verified-dot {
            position: absolute;
            right: -4px;
            bottom: -4px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--blue);
            color: #ffffff;
            border: 2px solid #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .profile-hero-name { font-size: 17px; font-weight: 800; color: var(--text-primary); margin-bottom: 3px; }
        .profile-hero-id { font-size: 12px; color: var(--text-muted); margin-bottom: 10px; }

        .pill-account-active {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-badge-bg);
            font-size: 11px;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
        }

        .summary-kv-list { display: flex; flex-direction: column; }

        .summary-kv-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-soft);
            font-size: 12.5px;
        }

        .summary-kv-row:last-child { border-bottom: none; }
        .summary-kv-left { display: flex; align-items: center; gap: 8px; color: var(--text-muted); font-weight: 500; }
        .summary-kv-left svg { color: var(--text-light); flex-shrink: 0; }
        .summary-kv-val { font-weight: 700; color: var(--text-primary); text-align: right; }
        .summary-kv-link { font-weight: 700; color: var(--blue); }
        .summary-kv-link:hover { text-decoration: underline; }

        .legal-name-note {
            margin-top: 14px;
            background: #f5f8ff;
            border: 1px solid #e4ecfd;
            border-radius: 12px;
            padding: 13px 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .legal-name-note svg { color: var(--blue); flex-shrink: 0; margin-top: 1px; }
        .legal-note-title { font-size: 12px; font-weight: 700; color: var(--text-primary); margin-bottom: 3px; }
        .legal-note-desc { font-size: 11.5px; line-height: 1.5; color: var(--text-secondary); }
        .legal-link { color: var(--blue); font-weight: 700; text-decoration: underline; }

        .section-heading { font-size: 15.5px; font-weight: 800; color: var(--text-primary); margin-bottom: 4px; }
        .section-sub { font-size: 12px; color: var(--text-muted); line-height: 1.45; margin-bottom: 16px; }
        .form-grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .field-group { margin-bottom: 14px; }
        .field-label-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .field-hint-muted { font-size: 11px; font-weight: 600; color: var(--text-muted); }
        .field-hint-blue { font-size: 11px; font-weight: 700; color: var(--blue); }
        .field-hint-green { font-size: 11px; font-weight: 700; color: var(--green); }

        .input-icon-wrap { position: relative; display: flex; align-items: center; }
        .input-left-icon { position: absolute; left: 12px; color: var(--text-light); pointer-events: none; display: flex; }

        .input-right-btn { position: absolute; right: 10px; color: var(--text-muted); display: flex; padding: 4px; border-radius: 6px; }
        .input-right-btn:hover { color: var(--text-primary); background: #e2e8f0; }

        .field-control {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8fafc;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-primary);
            outline: none;
            transition: var(--transition);
        }

        .field-control.has-right-btn { padding-right: 38px; }
        .field-control:focus { background: #ffffff; border-color: var(--blue); }
        .field-control[readonly] { background: #f1f5f9; color: var(--text-secondary); cursor: default; }

        .form-divider { height: 1px; background: var(--border-soft); margin: 18px 0; }

        .password-hint-box {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: 10px;
            padding: 10px 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        .password-hint-box svg { color: var(--blue); flex-shrink: 0; }

        .form-actions-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--border-soft);
        }

        @media (max-width: 1080px) { .profile-grid { grid-template-columns: 1fr; } }
        @media (max-width: 680px) { .form-grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    @include('components.sidebar-penghuni', ['activeMenu' => 'profil'])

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
                        <span class="breadcrumb-current">Profil Saya</span>
                    </div>
                    <h1 class="topbar-title">Mengelola Profil Penghuni</h1>
                </div>
            </div>

            <button type="button" class="avatar-circle" onclick="showToast('Akun aktif: Raka Pratama (#PGH-021)')" title="Profil Penghuni">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </button>
        </header>

        <main class="content">
            <div class="subaction-bar">
                <div class="subaction-label">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10a2.5 2.5 0 100-5 2.5 2.5 0 000 5zm-4.5 7.5a5.5 5.5 0 019 0"/>
                    </svg>
                    <span>Informasi Akun &amp; Kredensial Penghuni Aktif</span>
                </div>

                <button type="button" class="btn-dark-top" onclick="document.getElementById('profileForm').requestSubmit()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h11l3 3v13a2 2 0 01-2 2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-8H7v8M7 3v4h8"/>
                    </svg>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>

            <div class="profile-grid">
                <!-- LEFT CARD: PROFILE SUMMARY -->
                <section class="card-surface">
                    <div class="profile-hero">
                        <div class="avatar-square-wrap">
                            <div class="avatar-square">RP</div>
                            <span class="avatar-verified-dot" title="Akun Terverifikasi">
                                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </div>
                        <div class="profile-hero-name">Raka Pratama</div>
                        <div class="profile-hero-id">ID Penghuni: #PGH-021</div>
                        <span class="pill-account-active">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Status Akun: Aktif</span>
                        </span>
                    </div>

                    <div class="summary-kv-list">
                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                                <span>Properti Kos</span>
                            </span>
                            <span class="summary-kv-val">Kos Melati Residence</span>
                        </div>
                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2"/></svg>
                                <span>Unit Kamar Aktif</span>
                            </span>
                            <a href="{{ route('penghuni.informasi-kamar') }}" class="summary-kv-val">Kamar B-11</a>
                        </div>
                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                <span>Nomor Kontrak</span>
                            </span>
                            <a href="{{ route('penghuni.kontrak-sewa') }}" class="summary-kv-link">#KTR-2026-021</a>
                        </div>
                        <div class="summary-kv-row">
                            <span class="summary-kv-left">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                                <span>Masa Sewa</span>
                            </span>
                            <span class="summary-kv-val">05 Des 2026 &ndash; 05 Jan 2027</span>
                        </div>
                    </div>

                    <div class="legal-name-note">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 16v-4M12 8h.01"/></svg>
                        <div>
                            <div class="legal-note-title">Perubahan Nama Legal</div>
                            <div class="legal-note-desc">Untuk perubahan identitas resmi sesuai KTP, silakan hubungi pengelola via <a href="{{ route('penghuni.pengaduan') }}" class="legal-link">menu Pengaduan</a>.</div>
                        </div>
                    </div>
                </section>

                <!-- RIGHT CARD: ACCOUNT & SECURITY FORM -->
                <section class="card-surface">
                    <form id="profileForm" onsubmit="saveProfile(event)">
                        <h2 class="section-heading">Informasi Pribadi &amp; Keamanan Akun</h2>
                        <p class="section-sub">Perbarui data kontak aktif Anda untuk keperluan kontrak sewa dan notifikasi tagihan.</p>

                        <div class="field-group">
                            <div class="field-label-row">
                                <label class="field-label" for="namaLengkap">Nama Lengkap</label>
                                <span class="field-hint-muted">Sesuai KTP</span>
                            </div>
                            <div class="input-icon-wrap">
                                <span class="input-left-icon">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="12" r="2"/><path stroke-linecap="round" d="M14 10h4M14 14h3"/></svg>
                                </span>
                                <input id="namaLengkap" type="text" class="field-control" value="Raka Pratama" readonly onclick="showToast('Hubungi pengelola via menu Pengaduan untuk perubahan nama legal')">
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="emailInput">Alamat Email</label>
                                    <span class="field-hint-blue">Terverifikasi</span>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/></svg>
                                    </span>
                                    <input id="emailInput" type="email" class="field-control" value="raka.p@gmail.com" required>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="field-label-row">
                                    <label class="field-label" for="phoneInput">Nomor HP / WhatsApp</label>
                                    <span class="field-hint-green">Aktif</span>
                                </div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    </span>
                                    <input id="phoneInput" type="tel" class="field-control" value="0857-2211-8899" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-divider"></div>

                        <h2 class="section-heading">Ubah Kata Sandi (Opsional)</h2>
                        <p class="section-sub">Biarkan bidang kata sandi tetap kosong bila Anda tidak bermaksud memperbaruinya.</p>

                        <div class="form-grid-2">
                            <div class="field-group">
                                <div class="field-label-row"><label class="field-label" for="newPassword">Password Baru</label></div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path stroke-linecap="round" d="M8 11V7a4 4 0 118 0v4"/></svg>
                                    </span>
                                    <input id="newPassword" type="password" class="field-control has-right-btn" placeholder="Kosongkan jika tidak diubah">
                                    <button type="button" class="input-right-btn" onclick="togglePassword('newPassword')" aria-label="Tampilkan Password">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="field-label-row"><label class="field-label" for="confirmPassword">Konfirmasi Password Baru</label></div>
                                <div class="input-icon-wrap">
                                    <span class="input-left-icon">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2 2"/></svg>
                                    </span>
                                    <input id="confirmPassword" type="password" class="field-control has-right-btn" placeholder="Ulangi password baru">
                                    <button type="button" class="input-right-btn" onclick="togglePassword('confirmPassword')" aria-label="Tampilkan Konfirmasi Password">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="password-hint-box">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Gunakan minimal 8 karakter dengan perpaduan huruf, angka, dan simbol.</span>
                        </div>

                        <div class="form-actions-footer">
                            <button type="button" class="btn-cancel" onclick="resetProfileForm()">Batal</button>
                            <button type="submit" class="btn-primary-dark">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </form>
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
        const initialEmail = 'raka.p@gmail.com';
        const initialPhone = '0857-2211-8899';

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function resetProfileForm() {
            document.getElementById('emailInput').value = initialEmail;
            document.getElementById('phoneInput').value = initialPhone;
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            showToast('Perubahan formulir dibatalkan');
        }

        function saveProfile(event) {
            event.preventDefault();
            const pw = document.getElementById('newPassword').value;
            const confirmPw = document.getElementById('confirmPassword').value;

            if (pw || confirmPw) {
                if (pw.length < 8) {
                    showToast('Password baru minimal 8 karakter');
                    return;
                }
                if (pw !== confirmPw) {
                    showToast('Konfirmasi password baru tidak cocok');
                    return;
                }
            }

            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            showToast('Perubahan profil penghuni berhasil disimpan');
        }
    </script>
</body>
</html>
