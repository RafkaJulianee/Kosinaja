<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kosin Aja | Portal Masuk Terpadu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#161F33',
                            900: '#0C1222',
                            950: '#070B14',
                        },
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                        }
                    }
                }
            }
        };
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            color: #0C1222;
            background-color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
        }

        a[href], button, label[for], input[type="checkbox"] {
            cursor: pointer;
        }

        /* Smooth Page Enter / Leave Transition */
        #loginPageWrapper {
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.35s cubic-bezier(0.22, 1, 0.36, 1), transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        body.page-ready #loginPageWrapper {
            opacity: 1;
            transform: translateY(0);
        }
        body.page-leaving #loginPageWrapper {
            opacity: 0;
            transform: translateY(8px);
        }

        /* Custom Dark Checkbox sesuai desain */
        .custom-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1.5px solid #CBD5E1;
            background-color: #FFFFFF;
            display: inline-grid;
            place-content: center;
            transition: all 0.16s ease;
        }
        .custom-checkbox:checked {
            background-color: #0C1222;
            border-color: #0C1222;
        }
        .custom-checkbox:checked::before {
            content: "";
            width: 9px;
            height: 5px;
            border-left: 1.8px solid #FFFFFF;
            border-bottom: 1.8px solid #FFFFFF;
            transform: rotate(-45deg) translate(1px, -1px);
        }
        .custom-checkbox:focus-visible {
            outline: 2px solid #2563EB;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="min-h-screen bg-white text-navy-900 antialiased selection:bg-brand-600 selection:text-white">

    <div id="loginPageWrapper" class="grid min-h-screen grid-cols-1 lg:grid-cols-2">

        <!-- ================= PANEL KIRI: VISUAL GEDUNG KOS ================= -->
        <aside class="relative hidden overflow-hidden bg-navy-950 lg:flex lg:flex-col lg:justify-between lg:p-10 xl:p-12">
            <!-- Twilight Modern Kos Building Image -->
            <img
                id="heroSlideImage"
                src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1400&q=85"
                alt="Gedung hunian kos modern malam hari"
                width="1400"
                height="1600"
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-500"
            >
            <!-- Atmospheric Dusk Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#162742]/55 via-[#0F1B2E]/30 to-[#080E1A]/90"></div>

            <!-- Top-Left Brand Pill Card -->
            <div class="relative z-10">
                <a href="/" data-nav-link class="inline-flex items-center gap-3 rounded-2xl bg-white px-3.5 py-2.5 shadow-lg transition hover:scale-[1.01]">
                    <span class="flex h-7 w-8 items-center justify-center rounded-md border border-slate-200/90 bg-slate-50 text-[10px] font-extrabold tracking-tighter text-navy-900">
                        K<span class="text-brand-600">A</span>
                    </span>
                    <span class="text-[15px] font-extrabold tracking-tight text-navy-900">
                        Kosin Aja
                    </span>
                    <span class="rounded-lg border border-blue-200/90 bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-600">
                        SaaS Manajemen Kos
                    </span>
                </a>
            </div>

            <!-- Bottom-Left Caption & Carousel Dots -->
            <div class="relative z-10 max-w-lg">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-slate-900/60 px-3.5 py-1.5 backdrop-blur-md">
                    <svg class="h-3.5 w-3.5 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    <span id="slideBadge" class="text-xs font-medium text-slate-100">
                        Platform Properti Kos Terintegrasi
                    </span>
                </div>

                <h2 id="slideTitle" class="mt-4 text-3xl font-bold leading-[1.22] tracking-tight text-white xl:text-[34px]">
                    Kelola &amp; Temukan Hunian Kos Lebih Mudah.
                </h2>

                <p id="slideDesc" class="mt-3.5 text-[13.5px] leading-relaxed text-slate-300/95">
                    Satu portal terintegrasi untuk Admin Kos, Penghuni, dan Pengelola Properti dengan kontrak digital serta pembayaran QRIS DANA resmi.
                </p>

                <!-- Interactive Slide Dots -->
                <div class="mt-7 flex items-center gap-2" role="tablist" aria-label="Slide informasi platform">
                    <button type="button" data-slide="0" aria-label="Slide 1" aria-selected="true" class="h-1.5 w-6 rounded-full bg-white transition-all duration-300"></button>
                    <button type="button" data-slide="1" aria-label="Slide 2" aria-selected="false" class="h-1.5 w-1.5 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/70"></button>
                    <button type="button" data-slide="2" aria-label="Slide 3" aria-selected="false" class="h-1.5 w-1.5 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/70"></button>
                </div>
            </div>
        </aside>

        <!-- ================= PANEL KANAN: FORM LOGIN ================= -->
        <section class="flex min-h-screen flex-col justify-between bg-white px-6 py-6 sm:px-10 lg:px-12 xl:px-16">
            <!-- Top Navigation Row -->
            <header class="flex items-center justify-between gap-4">
                <a href="/" data-nav-link class="group inline-flex items-center gap-2 text-xs font-medium text-slate-500 transition hover:text-navy-900 sm:text-[13px]">
                    <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <a href="/#paket-pemilik" data-nav-link class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 shadow-xs transition hover:border-slate-300 hover:bg-slate-50">
                    <svg class="h-3.5 w-3.5 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.5L12 4l9 5.5M5 10.5V19a1 1 0 001 1h12a1 1 0 001-1v-8.5M9 20v-5h6v5" />
                    </svg>
                    <span>Daftar Mitra Kos</span>
                </a>
            </header>

            <!-- Center Form Card -->
            <main class="mx-auto my-10 w-full max-w-[390px]">
                <!-- Badge Portal Masuk Terpadu -->
                <div class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/80 bg-brand-50/70 px-3 py-1 text-[11px] font-semibold text-brand-600">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Portal Masuk Terpadu</span>
                </div>

                <!-- Heading & Subtitle -->
                <h1 class="mt-3.5 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-[28px]">
                    Selamat Datang Kembali!
                </h1>
                <p class="mt-2 text-[13px] leading-relaxed text-slate-500">
                    Masuk ke akun Kosin Aja Anda sebagai Penghuni, Admin Kos, atau Admin Super.
                </p>

                <!-- Feedback Banner (Frontend Preview Notification) -->
                <div id="loginFeedback" class="mt-4 hidden rounded-xl border px-3.5 py-2.5 text-xs font-medium"></div>

                <!-- Login Form (Frontend Demo: Penghuni & Admin Kos) -->
                <form id="loginForm" class="mt-6 space-y-4" novalidate>
                    <!-- Pilihan Peran Demo -->
                    <div>
                        <span class="mb-1.5 block text-xs font-semibold text-navy-900">Masuk Sebagai (Mode Demo)</span>
                        <div class="grid grid-cols-2 gap-1.5 rounded-xl border border-slate-200 bg-slate-50 p-1">
                            <button
                                type="button"
                                data-role-tab="penghuni"
                                class="rounded-lg bg-navy-900 py-2 text-xs font-bold text-white shadow-xs transition"
                            >
                                Penghuni Kos
                            </button>
                            <button
                                type="button"
                                data-role-tab="admin_kos"
                                class="rounded-lg py-2 text-xs font-semibold text-slate-600 transition hover:text-navy-900"
                            >
                                Admin Kos
                            </button>
                        </div>
                    </div>

                    <!-- Alamat Email -->
                    <div>
                        <label for="emailInput" class="mb-1.5 block text-xs font-semibold text-navy-900">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <input
                                id="emailInput"
                                name="email"
                                type="email"
                                autocomplete="email"
                                placeholder="raka.p@gmail.com"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 pr-10 text-[13.5px] font-medium text-navy-900 placeholder-slate-400 transition focus:border-navy-900 focus:bg-white focus:outline-none"
                            >
                            <!-- Valid Email Checkmark -->
                            <span id="emailValidIcon" class="pointer-events-none absolute inset-y-0 right-3.5 hidden items-center text-emerald-500">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        </div>
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <label for="passwordInput" class="mb-1.5 block text-xs font-semibold text-navy-900">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                id="passwordInput"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3 pr-11 text-[13.5px] font-medium text-navy-900 placeholder-slate-400 transition focus:border-navy-900 focus:bg-white focus:outline-none"
                            >
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-3 flex items-center px-1 text-slate-400 transition hover:text-slate-600 focus:outline-none"
                            >
                                <!-- Eye Icon -->
                                <svg id="eyeOpenIcon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Eye Off Icon -->
                                <svg id="eyeClosedIcon" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya & Lupa Kata Sandi -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="rememberCheckbox" class="inline-flex items-center gap-2.5 select-none">
                            <input id="rememberCheckbox" name="remember" type="checkbox" class="custom-checkbox">
                            <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                        </label>

                        <button type="button" id="forgotPasswordBtn" class="text-xs font-semibold text-brand-600 transition hover:text-brand-700 hover:underline">
                            Lupa kata sandi?
                        </button>
                    </div>

                    <!-- Submit CTA -->
                    <div class="pt-1.5">
                        <button
                            type="submit"
                            id="submitLoginBtn"
                            class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-navy-900 px-5 py-3.5 text-[13.5px] font-bold text-white shadow-sm transition hover:bg-navy-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2"
                        >
                            <span id="submitLoginText">Masuk ke Akun</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Bottom Register Prompt -->
                <div class="mt-7 border-t border-slate-100 pt-5 text-center text-xs leading-relaxed text-slate-500">
                    <span>Belum punya akun?</span>
                    <a href="/#cari-kos" data-nav-link class="ml-1 font-bold text-brand-600 transition hover:text-brand-700 hover:underline">
                        Booking Kamar (Penghuni)
                    </a>
                    <span class="mx-1 text-slate-300">&bull;</span>
                    <a href="/#paket-pemilik" data-nav-link class="font-bold text-navy-900 transition hover:text-brand-600">
                        Daftar Pemilik Kos
                    </a>
                </div>
            </main>

            <!-- Bottom Legal Footer -->
            <footer class="flex flex-col items-center justify-between gap-2 pt-4 text-[11px] text-slate-400 sm:flex-row">
                <p>&copy; 2026 Kosin Aja. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="/#beranda" data-nav-link class="transition hover:text-slate-600">Privasi</a>
                    <a href="/#beranda" data-nav-link class="transition hover:text-slate-600">Syarat &amp; Ketentuan</a>
                    <a href="/#keunggulan" data-nav-link class="transition hover:text-slate-600">Bantuan</a>
                </div>
            </footer>
        </section>
    </div>

    <!-- ================= MODAL LUPA KATA SANDI (FRONTEND ONLY) ================= -->
    <div id="forgotModal" role="dialog" aria-modal="true" aria-labelledby="forgotModalTitle" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/55 p-4 backdrop-blur-xs">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="forgotModalTitle" class="text-base font-extrabold text-navy-900">Atur Ulang Kata Sandi</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Masukkan alamat email terdaftar untuk menerima tautan pemulihan kata sandi.
                    </p>
                </div>
                <button type="button" id="closeForgotModal" aria-label="Tutup dialog" class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">
                    &times;
                </button>
            </div>

            <form id="forgotForm" class="mt-4 space-y-3">
                <div>
                    <label for="resetEmailInput" class="mb-1 block text-xs font-semibold text-navy-900">Email Terdaftar</label>
                    <input
                        id="resetEmailInput"
                        type="email"
                        required
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none"
                    >
                </div>
                <button type="submit" class="w-full rounded-xl bg-navy-900 py-2.5 text-xs font-bold text-white transition hover:bg-navy-800">
                    Kirim Tautan Pemulihan
                </button>
            </form>
        </div>
    </div>

    <!-- ================= FRONTEND INTERACTIVITY ================= -->
    <script>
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
                    togglePasswordBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                });
            }

            // 4. Frontend-Only Demo Auth & Redirect (Penghuni & Admin Kos)
            const loginForm = document.getElementById('loginForm');
            const feedback = document.getElementById('loginFeedback');
            const rememberCheckbox = document.getElementById('rememberCheckbox');
            const submitLoginText = document.getElementById('submitLoginText');
            const roleTabs = document.querySelectorAll('[data-role-tab]');
            const urlParams = new URLSearchParams(window.location.search);
            let selectedRole = 'penghuni';

            function setSelectedRole(role) {
                selectedRole = role === 'admin_kos' ? 'admin_kos' : 'penghuni';
                roleTabs.forEach(function (tab) {
                    const active = tab.getAttribute('data-role-tab') === selectedRole;
                    tab.className = active
                        ? 'rounded-lg bg-navy-900 py-2 text-xs font-bold text-white shadow-xs transition'
                        : 'rounded-lg py-2 text-xs font-semibold text-slate-600 transition hover:text-navy-900';
                });
                if (emailInput) {
                    emailInput.placeholder = selectedRole === 'admin_kos'
                        ? 'budi.admin@kosinaja.id'
                        : 'raka.p@gmail.com';
                }
            }

            roleTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    setSelectedRole(tab.getAttribute('data-role-tab'));
                });
            });

            const requestedRedirect = urlParams.get('redirect') || '';
            if (urlParams.get('role') === 'admin_kos' || requestedRedirect.startsWith('/admin')) {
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

            if (urlParams.get('need_login') === '1') {
                const labelPortal = selectedRole === 'admin_kos' ? 'Dashboard Admin Kos' : 'Portal Penghuni';
                showFeedback('Silakan masuk terlebih dahulu untuk mengakses ' + labelPortal + '.', 'info');
            } else if (urlParams.get('logout') === '1') {
                const labelLogout = urlParams.get('role') === 'admin_kos' ? 'Dashboard Admin Kos' : 'Portal Penghuni';
                showFeedback('Anda telah keluar dari ' + labelLogout + '.', 'success');
            }

            if (loginForm) {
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

                    const isAdminRole = selectedRole === 'admin_kos';
                    const storageKey = isAdminRole ? 'kosinaja_demo_admin_kos' : 'kosinaja_demo_penghuni';
                    const demoPayload = JSON.stringify({
                        role: selectedRole,
                        email: email,
                        name: isAdminRole ? 'Budi Santoso' : 'Raka Pratama',
                        loginAt: Date.now()
                    });

                    sessionStorage.setItem(storageKey, demoPayload);
                    if (rememberCheckbox && rememberCheckbox.checked) {
                        localStorage.setItem(storageKey, demoPayload);
                    } else {
                        localStorage.removeItem(storageKey);
                    }

                    const defaultTarget = isAdminRole ? '/admin-kos/dashboard' : '/penghuni/beranda';
                    const validPrefix = isAdminRole ? '/admin-kos' : '/penghuni';
                    const safeDestination = requestedRedirect.startsWith(validPrefix)
                        ? requestedRedirect
                        : defaultTarget;

                    const portalName = isAdminRole ? 'Dashboard Admin Kos' : 'Portal Penghuni';
                    if (submitLoginText) submitLoginText.textContent = 'Memproses...';
                    showFeedback('Berhasil masuk! Mengalihkan ke ' + portalName + '...', 'success');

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
                    img: 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1400&q=85'
                },
                {
                    badge: 'Manajemen Tagihan & Kontrak Digital',
                    title: 'Tagihan Sewa & Kontrak Otomatis Tanpa Ribet.',
                    desc: 'Pantau status pembayaran penghuni, verifikasi bukti bayar instan, dan unduh dokumen kontrak sewa resmi kapan saja.',
                    img: 'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1400&q=85'
                },
                {
                    badge: 'Kenyamanan Penghuni Modern',
                    title: 'Ajukan Sewa & Pantau Hunian dalam Satu Akun.',
                    desc: 'Akses informasi kamar, riwayat pembayaran bulanan, hingga layanan pengaduan fasilitas langsung dari portal penghuni.',
                    img: 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=85'
                }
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
    </script>
</body>
</html>
