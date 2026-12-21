@extends('layouts.auth')

@section('title', 'Masuk - Kosin Aja')

@section('content')
    <div id="loginPageWrapper" class="grid min-h-screen lg:h-screen lg:overflow-hidden grid-cols-1 lg:grid-cols-12 bg-slate-50/40">

        <!-- ================= PANEL KIRI: VISUAL & BRANDING ================= -->
        <aside class="relative hidden overflow-hidden bg-navy-950 lg:col-span-6 lg:flex lg:flex-col lg:justify-between lg:p-10 xl:p-12">
            <img
                id="heroSlideImage"
                src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1400&q=85"
                alt="Gedung hunian kos modern"
                width="1400"
                height="1600"
                fetchpriority="high"
                class="absolute inset-0 h-full w-full object-cover object-center opacity-80"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-[#070B14] via-[#0C1222]/65 to-[#0C1222]/40"></div>

            <!-- Top-Left Minimal Brand -->
            <div class="relative z-10">
                <a href="{{ route('public.landing') }}" data-nav-link class="inline-flex items-center gap-2.5 text-white/95 hover:text-white transition">
                    <img src="{{ asset('images/Logo/removebg/Logo Doang putih.png') }}" alt="Kosin Aja" class="h-9 w-9 object-contain">
                    <span class="text-lg font-extrabold tracking-tight">Kosin Aja</span>
                </a>
            </div>

            <!-- Bottom-Left Headline & Feature Highlights -->
            <div class="relative z-10 max-w-lg space-y-5">
                <div>
                    <h2 class="text-3xl font-extrabold leading-[1.2] tracking-tight text-white xl:text-[36px]">
                        Kelola &amp; Temukan Hunian Kos Lebih Mudah.
                    </h2>
                    <p class="mt-3 text-[13.5px] leading-relaxed text-slate-300">
                        Satu portal terpadu untuk Pemilik Kos, Penghuni, dan Pengelola Properti dengan kontrak digital serta pembayaran QRIS resmi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                        <p class="text-xs font-bold text-white">Pemilik Kos</p>
                        <p class="mt-0.5 text-[11px] text-slate-300">Uji coba gratis 1 bulan &amp; kelola kamar otomatis.</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                        <p class="text-xs font-bold text-white">Penghuni Kos</p>
                        <p class="mt-0.5 text-[11px] text-slate-300">Pantau tagihan, kontrak, &amp; keluhan dalam 1 klik.</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ================= PANEL KANAN: FORM LOGIN ================= -->
        <section class="flex min-h-screen lg:h-screen flex-col justify-between bg-white px-6 py-5 sm:px-10 lg:col-span-6 lg:px-12 xl:px-16">
            <!-- Top Navigation Row -->
            <header class="flex items-center justify-between gap-4">
                <a href="{{ route('public.landing') }}" data-nav-link class="group inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50 hover:text-navy-900">
                    <svg class="h-3.5 w-3.5 text-slate-500 transition-transform group-hover:-translate-x-0.5 group-hover:text-navy-900" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>

                <a href="{{ route('register') }}" data-nav-link class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50/80 px-3.5 py-2 text-xs font-bold text-navy-900 transition hover:border-slate-300 hover:bg-slate-100">
                    <span>Daftar Mitra Kos</span>
                </a>
            </header>

            <!-- Center Form Card -->
            <main class="mx-auto my-auto w-full max-w-[400px]">
                <div class="mb-5">
                    <h1 class="text-2xl font-extrabold tracking-tight text-navy-900 sm:text-[28px]">
                        Selamat Datang Kembali
                    </h1>
                    <p class="mt-1.5 text-[13px] text-slate-500">
                        Masuk ke akun Kosin Aja Anda untuk melanjutkan.
                    </p>
                </div>

                <!-- Feedback Banner -->
                @if (session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-700 leading-relaxed">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-4 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs font-medium text-blue-700 leading-relaxed">
                        {{ session('info') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div id="loginFeedback" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700 leading-relaxed">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Google Login Button -->
                <a href="{{ route('auth.google.redirect', ['intent' => 'login']) }}"
                   class="inline-flex w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-bold text-navy-900 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.6 3.8-5.4 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                        <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.6 9.7 6 12 6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
                        <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-3.8 0-5.2-2.5-5.4-3.8l-3.2 2.5c1.5 3 4.7 5 8.6 5z"/>
                        <path fill="#4285F4" d="M21.1 12.2c0-.6-.1-1.1-.2-1.6H12v3.9h5.4c-.3 1.4-1.1 2.5-2 3.1l2.9 2.4c1.7-1.6 2.8-4 2.8-7.8z"/>
                    </svg>
                    <span>Masuk dengan Akun Google</span>
                </a>

                <div class="relative my-4 flex items-center">
                    <div class="flex-grow border-t border-slate-200/80"></div>
                    <span class="mx-3 shrink-0 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">atau masuk dengan email</span>
                    <div class="flex-grow border-t border-slate-200/80"></div>
                </div>

                <!-- Login Form -->
                <form id="loginForm" method="POST" action="{{ route('login.submit') }}" class="space-y-3.5">
                    @csrf

                    <!-- Alamat Email -->
                    <div>
                        <label for="emailInput" class="mb-1 block text-xs font-semibold text-navy-900">
                            Alamat Email
                        </label>
                        <input
                            id="emailInput"
                            name="email"
                            type="email"
                            autocomplete="email"
                            value="{{ old('email') }}"
                            placeholder="nama@gmail.com"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-[13.5px] font-medium text-navy-900 placeholder-slate-400 transition focus:border-navy-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy-900/10"
                        >
                    </div>

                    <!-- Kata Sandi -->
                    <div>
                        <label for="passwordInput" class="mb-1 block text-xs font-semibold text-navy-900">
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
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 pr-11 text-[13.5px] font-medium text-navy-900 placeholder-slate-400 transition focus:border-navy-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-navy-900/10"
                            >
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-3 flex items-center px-1 text-slate-400 transition hover:text-slate-600 focus:outline-none cursor-pointer"
                            >
                                <svg id="eyeOpenIcon" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eyeClosedIcon" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya & Lupa Kata Sandi -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="rememberCheckbox" class="inline-flex items-center gap-2 select-none cursor-pointer">
                            <input id="rememberCheckbox" name="remember" type="checkbox" class="custom-checkbox">
                            <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                        </label>

                        <button type="button" id="forgotPasswordBtn" class="text-xs font-semibold text-brand-600 transition hover:text-brand-700 hover:underline cursor-pointer">
                            Lupa kata sandi?
                        </button>
                    </div>

                    <!-- Submit CTA -->
                    <div class="pt-1">
                        <button
                            type="submit"
                            id="submitLoginBtn"
                            class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-navy-900 px-5 py-3 text-[13.5px] font-bold text-white shadow-sm transition hover:bg-navy-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 cursor-pointer"
                        >
                            <span>Masuk ke Akun</span>
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </main>

            <!-- Bottom Legal Footer -->
            <footer class="flex flex-col items-center justify-between gap-2 pt-2 text-[11px] text-slate-400 sm:flex-row">
                <p>&copy; 2026 Kosin Aja. Hak Cipta Dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="/#beranda" data-nav-link class="transition hover:text-slate-600">Privasi</a>
                    <a href="/#beranda" data-nav-link class="transition hover:text-slate-600">Syarat &amp; Ketentuan</a>
                    <a href="/#keunggulan" data-nav-link class="transition hover:text-slate-600">Bantuan</a>
                </div>
            </footer>
        </section>
    </div>

    <!-- ================= MODAL LUPA KATA SANDI ================= -->
    <div id="forgotModal" role="dialog" aria-modal="true" aria-labelledby="forgotModalTitle" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/55 p-4 backdrop-blur-xs">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="forgotModalTitle" class="text-base font-extrabold text-navy-900">Atur Ulang Kata Sandi</h3>
                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        Masukkan alamat email terdaftar untuk memulihkan kata sandi Anda.
                    </p>
                </div>
                <button type="button" id="closeForgotModal" aria-label="Tutup dialog" class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 cursor-pointer">
                    &times;
                </button>
            </div>

            <form id="forgotForm" method="POST" action="{{ route('password.email') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label for="resetEmailInput" class="mb-1 block text-xs font-semibold text-navy-900">Email Terdaftar</label>
                    <input
                        id="resetEmailInput"
                        name="email"
                        type="email"
                        required
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none"
                    >
                </div>
                <button type="submit" class="w-full rounded-xl bg-navy-900 py-2.5 text-xs font-bold text-white transition hover:bg-navy-800 cursor-pointer">
                    Lanjutkan Pemulihan
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('passwordInput');
    const eyeOpen = document.getElementById('eyeOpenIcon');
    const eyeClosed = document.getElementById('eyeClosedIcon');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            }
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    }

    const forgotBtn = document.getElementById('forgotPasswordBtn');
    const forgotModal = document.getElementById('forgotModal');
    const closeForgotBtn = document.getElementById('closeForgotModal');
    if (forgotBtn && forgotModal) {
        forgotBtn.addEventListener('click', function () {
            forgotModal.classList.remove('hidden');
            forgotModal.classList.add('flex');
        });
    }
    if (closeForgotBtn && forgotModal) {
        closeForgotBtn.addEventListener('click', function () {
            forgotModal.classList.add('hidden');
            forgotModal.classList.remove('flex');
        });
    }
});
</script>
@endpush
