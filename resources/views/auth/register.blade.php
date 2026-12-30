@extends('layouts.auth')

@section('title', 'Daftar Akun Baru - Kosin Aja')

@section('content')
@php
    $activeRole = 'admin_kos';
    $isGoogleConnected = !empty($googleData['email']);
@endphp

<div class="grid min-h-screen grid-cols-1 lg:h-screen lg:overflow-hidden lg:grid-cols-12">
    <!-- ================= PANEL KIRI: VISUAL & BENEFIT ================= -->
    <aside class="relative hidden overflow-hidden bg-navy-950 lg:col-span-5 lg:flex lg:h-screen lg:flex-col lg:justify-between lg:p-8 xl:p-10">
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
                    <p class="mt-0.5 text-xs text-slate-300">Akun aktif setelah dikonfirmasi Super Admin dan langsung mendapat Uji Coba Gratis 1 Bulan.</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-3.5 backdrop-blur-xs">
                    <p class="font-bold text-white">Penghuni Kos — Pengajuan Kamar Terintegrasi</p>
                    <p class="mt-0.5 text-xs text-slate-300">Isi data diri &amp; pilih kamar kos. Akun aktif setelah dikonfirmasi Admin Kos.</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- ================= PANEL KANAN: FORM PENDAFTARAN ================= -->
    <section class="flex min-h-screen flex-col justify-between bg-white px-5 py-4 sm:px-8 lg:col-span-7 lg:h-screen lg:overflow-y-auto lg:px-10 xl:px-14">
        <header class="flex items-center justify-between gap-4 shrink-0">
            <a href="{{ route('login') }}" class="group inline-flex items-center gap-2 text-xs font-medium text-slate-500 transition hover:text-navy-900">
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 18l-6-6 6-6" />
                </svg>
                <span>Kembali ke Halaman Masuk</span>
            </a>

            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-navy-900 transition hover:bg-slate-50">
                <span>Sudah punya akun? Masuk</span>
            </a>
        </header>

        <main class="mx-auto my-3 w-full max-w-[560px]">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200/80 bg-brand-50/70 px-2.5 py-0.5 text-[10.5px] font-semibold text-brand-600">
                    Pendaftaran Mitra Admin Kos
                </span>
                <h1 class="mt-1.5 text-xl font-extrabold tracking-tight text-navy-900 sm:text-[23px] leading-tight">
                    Daftar sebagai Pemilik / Admin Kos
                </h1>
                <p class="mt-0.5 text-xs text-slate-500">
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
            <div class="mt-3">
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
                       class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-[12.5px] font-bold text-navy-900 shadow-2xs transition hover:border-slate-300 hover:bg-slate-50">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.6 3.8-5.4 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                            <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.6 9.7 6 12 6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
                            <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-3.8 0-5.2-2.5-5.4-3.8l-3.2 2.5c1.5 3 4.7 5 8.6 5z"/>
                            <path fill="#4285F4" d="M21.1 12.2c0-.6-.1-1.1-.2-1.6H12v3.9h5.4c-.3 1.4-1.1 2.5-2 3.1l2.9 2.4c1.7-1.6 2.8-4 2.8-7.8z"/>
                        </svg>
                        <span>Daftar dengan Akun Google (Isi Otomatis)</span>
                    </a>

                    <div class="relative my-2.5 flex items-center">
                        <div class="flex-grow border-t border-slate-200/80"></div>
                        <span class="mx-3 shrink-0 text-[10px] font-bold uppercase tracking-wider text-slate-400">lengkapi formulir data</span>
                        <div class="flex-grow border-t border-slate-200/80"></div>
                    </div>
                @endif
            </div>

            <!-- Form Pendaftaran -->
            <form id="registerForm"
                  method="POST"
                  action="{{ route('register.submit') }}"
                  enctype="multipart/form-data"
                  class="mt-2.5 space-y-2.5">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ $activeRole }}">
                <input type="hidden" name="midtrans_order_id" id="regMidtransOrderId" value="{{ old('midtrans_order_id') }}">

                <!-- Info Banner Role: Admin Kos -->
                <div id="banner-admin_kos" class="hidden rounded-xl border border-amber-200 bg-amber-50/80 px-3 py-2 text-[11px] text-amber-800 leading-snug">
                    <strong>Konfirmasi Super Admin (Uji Coba 1 Bulan):</strong> Setelah mendaftar, akun Admin Kos Anda perlu <strong>dikonfirmasi terlebih dahulu oleh Super Admin</strong> sebelum dapat masuk ke dashboard.
                </div>

                <!-- Info Banner Role: Penghuni -->
                <div id="banner-penghuni" class="hidden rounded-xl border border-amber-200 bg-amber-50/80 px-3 py-2 text-[11px] text-amber-800 leading-snug">
                    <strong>Konfirmasi Admin Kos:</strong> Setelah mendaftar, pengajuan Anda akan dikirim ke Admin Kos dan akun dapat digunakan masuk setelah <strong>dikonfirmasi Admin Kos</strong>.
                </div>

                <!-- Data Umum: Nama & No HP -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="namaInput" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input id="namaInput"
                               name="nama"
                               type="text"
                               required
                               value="{{ old('nama', $googleData['nama'] ?? '') }}"
                               placeholder="Nama lengkap Anda"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="noHpInput" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            No. WhatsApp Aktif <span class="text-rose-500">*</span>
                        </label>
                        <input id="noHpInput"
                               name="no_hp"
                               type="text"
                               required
                               value="{{ old('no_hp') }}"
                               placeholder="0812xxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="emailRegInput" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input id="emailRegInput"
                               name="email"
                               type="email"
                               required
                               {{ $isGoogleConnected ? 'readonly' : '' }}
                               value="{{ old('email', $googleData['email'] ?? '') }}"
                               placeholder="nama@gmail.com"
                               class="w-full rounded-xl border border-slate-200 {{ $isGoogleConnected ? 'bg-slate-100 text-slate-600 cursor-not-allowed' : 'bg-slate-50/70 text-navy-900 focus:border-navy-900 focus:bg-white' }} px-3 py-2 text-[12.5px] font-medium focus:outline-none">
                    </div>

                    <div id="namaKosWrap">
                        <label for="namaKosInput" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            Nama Properti Kos <span class="text-rose-500">*</span>
                        </label>
                        <input id="namaKosInput"
                               name="nama_kos"
                               type="text"
                               value="{{ old('nama_kos') }}"
                               placeholder="Contoh: Kos Harmoni Residence"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <!-- ================= FIELD KHUSUS ADMIN KOS ================= -->
                <div id="fields-admin_kos" class="hidden space-y-2">
                    <div>
                        <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                            <label for="alamatKosInput" class="block text-[11.5px] font-semibold text-navy-900">
                                Alamat Lengkap Properti Kos <span class="text-rose-500">*</span>
                            </label>
                            <button type="button"
                                    id="btnRegGps"
                                    onclick="useRegisterGps()"
                                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-[10.5px] font-bold text-emerald-700 transition hover:bg-emerald-100 cursor-pointer">
                                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                                </svg>
                                <span id="btnRegGpsText">Gunakan Lokasi Saat Ini</span>
                            </button>
                        </div>
                        <input type="hidden" name="latitude" id="regLatInput" value="{{ old('latitude') }}">
                        <input type="hidden" name="longitude" id="regLngInput" value="{{ old('longitude') }}">
                        <textarea id="alamatKosInput"
                                  name="alamat_kos"
                                  rows="2"
                                  placeholder="Jalan, Kecamatan, Kota..."
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none resize-none">{{ old('alamat_kos') }}</textarea>
                        <p id="regGpsStatus" class="mt-0.5 hidden text-[10.5px] font-medium text-slate-500"></p>
                    </div>

                    @if (($paketList ?? collect())->isNotEmpty())
                        <div>
                            <label class="mb-1.5 block text-[11.5px] font-semibold text-navy-900">
                                Pilih Paket Berlangganan <span class="text-rose-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                @foreach ($paketList as $pkt)
                                    @php
                                        $isPaid = (float) $pkt->harga > 0;
                                        $defaultPktId = old('id_paket', $selectedPaketId ?? $paketList->first()->id_paket);
                                        $isChecked = (string) $defaultPktId === (string) $pkt->id_paket;
                                    @endphp
                                    <label class="cursor-pointer rounded-xl border border-slate-200 bg-slate-50/60 p-2.5 transition has-[:checked]:border-[#0B1220] has-[:checked]:bg-blue-50/50">
                                        <input type="radio"
                                               name="id_paket"
                                               value="{{ $pkt->id_paket }}"
                                               data-harga="{{ (float) $pkt->harga }}"
                                               onchange="toggleRegPaketPayment(this)"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="sr-only">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="text-[11.5px] font-extrabold text-slate-900 truncate">{{ $pkt->nama_paket }}</span>
                                            @if (!$isPaid)
                                                <span class="rounded-full bg-emerald-100 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700">Gratis</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[12px] font-extrabold text-blue-600 tabular-nums">
                                            {{ $isPaid ? 'Rp ' . number_format((float) $pkt->harga, 0, ',', '.') : 'Rp 0' }}
                                        </p>
                                        <p class="text-[10px] text-slate-500">Maks. {{ $pkt->batas_kamar }} kamar</p>
                                    </label>
                                @endforeach
                            </div>

                            <div id="regPaketPaymentBox" class="hidden mt-2 rounded-xl border border-blue-200 bg-blue-50/60 p-3 space-y-2">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                    <div>
                                        <p class="font-bold text-blue-700">Pembayaran Paket Berbayar</p>
                                        @if (!empty($pengaturanPlatform?->no_rekening))
                                            <p class="text-slate-700">
                                                {{ $pengaturanPlatform->nama_bank ?: 'Bank' }} &bull;
                                                <strong class="tabular-nums">{{ $pengaturanPlatform->no_rekening }}</strong>
                                                @if (!empty($pengaturanPlatform->atas_nama_rekening))
                                                    (a.n. {{ $pengaturanPlatform->atas_nama_rekening }})
                                                @endif
                                            </p>
                                        @else
                                            <p class="text-slate-600">Transfer / QRIS ke rekening resmi Kosin Aja lalu unggah bukti bayar.</p>
                                        @endif
                                    </div>
                                    @if (!empty($pengaturanPlatform?->qris_image))
                                        <a href="{{ url('media/' . $pengaturanPlatform->qris_image) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-white border border-blue-200 text-blue-700 text-[10.5px] font-bold">
                                            Lihat QRIS
                                        </a>
                                    @endif
                                </div>
                                <div>
                                    <label for="buktiPaketInput" class="mb-1 block text-[11px] font-semibold text-slate-800">
                                        Upload Bukti Transfer Paket <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="buktiPaketInput"
                                           name="bukti_pembayaran_paket"
                                           type="file"
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           class="w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] text-slate-600 file:mr-2 file:rounded-md file:border-0 file:bg-[#0B1220] file:px-2.5 file:py-1 file:text-[10.5px] file:font-semibold file:text-white">
                                </div>
                            </div>
                        </div>
                    @endif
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
                                                data-harga="{{ (float) $kmr->harga }}"
                                                data-layanan="{{ (float) ($kosItem->biaya_layanan ?? 25000) }}"
                                                data-deposit="{{ (float) ($kosItem->deposit_kamar ?? 250000) }}"
                                                data-bank="{{ $kosItem->adminKos?->nama_bank ?? '' }}"
                                                data-norek="{{ $kosItem->adminKos?->no_rekening ?? '' }}"
                                                data-atasnama="{{ $kosItem->adminKos?->atas_nama_rekening ?? '' }}"
                                                data-qris="{{ !empty($kosItem->adminKos?->qris_image) ? url('media/' . $kosItem->adminKos->qris_image) : '' }}"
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

                    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
                        <div class="bg-[#0B1220] px-4 py-3 text-white flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-extrabold">Pembayaran Awal (Bulan Pertama) <span class="text-rose-400">*</span></p>
                                <p class="text-[10.5px] text-slate-300 mt-0.5">Transfer manual ke pemilik kos &amp; unggah bukti bayar.</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9.5px] uppercase tracking-wider text-slate-400 font-semibold">Estimasi Total</p>
                                <p id="regGatewayTotal" class="text-sm font-extrabold tabular-nums">Pilih kamar</p>
                            </div>
                        </div>

                        <div class="p-4 space-y-3">
                            <div id="regQrisInfoBox" class="hidden rounded-xl border border-slate-200 bg-slate-50/80 p-3 flex items-center gap-3">
                                <a id="regQrisLink" href="#" target="_blank" rel="noopener noreferrer" class="shrink-0 bg-white rounded-lg border border-slate-200 p-1.5">
                                    <img id="regQrisImg" src="" alt="QRIS Kos" class="w-20 h-20 object-contain">
                                </a>
                                <div class="min-w-0">
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[9.5px] font-bold text-emerald-700">Scan QRIS</span>
                                    <p class="mt-1 text-[11.5px] font-bold text-slate-900">Bayar lewat QRIS Pemilik Kos</p>
                                    <p class="text-[10.5px] text-slate-500">Klik gambar untuk memperbesar &amp; scan dari m-banking / e-wallet.</p>
                                </div>
                            </div>

                            <div id="regBankInfoBox" class="hidden rounded-xl border border-blue-200 bg-blue-50/70 px-3.5 py-2.5 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Rekening Tujuan Pemilik Kos</p>
                                    <p id="regBankDetail" class="text-xs font-extrabold text-slate-900 truncate"></p>
                                    <p id="regBankOwner" class="text-[11px] text-slate-600 truncate"></p>
                                </div>
                                <button type="button" id="regCopyRekBtn" onclick="copyRegRek()" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-white border border-blue-200 text-blue-700 text-[11px] font-bold cursor-pointer">
                                    Salin
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="metodePembayaranReg" class="mb-1 block text-[11px] font-semibold text-slate-800">Metode Pembayaran</label>
                                    <select id="metodePembayaranReg" name="metode_pembayaran" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs font-semibold text-navy-900">
                                        <option value="Transfer Bank" {{ old('metode_pembayaran') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                        <option value="QRIS / E-Wallet" {{ old('metode_pembayaran') === 'QRIS / E-Wallet' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                                        <option value="Tunai di Tempat" {{ old('metode_pembayaran') === 'Tunai di Tempat' ? 'selected' : '' }}>Tunai / Kwitansi</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="buktiPembayaranReg" class="mb-1 block text-[11px] font-semibold text-slate-800">
                                        Bukti Transfer <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="buktiPembayaranReg" name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-2.5 py-1.5 text-[11px] text-slate-600 file:mr-2 file:rounded-md file:border-0 file:bg-[#0B1220] file:px-2.5 file:py-1 file:text-[10.5px] file:font-semibold file:text-white">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-0.5">
                    <div>
                        <label for="regPassword" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            Kata Sandi {!! $isGoogleConnected ? '<span class="text-slate-400 font-normal">(Opsional)</span>' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="regPassword"
                               name="password"
                               type="password"
                               {{ $isGoogleConnected ? '' : 'required' }}
                               placeholder="{{ $isGoogleConnected ? 'Kosongkan jika login via Google' : 'Minimal 6 karakter' }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="regPasswordConfirm" class="mb-1 block text-[11.5px] font-semibold text-navy-900">
                            Konfirmasi Kata Sandi {!! $isGoogleConnected ? '<span class="text-slate-400 font-normal">(Opsional)</span>' : '<span class="text-rose-500">*</span>' !!}
                        </label>
                        <input id="regPasswordConfirm"
                               name="password_confirmation"
                               type="password"
                               {{ $isGoogleConnected ? '' : 'required' }}
                               placeholder="Ulangi kata sandi"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-[12.5px] font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
                    </div>
                </div>

                <div class="pt-1">
                    <button type="submit"
                            id="submitRegisterBtn"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-navy-900 px-5 py-2.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-navy-800 cursor-pointer">
                        <span id="submitRegisterText">Daftar Sekarang</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </form>
        </main>

        <footer class="flex shrink-0 flex-col items-center justify-between gap-1 pt-2 text-[11px] text-slate-400 sm:flex-row">
            <p>&copy; 2026 Kosin Aja. Hak Cipta Dilindungi.</p>
            <a href="{{ route('login') }}" class="font-semibold text-slate-500 hover:text-navy-900">Masuk ke Akun</a>
        </footer>
    </section>
</div>
@endsection

@push('scripts')
@php
    $midtransClientKey = (string) config('services.midtrans.client_key');
    $midtransSnapJsUrl = config('services.midtrans.is_production')
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
@endphp
@if ($midtransClientKey !== '')
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endif
<script>
    const googleRedirectBase = @json(route('auth.google.redirect', ['intent' => 'register']));
    const regMidtransTokenUrl = '';
    const regMidtransConfirmUrl = '';
    const regCsrfToken = @json(csrf_token());

    function updateRegGatewayTotal() {
        const sel = document.getElementById('kamarSelect');
        const dur = Number(document.getElementById('durasiBulanSelect')?.value || 1);
        const label = document.getElementById('regGatewayTotal');
        const bankBox = document.getElementById('regBankInfoBox');
        const bankDetail = document.getElementById('regBankDetail');
        const bankOwner = document.getElementById('regBankOwner');
        const qrisBox = document.getElementById('regQrisInfoBox');
        const qrisImg = document.getElementById('regQrisImg');
        const qrisLink = document.getElementById('regQrisLink');
        if (!sel || !label) return;
        const opt = sel.options[sel.selectedIndex];
        const harga = Number(opt?.dataset?.harga || 0);
        if (!harga) {
            label.textContent = 'Pilih kamar';
            if (bankBox) bankBox.classList.add('hidden');
            if (qrisBox) qrisBox.classList.add('hidden');
            return;
        }
        const layanan = Number(opt?.dataset?.layanan || 25000);
        const deposit = Number(opt?.dataset?.deposit || 250000);
        const discRate = dur === 12 ? 0.10 : (dur === 6 ? 0.05 : 0);
        const total = Math.round((harga * dur) * (1 - discRate) + layanan + deposit);
        label.textContent = 'Rp ' + total.toLocaleString('id-ID');

        const qrisUrl = opt?.dataset?.qris || '';
        if (qrisBox && qrisImg && qrisLink && qrisUrl) {
            qrisImg.src = qrisUrl;
            qrisLink.href = qrisUrl;
            qrisBox.classList.remove('hidden');
        } else if (qrisBox) {
            qrisBox.classList.add('hidden');
        }

        const norek = opt?.dataset?.norek || '';
        if (bankBox && norek) {
            bankDetail.textContent = `${opt.dataset.bank || 'Bank'} • ${norek}`;
            bankOwner.textContent = opt.dataset.atasnama ? `a.n. ${opt.dataset.atasnama}` : '';
            bankBox.dataset.norek = norek;
            bankBox.classList.remove('hidden');
        } else if (bankBox) {
            bankBox.classList.add('hidden');
        }
    }

    function toggleRegPaketPayment(radio) {
        const box = document.getElementById('regPaketPaymentBox');
        const input = document.getElementById('buktiPaketInput');
        if (!box) return;
        const harga = Number(radio?.dataset?.harga || 0);
        const isPaid = harga > 0;
        box.classList.toggle('hidden', !isPaid);
        if (input) input.required = isPaid;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const checkedPaket = document.querySelector('input[name="id_paket"]:checked');
        if (checkedPaket) toggleRegPaketPayment(checkedPaket);
    });

    function useRegisterGps() {
        const btn = document.getElementById('btnRegGps');
        const btnText = document.getElementById('btnRegGpsText');
        const statusEl = document.getElementById('regGpsStatus');
        const alamatEl = document.getElementById('alamatKosInput');
        const latEl = document.getElementById('regLatInput');
        const lngEl = document.getElementById('regLngInput');

        const setStatus = (msg, isError = false) => {
            if (!statusEl) return;
            statusEl.textContent = msg;
            statusEl.className = 'mt-1 text-[11px] font-medium ' + (isError ? 'text-rose-600' : 'text-emerald-700');
        };

        if (!navigator.geolocation) {
            setStatus('Browser Anda tidak mendukung fitur lokasi GPS. Silakan isi alamat manual.', true);
            return;
        }

        if (btn) btn.disabled = true;
        if (btnText) btnText.textContent = 'Mengambil lokasi...';
        setStatus('Meminta izin lokasi perangkat Anda...');

        navigator.geolocation.getCurrentPosition(
            async function (pos) {
                const lat = pos.coords.latitude.toFixed(6);
                const lng = pos.coords.longitude.toFixed(6);
                if (latEl) latEl.value = lat;
                if (lngEl) lngEl.value = lng;

                try {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=id`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data && data.display_name && alamatEl) {
                            alamatEl.value = data.display_name;
                            setStatus(`Alamat & titik lokasi berhasil diambil (${lat}, ${lng}). Anda tetap bisa mengedit jika perlu.`);
                        } else {
                            setStatus(`Titik lokasi disimpan (${lat}, ${lng}). Silakan lengkapi detail alamat di atas.`);
                        }
                    } else {
                        setStatus(`Titik lokasi disimpan (${lat}, ${lng}). Silakan ketik alamat lengkap secara manual.`);
                    }
                } catch (e) {
                    setStatus(`Titik lokasi disimpan (${lat}, ${lng}). Silakan ketik alamat lengkap secara manual.`);
                } finally {
                    if (btn) btn.disabled = false;
                    if (btnText) btnText.textContent = 'Gunakan Lokasi Saat Ini';
                }
            },
            function () {
                if (btn) btn.disabled = false;
                if (btnText) btnText.textContent = 'Gunakan Lokasi Saat Ini';
                setStatus('Izin lokasi ditolak atau GPS tidak aktif. Silakan isi alamat manual.', true);
            },
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 }
        );
    }

    function copyRegRek() {
        const norek = document.getElementById('regBankInfoBox')?.dataset?.norek || '';
        const btn = document.getElementById('regCopyRekBtn');
        if (!norek) return;
        navigator.clipboard?.writeText(norek);
        if (btn) {
            btn.textContent = 'Disalin!';
            setTimeout(() => btn.textContent = 'Salin', 1800);
        }
    }

    function showRegMidtransError(msg) {
        const box = document.getElementById('regMidtransErrorBox');
        if (!box) return;
        if (!msg) { box.classList.add('hidden'); box.textContent = ''; return; }
        box.textContent = msg;
        box.classList.remove('hidden');
    }

    function setRegMidtransPaid(orderId, paymentType) {
        const input = document.getElementById('regMidtransOrderId');
        if (input) input.value = orderId;
        document.getElementById('regMidtransUnpaidBox')?.classList.add('hidden');
        document.getElementById('regMidtransPaidBox')?.classList.remove('hidden');
        const meta = document.getElementById('regMidtransPaidMeta');
        if (meta) meta.textContent = `${orderId} • ${paymentType || 'Midtrans'}`;
        showRegMidtransError('');
    }

    async function openRegMidtrans() {
        showRegMidtransError('');
        const kamarId = Number(document.getElementById('kamarSelect')?.value || 0);
        if (!kamarId) { showRegMidtransError('Pilih kos & kamar terlebih dahulu.'); return; }
        if (typeof window.snap === 'undefined') { showRegMidtransError('Midtrans Snap JS belum termuat. Periksa MIDTRANS_CLIENT_KEY.'); return; }

        const btn = document.getElementById('regPayMidtransBtn');
        const tx = document.getElementById('regPayMidtransText');
        if (btn) btn.disabled = true;
        if (tx) tx.textContent = 'Membuka Midtrans...';

        try {
            const res = await fetch(regMidtransTokenUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': regCsrfToken },
                body: JSON.stringify({
                    id_kamar: kamarId,
                    durasi_bulan: Number(document.getElementById('durasiBulanSelect')?.value || 1),
                    nama: document.getElementById('namaInput')?.value || '',
                    email: document.getElementById('emailRegInput')?.value || '',
                    no_hp: document.getElementById('noHpInput')?.value || '',
                }),
            });
            const data = await res.json();
            if (!res.ok || !data.token) throw new Error(data.message || 'Gagal menghubungi Midtrans.');

            window.snap.pay(data.token, {
                onSuccess: async (r) => confirmRegMidtrans(data.order_id, r.transaction_status || 'settlement'),
                onPending: async (r) => confirmRegMidtrans(data.order_id, r.transaction_status || 'pending'),
                onError: () => showRegMidtransError('Pembayaran gagal atau dibatalkan.'),
                onClose: () => {}
            });
        } catch (e) {
            showRegMidtransError(e.message || 'Gagal membuka pembayaran Midtrans.');
        } finally {
            if (btn) btn.disabled = false;
            if (tx) tx.textContent = 'Bayar Sekarang via Midtrans';
        }
    }

    async function confirmRegMidtrans(orderId, txStatus) {
        try {
            const res = await fetch(regMidtransConfirmUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': regCsrfToken },
                body: JSON.stringify({ order_id: orderId, transaction_status: txStatus }),
            });
            const data = await res.json();
            if (data.paid) setRegMidtransPaid(orderId, data.payment_type);
            else showRegMidtransError(data.message || 'Pembayaran masih menunggu penyelesaian.');
        } catch (e) {
            showRegMidtransError('Gagal memverifikasi status Midtrans.');
        }
    }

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
        const namaKosWrap = document.getElementById('namaKosWrap');
        if (namaKosWrap) namaKosWrap.classList.toggle('hidden', !isAdmin);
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
                ? 'Daftar & Kirim Konfirmasi ke Super Admin'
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
        document.getElementById('kamarSelect')?.addEventListener('change', updateRegGatewayTotal);
        document.getElementById('durasiBulanSelect')?.addEventListener('change', updateRegGatewayTotal);
        updateRegGatewayTotal();
        const existingOrd = document.getElementById('regMidtransOrderId')?.value;
        if (existingOrd) setRegMidtransPaid(existingOrd, 'Midtrans Gateway');
    });
</script>
@endpush
