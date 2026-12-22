@extends('layouts.public')

@section('title', 'Ajukan Penyewaan Kamar - KosinAja')

@php
    $kosBooking = $kamar?->kos;
    $kamarNama = $kamar?->nama_kamar ?? request('kamar', 'Kamar Pilihan');
    $kosNama = $kosBooking?->nama_kos ?? 'Kos Pilihan';
    $kosAlamat = $kosBooking?->alamat ?? '-';
    $kamarHarga = $kamar ? (int) $kamar->harga : (int) request('harga', 1450000);
    $kamarFoto = ($kamar && $kamar->fotoKamar->isNotEmpty())
        ? url('media/' . $kamar->fotoKamar->first()->path_foto)
        : (($kosBooking && $kosBooking->gambar)
            ? url('media/' . $kosBooking->gambar)
            : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=200&q=80');
    $durasiList = ($kosBooking && $kosBooking->durasiSewa->isNotEmpty())
        ? $kosBooking->durasiSewa->map(fn($d) => [
            'bulan' => $d->jumlah_bulan,
            'label' => $d->label,
            'diskon' => $d->diskon_persen,
            'badge' => $d->badge ?: ($d->diskon_persen > 0 ? "Hemat {$d->diskon_persen}%" : 'Reguler'),
            'favorit' => (bool) $d->is_favorit,
        ])->values()
        : collect([
            ['bulan' => 1, 'label' => '1 Bulan', 'diskon' => 0, 'badge' => 'Reguler', 'favorit' => false],
            ['bulan' => 3, 'label' => '3 Bulan', 'diskon' => 0, 'badge' => 'Standar', 'favorit' => false],
            ['bulan' => 6, 'label' => '6 Bulan', 'diskon' => 5, 'badge' => 'Hemat 5%', 'favorit' => true],
            ['bulan' => 12, 'label' => '12 Bulan', 'diskon' => 10, 'badge' => 'Hemat 10% - Best Value', 'favorit' => false],
        ]);
    $requestedDurasi = (int) request('durasi', $durasiList->firstWhere('favorit', true)['bulan'] ?? $durasiList->first()['bulan']);
    $activeDurasi = $durasiList->firstWhere('bulan', $requestedDurasi) ?? $durasiList->first();
@endphp

@section('content')
    @include('public.partials.navbar')

    <main class="mx-auto max-w-[1200px] px-4 pt-24 pb-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('public.landing') }}" class="transition hover:text-slate-900">Beranda</a>
            <span class="text-slate-300">&rsaquo;</span>
            <a href="{{ $kosBooking ? route('public.detail-kos', $kosBooking->id_kos) : route('public.detail-kos') }}" class="transition hover:text-slate-900">{{ $kosNama }}</a>
            <span class="text-slate-300">&rsaquo;</span>
            <span class="font-semibold text-slate-900">Ajukan Sewa Kamar</span>
        </nav>

        {{-- Header --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-semibold text-blue-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                    Formulir Pengajuan Calon Penghuni
                </span>
                <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                    Ajukan Penyewaan Kamar
                </h1>
                <p class="mt-1 text-xs text-slate-500 sm:text-[13px]">
                    Lengkapi data diri Anda untuk mengajukan sewa sekaligus membuat akun portal penghuni otomatis.
                </p>
            </div>

            <a href="{{ $kosBooking ? route('public.detail-kos', $kosBooking->id_kos) : route('public.detail-kos') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50">
                &larr; Kembali ke Detail Kos
            </a>
        </div>

        {{-- Stepper --}}
        <div class="mb-6 flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-3.5 py-1.5 text-[11px] font-bold text-white">
                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-white text-[10px] font-extrabold text-slate-900">1</span>
                    Isi Data Diri &amp; Akun
                </span>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-[11px] font-semibold text-slate-500">
                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">2</span>
                    Verifikasi Pengelola Kos
                </span>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-[11px] font-semibold text-slate-500">
                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">3</span>
                    Kontrak Digital &amp; Bayar
                </span>
            </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-xs text-emerald-800 shadow-xs">
                <p class="font-bold text-emerald-900">{{ session('success') }}</p>
                <p class="mt-1">Setelah Admin Kos menyetujui pengajuan Anda, Anda dapat login di halaman <a href="{{ route('login') }}" class="font-bold underline">Masuk</a> menggunakan email &amp; kata sandi yang baru dibuat.</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs font-semibold text-rose-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                <p class="font-bold mb-1">Periksa kembali isian formulir Anda:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="bookingSubmitForm" action="{{ $kamar ? route('public.booking-kamar.store', $kamar->id_kamar) : '#' }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            @csrf
            <input type="hidden" name="durasi_bulan" id="durasiBulanInput" value="{{ $activeDurasi['bulan'] }}">
            <input type="hidden" name="midtrans_order_id" id="midtransOrderIdInput" value="{{ old('midtrans_order_id') }}">

            {{-- Left Column --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- 1. Informasi Data Diri Penyewa --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">1. Informasi Data Diri Penyewa</h2>
                                <p class="mt-0.5 text-[11px] text-slate-500">Sesuai kartu identitas resmi yang masih berlaku (KTP/Passport)</p>
                            </div>
                        </div>

                        @php
                            $googleData = session('google_register_data');
                            $isGoogleConnected = !empty($googleData['email']);
                        @endphp

                        @if (!\Illuminate\Support\Facades\Auth::guard('penghuni')->check())
                            @if ($isGoogleConnected)
                                <span class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[11.5px] font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span>Google Terhubung ({{ $googleData['email'] }})</span>
                                </span>
                            @else
                                <a href="{{ route('auth.google.redirect', array_filter(['intent' => 'register', 'role' => 'penghuni', 'kamar' => $kamar?->id_kamar])) }}"
                                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-[11.5px] font-bold text-slate-800 shadow-2xs transition hover:bg-slate-50">
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#EA4335" d="M12 10.2v3.9h5.4c-.2 1.3-1.6 3.8-5.4 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
                                        <path fill="#34A853" d="M3.6 7.4l3.2 2.4C7.7 7.6 9.7 6 12 6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.8 3.4 14.6 2.5 12 2.5 8.3 2.5 5.1 4.6 3.6 7.4z"/>
                                        <path fill="#FBBC05" d="M12 21.5c2.5 0 4.7-.8 6.3-2.3l-2.9-2.4c-.8.6-1.9 1-3.4 1-3.8 0-5.2-2.5-5.4-3.8l-3.2 2.5c1.5 3 4.7 5 8.6 5z"/>
                                        <path fill="#4285F4" d="M21.1 12.2c0-.6-.1-1.1-.2-1.6H12v3.9h5.4c-.3 1.4-1.1 2.5-2 3.1l2.9 2.4c1.7-1.6 2.8-4 2.8-7.8z"/>
                                    </svg>
                                    <span>Daftar dengan Google</span>
                                </a>
                            @endif
                        @endif
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="namaLengkap" class="mb-1.5 block text-xs font-semibold text-slate-800">
                                Nama Lengkap (sesuai KTP) <span class="text-rose-500">*</span>
                            </label>
                            <input id="namaLengkap" name="nama" type="text" value="{{ old('nama', $googleData['nama'] ?? '') }}" placeholder="Dimas Arya Pratama" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-xs font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <label for="noWa" class="mb-1.5 block text-xs font-semibold text-slate-800">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <div class="flex items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50/70 focus-within:border-slate-900 focus-within:bg-white">
                                <span class="border-r border-slate-200 bg-slate-100 px-3.5 py-2.5 text-xs font-bold text-slate-700">+62</span>
                                <input id="noWa" name="no_wa" type="tel" value="{{ old('no_wa') }}" placeholder="812-3456-7890" required class="w-full bg-transparent px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:outline-none">
                                <span class="mr-3 inline-flex shrink-0 items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-blue-600">
                                    &check; Tervalidasi
                                </span>
                            </div>
                            <p class="mt-1 text-[11px] text-slate-400">Nomor ini digunakan untuk pengiriman kontrak digital &amp; tagihan bulanan.</p>
                        </div>

                        <div>
                            <span class="mb-1.5 block text-xs font-semibold text-slate-800">Jenis Kelamin <span class="text-rose-500">*</span></span>
                            <div class="grid grid-cols-2 gap-3" id="genderGroup">
                                <button type="button" data-gender="L" class="rounded-xl bg-slate-900 py-2.5 text-xs font-bold text-white transition">Laki-laki</button>
                                <button type="button" data-gender="P" class="rounded-xl border border-slate-200 bg-white py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">Perempuan</button>
                            </div>
                            <input type="hidden" name="jenis_kelamin" id="genderInput" value="L">
                        </div>

                        <div>
                            <label for="fotoKtp" class="mb-1.5 block text-xs font-semibold text-slate-800">
                                Foto KTP Elektronik <span class="text-rose-500">*</span>
                            </label>
                            <label for="fotoKtp" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-4 py-8 text-center transition hover:border-blue-400 hover:bg-blue-50/20">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                </span>
                                <p id="ktpUploadTitle" class="mt-2.5 text-xs font-bold text-slate-900">Upload Foto KTP (Opsional / Disarankan)</p>
                                <p id="ktpUploadSub" class="mt-1 text-[11px] text-slate-500">Format JPG, PNG atau PDF (Maks. 2MB). Data KTP Anda terenkripsi aman.</p>
                                <span class="mt-2.5 inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1 text-[10px] font-semibold text-slate-600">
                                    Enkripsi End-to-End Dokumen Kependudukan
                                </span>
                                <input id="fotoKtp" name="foto_ktp" type="file" accept=".jpg,.jpeg,.png,.pdf" onchange="if(this.files[0]){document.getElementById('ktpUploadTitle').textContent='File dipilih: ' + this.files[0].name; document.getElementById('ktpUploadSub').textContent='Siap diupload saat mengirim pengajuan.';}" class="sr-only">
                            </label>
                        </div>
                    </div>
                </section>

                {{-- 2. Rencana Waktu Sewa --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex items-start gap-3 border-b border-slate-100 pb-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">2. Rencana Waktu Sewa</h2>
                            <p class="mt-0.5 text-[11px] text-slate-500">Pilih jadwal check-in dan durasi komitmen tinggal</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="tanggalMasuk" class="mb-1.5 block text-xs font-semibold text-slate-800">
                                Tanggal Mulai Masuk / Check-in <span class="text-rose-500">*</span>
                            </label>
                            <input id="tanggalMasuk" name="tanggal_masuk" type="date" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_masuk', request('tanggal', date('Y-m-d'))) }}" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-xs font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <span class="text-xs font-semibold text-slate-800">Durasi Kontrak Sewa <span class="text-rose-500">*</span></span>
                                <span class="text-[11px] font-medium text-slate-400">Diskon berlaku otomatis</span>
                            </div>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" id="contractDurations">
                                @foreach ($durasiList as $dur)
                                    @php
                                        $isSelected = $dur['bulan'] === $activeDurasi['bulan'];
                                        $diskonRate = $dur['diskon'] / 100;
                                        $hargaPerBulan = $kamarHarga * (1 - $diskonRate);
                                        $totalHemat = ($kamarHarga * $dur['bulan']) * $diskonRate;
                                    @endphp
                                    <button type="button" data-months="{{ $dur['bulan'] }}" data-discount="{{ $diskonRate }}" class="relative rounded-xl {{ $isSelected ? 'border-2 border-slate-900 bg-slate-50/70' : 'border border-slate-200 bg-white hover:border-slate-300' }} p-3.5 text-left transition">
                                        @if ($dur['favorit'])
                                            <span class="absolute -top-2.5 right-3 rounded-full bg-slate-900 px-2.5 py-0.5 text-[9px] font-extrabold tracking-wider text-white uppercase">PILIHAN FAVORIT</span>
                                        @endif
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-slate-900">{{ $dur['label'] }}</span>
                                            <span class="rounded-full {{ $dur['diskon'] > 0 ? ($dur['favorit'] ? 'bg-slate-900 text-white font-bold' : 'bg-blue-50 text-blue-600 font-bold') : 'bg-slate-100 text-slate-600 font-semibold' }} px-2 py-0.5 text-[10px]">
                                                {{ $dur['badge'] }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Rp {{ number_format($hargaPerBulan, 0, ',', '.') }} / bln
                                            @if ($totalHemat > 0)
                                                (Hemat Rp {{ number_format($totalHemat, 0, ',', '.') }} total)
                                            @else
                                                tanpa diskon
                                            @endif
                                        </p>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label for="catatan" class="mb-1.5 block text-xs font-semibold text-slate-800">Catatan Tambahan untuk Pemilik Kos (Opsional)</label>
                            <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: Membawa kendaraan motor (butuh slot parkir), rencana check-in sore hari sekitar pukul 16:00 WIB..." class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-xs font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 3. Akun Portal Penghuni Kosin Aja --}}
                <section class="rounded-2xl border border-blue-200/80 bg-blue-50/40 p-6 shadow-xs">
                    <div class="flex items-start gap-3 border-b border-blue-100 pb-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">3. Akun Portal Penghuni Kosin Aja</h2>
                            <p class="mt-0.5 text-[11px] text-slate-500">Akun ini otomatis dibuat agar Anda dapat memantau status pengajuan, tanda tangan kontrak digital, dan membayar tagihan kos bulanan dengan mudah.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="emailLogin" class="mb-1.5 block text-xs font-semibold text-slate-800">
                                Alamat Email Login <span class="text-rose-500">*</span>
                            </label>
                            <input id="emailLogin" name="email" type="email" value="{{ old('email', $googleData['email'] ?? '') }}" {{ $isGoogleConnected ? 'readonly' : '' }} placeholder="dimas.arya@email.com" required class="w-full rounded-xl border border-slate-200 {{ $isGoogleConnected ? 'bg-slate-100 text-slate-600 cursor-not-allowed' : 'bg-white text-slate-900' }} px-4 py-2.5 text-xs font-medium focus:border-slate-900 focus:outline-none">
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <label for="passwordLogin" class="block text-xs font-semibold text-slate-800">
                                    Buat Kata Sandi <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[10px] font-semibold text-emerald-600">&bull; Kuat &bull; 8+ karakter</span>
                            </div>
                            <input id="passwordLogin" name="password" type="password" placeholder="{{ $isGoogleConnected ? 'Opsional (sudah terhubung Google)' : 'Minimal 6 karakter' }}" {{ $isGoogleConnected ? '' : 'required' }} class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-medium text-slate-900 focus:border-slate-900 focus:outline-none">
                        </div>
                    </div>
                </section>

                {{-- 4. Pembayaran Awal (Payment Gateway Midtrans) --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm">
                    <div class="bg-gradient-to-r from-[#0B1220] via-[#122038] to-[#0F2A4A] px-6 py-5 text-white">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 ring-1 ring-emerald-400/40 text-emerald-300">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </span>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-sm font-extrabold tracking-tight">4. Pembayaran Awal (Bulan Pertama)</h2>
                                        <span class="rounded-full bg-emerald-500/20 px-2 py-0.5 text-[10px] font-bold text-emerald-300 ring-1 ring-emerald-400/30">Otomatis</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-300">Bayar instan via Midtrans — begitu akun disetujui, tagihan bulan pertama langsung <strong>LUNAS</strong>.</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Total Dibayar</p>
                                <p id="gatewayTotalAmount" class="text-lg font-extrabold tracking-tight text-white tabular-nums">Rp 0</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        {{-- Payment Channel Badges --}}
                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach (['QRIS', 'GoPay', 'DANA / OVO', 'BCA VA', 'Mandiri VA', 'BNI VA', 'BRI VA', 'Alfamart'] as $ch)
                                <span class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-[10.5px] font-bold text-slate-700">{{ $ch }}</span>
                            @endforeach
                        </div>

                        {{-- Gateway Pay Action Box --}}
                        <div id="midtransUnpaidBox" class="rounded-2xl border border-blue-200/80 bg-gradient-to-br from-blue-50/70 to-indigo-50/50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="space-y-1">
                                <p class="text-xs font-extrabold text-slate-900">Bayar Aman &amp; Instan dengan Midtrans</p>
                                <p class="text-[11px] text-slate-600">Pilih QRIS, E-Wallet, atau Virtual Account Bank langsung di popup pembayaran resmi.</p>
                            </div>
                            <button type="button" id="payWithMidtransBtn" onclick="openBookingMidtrans()" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] px-5 py-3 text-xs font-extrabold text-white shadow-md shadow-blue-500/20 transition cursor-pointer disabled:opacity-70">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                                </svg>
                                <span id="payWithMidtransText">Bayar Sekarang via Midtrans</span>
                            </button>
                        </div>

                        {{-- Verified Paid State --}}
                        <div id="midtransPaidBox" class="hidden rounded-2xl border border-emerald-200 bg-emerald-50/80 p-4 sm:p-5">
                            <div class="flex items-start gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white shadow-sm">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-emerald-900">Pembayaran Terverifikasi (LUNAS)</p>
                                    <p id="midtransPaidMeta" class="mt-0.5 text-[11.5px] font-medium text-emerald-700">Order ID terverifikasi oleh Midtrans Gateway.</p>
                                    <p class="mt-1 text-[11px] text-emerald-700/90">Silakan klik tombol <strong>Kirim Pengajuan &amp; Buat Akun</strong> di sebelah kanan untuk menyelesaikan pendaftaran.</p>
                                </div>
                            </div>
                        </div>

                        <div id="midtransErrorBox" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-700"></div>

                        {{-- Subtle Manual Transfer Fallback --}}
                        <details class="group rounded-xl border border-slate-200/80 bg-slate-50/60 px-4 py-3">
                            <summary class="flex cursor-pointer items-center justify-between text-[11.5px] font-semibold text-slate-600 hover:text-slate-900">
                                <span>Atau upload bukti transfer manual (opsional)</span>
                                <svg class="h-4 w-4 text-slate-400 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </summary>
                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 border-t border-slate-200/70 pt-3">
                                @if ($kosBooking?->adminKos?->no_rekening)
                                    <div class="sm:col-span-2 rounded-xl border border-blue-200/80 bg-blue-50/70 px-3.5 py-2.5 text-[11.5px] text-blue-900">
                                        <span class="font-bold">Tujuan Transfer Pemilik Kos:</span>
                                        {{ $kosBooking->adminKos->nama_bank ?: 'Bank' }} &bull;
                                        <strong class="tabular-nums">{{ $kosBooking->adminKos->no_rekening }}</strong>
                                        @if ($kosBooking->adminKos->atas_nama_rekening)
                                            (a.n. {{ $kosBooking->adminKos->atas_nama_rekening }})
                                        @endif
                                    </div>
                                @endif
                                <div>
                                    <label for="metodePembayaran" class="mb-1 block text-[11px] font-semibold text-slate-700">Metode Transfer Manual</label>
                                    <select id="metodePembayaran" name="metode_pembayaran" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-900 focus:border-emerald-600 focus:outline-none">
                                        <option value="Transfer Bank" {{ old('metode_pembayaran') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                        <option value="QRIS / E-Wallet" {{ old('metode_pembayaran') === 'QRIS / E-Wallet' ? 'selected' : '' }}>QRIS / E-Wallet</option>
                                        <option value="Tunai di Tempat" {{ old('metode_pembayaran') === 'Tunai di Tempat' ? 'selected' : '' }}>Tunai / Kwitansi DP</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="buktiPembayaran" class="mb-1 block text-[11px] font-semibold text-slate-700">Upload Bukti Pembayaran</label>
                                    <input id="buktiPembayaran" name="bukti_pembayaran" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-600 file:mr-2.5 file:rounded-lg file:border-0 file:bg-slate-900 file:px-2.5 file:py-1 file:text-[10.5px] file:font-semibold file:text-white">
                                </div>
                            </div>
                        </details>
                    </div>
                </section>
            </div>

            {{-- Right Column (Dark Summary Card) --}}
            <aside class="space-y-4 lg:sticky lg:top-20 lg:col-span-4">
                <div class="rounded-2xl bg-[#0B1220] p-5 text-white shadow-xl">
                    <div class="flex items-center gap-3.5 border-b border-white/10 pb-4">
                        <img src="{{ $kamarFoto }}" alt="{{ $kosNama }}" class="h-14 w-14 shrink-0 rounded-xl object-cover">
                        <div>
                            <span class="inline-block rounded-md bg-blue-600/20 px-2 py-0.5 text-[10px] font-bold text-blue-300">
                                {{ $kamarNama }}
                            </span>
                            <h3 class="mt-1 text-sm font-extrabold text-white">{{ $kosNama }}</h3>
                            <p class="text-[11px] text-slate-400">{{ $kosAlamat }}</p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Tanggal Masuk:</span>
                            <span id="summaryDate" class="font-bold text-white">15 Des 2026</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Paket Durasi:</span>
                            <span id="summaryDuration" class="font-bold text-white">6 Bulan (Diskon 5%)</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Harga Sewa Pokok:</span>
                            <span id="summaryBase" class="font-bold text-white">Rp 8.700.000</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Diskon Sewa:</span>
                            <span id="summaryDiscount" class="font-bold text-emerald-400">- Rp 435.000</span>
                        </div>
                        @php
                            $biayaLayananBooking = (int) ($kosBooking?->biaya_layanan ?? 25000);
                            $depositKamarBooking = (int) ($kosBooking?->deposit_kamar ?? 250000);
                        @endphp
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Biaya Layanan Platform:</span>
                            <span class="font-bold text-white">Rp {{ number_format($biayaLayananBooking, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-300">
                            <span>Deposit Jaminan <span class="rounded bg-white/10 px-1.5 py-0.5 text-[9px] text-emerald-300">Refundable</span>:</span>
                            <span class="font-bold text-white">Rp {{ number_format($depositKamarBooking, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-white/10 pt-4">
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-200">Total Tagihan Awal</p>
                                <p class="text-[10px] text-slate-400">Termasuk deposit jaminan &amp; pajak</p>
                            </div>
                            <p id="summaryTotal" class="text-xl font-extrabold tracking-tight text-white">Rp 8.540.000</p>
                        </div>

                        <label class="mt-4 flex items-start gap-2.5 text-[11px] leading-relaxed text-slate-300">
                            <input type="checkbox" required class="mt-0.5 rounded border-slate-600 bg-slate-800 text-blue-500">
                            <span>Saya menyetujui peraturan tata tertib kos, syarat &amp; ketentuan sewa, serta pembuatan akun portal otomatis.</span>
                        </label>

                        <button id="submitBookingBtn" type="submit" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-5 py-3.5 text-xs font-extrabold text-slate-900 transition hover:bg-slate-100 disabled:opacity-70">
                            <svg id="submitBookingSpinner" class="h-4 w-4 animate-spin hidden" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span id="submitBookingText">Kirim Pengajuan &amp; Buat Akun</span>
                            <span id="submitBookingArrow">&rarr;</span>
                        </button>

                        <p class="mt-3 text-center text-[10px] text-slate-400">
                            Keamanan data 256-bit SSL encrypted &bull; Verifikasi resmi
                        </p>
                    </div>
                </div>
            </aside>
        </form>
    </main>

    @include('public.partials.footer')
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
const bookingKamarId = {{ (int) ($kamar?->id_kamar ?? 0) }};
const midtransTokenUrl = @json(route('public.midtrans.booking-token'));
const midtransConfirmUrl = @json(route('public.midtrans.booking-confirm'));
const csrfToken = @json(csrf_token());

function showMidtransError(msg) {
    const box = document.getElementById('midtransErrorBox');
    if (!box) return;
    if (!msg) { box.classList.add('hidden'); box.textContent = ''; return; }
    box.textContent = msg;
    box.classList.remove('hidden');
}

function setMidtransPaidState(orderId, paymentType) {
    const input = document.getElementById('midtransOrderIdInput');
    if (input) input.value = orderId;
    document.getElementById('midtransUnpaidBox')?.classList.add('hidden');
    document.getElementById('midtransPaidBox')?.classList.remove('hidden');
    const meta = document.getElementById('midtransPaidMeta');
    if (meta) meta.textContent = `Order ID: ${orderId} • Metode: ${paymentType || 'Midtrans Gateway'}`;
    showMidtransError('');
}

async function openBookingMidtrans() {
    showMidtransError('');
    if (!bookingKamarId) {
        showMidtransError('Data kamar tidak ditemukan.');
        return;
    }
    if (typeof window.snap === 'undefined') {
        showMidtransError('Midtrans Snap JS belum termuat. Periksa MIDTRANS_CLIENT_KEY di .env.');
        return;
    }

    const btn = document.getElementById('payWithMidtransBtn');
    const tx = document.getElementById('payWithMidtransText');
    if (btn) btn.disabled = true;
    if (tx) tx.textContent = 'Membuka Pembayaran...';

    try {
        const res = await fetch(midtransTokenUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({
                id_kamar: bookingKamarId,
                durasi_bulan: Number(document.getElementById('durasiBulanInput')?.value || 1),
                nama: document.getElementById('namaLengkap')?.value || '',
                email: document.getElementById('emailLogin')?.value || '',
                no_hp: document.getElementById('noWa')?.value || '',
            }),
        });
        const data = await res.json();
        if (!res.ok || !data.token) {
            throw new Error(data.message || 'Gagal membuat transaksi Midtrans.');
        }

        window.snap.pay(data.token, {
            onSuccess: async function (result) {
                await confirmBookingMidtrans(data.order_id, result.transaction_status || 'settlement');
            },
            onPending: async function (result) {
                await confirmBookingMidtrans(data.order_id, result.transaction_status || 'pending');
            },
            onError: function () {
                showMidtransError('Pembayaran gagal atau dibatalkan. Silakan coba lagi.');
            },
            onClose: function () {}
        });
    } catch (err) {
        showMidtransError(err.message || 'Terjadi kesalahan saat menghubungi Midtrans.');
    } finally {
        if (btn) btn.disabled = false;
        if (tx) tx.textContent = 'Bayar Sekarang via Midtrans';
    }
}

async function confirmBookingMidtrans(orderId, txStatus) {
    try {
        const res = await fetch(midtransConfirmUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ order_id: orderId, transaction_status: txStatus }),
        });
        const data = await res.json();
        if (data.paid) {
            setMidtransPaidState(orderId, data.payment_type);
        } else {
            showMidtransError(data.message || 'Pembayaran masih menunggu penyelesaian.');
        }
    } catch (e) {
        showMidtransError('Gagal memverifikasi pembayaran Midtrans.');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const existingOrder = document.getElementById('midtransOrderIdInput')?.value;
    if (existingOrder) {
        setMidtransPaidState(existingOrder, 'Midtrans Gateway');
    }

    const baseMonthly = {{ $kamarHarga }};
    let months = {{ (int) $activeDurasi['bulan'] }};
    let discountRate = {{ $activeDurasi['diskon'] / 100 }};

    const formatRp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const biayaLayananBooking = {{ (int) ($kosBooking?->biaya_layanan ?? 25000) }};
    const depositKamarBooking = {{ (int) ($kosBooking?->deposit_kamar ?? 250000) }};

    function updateSummary() {
        const baseTotal = baseMonthly * months;
        const discount = baseTotal * discountRate;
        const total = baseTotal - discount + biayaLayananBooking + depositKamarBooking;

        const durInput = document.getElementById('durasiBulanInput');
        if (durInput) durInput.value = months;

        const dateVal = document.getElementById('tanggalMasuk')?.value;
        if (dateVal) {
            const d = new Date(dateVal);
            if (!isNaN(d.getTime())) {
                document.getElementById('summaryDate').textContent = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            }
        }

        document.getElementById('summaryDuration').textContent = discountRate > 0
            ? `${months} Bulan (Diskon ${Math.round(discountRate * 100)}%)`
            : `${months} Bulan`;
        document.getElementById('summaryBase').textContent = formatRp(baseTotal);
        document.getElementById('summaryDiscount').textContent = discount > 0 ? `- ${formatRp(discount)}` : 'Rp 0';
        document.getElementById('summaryTotal').textContent = formatRp(total);
        const gwTotal = document.getElementById('gatewayTotalAmount');
        if (gwTotal) gwTotal.textContent = formatRp(total);
    }

    document.getElementById('tanggalMasuk')?.addEventListener('change', updateSummary);

    document.getElementById('bookingSubmitForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('submitBookingBtn');
        const sp = document.getElementById('submitBookingSpinner');
        const tx = document.getElementById('submitBookingText');
        const ar = document.getElementById('submitBookingArrow');
        if (btn) btn.disabled = true;
        if (sp) sp.classList.remove('hidden');
        if (ar) ar.classList.add('hidden');
        if (tx) tx.textContent = 'Mengirim Pengajuan...';
    });

    document.querySelectorAll('#contractDurations button').forEach((btn) => {
        btn.addEventListener('click', () => {
            months = Number(btn.dataset.months);
            discountRate = Number(btn.dataset.discount);
            document.querySelectorAll('#contractDurations button').forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'relative rounded-xl border-2 border-slate-900 bg-slate-50/70 p-3.5 text-left transition'
                    : 'relative rounded-xl border border-slate-200 bg-white p-3.5 text-left transition hover:border-slate-300';
            });
            updateSummary();
        });
    });

    document.querySelectorAll('#genderGroup button').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('genderInput').value = btn.dataset.gender;
            document.querySelectorAll('#genderGroup button').forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'rounded-xl bg-slate-900 py-2.5 text-xs font-bold text-white transition'
                    : 'rounded-xl border border-slate-200 bg-white py-2.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-50';
            });
        });
    });

    updateSummary();
});
</script>
@endpush
