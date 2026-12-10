/**
 * KosinAja - Frontend Demo Authentication Helper
 * Mengelola sesi simulasi login & logout untuk Penghuni, Admin Kos, dan Admin Super
 * tanpa bergantung pada database selama tahap demo frontend.
 */
window.KosinDemoAuth = (function () {
    const ROLES = {
        penghuni: {
            label: 'Portal Penghuni',
            placeholder: 'raka.p@gmail.com',
            storageKey: 'kosinaja_demo_penghuni',
            defaultName: 'Raka Pratama',
            defaultTarget: '/penghuni/beranda',
            prefix: '/penghuni',
        },
        admin_kos: {
            label: 'Dashboard Admin Kos',
            placeholder: 'budi.admin@kosinaja.id',
            storageKey: 'kosinaja_demo_admin_kos',
            defaultName: 'Budi Santoso',
            defaultTarget: '/admin-kos/dashboard',
            prefix: '/admin-kos',
        },
        admin_super: {
            label: 'Dashboard Admin Super',
            placeholder: 'rafka.super@kosinaja.id',
            storageKey: 'kosinaja_demo_admin_super',
            defaultName: 'Rafka Julian',
            defaultTarget: '/admin-super/dashboard',
            prefix: '/admin-super',
        },
    };

    function getRoleConfig(role) {
        return ROLES[role] || ROLES.penghuni;
    }

    function hasSession(role) {
        const cfg = getRoleConfig(role);
        return Boolean(
            sessionStorage.getItem(cfg.storageKey) ||
            localStorage.getItem(cfg.storageKey)
        );
    }

    function login(role, email, remember) {
        const cfg = getRoleConfig(role);
        const payload = JSON.stringify({
            role: role,
            email: email,
            name: cfg.defaultName,
            loginAt: Date.now(),
        });

        sessionStorage.setItem(cfg.storageKey, payload);
        if (remember) {
            localStorage.setItem(cfg.storageKey, payload);
        } else {
            localStorage.removeItem(cfg.storageKey);
        }

        return cfg;
    }

    function logout(role) {
        const cfg = getRoleConfig(role);
        sessionStorage.removeItem(cfg.storageKey);
        localStorage.removeItem(cfg.storageKey);
        window.location.replace('/login?logout=1&role=' + encodeURIComponent(role));
    }

    function requireRole(role) {
        if (!hasSession(role)) {
            document.documentElement.style.visibility = 'hidden';
            const currentUrl = window.location.pathname + window.location.search;
            window.location.replace(
                '/login?need_login=1&role=' +
                encodeURIComponent(role) +
                '&redirect=' +
                encodeURIComponent(currentUrl)
            );
            return false;
        }
        return true;
    }

    function bindSidebarLogout(role) {
        document.querySelectorAll('aside button, aside a, .btn-keluar').forEach(function (el) {
            if ((el.textContent || '').trim() === 'Keluar' && !el.dataset.demoLogoutBound) {
                el.dataset.demoLogoutBound = '1';
                el.removeAttribute('onclick');
                el.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (typeof window.showToast === 'function') {
                        window.showToast('Keluar dari ' + getRoleConfig(role).label + '...');
                    }
                    setTimeout(function () {
                        logout(role);
                    }, 220);
                });
            }
        });
    }

    return {
        ROLES: ROLES,
        getRoleConfig: getRoleConfig,
        hasSession: hasSession,
        login: login,
        logout: logout,
        requireRole: requireRole,
        bindSidebarLogout: bindSidebarLogout,
    };
})();
