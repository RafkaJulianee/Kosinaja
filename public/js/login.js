/**
 * KosinAja - Login Page Script
 * Mengelola validasi form login demo, pemilih peran (Penghuni / Admin Kos / Admin Super),
 * show/hide password, slider informasi kiri, dan modal lupa kata sandi.
 */
(function () {
    // 1. Page Enter & Leave Transition
    function markReady() {
        document.body.classList.remove('page-leaving');
        requestAnimationFrame(function () {
            document.body.classList.add('page-ready');
        });
    }

    window.addEventListener('pageshow', markReady);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', markReady);
    } else {
        markReady();
    }

    document.querySelectorAll('a[data-nav-link]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = link.getAttribute('href');
            if (!href || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            e.preventDefault();
            document.body.classList.add('page-leaving');
            setTimeout(function () {
                window.location.href = href;
            }, 180);
        });
    });

    // 2. Real-time Email Checkmark Indicator
    const emailInput = document.getElementById('emailInput');
    const emailValidIcon = document.getElementById('emailValidIcon');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function checkEmailValidity() {
        if (!emailInput || !emailValidIcon) return;
        const isValid = emailRegex.test((emailInput.value || '').trim());
        emailValidIcon.classList.toggle('hidden', !isValid);
        emailValidIcon.classList.toggle('flex', isValid);
        emailInput.classList.toggle('border-navy-900', isValid);
        emailInput.classList.toggle('bg-white', isValid);
    }

    if (emailInput) {
        emailInput.addEventListener('input', checkEmailValidity);
        checkEmailValidity();
    }

    // 3. Show / Hide Password Toggle
    const passwordInput = document.getElementById('passwordInput');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const eyeOpenIcon = document.getElementById('eyeOpenIcon');
    const eyeClosedIcon = document.getElementById('eyeClosedIcon');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeOpenIcon.classList.toggle('hidden', isPassword);
            eyeClosedIcon.classList.toggle('hidden', !isPassword);
            togglePasswordBtn.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        });
    }

    // 4. Demo Role Auth & Redirect (menggunakan KosinDemoAuth terpusat)
    const loginForm = document.getElementById('loginForm');
    const feedback = document.getElementById('loginFeedback');
    const rememberCheckbox = document.getElementById('rememberCheckbox');
    const submitLoginText = document.getElementById('submitLoginText');
    const roleTabs = document.querySelectorAll('[data-role-tab]');
    const urlParams = new URLSearchParams(window.location.search);
    const demoAuth = window.KosinDemoAuth;

    let selectedRole = 'penghuni';

    function setSelectedRole(role) {
        selectedRole = (demoAuth && demoAuth.ROLES[role]) ? role : 'penghuni';
        roleTabs.forEach(function (tab) {
            const active = tab.getAttribute('data-role-tab') === selectedRole;
            tab.className = active
                ? 'rounded-lg bg-navy-900 py-2 text-[11.5px] font-bold text-white shadow-xs transition'
                : 'rounded-lg py-2 text-[11.5px] font-semibold text-slate-600 transition hover:text-navy-900';
        });
        if (emailInput && demoAuth) {
            emailInput.placeholder = demoAuth.getRoleConfig(selectedRole).placeholder;
        }
    }

    roleTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            setSelectedRole(tab.getAttribute('data-role-tab'));
        });
    });

    const requestedRedirect = urlParams.get('redirect') || '';
    const roleParam = urlParams.get('role') || '';
    if (roleParam === 'admin_super' || requestedRedirect.startsWith('/admin-super')) {
        setSelectedRole('admin_super');
    } else if (roleParam === 'admin_kos' || requestedRedirect.startsWith('/admin-kos')) {
        setSelectedRole('admin_kos');
    }

    function showFeedback(message, type) {
        if (!feedback) return;
        feedback.textContent = message;
        let colorClass = 'border-emerald-200 bg-emerald-50 text-emerald-700';
        if (type === 'error') {
            colorClass = 'border-rose-200 bg-rose-50 text-rose-700';
        } else if (type === 'info') {
            colorClass = 'border-amber-200 bg-amber-50 text-amber-800';
        }
        feedback.className = 'mt-4 rounded-xl border px-3.5 py-2.5 text-xs font-medium ' + colorClass;
    }

    if (demoAuth) {
        if (urlParams.get('need_login') === '1') {
            showFeedback(
                'Silakan masuk terlebih dahulu untuk mengakses ' + demoAuth.getRoleConfig(selectedRole).label + '.',
                'info'
            );
        } else if (urlParams.get('logout') === '1') {
            const logoutCfg = demoAuth.getRoleConfig(roleParam || selectedRole);
            showFeedback('Anda telah keluar dari ' + logoutCfg.label + '.', 'success');
        }
    }

    if (loginForm && demoAuth) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const email = (emailInput.value || '').trim();
            const password = passwordInput.value || '';

            if (!emailRegex.test(email)) {
                showFeedback('Silakan masukkan alamat email yang valid.', 'error');
                emailInput.focus();
                return;
            }
            if (password.length < 4) {
                showFeedback('Kata sandi wajib diisi (minimal 4 karakter).', 'error');
                passwordInput.focus();
                return;
            }

            const remember = Boolean(rememberCheckbox && rememberCheckbox.checked);
            const cfg = demoAuth.login(selectedRole, email, remember);
            const safeDestination = requestedRedirect.startsWith(cfg.prefix)
                ? requestedRedirect
                : cfg.defaultTarget;

            if (submitLoginText) submitLoginText.textContent = 'Memproses...';
            showFeedback('Berhasil masuk! Mengalihkan ke ' + cfg.label + '...', 'success');

            setTimeout(function () {
                document.body.classList.add('page-leaving');
                setTimeout(function () {
                    window.location.href = safeDestination;
                }, 160);
            }, 280);
        });
    }

    // 5. Left Panel Interactive Carousel Dots
    const slides = [
        {
            badge: 'Platform Properti Kos Terintegrasi',
            title: 'Kelola & Temukan Hunian Kos Lebih Mudah.',
            desc: 'Satu portal terintegrasi untuk Admin Kos, Penghuni, dan Pengelola Properti dengan kontrak digital serta pembayaran QRIS DANA resmi.',
            img: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1400&q=85',
        },
        {
            badge: 'Manajemen Tagihan & Kontrak Digital',
            title: 'Tagihan Sewa & Kontrak Otomatis Tanpa Ribet.',
            desc: 'Pantau status pembayaran penghuni, verifikasi bukti bayar instan, dan unduh dokumen kontrak sewa resmi kapan saja.',
            img: 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1400&q=85',
        },
        {
            badge: 'Kenyamanan Penghuni Modern',
            title: 'Ajukan Sewa & Pantau Hunian dalam Satu Akun.',
            desc: 'Akses informasi kamar, riwayat pembayaran bulanan, hingga layanan pengaduan fasilitas langsung dari portal penghuni.',
            img: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=85',
        },
    ];

    const slideButtons = document.querySelectorAll('[data-slide]');
    const slideBadge = document.getElementById('slideBadge');
    const slideTitle = document.getElementById('slideTitle');
    const slideDesc = document.getElementById('slideDesc');
    const slideImg = document.getElementById('heroSlideImage');

    slideButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const idx = parseInt(btn.getAttribute('data-slide') || '0', 10);
            const item = slides[idx];
            if (!item) return;

            slideButtons.forEach(function (b, i) {
                const active = i === idx;
                b.setAttribute('aria-selected', String(active));
                b.className = active
                    ? 'h-1.5 w-6 rounded-full bg-white transition-all duration-300'
                    : 'h-1.5 w-1.5 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/70';
            });

            if (slideBadge) slideBadge.textContent = item.badge;
            if (slideTitle) slideTitle.textContent = item.title;
            if (slideDesc) slideDesc.textContent = item.desc;
            if (slideImg) slideImg.src = item.img;
        });
    });

    // 6. Modal Lupa Kata Sandi
    const forgotBtn = document.getElementById('forgotPasswordBtn');
    const forgotModal = document.getElementById('forgotModal');
    const closeForgotModal = document.getElementById('closeForgotModal');
    const forgotForm = document.getElementById('forgotForm');
    const resetEmailInput = document.getElementById('resetEmailInput');

    function hideForgot() {
        if (forgotModal) {
            forgotModal.classList.add('hidden');
            forgotModal.classList.remove('flex');
        }
    }

    if (forgotBtn && forgotModal) {
        forgotBtn.addEventListener('click', function () {
            if (emailInput && emailInput.value && resetEmailInput) {
                resetEmailInput.value = emailInput.value;
            }
            forgotModal.classList.remove('hidden');
            forgotModal.classList.add('flex');
            if (resetEmailInput) resetEmailInput.focus();
        });
    }
    if (closeForgotModal) closeForgotModal.addEventListener('click', hideForgot);
    if (forgotModal) {
        forgotModal.addEventListener('click', function (e) {
            if (e.target === forgotModal) hideForgot();
        });
    }
    if (forgotForm) {
        forgotForm.addEventListener('submit', function (e) {
            e.preventDefault();
            hideForgot();
            showFeedback('Tautan pemulihan kata sandi (simulasi demo) telah dikirim ke email Anda.', 'success');
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hideForgot();
    });
})();
