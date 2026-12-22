@extends('layouts.admin-super')
@section('title', 'Mengelola Platform &amp; QRIS Resmi — Kosin Aja')
@section('active_menu', 'pengaturan')

@push('styles')
<style>
    .subtle-card {
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
    }
</style>
@endpush

@section('content')
@php
    $qrisUrl = !empty($pengaturan->qris_image) ? url('media/' . $pengaturan->qris_image) : null;
@endphp

{{-- Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="text-[12.5px]">
                        <span class="text-slate-400">Kosin Aja Admin</span>
                        <span class="mx-1.5 text-slate-300">&rsaquo;</span>
                        <span class="font-bold text-slate-800">Portal Superadmin</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <div class="relative hidden md:block">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input type="text"
                               placeholder="Cari invoice, admin, transaksi..."
                               onkeydown="if(event.key==='Enter'){ window.location.href = @json(route('admin-super.transaksi-langganan')); }"
                               class="w-56 xl:w-64 pl-10 pr-4 py-2 rounded-full bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                    </div>

                    <div class="relative">
                        <button type="button"
                                onclick="toggleQuickActions()"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-[12px] font-bold shadow-sm transition cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                            </svg>
                            <span>Aksi Cepat</span>
                        </button>

                        <div id="quick-actions-menu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30 text-[12px]">
                            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">
                                Verifikasi Pembayaran ({{ $pendingVerifikasiCount ?? 0 }})
                            </a>
                            <a href="{{ route('admin-super.paket-langganan.index') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">Kelola Paket Langganan</a>
                            <a href="{{ route('admin-super.admin-kos.index') }}" class="block px-3.5 py-2 hover:bg-slate-50 text-slate-700 font-semibold">Kelola Mitra Admin Kos</a>
                        </div>
                    </div>

                    <a href="{{ route('admin-super.profil') }}"
                       class="w-9 h-9 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
                       title="Profil Admin Super">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-[12.5px] font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-[12.5px] text-rose-700">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Breadcrumb & Action Title Row --}}
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-[11.5px] font-medium text-slate-400">
                        <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">Dashboard</a>
                        <span class="mx-1 text-slate-300">&rsaquo;</span>
                        <span class="font-bold text-[#2563EB]">Pengaturan Platform</span>
                    </p>
                    <h1 class="mt-1 text-[22px] sm:text-[25px] font-extrabold text-slate-900 tracking-tight leading-tight">
                        Mengelola Platform &amp; QRIS Resmi
                    </h1>
                    <p class="mt-1 text-[12.5px] sm:text-[13px] text-slate-500">
                        Kendali pusat identitas ekosistem Kosin Aja, kredensial superadmin, dan gateway pembayaran QRIS DANA.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <a href="{{ route('admin-super.pengaturan-platform') }}"
                       class="px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            form="platform-settings-form"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold shadow-sm transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Pengaturan Platform</span>
                    </button>
                </div>
            </div>

            {{-- Main 2-Column Form Grid --}}
            <form id="platform-settings-form"
                  method="POST"
                  action="{{ route('admin-super.pengaturan-platform.update') }}"
                  enctype="multipart/form-data"
                  class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                @csrf
                @method('PUT')

                {{-- Left Column --}}
                <div class="lg:col-span-7 space-y-5">
                    {{-- Card 1: Identitas & Kontak Resmi Platform --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 8h4M10 12h4"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900">Identitas &amp; Kontak Resmi Platform</h2>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Sistem Online
                            </span>
                        </div>

                        <div class="mt-5 space-y-4">
                            {{-- Nama Platform SaaS --}}
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="nama-platform" class="text-[12px] font-bold text-slate-800">Nama Platform SaaS</label>
                                    <span class="text-[11px] text-slate-400">Tampil pada invoice &amp; landing page</span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14"/>
                                    </svg>
                                    <input id="nama-platform"
                                           name="nama_platform"
                                           type="text"
                                           required
                                           value="{{ old('nama_platform', $pengaturan->nama_platform) }}"
                                           class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                </div>
                            </div>

                            {{-- WhatsApp & Email --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="wa-platform" class="block text-[12px] font-bold text-slate-800">
                                        WhatsApp Pusat Bantuan &amp; Verifikasi
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h4M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                        </svg>
                                        <input id="wa-platform"
                                               name="wa_platform"
                                               type="text"
                                               value="{{ old('wa_platform', $pengaturan->wa_platform) }}"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 tabular-nums focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label for="email-platform" class="block text-[12px] font-bold text-slate-800">
                                        Email Resmi Platform
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <span class="text-slate-400 font-bold text-[13px] shrink-0">@</span>
                                        <input id="email-platform"
                                               name="email_platform"
                                               type="email"
                                               value="{{ old('email_platform', $pengaturan->email_platform) }}"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Pesan Instruksi Pembayaran --}}
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <label for="pesan-instruksi" class="text-[12px] font-bold text-slate-800">Pesan Instruksi Pembayaran</label>
                                    <span class="text-[11px] text-slate-400">Karakter: <span id="char-count">0</span>/250</span>
                                </div>
                                <textarea id="pesan-instruksi"
                                          name="pesan_instruksi"
                                          rows="3"
                                          maxlength="250"
                                          oninput="updateCharCount()"
                                          class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">{{ old('pesan_instruksi', $pengaturan->pesan_instruksi) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- Card 2: Kredensial & Akses Admin Super --}}
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900">Kredensial &amp; Akses Admin Super</h2>
                            </div>
                        </div>

                        <div class="mt-5 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="nama-superadmin" class="block text-[12px] font-bold text-slate-800">
                                        Nama Admin Super
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <rect x="4" y="4" width="16" height="16" rx="3"/>
                                            <circle cx="12" cy="10" r="2.5"/>
                                            <path stroke-linecap="round" d="M8 17c1-1.5 2.5-2 4-2s3 .5 4 2"/>
                                        </svg>
                                        <input id="nama-superadmin"
                                               name="nama_superadmin"
                                               type="text"
                                               required
                                               value="{{ old('nama_superadmin', $adminSuper?->nama ?? '') }}"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label for="email-superadmin" class="block text-[12px] font-bold text-slate-800">
                                        Email Login Admin Super
                                    </label>
                                    <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                                        </svg>
                                        <input id="email-superadmin"
                                               name="email_superadmin"
                                               type="email"
                                               required
                                               value="{{ old('email_superadmin', $adminSuper?->email ?? '') }}"
                                               class="w-full bg-transparent text-[13px] font-semibold text-slate-800 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="password-baru" class="block text-[12px] font-bold text-slate-800">
                                    Ubah Password Baru (Opsional)
                                </label>
                                <div class="mt-1.5 flex items-center gap-2.5 rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <rect x="5" y="11" width="14" height="9" rx="2"/>
                                        <path stroke-linecap="round" d="M8 11V8a4 4 0 018 0v3"/>
                                    </svg>
                                    <input id="password-baru"
                                           name="password_baru"
                                           type="password"
                                           placeholder="Kosongkan jika tidak ingin mengganti password"
                                           class="w-full bg-transparent text-[13px] text-slate-800 placeholder:text-slate-400 focus:outline-none">
                                    <button type="button" onclick="togglePasswordVisibility()" class="text-slate-400 hover:text-slate-600 cursor-pointer shrink-0" aria-label="Tampilkan Password">
                                        <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6z"/>
                                            <circle cx="12" cy="12" r="2.5"/>
                                        </svg>
                                    </button>
                                </div>
                                <p class="mt-1.5 text-[11px] text-slate-400 leading-relaxed">
                                    Gunakan minimal 6 karakter untuk keamanan akun superadmin.
                                </p>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Right Column: QRIS DANA Resmi Kosin Aja --}}
                <div class="lg:col-span-5">
                    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="flex items-start gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                                        <path stroke-linecap="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                                    </svg>
                                </span>
                                <h2 class="text-[15.5px] font-extrabold text-slate-900 leading-snug">
                                    QRIS DANA<br>Resmi Kosin Aja
                                </h2>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[10.5px] font-bold shrink-0">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="4" y="4" width="6" height="6" rx="1"/>
                                    <rect x="14" y="4" width="6" height="6" rx="1"/>
                                    <rect x="4" y="14" width="6" height="6" rx="1"/>
                                    <path stroke-linecap="round" d="M14 14h2v2h-2zM18 18h2v2h-2z"/>
                                </svg>
                                Metode Pembayaran Aktif
                            </span>
                        </div>

                        <p class="mt-2.5 text-[12px] text-slate-500 leading-relaxed">
                            QRIS ini digunakan oleh seluruh mitra pemilik kos untuk membayar paket berlangganan SaaS.
                        </p>

                        {{-- QRIS Card Preview Box --}}
                        <div class="mt-4 rounded-2xl bg-[#EEF4FF]/65 border border-slate-200/70 p-4">
                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 text-center">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[12px] font-black tracking-tight text-rose-600">QRIS</span>
                                        <span class="text-[9.5px] font-bold tracking-wider text-slate-400">STANDAR</span>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-md bg-[#008CEB] text-white text-[10px] font-extrabold tracking-wide">
                                        DANA
                                    </span>
                                </div>

                                {{-- QR Code Graphic / Uploaded Preview --}}
                                <div class="mt-3 mx-auto w-[176px] h-[176px] rounded-xl border border-slate-100 bg-white flex items-center justify-center relative p-2">
                                    <img id="qris-uploaded-preview"
                                         src="{{ $qrisUrl ?? '' }}"
                                         alt="QRIS DANA Preview"
                                         class="{{ $qrisUrl ? '' : 'hidden' }} w-full h-full object-contain rounded-lg">
                                    <svg id="qris-default-svg" class="{{ $qrisUrl ? 'hidden' : '' }} w-full h-full text-[#0B0F19]" viewBox="0 0 120 120" fill="currentColor" aria-label="QR Code Kosin Aja Official">
                                        <path d="M8 8h32v32H8V8zm6 6v20h20V14H14zm5 5h10v10H19V19z"/>
                                        <path d="M80 8h32v32H80V8zm6 6v20h20V14H86zm5 5h10v10H91V19z"/>
                                        <path d="M8 80h32v32H8V80zm6 6v20h20V86H14zm5 5h10v10H19V91z"/>
                                        <path d="M48 10h6v6h-6zM60 10h12v6H60zM48 22h12v6H48zM66 22h6v12h-6zM48 34h6v6h-6zM10 48h6v12h-6zM22 48h12v6H22zM10 66h12v6H10zM28 60h12v6H28zM48 48h24v24H48zM80 48h12v6H80zM98 48h14v6H98zM80 60h6v12h-6zM92 60h20v6H92zM104 72h8v14h-8zM48 80h6v12h-6zM60 80h12v6H60zM66 92h6v14h-6zM48 98h12v14H48zM80 80h18v6H80zM80 92h12v6H80zM98 92h14v20H98zM80 104h12v8H80z"/>
                                    </svg>
                                    <span id="qris-center-badge" class="{{ $qrisUrl ? 'hidden' : '' }} absolute w-7 h-7 rounded-full bg-[#008CEB] text-white text-[11px] font-extrabold flex items-center justify-center ring-2 ring-white shadow-sm">
                                        D
                                    </span>
                                </div>

                                <div id="qr-merchant-preview" class="mt-3 text-[13px] font-extrabold text-slate-900">
                                    {{ old('merchant_qris', $pengaturan->merchant_qris) }}
                                </div>
                            </div>

                            <input id="qris-file-input"
                                   name="qris_image"
                                   type="file"
                                   accept="image/*"
                                   class="hidden"
                                   onchange="previewQrisImage(this)">
                            <button type="button"
                                    onclick="document.getElementById('qris-file-input').click()"
                                    class="mt-3.5 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-bold transition cursor-pointer shadow-2xs">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 15V4m0 0l-4 4m4-4l4 4"/>
                                </svg>
                                <span>Ganti Gambar QRIS DANA Baru</span>
                            </button>
                        </div>

                        <div class="mt-4 space-y-3.5">
                            <div>
                                <label for="merchant-qris" class="block text-[12px] font-bold text-slate-800">
                                    Nama Merchant QRIS
                                </label>
                                <input id="merchant-qris"
                                       name="merchant_qris"
                                       type="text"
                                       required
                                       value="{{ old('merchant_qris', $pengaturan->merchant_qris) }}"
                                       oninput="document.getElementById('qr-merchant-preview').textContent = this.value || 'Kosin Aja Official'"
                                       class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                            </div>

                            <div>
                                <label for="nomor-dana" class="block text-[12px] font-bold text-slate-800">
                                    Nomor Akun DANA Bisnis / NMID
                                </label>
                                <input id="nomor-dana"
                                       name="nomor_dana"
                                       type="text"
                                       value="{{ old('nomor_dana', $pengaturan->nomor_dana) }}"
                                       class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                            </div>

                            <div class="pt-4 mt-2 border-t border-slate-100 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Rekening Bank / E-Wallet Platform</p>
                                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">Opsional</span>
                                </div>
                                <div>
                                    <label for="platform-nama-bank" class="block text-[12px] font-bold text-slate-800">Bank / E-Wallet</label>
                                    <input id="platform-nama-bank" name="nama_bank" list="platformBankOptions" type="text"
                                           value="{{ old('nama_bank', $pengaturan->nama_bank) }}"
                                           placeholder="Pilih atau ketik nama bank..."
                                           class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                                    <datalist id="platformBankOptions">
                                        @foreach (['BCA', 'Mandiri', 'BRI', 'BNI', 'BSI', 'CIMB Niaga', 'Permata', 'SeaBank', 'Bank Jago', 'DANA', 'OVO', 'GoPay', 'ShopeePay'] as $bOpt)
                                            <option value="{{ $bOpt }}"></option>
                                        @endforeach
                                    </datalist>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="platform-no-rek" class="block text-[12px] font-bold text-slate-800">Nomor Rekening</label>
                                        <input id="platform-no-rek" name="no_rekening" type="text" inputmode="numeric"
                                               value="{{ old('no_rekening', $pengaturan->no_rekening) }}"
                                               placeholder="Nomor rekening / e-wallet"
                                               class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                                    </div>
                                    <div>
                                        <label for="platform-atas-nama" class="block text-[12px] font-bold text-slate-800">Atas Nama</label>
                                        <input id="platform-atas-nama" name="atas_nama_rekening" type="text"
                                               value="{{ old('atas_nama_rekening', $pengaturan->atas_nama_rekening) }}"
                                               placeholder="Nama pemilik rekening"
                                               class="mt-1.5 w-full rounded-xl bg-[#EEF4FF]/65 border border-slate-200/80 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl bg-emerald-50/70 border border-emerald-200/80 p-3 flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <p class="text-[11.5px] text-slate-600 leading-relaxed">
                                Perubahan kode QRIS DANA akan langsung tersimpan dan disinkronkan ke seluruh invoice tagihan mitra kos.
                            </p>
                        </div>
                    </section>
                </div>
            </form>

            {{-- Bottom Gateway Status Bar --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card px-5 py-3 flex flex-wrap items-center justify-between gap-2 text-[12px]">
                <div class="flex items-center gap-2 font-semibold text-slate-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Gateway QRIS Terkoneksi</span>
                </div>
                <div id="last-sync-label" class="text-slate-500">
                    Pembaruan Terakhir: {{ $pengaturan->updated_at ? $pengaturan->updated_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>
    function toggleQuickActions() {
        const menu = document.getElementById('quick-actions-menu');
        if (menu) menu.classList.toggle('hidden');
    }

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const msg = document.getElementById('toast-message');
        if (!toast || !msg) return;
        msg.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2800);
    }

    function updateCharCount() {
        const textarea = document.getElementById('pesan-instruksi');
        const counter = document.getElementById('char-count');
        if (textarea && counter) {
            counter.textContent = String(textarea.value.length);
        }
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('password-baru');
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function previewQrisImage(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('qris-uploaded-preview');
            const svg = document.getElementById('qris-default-svg');
            const badge = document.getElementById('qris-center-badge');
            if (img && svg) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                svg.classList.add('hidden');
                if (badge) badge.classList.add('hidden');
            }
            showToast('Gambar QRIS DANA baru siap disimpan. Klik Simpan Pengaturan Platform.');
        };
        reader.readAsDataURL(file);
    }

    document.addEventListener('click', function (e) {
        const menu = document.getElementById('quick-actions-menu');
        if (!menu || menu.classList.contains('hidden')) return;
        if (!e.target.closest('#quick-actions-menu') && !e.target.closest('[onclick="toggleQuickActions()"]')) {
            menu.classList.add('hidden');
        }
    });

    updateCharCount();
</script>
@endpush
