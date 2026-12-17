@extends('layouts.auth')

@section('title', 'Daftar Akun Baru - Kosin Aja')

@section('content')
@php
    $activeRole = 'admin_kos';
    $isGoogleConnected = !empty($googleData['email']);
@endphp

<div class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
    <!-- ================= PANEL KIRI: VISUAL & BENEFIT ================= -->
    <aside class="relative hidden overflow-hidden bg-navy-950 lg:col-span-5 lg:flex lg:flex-col lg:justify-between lg:p-10 xl:p-12">
        <img
            src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1400&q=85"
            alt="Hunian kos modern"
            class="absolute inset-0 h-full w-full object-cover object-center opacity-75"
        >
        <div class="absolute inset-0 bg-gradient-to-b from-[#162742]/65 via-[#0F1B2E]/50 to-[#080E1A]/95"></div>

        <div class="relative z-10">
            <a href="{{ route('public.landing') }}" class="inline-flex items-center gap-3 rounded-2xl bg-white px-3.5 py-2.5 shadow-lg transition hover:scale-[1.01]">
                <span class="flex h-7 w-8 items-center justify-center rounded-md border border-slate-200/90 bg-slate-50 text-[10px] font-extrabold tracking-tighter text-navy-900">
                    K<span class="text-brand-600">A</span>
                </span>
                <span class="text-[15px] font-extrabold tracking-tight text-navy-900">Kosin Aja</span>
                <span class="rounded-lg border border-blue-200/90 bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-600">
                    Registrasi Terpadu
                </span>
            </a>
        </div>

        <div class="relative z-10 max-w-md space-y-4">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-slate-900/60 px-3.5 py-1.5 backdrop-blur-md">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                <span class="text-xs font-semibold text-slate-100">Daftar Cepat dengan Google atau Email</span>
            </div>

            <h2 class="text-3xl font-bold leading-tight tracking-tight text-white">
                Satu Langkah Memulai di Ekosistem Kosin Aja.
            </h2>

            <div class="space-y-2.5 pt-1 text-[13px] text-slate-200/95">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                    <p class="font-bold text-white">Pemilik / Admin Kos — Uji Coba Gratis 1 Bulan</p>
                    <p class="mt-0.5 text-xs text-slate-300">Langsung aktif dan masuk dashboard tanpa menunggu konfirmasi Super Admin.</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                    <p class="font-bold text-white">Penghuni Kos — Pengajuan Kamar Terintegrasi</p>
                    <p class="mt-0.5 text-xs text-slate-300">Isi data diri &amp; pilih kamar kos. Akun aktif setelah dikonfirmasi Admin Kos.</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ================= PANEL KANAN: FORM PENDAFTARAN ================= -->
    <section class="flex min-h-screen flex-col justify-between bg-white px-5 py-6 sm:px-10 lg:col-span-7 lg:px-12 xl:px-16">
        <header class="flex items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 text-xs font-medium text-slate-500 transition hover:text-navy-900 sm:text-[13px]">
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6" />
                </svg>
                <span>Kembali ke Halaman Masuk</span>
            </a>

            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-navy-900 transition hover:bg-slate-50">
                <span>Sudah punya akun? Masuk</span>
            </a>
        </header>

        <main class="mx-auto my-6 w-full max-w-[540px]">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/80 bg-brand-50/70 px-3 py-1 text-[11px] font-semibold text-brand-600">
                    Pendaftaran Mitra Admin Kos
                </span>
                <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-[26px]">
                    Daftar sebagai Pemilik / Admin Kos
                </h1>
                <p class="mt-1 text-[13px] text-slate-500">
                    Lengkapi data di bawah ini untuk memulai Uji Coba Gratis 1 Bulan.
                </p>
            </div>

            @if (session('info'))
                <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs font-medium text-blue-700 leading-relaxed">
                    {{ session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700 leading-relaxed">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tombol / Status Akun Google -->
            <div class="mt-4">
                @if ($isGoogleConnected)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 px-4 py-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if (!empty($googleData['avatar']))
                                <img src="{{ $googleData['avatar'] }}" alt="Google" class="h-9 w-9 rounded-full object-cover border border-emerald-200 shrink-0">
                            @else
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white shrink-0">
                                    G
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="truncate text-xs font-extrabold text-slate-900">{{ $googleData['nama'] }}</span>
                                    <span class="rounded-full bg-emerald-600 px-2 py-0.5 text-[9.5px] font-bold text-white">Google Terhubung</span>
                                </div>
                                <p class="truncate text-[11.5px] text-slate-600">{{ $googleData['email'] }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('auth.google.disconnect') }}">
                            @csrf
                            <input type="hidden" name="role" id="disconnectRoleInput" value="{{ $activeRole }}">
                            <button type="submit" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                Ganti Akun
                            </button>
                        </form>
                    </div>
                @else
                    <a id="googleRegisterBtn"
                       href="{{ route('auth.google.redirect', ['intent' => 'register', 'role' => $activeRole]) }}"
                       class="inline-flex w-full items-center justify-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-[13px] font-bold text-navy-900 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.6 3.8-5.4 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                            <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.6 9.7 6 12 6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
                            <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-3.8 0-5.2-2.5-5.4-3.8l-3.2 2.5c1.5 3 4.7 5 8.6 5z"/>
                            <path fill="#4285F4" d="M21.1 12.2c0-.6-.1-1.1-.2-1.6H12v3.9h5.4c-.3 1.4-1.1 2.5-2 3.1l2.9 2.4c1.7-1.6 2.8-4 2.8-7.8z"/>
                        </svg>
                        <span>Daftar dengan Akun Google (Isi Otomatis)</span>
                    </a>

                    <div class="relative my-4 flex items-center">
                        <div class="flex-grow border-t border-slate-200/80"></div>
                        <span class="mx-3 shrink-0 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">lengkapi formulir data</span>
                        <div class="flex-grow border-t border-slate-200/80"></div>
                    </div>
                @endif
            </div>

            <!-- Form Pendaftaran -->
            <form id="registerForm"
                  method="POST"
                  action="{{ route('register.submit') }}"
                  enctype="multipart/form-data"
                  class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ $activeRole }}">

                <!-- Info Banner Role: Admin Kos -->
                <div id="banner-admin_kos" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/80 px-3.5 py-2.5 text-xs text-emerald-800 leading-relaxed">
                    <strong>Uji Coba Gratis 1 Bulan:</strong> Setelah mengisi data, akun Admin Kos Anda <strong>langsung aktif &amp; masuk</strong> tanpa perlu menunggu konfirmasi Super Admin.
                </div>

                <!-- Info Banner Role: Penghuni -->
                <div id="banner-penghuni" class="hidden rounded-xl border border-amber-200 bg-amber-50/80 px-3.5 py-2.5 text-xs text-amber-800 leading-relaxed">
                    <strong>Konfirmasi Admin Kos:</strong> Setelah mendaftar, pengajuan Anda akan dikirim ke Admin Kos dan akun dapat digunakan masuk setelah <strong>dikonfirmasi Admin Kos</strong>.
                </div>

                <!-- Data Umum: Nama, Email, No HP -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="namaInput" class="mb-1 block text-xs font-semibold text-navy-900">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input id="namaInput"
                               name="nama"
                               type="text"
                               required
                               value="{{ old('nama', $googleData['nama'] ?? '') }}"
                               placeholder="Nama lengkap Anda"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="noHpInput" class="mb-1 block text-xs font-semibold text-navy-900">
                            No. WhatsApp Aktif <span class="text-rose-500">*</span>
                        </label>
                        <input id="noHpInput"
                               name="no_hp"
                               type="text"
                               required
                               value="{{ old('no_hp') }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="emailRegInput" class="mb-1 block text-xs font-semibold text-navy-900">
                        Alamat Email <span class="text-rose-500">*</span>
                    </label>
                    <input id="emailRegInput"
                           name="email"
                           type="email"
                           required
                           {{ $isGoogleConnected ? 'readonly' : '' }}
                           value="{{ old('email', $googleData['email'] ?? '') }}"
                           placeholder="nama@gmail.com"
                           class="w-full rounded-xl border border-slate-200 {{ $isGoogleConnected ? 'bg-slate-100 text-slate-600 cursor-not-allowed' : 'bg-slate-50/70 text-navy-900 focus:border-navy-900 focus:bg-white' }} px-3.5 py-2.5 text-[13px] font-medium focus:outline-none">
                </div>

                <!-- ================= FIELD KHUSUS ADMIN KOS ================= -->
                <div id="fields-admin_kos" class="hidden space-y-3.5 pt-1">
                    <div>
                        <label for="namaKosInput" class="mb-1 block text-xs font-semibold text-navy-900">
                            Nama Properti Kos <span class="text-rose-500">*</span>
                        </label>
                        <input id="namaKosInput"
                               name="nama_kos"
                               type="text"
                               value="{{ old('nama_kos') }}"
                               placeholder="Contoh: Kos Harmoni Residence"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="alamatKosInput" class="mb-1 block text-xs font-semibold text-navy-900">
                            Alamat Lengkap Properti Kos <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="alamatKosInput"
                                  name="alamat_kos"
                                  rows="2"
                                  placeholder="Jalan, Kecamatan, Kota..."
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">{{ old('alamat_kos') }}</textarea>
                    </div>
                </div>

                <!-- ================= FIELD KHUSUS PENGHUNI ================= -->
                <div id="fields-penghuni" class="hidden space-y-3.5 pt-1">
                    <div>
                        <label for="kamarSelect" class="mb-1 block text-xs font-semibold text-navy-900">
                            Pilih Kos &amp; Kamar yang Diajukan <span class="text-rose-500">*</span>
                        </label>
                        @if (($kosList ?? collect())->isNotEmpty())
                            <select id="kamarSelect"
                                    name="id_kamar"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                                <option value="">-- Pilih Kamar Kos Tersedia --</option>
                                @foreach ($kosList as $kosItem)
                                    <optgroup label="{{ $kosItem->nama_kos }}">
                                        @foreach ($kosItem->kamar as $kmr)
                                            <option value="{{ $kmr->id_kamar }}"
                                                {{ (string) old('id_kamar', $selectedKamarId) === (string) $kmr->id_kamar ? 'selected' : '' }}>
                                                {{ $kosItem->nama_kos }} — {{ $kmr->nama_kamar }} (Rp {{ number_format((float) $kmr->harga, 0, ',', '.') }}/bln)
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        @else
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                                Belum ada kamar kos berstatus tersedia saat ini. Silakan hubungi pemilik kos atau cek katalog di beranda.
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="tanggalMasukInput" class="mb-1 block text-xs font-semibold text-navy-900">
                                Tanggal Mulai Masuk <span class="text-rose-500">*</span>
                            </label>
                            <input id="tanggalMasukInput"
                                   name="tanggal_masuk"
                                   type="date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="durasiBulanSelect" class="mb-1 block text-xs font-semibold text-navy-900">
                                Durasi Sewa <span class="text-rose-500">*</span>
                            </label>
                            <select id="durasiBulanSelect"
                                    name="durasi_bulan"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                                @foreach ([1 => '1 Bulan', 3 => '3 Bulan', 6 => '6 Bulan', 12 => '12 Bulan'] as $bln => $lbl)
                                    <option value="{{ $bln }}" {{ (int) old('durasi_bulan', 1) === $bln ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="jkSelect" class="mb-1 block text-xs font-semibold text-navy-900">
                                Jenis Kelamin <span class="text-rose-500">*</span>
                            </label>
                            <select id="jkSelect"
                                    name="jenis_kelamin"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                                <option value="L" {{ old('jenis_kelamin', 'L') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label for="pekerjaanInput" class="mb-1 block text-xs font-semibold text-navy-900">
                                Pekerjaan / Status
                            </label>
                            <input id="pekerjaanInput"
                                   name="pekerjaan"
                                   type="text"
                                   value="{{ old('pekerjaan') }}"
                                   placeholder="Mahasiswa / Karyawan"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="instansiInput" class="mb-1 block text-xs font-semibold text-navy-900">
                                Kampus / Instansi (Opsional)
                            </label>
                            <input id="instansiInput"
                                   name="instansi"
                                   type="text"
                                   value="{{ old('instansi') }}"
                                   placeholder="Nama kampus atau kantor"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="fotoKtpInput" class="mb-1 block text-xs font-semibold text-navy-900">
                                Foto KTP (Opsional)
                            </label>
                            <input id="fotoKtpInput"
                                   name="foto_ktp"
                                   type="file"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs text-slate-600 file:mr-2.5 file:rounded-lg file:border-0 file:bg-navy-900 file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-white">
                        </div>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                    <div>
                        <label for="regPassword" class="mb-1 block text-xs font-semibold text-navy-900">
                            Kata Sandi {!! $isGoogleConnected ? '<span class="text-slate-400 font-normal">(Opsional)</span>' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="regPassword"
                               name="password"
                               type="password"
                               {{ $isGoogleConnected ? '' : 'required' }}
                               placeholder="{{ $isGoogleConnected ? 'Kosongkan jika login via Google' : 'Minimal 6 karakter' }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="regPasswordConfirm" class="mb-1 block text-xs font-semibold text-navy-900">
                            Konfirmasi Kata Sandi {!! $isGoogleConnected ? '<span class="text-slate-400 font-normal">(Opsional)</span>' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="regPasswordConfirm"
                               name="password_confirmation"
                               type="password"
                               {{ $isGoogleConnected ? '' : 'required' }}
                               placeholder="Ulangi kata sandi"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-[13px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            id="submitRegisterBtn"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-navy-900 px-5 py-3.5 text-[13.5px] font-bold text-white shadow-sm transition hover:bg-navy-800 cursor-pointer">
                        <span id="submitRegisterText">Daftar Sekarang</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </form>
        </main>

        <footer class="flex flex-col items-center justify-between gap-2 pt-4 text-[11px] text-slate-400 sm:flex-row">
            <p>&copy; 2026 Kosin Aja. Hak Cipta Dilindungi.</p>
            <a href="{{ route('login') }}" class="font-semibold text-slate-500 hover:text-navy-900">Masuk ke Akun</a>
        </footer>
    </section>
</div>
@endsection

@push('scripts')
<script>
    const googleRedirectBase = @json(route('auth.google.redirect', ['intent' => 'register']));

    function switchRegisterRole(role) {
        const roleInput = document.getElementById('roleInput');
        const disconnectRole = document.getElementById('disconnectRoleInput');
        if (roleInput) roleInput.value = role;
        if (disconnectRole) disconnectRole.value = role;

        const tabPenghuni = document.getElementById('tab-penghuni');
        const tabAdmin = document.getElementById('tab-admin_kos');

        const activeCls = 'rounded-xl px-3.5 py-2.5 text-left transition cursor-pointer bg-navy-900 text-white shadow-xs';
        const inactiveCls = 'rounded-xl px-3.5 py-2.5 text-left transition cursor-pointer text-slate-600 hover:text-navy-900';

        if (tabPenghuni) tabPenghuni.className = role === 'penghuni' ? activeCls : inactiveCls;
        if (tabAdmin) tabAdmin.className = role === 'admin_kos' ? activeCls : inactiveCls;

        const fieldsAdmin = document.getElementById('fields-admin_kos');
        const fieldsPenghuni = document.getElementById('fields-penghuni');
        const bannerAdmin = document.getElementById('banner-admin_kos');
        const bannerPenghuni = document.getElementById('banner-penghuni');

        const isAdmin = role === 'admin_kos';
        if (fieldsAdmin) fieldsAdmin.classList.toggle('hidden', !isAdmin);
        if (fieldsPenghuni) fieldsPenghuni.classList.toggle('hidden', isAdmin);
        if (bannerAdmin) bannerAdmin.classList.toggle('hidden', !isAdmin);
        if (bannerPenghuni) bannerPenghuni.classList.toggle('hidden', isAdmin);

        // Toggle required attributes per active role
        const namaKos = document.getElementById('namaKosInput');
        const alamatKos = document.getElementById('alamatKosInput');
        const kamarSelect = document.getElementById('kamarSelect');
        const tglMasuk = document.getElementById('tanggalMasukInput');

        if (namaKos) namaKos.required = isAdmin;
        if (alamatKos) alamatKos.required = isAdmin;
        if (kamarSelect) kamarSelect.required = !isAdmin;
        if (tglMasuk) tglMasuk.required = !isAdmin;

        const submitText = document.getElementById('submitRegisterText');
        if (submitText) {
            submitText.textContent = isAdmin
                ? 'Daftar & Mulai Uji Coba Gratis 1 Bulan'
                : 'Daftar & Kirim Konfirmasi ke Admin Kos';
        }

        const googleBtn = document.getElementById('googleRegisterBtn');
        if (googleBtn) {
            const sep = googleRedirectBase.includes('?') ? '&' : '?';
            googleBtn.href = `${googleRedirectBase}${sep}role=${encodeURIComponent(role)}`;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        switchRegisterRole(@json($activeRole));
    });
</script>
@endpush
