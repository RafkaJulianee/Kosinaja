@extends('layouts.admin-kos')
@section('title', 'Profil, Fasilitas & Peraturan Kos - KosinAja')
@section('active_menu', 'profil')

@php
    $hasKos = isset($kos) && $kos !== null;
    $initialPhotoUrl = ($hasKos && $kos->gambar) ? url('media/' . $kos->gambar) : '';
    $initialFacilities = $hasKos ? $kos->fasilitas->pluck('nama_fasilitas')->values()->all() : [];
    $initialRules = $hasKos ? $kos->peraturan->pluck('nama_peraturan')->values()->all() : [];
    $initialDurations = $hasKos ? $kos->durasiSewa->map(fn($d) => [
        'jumlah_bulan' => $d->jumlah_bulan,
        'diskon_persen' => $d->diskon_persen,
        'badge' => $d->badge,
        'is_favorit' => (bool) $d->is_favorit,
    ])->values()->all() : [];
    $initialLat = ($hasKos && $kos->latitude !== null) ? (float) $kos->latitude : null;
    $initialLng = ($hasKos && $kos->longitude !== null) ? (float) $kos->longitude : null;
    $initialLinkMaps = ($hasKos && $kos->link_maps) ? $kos->link_maps : '';
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    #kosPickerMap { z-index: 10; }
</style>
@endpush

@section('content')
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Top Header Bar -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                            <span>&rsaquo;</span>
                            <span class="text-slate-600">Profil &amp; Fasilitas Kos</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 leading-snug tracking-tight mt-0.5">
                            Profil, Fasilitas &amp;<br>Peraturan Kos
                        </h1>
                    </div>
                </div>

                <div>
                    <button id="saveAllBtn" type="button" onclick="saveAllChanges()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 disabled:opacity-70 disabled:cursor-not-allowed text-white text-[13px] font-semibold transition-all shadow-sm">
                        <svg id="saveBtnIcon" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                        </svg>
                        <svg id="saveBtnSpinner" class="w-4 h-4 animate-spin hidden" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span id="saveBtnText">Simpan Semua Perubahan</span>
                    </button>
                </div>
            </header>

            <!-- Validation / Alert Banner -->
            <div id="profilErrorBanner" class="hidden mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-[12.5px] font-medium text-rose-700"></div>

            <!-- Two-Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- Left Column (7 cols): Identitas & Lokasi Properti + Status Langganan SaaS -->
                <div class="lg:col-span-7 space-y-5">

                    <!-- Card 1: Identitas & Lokasi Properti -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                            <div class="flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                <h2 class="text-[15.5px] font-bold text-slate-900">Identitas &amp; Lokasi Properti</h2>
                            </div>

                            <span id="catalogStatusBadge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $hasKos ? 'bg-emerald-50 border border-emerald-200/80 text-emerald-700' : 'bg-amber-50 border border-amber-200/80 text-amber-700' }}">
                                <span id="catalogStatusDot" class="w-1.5 h-1.5 rounded-full {{ $hasKos ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                <span id="catalogStatusText">{{ $hasKos ? 'Tampil di Katalog Publik' : 'Belum Tampil di Katalog' }}</span>
                            </span>
                        </div>

                        <!-- Photo Upload Box -->
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 flex flex-col sm:flex-row sm:items-center gap-4 mb-5">
                            <div id="photoPreviewBox" class="w-[74px] h-[74px] rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 relative flex items-center justify-center">
                                <img id="kosPhotoImg" src="{{ $initialPhotoUrl }}" alt="Foto Kos" loading="lazy" decoding="async" class="w-full h-full object-cover {{ $initialPhotoUrl ? '' : 'hidden' }}">
                                <div id="kosPhotoPlaceholder" class="flex flex-col items-center justify-center text-slate-400 {{ $initialPhotoUrl ? 'hidden' : '' }}">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                        <polyline points="21 15 16 10 5 21"></polyline>
                                    </svg>
                                    <span class="text-[9.5px] font-semibold mt-0.5">Foto Kos</span>
                                </div>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <input type="file" id="kosPhotoInput" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="handlePhotoChange(event)">
                                    <button type="button" onclick="document.getElementById('kosPhotoInput').click()" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                            <polyline points="21 15 16 10 5 21"></polyline>
                                        </svg>
                                        <span>{{ $initialPhotoUrl ? 'Ganti Foto Kos' : 'Upload Foto Kos' }}</span>
                                    </button>
                                    <button type="button" onclick="resetPhoto()" class="text-[12.5px] font-medium text-slate-500 hover:text-rose-600 transition-colors">
                                        Hapus
                                    </button>
                                </div>
                                <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">
                                    Format JPG/PNG maks. 2MB. Foto ini akan tampil sebagai gambar utama kos di Landing Page.
                                </p>
                            </div>
                        </div>

                        <!-- Form Inputs -->
                        <div class="space-y-4">
                            <div>
                                <label for="namaKos" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">
                                    Nama Kos <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    id="namaKos"
                                    type="text"
                                    value="{{ old('nama_kos', $kos->nama_kos ?? '') }}"
                                    placeholder="Masukkan nama kos Anda (contoh: Kos Melati Residence)"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"
                                >
                            </div>

                            <div>
                                <label for="alamatKos" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">
                                    Alamat Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    id="alamatKos"
                                    type="text"
                                    value="{{ old('alamat', $kos->alamat ?? '') }}"
                                    placeholder="Masukkan alamat lengkap kos (contoh: Jl. Talagasari No. 35, Kawali)"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors"
                                >
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="deskripsiKos" class="text-[12.5px] font-semibold text-slate-700">Deskripsi Kos</label>
                                    <span id="descCounter" class="text-[11.5px] font-medium text-slate-400">0 / 300</span>
                                </div>
                                <textarea
                                    id="deskripsiKos"
                                    rows="3"
                                    maxlength="300"
                                    oninput="updateDescCounter()"
                                    placeholder="Tuliskan deskripsi singkat mengenai kenyamanan, fasilitas unggulan, atau akses lokasi kos Anda..."
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] text-slate-800 placeholder-slate-400 leading-relaxed focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition-colors resize-none"
                                >{{ old('deskripsi', $kos->deskripsi ?? '') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Card 2: Lokasi & Titik Akurat Google Maps -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                <div>
                                    <h2 class="text-[15.5px] font-bold text-slate-900">Titik Lokasi Google Maps</h2>
                                    <p class="text-[11.5px] text-slate-500">Gunakan lokasi GPS, cari dari alamat, atau tempel link Google Maps.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions: Search from Address / GPS / Paste Google Maps Link -->
                        <div class="space-y-3 mb-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" onclick="geocodeFromAlamat()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200/80 hover:bg-blue-100 text-blue-700 text-[12px] font-semibold transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <span>Cari Titik dari Alamat</span>
                                </button>
                                <button type="button" onclick="useCurrentGps()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200/80 hover:bg-emerald-100 text-emerald-700 text-[12px] font-semibold transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                                    <span>Gunakan Lokasi GPS Saya</span>
                                </button>
                                <a id="openInGmapsLink" href="#" target="_blank" rel="noopener noreferrer" class="ml-auto hidden items-center gap-1 text-[12px] font-semibold text-blue-600 hover:underline">
                                    <span>Cek di Google Maps</span>
                                    <span>&nearr;</span>
                                </a>
                            </div>

                            <div>
                                <label for="linkMapsInput" class="block text-[11.5px] font-semibold text-slate-600 mb-1">
                                    Atau Tempel Link / Koordinat dari Google Maps (Otomatis Terbaca)
                                </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        id="linkMapsInput"
                                        type="text"
                                        value="{{ $initialLinkMaps }}"
                                        oninput="parseGoogleMapsInput(this.value)"
                                        placeholder="Contoh: https://www.google.com/maps/@-7.1852,108.3651,17z atau -7.1852, 108.3651"
                                        class="flex-1 rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Live Google Maps Embed Preview (Single View) -->
                        @php
                            $initialGmapsQuery = ($initialLat && $initialLng)
                                ? ($initialLat . ',' . $initialLng)
                                : ($kos?->alamat ?: 'Indonesia');
                        @endphp
                        <div id="gmapsPreviewWrapper" class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 h-[280px]">
                            <iframe id="gmapsEmbedIframe"
                                    title="Preview Google Maps"
                                    src="https://maps.google.com/maps?q={{ urlencode($initialGmapsQuery) }}&z=17&output=embed"
                                    class="w-full h-full border-0"
                                    loading="lazy"></iframe>
                        </div>

                        <!-- Coordinate Inputs (Editable manually too) -->
                        <div class="mt-3 grid grid-cols-2 gap-3">
                            <div>
                                <label for="latitudeKos" class="block text-[11px] font-semibold text-slate-500 mb-1">Latitude</label>
                                <input
                                    id="latitudeKos"
                                    type="number"
                                    step="any"
                                    value="{{ $initialLat ?? '' }}"
                                    onchange="onManualCoordChange()"
                                    placeholder="Belum diatur (klik peta)"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] font-mono text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                                >
                            </div>
                            <div>
                                <label for="longitudeKos" class="block text-[11px] font-semibold text-slate-500 mb-1">Longitude</label>
                                <input
                                    id="longitudeKos"
                                    type="number"
                                    step="any"
                                    value="{{ $initialLng ?? '' }}"
                                    onchange="onManualCoordChange()"
                                    placeholder="Belum diatur (klik peta)"
                                    class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] font-mono text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                                >
                            </div>
                        </div>
                    </section>

                    <!-- Card 3: Status Langganan SaaS -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-[18px] h-[18px] text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                                <h2 class="text-[15.5px] font-bold text-slate-900">Status Langganan SaaS</h2>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        Akun Mitra Aktif
                                    </span>
                                </div>
                                <div class="mt-3 flex items-baseline gap-2 flex-wrap">
                                    <span class="text-[17px] font-bold text-white">{{ $adminKos->nama ?? 'Admin Kos' }}</span>
                                    <span class="text-[12.5px] text-slate-400">&bull; {{ $adminKos->email ?? '' }}</span>
                                </div>
                                <p class="mt-2 text-[11.5px] text-slate-400">
                                    Setelah menyimpan profil kos di atas, kos Anda otomatis muncul di halaman utama (Landing Page).
                                </p>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ route('admin.kamar.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1D5BF5] hover:bg-blue-600 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                                    <span>Kelola Kamar Kos &rarr;</span>
                                </a>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- Right Column (5 cols): Durasi Kontrak & Diskon + Fasilitas Kos + Peraturan & Tata Tertib Kos -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Card 1: Paket Durasi & Diskon Sewa -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <h2 class="text-[15px] font-bold text-slate-900 leading-snug">Durasi Kontrak &amp; Diskon</h2>
                                <span id="durationCountBadge" class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                    0 Paket
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-12 gap-2 mb-3.5">
                            <div class="col-span-4">
                                <input id="newDurBulan" type="number" min="1" max="60" placeholder="Bulan (6)" class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500">
                            </div>
                            <div class="col-span-4">
                                <input id="newDurDiskon" type="number" min="0" max="90" placeholder="Diskon % (5)" class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500">
                            </div>
                            <div class="col-span-4">
                                <button type="button" onclick="addDurationFromInput()" class="w-full inline-flex items-center justify-center gap-1 px-3 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors">
                                    <span>+ Tambah</span>
                                </button>
                            </div>
                            <div class="col-span-7">
                                <input id="newDurBadge" type="text" placeholder="Label badge (opsional, mis. Hemat 5%)" class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-1.5 text-[11.5px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500">
                            </div>
                            <label class="col-span-5 flex items-center gap-1.5 text-[11.5px] font-medium text-slate-600 px-1">
                                <input id="newDurFavorit" type="checkbox" class="rounded border-slate-300 text-blue-600">
                                <span>Pilihan Favorit</span>
                            </label>
                        </div>

                        <div id="durationList" class="space-y-2"></div>

                        {{-- Pengaturan Biaya Layanan & Deposit Kamar --}}
                        <div class="mt-5 pt-4 border-t border-slate-100 space-y-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Biaya Tambahan Ringkasan Sewa (Isi 0 jika gratis)</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="biayaLayananInput" class="block text-[12px] font-semibold text-slate-700 mb-1">Biaya Layanan &amp; Pemeliharaan (Rp)</label>
                                    <input id="biayaLayananInput" type="number" min="0" step="1000"
                                           value="{{ $hasKos ? (int) ($kos->biaya_layanan ?? 25000) : 25000 }}"
                                           placeholder="0"
                                           class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="depositKamarInput" class="block text-[12px] font-semibold text-slate-700 mb-1">Deposit Kamar / Refundable (Rp)</label>
                                    <input id="depositKamarInput" type="number" min="0" step="1000"
                                           value="{{ $hasKos ? (int) ($kos->deposit_kamar ?? 250000) : 250000 }}"
                                           placeholder="0"
                                           class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Card: Rekening Bank Admin Kos (Terpisah & Rapi) -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-start gap-3 pb-3.5 border-b border-slate-100">
                            <span class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-[15px] font-bold text-slate-900 leading-tight">Rekening Bank / E-Wallet</h2>
                                <p class="text-[11.5px] text-slate-500 mt-0.5 leading-snug">Tujuan transfer pembayaran sewa dari penghuni.</p>
                            </div>
                        </div>

                        @php
                            $bankCatalog = [
                                ['name' => 'BCA', 'short' => 'BCA', 'bg' => '#005BAA', 'type' => 'Bank'],
                                ['name' => 'Mandiri', 'short' => 'MDR', 'bg' => '#003D79', 'type' => 'Bank'],
                                ['name' => 'BRI', 'short' => 'BRI', 'bg' => '#00529C', 'type' => 'Bank'],
                                ['name' => 'BNI', 'short' => 'BNI', 'bg' => '#F15A23', 'type' => 'Bank'],
                                ['name' => 'BSI', 'short' => 'BSI', 'bg' => '#00A39D', 'type' => 'Bank'],
                                ['name' => 'CIMB Niaga', 'short' => 'CMB', 'bg' => '#780000', 'type' => 'Bank'],
                                ['name' => 'Permata', 'short' => 'PMT', 'bg' => '#6EA621', 'type' => 'Bank'],
                                ['name' => 'SeaBank', 'short' => 'SEA', 'bg' => '#F57224', 'type' => 'Bank Digital'],
                                ['name' => 'Bank Jago', 'short' => 'JGO', 'bg' => '#F5A623', 'type' => 'Bank Digital'],
                                ['name' => 'DANA', 'short' => 'DANA', 'bg' => '#118EEA', 'type' => 'E-Wallet'],
                                ['name' => 'OVO', 'short' => 'OVO', 'bg' => '#4C3494', 'type' => 'E-Wallet'],
                                ['name' => 'GoPay', 'short' => 'GOP', 'bg' => '#00AA13', 'type' => 'E-Wallet'],
                                ['name' => 'ShopeePay', 'short' => 'SPY', 'bg' => '#EE4D2D', 'type' => 'E-Wallet'],
                            ];
                            $currentBank = trim((string) ($adminKos->nama_bank ?? ''));
                            $matchedBank = collect($bankCatalog)->first(fn ($b) => strtolower($b['name']) === strtolower($currentBank));
                        @endphp

                        <div class="mt-4 space-y-3.5">
                            {{-- Custom Dropdown Bank / E-Wallet dengan Icon --}}
                            <div class="relative" id="bankDropdownWrap">
                                <label class="block text-[12px] font-semibold text-slate-700 mb-1.5">Bank / E-Wallet</label>
                                <input id="namaBankInput" type="hidden" value="{{ $currentBank }}">

                                <button type="button" id="bankDropdownTrigger"
                                        onclick="toggleBankDropdown()"
                                        class="w-full flex items-center justify-between gap-2.5 rounded-xl bg-slate-50/70 border border-slate-200 hover:border-slate-300 px-3 py-2.5 text-left transition cursor-pointer focus:outline-none focus:border-blue-500 focus:bg-white">
                                    <span id="bankSelectedDisplay" class="flex items-center gap-2.5 min-w-0">
                                        @if ($matchedBank)
                                            <span class="inline-flex items-center justify-center w-9 h-6 rounded-md text-white text-[9.5px] font-extrabold tracking-tight shrink-0" style="background:{{ $matchedBank['bg'] }}">{{ $matchedBank['short'] }}</span>
                                            <span class="text-[13px] font-semibold text-slate-800 truncate">{{ $matchedBank['name'] }}</span>
                                        @elseif ($currentBank !== '')
                                            <span class="inline-flex items-center justify-center w-9 h-6 rounded-md bg-slate-700 text-white text-[9.5px] font-extrabold shrink-0">BNK</span>
                                            <span class="text-[13px] font-semibold text-slate-800 truncate">{{ $currentBank }}</span>
                                        @else
                                            <span class="inline-flex items-center justify-center w-9 h-6 rounded-md bg-slate-200 text-slate-500 text-[9px] font-bold shrink-0">--</span>
                                            <span class="text-[13px] font-medium text-slate-400 truncate">Pilih Bank atau E-Wallet</span>
                                        @endif
                                    </span>
                                    <svg id="bankDropdownChevron" class="w-4 h-4 text-slate-400 shrink-0 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <div id="bankDropdownMenu" class="hidden absolute left-0 right-0 mt-1.5 z-30 max-h-64 overflow-y-auto rounded-xl bg-white border border-slate-200 shadow-xl p-1.5 space-y-0.5">
                                    @foreach ($bankCatalog as $b)
                                        <button type="button"
                                                onclick="selectBankOption('{{ $b['name'] }}', '{{ $b['short'] }}', '{{ $b['bg'] }}')"
                                                class="w-full flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-lg hover:bg-slate-50 text-left transition cursor-pointer">
                                            <span class="flex items-center gap-2.5 min-w-0">
                                                <span class="inline-flex items-center justify-center w-9 h-6 rounded-md text-white text-[9.5px] font-extrabold tracking-tight shrink-0" style="background:{{ $b['bg'] }}">{{ $b['short'] }}</span>
                                                <span class="text-[12.5px] font-semibold text-slate-800 truncate">{{ $b['name'] }}</span>
                                            </span>
                                            <span class="text-[10px] font-medium text-slate-400 shrink-0">{{ $b['type'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label for="noRekeningInput" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nomor Rekening / No. HP E-Wallet</label>
                                <input id="noRekeningInput" type="text" inputmode="numeric"
                                       value="{{ $adminKos->no_rekening ?? '' }}"
                                       placeholder="Contoh: 1234567890"
                                       class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 tabular-nums focus:bg-white focus:outline-none focus:border-blue-500">
                            </div>

                            <div>
                                <label for="atasNamaInput" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nama Pemilik Rekening (Atas Nama)</label>
                                <input id="atasNamaInput" type="text"
                                       value="{{ $adminKos->atas_nama_rekening ?? '' }}"
                                       placeholder="Sesuai buku tabungan / e-wallet"
                                       class="w-full rounded-xl bg-slate-50/70 border border-slate-200 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500">
                            </div>

                            @php
                                $initialQrisUrl = !empty($adminKos->qris_image) ? url('media/' . $adminKos->qris_image) : '';
                            @endphp
                            <div class="pt-3 border-t border-slate-100">
                                <label class="block text-[12px] font-semibold text-slate-700 mb-2">Gambar QRIS (Opsional)</label>
                                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-3.5 flex items-center gap-3.5">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-white border border-slate-200 shrink-0 flex items-center justify-center">
                                        <img id="qrisPreviewImg" src="{{ $initialQrisUrl }}" alt="QRIS Kos" loading="lazy" decoding="async" class="w-full h-full object-contain {{ $initialQrisUrl ? '' : 'hidden' }}">
                                        <div id="qrisPlaceholder" class="flex flex-col items-center justify-center text-slate-400 text-center px-1 {{ $initialQrisUrl ? 'hidden' : '' }}">
                                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="7" height="7"></rect>
                                                <rect x="14" y="3" width="7" height="7"></rect>
                                                <rect x="3" y="14" width="7" height="7"></rect>
                                                <path d="M14 14h3v3h-3z"></path>
                                                <path d="M19 14v7"></path>
                                                <path d="M14 19h5"></path>
                                            </svg>
                                            <span class="text-[9px] font-semibold mt-0.5">QRIS</span>
                                        </div>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <input type="file" id="qrisImageInput" accept="image/png, image/jpeg, image/webp" class="hidden" onchange="handleQrisChange(event)">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <button type="button" onclick="document.getElementById('qrisImageInput').click()" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                                {{ $initialQrisUrl ? 'Ganti QRIS' : 'Upload QRIS' }}
                                            </button>
                                            <button type="button" onclick="resetQris()" class="text-[12px] font-medium text-slate-500 hover:text-rose-600 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </div>
                                        <p class="text-[10.5px] text-slate-400 mt-1.5 leading-relaxed">
                                            JPG/PNG maks. 2MB. Tampil otomatis saat penghuni booking atau membayar tagihan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="mt-3.5 pt-3 border-t border-slate-100 text-[11px] text-slate-400 leading-relaxed">
                            Rekening &amp; QRIS ini akan ditampilkan kepada penghuni saat melakukan pembayaran sewa kos.
                        </p>
                    </section>

                    <script>
                        let removeQrisFlag = false;

                        function handleQrisChange(event) {
                            const file = event.target?.files?.[0];
                            if (!file) return;
                            if (file.size > 2 * 1024 * 1024) {
                                alert('Ukuran file QRIS maksimal 2MB.');
                                event.target.value = '';
                                return;
                            }
                            removeQrisFlag = false;
                            const reader = new FileReader();
                            reader.onload = function (e) {
                                const img = document.getElementById('qrisPreviewImg');
                                const ph = document.getElementById('qrisPlaceholder');
                                if (img) {
                                    img.src = e.target.result;
                                    img.classList.remove('hidden');
                                }
                                if (ph) ph.classList.add('hidden');
                            };
                            reader.readAsDataURL(file);
                        }

                        function resetQris() {
                            const input = document.getElementById('qrisImageInput');
                            const img = document.getElementById('qrisPreviewImg');
                            const ph = document.getElementById('qrisPlaceholder');
                            if (input) input.value = '';
                            if (img) {
                                img.src = '';
                                img.classList.add('hidden');
                            }
                            if (ph) ph.classList.remove('hidden');
                            removeQrisFlag = true;
                        }

                        function toggleBankDropdown() {
                            const menu = document.getElementById('bankDropdownMenu');
                            const chev = document.getElementById('bankDropdownChevron');
                            if (!menu) return;
                            const isHidden = menu.classList.contains('hidden');
                            menu.classList.toggle('hidden', !isHidden);
                            if (chev) chev.classList.toggle('rotate-180', isHidden);
                        }

                        function selectBankOption(name, shortLabel, bg) {
                            const input = document.getElementById('namaBankInput');
                            const disp = document.getElementById('bankSelectedDisplay');
                            const menu = document.getElementById('bankDropdownMenu');
                            const chev = document.getElementById('bankDropdownChevron');
                            if (input) input.value = name;
                            if (disp) {
                                disp.innerHTML = `<span class="inline-flex items-center justify-center w-9 h-6 rounded-md text-white text-[9.5px] font-extrabold tracking-tight shrink-0" style="background:${escapeHtml(bg)}">${escapeHtml(shortLabel)}</span><span class="text-[13px] font-semibold text-slate-800 truncate">${escapeHtml(name)}</span>`;
                            }
                            if (menu) menu.classList.add('hidden');
                            if (chev) chev.classList.remove('rotate-180');
                        }

                        document.addEventListener('click', function (e) {
                            const wrap = document.getElementById('bankDropdownWrap');
                            if (wrap && !wrap.contains(e.target)) {
                                document.getElementById('bankDropdownMenu')?.classList.add('hidden');
                                document.getElementById('bankDropdownChevron')?.classList.remove('rotate-180');
                            }
                        });
                    </script>

                    <!-- Card 2: Fasilitas Umum Kos -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-slate-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="15 14 20 9 15 4"></polyline>
                                    <path d="M4 20v-7a4 4 0 0 1 4-4h12"></path>
                                </svg>
                                <h2 class="text-[15px] font-bold text-slate-900 truncate">Fasilitas Kos</h2>
                                <span id="facilityCountBadge" class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                    0 Aktif
                                </span>
                            </div>
                        </div>

                        <!-- Inline Add Facility -->
                        <div class="flex items-center gap-2 mb-3.5">
                            <input
                                id="newFacilityInput"
                                type="text"
                                placeholder="Ketik fasilitas (mis. WiFi 100 Mbps, AC, Parkir)"
                                onkeydown="if(event.key==='Enter'){event.preventDefault();addFacilityFromInput();}"
                                class="flex-1 rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                            >
                            <button type="button" onclick="addFacilityFromInput()" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors shrink-0">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                <span>Tambah</span>
                            </button>
                        </div>

                        <div id="facilityList" class="space-y-2.5"></div>
                    </section>

                    <!-- Card 3: Peraturan & Tata Tertib Kos -->
                    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-slate-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                                </svg>
                                <h2 class="text-[15px] font-bold text-slate-900 leading-snug">Peraturan &amp; Tata Tertib Kos</h2>
                                <span id="ruleCountBadge" class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold shrink-0">
                                    0 Aktif
                                </span>
                            </div>
                        </div>

                        <!-- Inline Add Rule -->
                        <div class="flex items-center gap-2 mb-3.5">
                            <input
                                id="newRuleInput"
                                type="text"
                                placeholder="Ketik peraturan kos (mis. Tamu maks. 22.00 WIB)"
                                onkeydown="if(event.key==='Enter'){event.preventDefault();addRuleFromInput();}"
                                class="flex-1 rounded-xl bg-slate-50/70 border border-slate-200 px-3 py-2 text-[12.5px] text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                            >
                            <button type="button" onclick="addRuleFromInput()" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors shrink-0">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                </svg>
                                <span>Tambah</span>
                            </button>
                        </div>

                        <div id="ruleList" class="space-y-2.5"></div>
                    </section>

                </div>
            </div>

        </main>
    </div>

    <!-- Local Fallback Toast Notification -->
    <div id="localProfilToast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B1220] text-white text-[13px] font-medium shadow-lg">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
        </svg>
        <span id="localProfilToastText">Semua perubahan berhasil disimpan!</span>
    </div>
@endsection

@push('scripts')
<script>
    let removePhotoFlag = false;
    const facilities = @json($initialFacilities);
    const rules = @json($initialRules);
    const durations = @json($initialDurations);

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function notifyUser(message) {
        if (typeof window.showToast === 'function') {
            window.showToast(message);
            return;
        }
        const t = document.getElementById('localProfilToast');
        const txt = document.getElementById('localProfilToastText');
        if (t && txt) {
            txt.textContent = message;
            t.classList.remove('hidden');
            t.classList.add('flex');
            setTimeout(() => {
                t.classList.add('hidden');
                t.classList.remove('flex');
            }, 2800);
        }
    }

    function updateDescCounter() {
        const textarea = document.getElementById('deskripsiKos');
        const counter = document.getElementById('descCounter');
        if (textarea && counter) {
            counter.textContent = `${textarea.value.length} / 300`;
        }
    }
    updateDescCounter();

    function handlePhotoChange(event) {
        const file = event.target.files[0];
        if (!file) return;
        removePhotoFlag = false;
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('kosPhotoImg');
            const placeholder = document.getElementById('kosPhotoPlaceholder');
            img.src = e.target.result;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    function resetPhoto() {
        const img = document.getElementById('kosPhotoImg');
        const placeholder = document.getElementById('kosPhotoPlaceholder');
        document.getElementById('kosPhotoInput').value = '';
        img.src = '';
        img.classList.add('hidden');
        placeholder.classList.remove('hidden');
        removePhotoFlag = true;
    }

    function renderFacilities() {
        const container = document.getElementById('facilityList');
        document.getElementById('facilityCountBadge').textContent = `${facilities.length} Aktif`;

        if (facilities.length === 0) {
            container.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/50 px-4 py-6 text-center">
                    <p class="text-[12.5px] font-medium text-slate-500">Belum ada fasilitas kos.</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan fasilitas di kolom atas lalu klik Simpan Semua Perubahan.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = facilities.map((name, idx) => `
            <div class="rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 flex items-center justify-between gap-2.5 hover:border-slate-300 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg border bg-blue-50 text-blue-600 border-blue-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                    </div>
                    <span class="text-[13px] font-semibold text-slate-800 truncate">${escapeHtml(name)}</span>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="deleteFacility(${idx})" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `).join('');
    }

    function addFacilityFromInput() {
        const input = document.getElementById('newFacilityInput');
        const val = (input.value || '').trim();
        if (!val) {
            input.focus();
            return;
        }
        facilities.push(val);
        input.value = '';
        renderFacilities();
        input.focus();
    }

    function deleteFacility(idx) {
        facilities.splice(idx, 1);
        renderFacilities();
    }

    function renderRules() {
        const container = document.getElementById('ruleList');
        document.getElementById('ruleCountBadge').textContent = `${rules.length} Aktif`;

        if (rules.length === 0) {
            container.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/50 px-4 py-6 text-center">
                    <p class="text-[12.5px] font-medium text-slate-500">Belum ada peraturan kos.</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan tata tertib kos di kolom atas lalu klik Simpan Semua Perubahan.</p>
                </div>
            `;
            return;
        }

        container.innerHTML = rules.map((rule, idx) => `
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 flex items-start justify-between gap-2.5 hover:border-slate-300 transition-colors">
                <div class="flex items-start gap-2.5 min-w-0">
                    <span class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-slate-600 text-[11.5px] font-bold flex items-center justify-center shrink-0 mt-0.5">
                        ${idx + 1}
                    </span>
                    <p class="text-[12.5px] text-slate-700 leading-relaxed">${escapeHtml(rule)}</p>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="deleteRule(${idx})" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                </div>
            </div>
        `).join('');
    }

    function addRuleFromInput() {
        const input = document.getElementById('newRuleInput');
        const val = (input.value || '').trim();
        if (!val) {
            input.focus();
            return;
        }
        rules.push(val);
        input.value = '';
        renderRules();
        input.focus();
    }

    function deleteRule(idx) {
        rules.splice(idx, 1);
        renderRules();
    }

    async function saveAllChanges() {
        // Auto-capture any typed text in the inline inputs if user forgot to click "Tambah"
        const pendingFac = (document.getElementById('newFacilityInput')?.value || '').trim();
        if (pendingFac) {
            facilities.push(pendingFac);
            document.getElementById('newFacilityInput').value = '';
            renderFacilities();
        }
        const pendingRule = (document.getElementById('newRuleInput')?.value || '').trim();
        if (pendingRule) {
            rules.push(pendingRule);
            document.getElementById('newRuleInput').value = '';
            renderRules();
        }
        const pendingDurBulan = parseInt(document.getElementById('newDurBulan')?.value || '', 10);
        if (pendingDurBulan >= 1) {
            addDurationFromInput();
        }

        const namaKosEl = document.getElementById('namaKos');
        const alamatKosEl = document.getElementById('alamatKos');
        const deskripsiKosEl = document.getElementById('deskripsiKos');
        const photoInput = document.getElementById('kosPhotoInput');
        const errorBanner = document.getElementById('profilErrorBanner');

        const namaVal = (namaKosEl?.value || '').trim();
        const alamatVal = (alamatKosEl?.value || '').trim();

        errorBanner.classList.add('hidden');
        errorBanner.textContent = '';

        if (!namaVal) {
            errorBanner.textContent = 'Nama Kos wajib diisi sebelum menyimpan perubahan.';
            errorBanner.classList.remove('hidden');
            namaKosEl.focus();
            return;
        }
        if (!alamatVal) {
            errorBanner.textContent = 'Alamat Lengkap wajib diisi sebelum menyimpan perubahan.';
            errorBanner.classList.remove('hidden');
            alamatKosEl.focus();
            return;
        }

        const btn = document.getElementById('saveAllBtn');
        const icon = document.getElementById('saveBtnIcon');
        const spinner = document.getElementById('saveBtnSpinner');
        const text = document.getElementById('saveBtnText');

        btn.disabled = true;
        icon.classList.add('hidden');
        spinner.classList.remove('hidden');
        text.textContent = 'Menyimpan perubahan...';

        const formData = new FormData();
        formData.append('nama_kos', namaVal);
        formData.append('alamat', alamatVal);
        formData.append('deskripsi', (deskripsiKosEl?.value || '').trim());
        formData.append('remove_gambar', removePhotoFlag ? '1' : '0');

        const latVal = (document.getElementById('latitudeKos')?.value || '').trim();
        const lngVal = (document.getElementById('longitudeKos')?.value || '').trim();
        const linkMapsVal = (document.getElementById('linkMapsInput')?.value || '').trim();
        if (latVal !== '' && lngVal !== '') {
            formData.append('latitude', latVal);
            formData.append('longitude', lngVal);
        }
        formData.append('link_maps', linkMapsVal);
        formData.append('biaya_layanan', (document.getElementById('biayaLayananInput')?.value || '0').trim());
        formData.append('deposit_kamar', (document.getElementById('depositKamarInput')?.value || '0').trim());
        formData.append('nama_bank', (document.getElementById('namaBankInput')?.value || '').trim());
        formData.append('no_rekening', (document.getElementById('noRekeningInput')?.value || '').trim());
        formData.append('atas_nama_rekening', (document.getElementById('atasNamaInput')?.value || '').trim());
        formData.append('remove_qris', removeQrisFlag ? '1' : '0');

        const qrisInput = document.getElementById('qrisImageInput');
        if (qrisInput?.files && qrisInput.files[0]) {
            formData.append('qris_image', qrisInput.files[0]);
        }

        if (photoInput?.files && photoInput.files[0]) {
            formData.append('gambar', photoInput.files[0]);
        }

        facilities.forEach((f) => formData.append('fasilitas[]', f));
        rules.forEach((r) => formData.append('peraturan[]', r));
        durations.forEach((d, idx) => {
            formData.append(`durasi_sewa[${idx}][jumlah_bulan]`, d.jumlah_bulan);
            formData.append(`durasi_sewa[${idx}][diskon_persen]`, d.diskon_persen ?? 0);
            formData.append(`durasi_sewa[${idx}][badge]`, d.badge ?? '');
            formData.append(`durasi_sewa[${idx}][is_favorit]`, d.is_favorit ? '1' : '0');
        });

        const minDelay = new Promise((resolve) => setTimeout(resolve, 650));

        try {
            const [response] = await Promise.all([
                fetch('{{ route('admin.profil.update') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: formData,
                }),
                minDelay,
            ]);

            const data = await response.json();

            if (!response.ok) {
                const firstError = data?.errors
                    ? Object.values(data.errors).flat()[0]
                    : (data?.message || 'Gagal menyimpan perubahan.');
                errorBanner.textContent = firstError;
                errorBanner.classList.remove('hidden');
                notifyUser(firstError);
                return;
            }

            // Update status badge to Tampil di Katalog Publik
            const badge = document.getElementById('catalogStatusBadge');
            const dot = document.getElementById('catalogStatusDot');
            const badgeText = document.getElementById('catalogStatusText');
            if (badge && dot && badgeText) {
                badge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 border border-emerald-200/80 text-emerald-700';
                dot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500';
                badgeText.textContent = 'Tampil di Katalog Publik';
            }

            // Update sidebar Kos name immediately
            const sidebarName = document.getElementById('sidebarKosName');
            if (sidebarName && data?.kos?.nama_kos) {
                sidebarName.textContent = data.kos.nama_kos;
            }

            removePhotoFlag = false;
            notifyUser(data.message || 'Semua perubahan berhasil disimpan!');
        } catch (err) {
            errorBanner.textContent = 'Terjadi kesalahan jaringan saat menyimpan perubahan.';
            errorBanner.classList.remove('hidden');
            notifyUser('Gagal menyimpan perubahan.');
        } finally {
            btn.disabled = false;
            icon.classList.remove('hidden');
            spinner.classList.add('hidden');
            text.textContent = 'Simpan Semua Perubahan';
        }
    }

    function renderDurations() {
        const container = document.getElementById('durationList');
        document.getElementById('durationCountBadge').textContent = `${durations.length} Paket`;

        if (durations.length === 0) {
            container.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/50 px-4 py-5 text-center">
                    <p class="text-[12px] font-medium text-slate-500">Belum ada paket durasi sewa.</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tambahkan durasi (mis. 1, 3, 6, 12 bulan) &amp; diskonnya di atas.</p>
                </div>
            `;
            return;
        }

        durations.sort((a, b) => a.jumlah_bulan - b.jumlah_bulan);

        container.innerHTML = durations.map((d, idx) => `
            <div class="rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[13px] font-bold text-slate-900">${d.jumlah_bulan} Bulan</span>
                        ${d.diskon_persen > 0 ? `<span class="rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Diskon ${d.diskon_persen}%</span>` : '<span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">Reguler</span>'}
                        ${d.is_favorit ? '<span class="rounded-full bg-slate-900 px-2 py-0.5 text-[9.5px] font-bold text-white">Favorit</span>' : ''}
                    </div>
                    ${d.badge ? `<p class="text-[11px] text-slate-500 mt-0.5">Badge: ${escapeHtml(d.badge)}</p>` : ''}
                </div>
                <button type="button" onclick="deleteDuration(${idx})" title="Hapus" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors shrink-0">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </button>
            </div>
        `).join('');
    }

    function addDurationFromInput() {
        const bulanEl = document.getElementById('newDurBulan');
        const diskonEl = document.getElementById('newDurDiskon');
        const badgeEl = document.getElementById('newDurBadge');
        const favEl = document.getElementById('newDurFavorit');

        const bulan = parseInt(bulanEl.value, 10);
        const diskon = parseInt(diskonEl.value || '0', 10);
        if (!bulan || bulan < 1) {
            bulanEl.focus();
            return;
        }
        durations.push({
            jumlah_bulan: bulan,
            diskon_persen: isNaN(diskon) ? 0 : Math.min(90, Math.max(0, diskon)),
            badge: (badgeEl.value || '').trim(),
            is_favorit: Boolean(favEl.checked),
        });
        bulanEl.value = '';
        diskonEl.value = '';
        badgeEl.value = '';
        favEl.checked = false;
        renderDurations();
    }

    function deleteDuration(idx) {
        durations.splice(idx, 1);
        renderDurations();
    }

    renderFacilities();
    renderRules();
    renderDurations();
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    let kosMap = null;
    let kosMarker = null;

    function updateGoogleMapsLinks(lat, lng) {
        const gmapsLink = document.getElementById('openInGmapsLink');
        const iframe = document.getElementById('gmapsEmbedIframe');
        if (lat !== null && lng !== null && !isNaN(lat) && !isNaN(lng)) {
            const fixedLat = Number(lat).toFixed(6);
            const fixedLng = Number(lng).toFixed(6);
            if (gmapsLink) {
                gmapsLink.href = `https://www.google.com/maps?q=${fixedLat},${fixedLng}`;
                gmapsLink.classList.remove('hidden');
                gmapsLink.classList.add('inline-flex');
            }
            if (iframe) {
                iframe.src = `https://maps.google.com/maps?q=${fixedLat},${fixedLng}&z=17&output=embed`;
            }
        }
    }

    function setPinPosition(lat, lng, zoomLevel = 17) {
        const parsedLat = parseFloat(lat);
        const parsedLng = parseFloat(lng);
        if (isNaN(parsedLat) || isNaN(parsedLng)) return;

        document.getElementById('latitudeKos').value = parsedLat.toFixed(6);
        document.getElementById('longitudeKos').value = parsedLng.toFixed(6);

        if (kosMap) {
            if (!kosMarker) {
                kosMarker = L.marker([parsedLat, parsedLng], { draggable: true }).addTo(kosMap);
                kosMarker.on('dragend', function (ev) {
                    const pos = ev.target.getLatLng();
                    document.getElementById('latitudeKos').value = pos.lat.toFixed(6);
                    document.getElementById('longitudeKos').value = pos.lng.toFixed(6);
                    updateGoogleMapsLinks(pos.lat, pos.lng);
                });
            } else {
                kosMarker.setLatLng([parsedLat, parsedLng]);
            }
            kosMap.setView([parsedLat, parsedLng], zoomLevel);
        }

        updateGoogleMapsLinks(parsedLat, parsedLng);
    }

    function onManualCoordChange() {
        const lat = parseFloat(document.getElementById('latitudeKos').value);
        const lng = parseFloat(document.getElementById('longitudeKos').value);
        if (!isNaN(lat) && !isNaN(lng)) {
            setPinPosition(lat, lng, 17);
        }
    }

    function parseGoogleMapsInput(raw) {
        if (!raw) return;
        const text = raw.trim();

        // 1. Exact building pin in Google Maps URL (!3dLAT!4dLNG)
        const exactMatch = text.match(/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/);
        if (exactMatch) {
            setPinPosition(exactMatch[1], exactMatch[2], 18);
            notifyUser('Titik koordinat berhasil dibaca dari link Google Maps!');
            return;
        }

        // 2. Query param (?q=LAT,LNG or ll=LAT,LNG)
        const queryMatch = text.match(/[?&](?:q|ll|query|center)=(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
        if (queryMatch) {
            setPinPosition(queryMatch[1], queryMatch[2], 17);
            notifyUser('Titik koordinat berhasil dibaca dari link Google Maps!');
            return;
        }

        // 3. Camera center in Google Maps URL (@LAT,LNG)
        const atMatch = text.match(/@(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
        if (atMatch) {
            setPinPosition(atMatch[1], atMatch[2], 17);
            notifyUser('Titik koordinat berhasil dibaca dari link Google Maps!');
            return;
        }

        // 4. Direct "LAT, LNG" paste from right-click in Google Maps
        const pairMatch = text.match(/^\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\s*$/);
        if (pairMatch) {
            setPinPosition(pairMatch[1], pairMatch[2], 18);
            notifyUser('Koordinat Google Maps berhasil diterapkan!');
        }
    }

    async function geocodeFromAlamat() {
        const alamat = (document.getElementById('alamatKos')?.value || '').trim();
        if (!alamat) {
            notifyUser('Isi Alamat Lengkap terlebih dahulu untuk mencari titik di peta.');
            document.getElementById('alamatKos')?.focus();
            return;
        }
        notifyUser('Mencari lokasi alamat di peta...');
        try {
            const res = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(alamat));
            const items = await res.json();
            if (items && items.length > 0) {
                setPinPosition(items[0].lat, items[0].lon, 17);
                notifyUser('Titik ditemukan! Geser pin di peta agar tepat di posisi kos Anda.');
            } else {
                notifyUser('Alamat tidak ditemukan otomatis. Silakan klik/geser pin langsung di peta atau tempel link Google Maps.');
            }
        } catch (e) {
            notifyUser('Gagal mencari alamat otomatis. Silakan klik langsung di peta.');
        }
    }

    async function fallbackIpLocation() {
        try {
            const res = await fetch('https://ipapi.co/json/');
            const data = await res.json();
            if (data && data.latitude && data.longitude) {
                setPinPosition(data.latitude, data.longitude, 15);
                notifyUser('Lokasi perkiraan diterapkan dari jaringan Anda. Sesuaikan koordinat bila perlu.');
                return true;
            }
        } catch (e) {}
        return false;
    }

    function useCurrentGps() {
        if (!navigator.geolocation) {
            fallbackIpLocation().then((ok) => {
                if (!ok) notifyUser('Browser Anda tidak mendukung fitur GPS.');
            });
            return;
        }
        notifyUser('Mengambil lokasi Anda...');
        navigator.geolocation.getCurrentPosition(
            function (pos) {
                setPinPosition(pos.coords.latitude, pos.coords.longitude, 18);
                notifyUser('Lokasi berhasil diterapkan ke Google Maps!');
            },
            async function () {
                const ok = await fallbackIpLocation();
                if (!ok) {
                    notifyUser('Izin lokasi ditolak atau GPS tidak tersedia. Silakan tempel link Google Maps atau cari dari alamat.');
                }
            },
            { enableHighAccuracy: false, timeout: 10000, maximumAge: 60000 }
        );
    }

    function switchMapTab(mode) {
        const pinWrap = document.getElementById('pinPickerWrapper');
        const gmapsWrap = document.getElementById('gmapsPreviewWrapper');
        const btnPin = document.getElementById('btnModePin');
        const btnGmaps = document.getElementById('btnModeGmaps');
        const lat = document.getElementById('latitudeKos').value;
        const lng = document.getElementById('longitudeKos').value;
        const alamat = (document.getElementById('alamatKos')?.value || '').trim();

        if (mode === 'gmaps') {
            pinWrap.classList.add('hidden');
            gmapsWrap.classList.remove('hidden');
            btnGmaps.className = 'rounded-lg bg-[#0B1220] px-2.5 py-1 text-white transition';
            btnPin.className = 'rounded-lg px-2.5 py-1 text-slate-600 hover:text-slate-900 transition';

            const q = (lat && lng) ? `${lat},${lng}` : (alamat || 'Indonesia');
            document.getElementById('gmapsEmbedIframe').src = `https://maps.google.com/maps?q=${encodeURIComponent(q)}&z=17&output=embed`;
        } else {
            gmapsWrap.classList.add('hidden');
            pinWrap.classList.remove('hidden');
            btnPin.className = 'rounded-lg bg-[#0B1220] px-2.5 py-1 text-white transition';
            btnGmaps.className = 'rounded-lg px-2.5 py-1 text-slate-600 hover:text-slate-900 transition';
            if (kosMap) {
                setTimeout(() => kosMap.invalidateSize(), 60);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof L === 'undefined') return;

        const savedLat = @json($initialLat);
        const savedLng = @json($initialLng);
        const startCenter = (savedLat !== null && savedLng !== null) ? [savedLat, savedLng] : [-6.9175, 107.6191];
        const startZoom = (savedLat !== null && savedLng !== null) ? 17 : 12;

        kosMap = L.map('kosPickerMap').setView(startCenter, startZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(kosMap);

        if (savedLat !== null && savedLng !== null) {
            setPinPosition(savedLat, savedLng, 17);
        }

        kosMap.on('click', function (e) {
            setPinPosition(e.latlng.lat, e.latlng.lng, kosMap.getZoom() < 16 ? 17 : kosMap.getZoom());
        });
    });
</script>
@endpush
