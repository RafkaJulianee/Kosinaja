<script>
    (function () {
        var hasDemoAuth = sessionStorage.getItem('kosinaja_demo_penghuni') || localStorage.getItem('kosinaja_demo_penghuni');
        if (!hasDemoAuth) {
            document.documentElement.style.visibility = 'hidden';
            var currentPath = window.location.pathname || '/penghuni/beranda';
            window.location.replace('/login?need_login=1&redirect=' + encodeURIComponent(currentPath));
        }
    })();

    function demoLogoutPenghuni() {
        sessionStorage.removeItem('kosinaja_demo_penghuni');
        localStorage.removeItem('kosinaja_demo_penghuni');
        if (typeof showToast === 'function') {
            showToast('Keluar dari Portal Penghuni...');
        }
        setTimeout(function () {
            window.location.replace('/login?logout=1');
        }, 300);
    }
</script>

<div id="mobileBackdrop" class="mobile-backdrop" onclick="toggleSidebar(false)"></div>

<aside id="sidebar" class="sidebar">
    <div>
        <!-- Brand Header -->
        <a href="/" class="sidebar-brand" title="Kembali ke Landing Page">
            <div class="brand-text">Kosin<br>Aja</div>
            <div class="brand-pill">Portal<br>Penghuni</div>
        </a>

        <!-- Room Info Box -->
        <a href="{{ route('penghuni.informasi-kamar') }}" class="room-mini-card" title="Lihat Informasi Kamar">
            <div class="room-mini-title">Kamar B-11 &bull; Kos Melati</div>
            <span class="pill-active-resident">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Penghuni Aktif</span>
            </span>
        </a>

        <!-- Menu Navigation -->
        <nav class="nav-list">
            <a href="{{ route('penghuni.beranda') }}" class="nav-item {{ ($activeMenu ?? '') === 'beranda' ? 'active' : '' }}">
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

            <a href="{{ route('penghuni.informasi-kamar') }}" class="nav-item {{ ($activeMenu ?? '') === 'informasi-kamar' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2m4-4V7a2 2 0 012-2h6a2 2 0 012 2v2"/>
                    </svg>
                    <span>Informasi Kamar</span>
                </span>
            </a>

            <a href="{{ route('penghuni.kontrak-sewa') }}" class="nav-item {{ ($activeMenu ?? '') === 'kontrak-sewa' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Kontrak Sewa</span>
                </span>
            </a>

            <a href="{{ route('penghuni.tagihan-sewa') }}" class="nav-item {{ ($activeMenu ?? '') === 'tagihan-sewa' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Tagihan Sewa</span>
                </span>
                <span id="sidebarBillBadge" class="nav-count-red">1</span>
            </a>

            <a href="{{ route('penghuni.riwayat-pembayaran') }}" class="nav-item {{ ($activeMenu ?? '') === 'riwayat-pembayaran' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Riwayat Pembayaran</span>
                </span>
            </a>

            <a href="{{ route('penghuni.pengaduan') }}" class="nav-item {{ ($activeMenu ?? '') === 'pengaduan' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                    </svg>
                    <span>Pengaduan</span>
                </span>
            </a>

            <a href="{{ route('penghuni.notifikasi') }}" class="nav-item {{ ($activeMenu ?? '') === 'notifikasi' ? 'active' : '' }}">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Notifikasi</span>
                </span>
                <span id="sidebarNotifBadge" class="nav-count-blue">2</span>
            </a>

            <a href="{{ route('penghuni.profil') }}" class="nav-item {{ ($activeMenu ?? '') === 'profil' ? 'active' : '' }}">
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

        <button type="button" class="btn-keluar" onclick="demoLogoutPenghuni()">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            <span>Keluar</span>
        </button>
    </div>
</aside>
