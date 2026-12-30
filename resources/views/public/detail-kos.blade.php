@extends('layouts.public')

@php
    $namaKos = $kos->nama_kos ?? 'Kos Melati Residence — Tipe Eksekutif';
    $alamatKos = $kos->alamat ?? 'Jl. Talagasari No. 25, Kawali, Ciamis, Jawa Barat';
    $pengelolaNama = $kos?->adminKos?->nama ?? 'Bapak Hendra';
    $fotoUtama = ($kos && $kos->gambar)
        ? url('media/' . $kos->gambar)
        : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1200&q=80';
    $idProperti = $kos ? '#KM-' . str_pad((string) $kos->id_kos, 4, '0', STR_PAD_LEFT) : '#KM-9482';
    $dbFasilitas = $kos?->fasilitas ?? collect();
    $dbPeraturan = $kos?->peraturan ?? collect();
    $dbKamar = $kos ? $kos->kamar->where('status', 'tersedia')->values() : collect();
    $durasiList = ($kos && $kos->durasiSewa->isNotEmpty())
        ? $kos->durasiSewa->map(fn($d) => [
            'bulan' => $d->jumlah_bulan,
            'label' => $d->label . ($d->diskon_persen > 0 ? " (-{$d->diskon_persen}%)" : ''),
            'diskon' => $d->diskon_persen / 100,
        ])->values()
        : collect([
            ['bulan' => 1, 'label' => '1 Bulan', 'diskon' => 0],
            ['bulan' => 6, 'label' => '6 Bulan', 'diskon' => 0],
            ['bulan' => 12, 'label' => '1 Thn (-10%)', 'diskon' => 0.1],
        ]);

    $galleryPhotos = collect();
    if ($kos && $kos->gambar) {
        $galleryPhotos->push(['url' => url('media/' . $kos->gambar), 'caption' => 'Foto Utama ' . $namaKos]);
    }
    if ($kos) {
        foreach ($kos->kamar as $roomItem) {
            foreach ($roomItem->fotoKamar as $idxFoto => $fk) {
                $galleryPhotos->push([
                    'url' => url('media/' . $fk->path_foto),
                    'caption' => $roomItem->nama_kamar . ' (Foto ' . ($idxFoto + 1) . ')',
                ]);
            }
        }
    }
    if ($galleryPhotos->isEmpty()) {
        $galleryPhotos->push(['url' => $fotoUtama, 'caption' => 'Foto Utama Kos']);
    }

    $photo1 = $galleryPhotos->get(0)['url'] ?? $fotoUtama;
    $caption1 = $galleryPhotos->get(0)['caption'] ?? 'Foto Utama Kos';
    $photo2 = $galleryPhotos->get(1)['url'] ?? $photo1;
    $caption2 = $galleryPhotos->get(1)['caption'] ?? 'Foto Kamar & Fasilitas';
    $photo3 = $galleryPhotos->get(2)['url'] ?? $photo1;
    $caption3 = $galleryPhotos->get(2)['caption'] ?? 'Area Kos';

    $hasExactCoords = $kos && $kos->latitude !== null && $kos->longitude !== null;
    $gmapsQuery = $hasExactCoords
        ? ($kos->latitude . ',' . $kos->longitude)
        : $alamatKos;
    $gmapsEmbedUrl = 'https://maps.google.com/maps?q=' . urlencode($gmapsQuery) . '&z=17&output=embed';
    $gmapsExternalUrl = ($kos && $kos->link_maps && str_starts_with($kos->link_maps, 'http'))
        ? $kos->link_maps
        : ('https://www.google.com/maps?q=' . urlencode($gmapsQuery));
@endphp

@section('title', $namaKos . ' | KosinAja')

@section('content')
    @include('public.partials.navbar')

    <main class="mx-auto max-w-[1200px] px-4 pt-24 pb-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('public.landing') }}" class="transition hover:text-slate-900">Beranda</a>
            <span class="text-slate-300">&rsaquo;</span>
            <a href="{{ route('public.landing') }}#cari-kos" class="transition hover:text-slate-900">Cari Kos</a>
            <span class="text-slate-300">&rsaquo;</span>
            <span class="font-semibold text-slate-900">{{ $namaKos }}</span>
        </nav>

        {{-- Badges --}}
        <div class="mb-2.5 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-600">
                Kos Campur
            </span>
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Terverifikasi
            </span>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">
                ID Properti: {{ $idProperti }}
            </span>
        </div>

        {{-- Title --}}
        <div class="mb-4">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                {{ $namaKos }}
            </h1>
            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600">
                <a href="#ulasan-kos" class="inline-flex items-center gap-1 font-semibold text-slate-900 hover:text-amber-600 transition">
                    <svg class="h-3.5 w-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    @if (($ulasanCount ?? 0) > 0)
                        {{ number_format((float) $ratingAvg, 1) }} <span class="font-normal text-slate-500">({{ $ulasanCount }} ulasan)</span>
                    @else
                        Baru <span class="font-normal text-slate-500">(Belum ada ulasan)</span>
                    @endif
                </a>
                <span class="text-slate-300">&bull;</span>
                <span class="inline-flex items-center gap-1 text-slate-600">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ $alamatKos }}
                </span>
            </div>
        </div>

        {{-- Clean Single Hero Photo (klik untuk lihat semua foto di lightbox) --}}
        <section class="mb-6">
            <div onclick="openGalleryModal(0)" class="group relative h-[220px] sm:h-[300px] lg:h-[340px] w-full cursor-pointer overflow-hidden rounded-2xl bg-slate-200 shadow-xs">
                <img src="{{ $photo1 }}" alt="{{ $caption1 }}" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/60 to-transparent"></div>
                <span class="absolute bottom-3.5 left-4 text-xs font-semibold text-white/95 drop-shadow-sm">
                    {{ $caption1 }}
                </span>
                <button type="button" onclick="event.stopPropagation(); openGalleryModal(0)" class="absolute right-3.5 bottom-3.5 inline-flex items-center gap-1.5 rounded-xl bg-white/95 px-3.5 py-2 text-[11.5px] font-bold text-slate-900 shadow-md backdrop-blur-xs transition hover:bg-white cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>
                    </svg>
                    Lihat Foto ({{ $galleryPhotos->count() }})
                </button>
            </div>
        </section>

        {{-- Main 2-Column Content --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left Column (ordered by frequency of use) --}}
            <div class="flex flex-col gap-5 lg:col-span-8">
                {{-- Host & Tentang Properti --}}
                <section class="order-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-sm font-bold text-slate-900">Dikelola oleh {{ $pengelolaNama }}</h2>
                                <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Mitra Terverifikasi</span>
                            </div>
                            <p class="mt-0.5 flex items-center gap-1.5 text-xs text-slate-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Pengelola Kos Resmi KosinAja
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-[15px] font-bold text-slate-900">Tentang Properti</h3>
                        @if ($kos && $kos->deskripsi)
                            <p class="mt-2.5 text-[13px] leading-relaxed text-slate-600">
                                {{ $kos->deskripsi }}
                            </p>
                        @else
                            <p class="mt-2.5 text-[13px] leading-relaxed text-slate-600">
                                {{ $namaKos }} menawarkan hunian kos yang tenang, bersih, dan nyaman di lokasi strategis ({{ $alamatKos }}).
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-600 shadow-xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-slate-400">Waktu Check-in</p>
                                <p class="text-xs font-bold text-slate-900">Mulai 14:00 WIB</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50/70 px-4 py-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-600 shadow-xs">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-slate-400">Waktu Check-out</p>
                                <p class="text-xs font-bold text-slate-900">Maksimal 12:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Fasilitas Kos & Kamar --}}
                <section class="order-2 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-[15px] font-bold text-slate-900">Fasilitas Kos &amp; Kamar</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Lengkap dan terawat secara berkala oleh staf internal</p>
                        </div>
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-50 text-slate-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                    </div>

                    @if ($dbFasilitas->isNotEmpty())
                        <div class="mt-5 rounded-xl border border-slate-100 bg-slate-50/50 p-4">
                            <h4 class="text-xs font-bold text-slate-900">Daftar Fasilitas Kos</h4>
                            <ul class="mt-3 grid grid-cols-1 gap-2.5 text-xs text-slate-600 sm:grid-cols-2">
                                @foreach ($dbFasilitas as $fas)
                                    <li class="flex items-center gap-2.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                        {{ $fas->nama_fasilitas }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p class="mt-4 text-xs text-slate-500">Pengelola belum menambahkan daftar rincian fasilitas.</p>
                    @endif
                </section>

                {{-- Peraturan & Ketertiban Kos --}}
                <section class="order-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <h3 class="text-[15px] font-bold text-slate-900">Peraturan &amp; Ketertiban Kos</h3>
                    @if ($dbPeraturan->isNotEmpty())
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            @foreach ($dbPeraturan as $per)
                                <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3.5 text-xs text-slate-600">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-blue-500 shadow-xs">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </span>
                                    <p class="leading-relaxed">{{ $per->nama_peraturan }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-xs text-slate-500">Pengelola belum menambahkan peraturan khusus.</p>
                    @endif
                </section>

                {{-- Pilihan Tipe Kamar Tersedia --}}
                <section class="order-1 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-[15px] font-bold text-slate-900">Pilihan Tipe Kamar Tersedia</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Pilih tipe yang sesuai dengan kebutuhan anggaran Anda</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600">{{ $dbKamar->count() }} Kamar Tersedia</span>
                    </div>

                    <div class="mt-4 space-y-3" id="roomTypeList">
                        @forelse ($dbKamar as $idx => $km)
                            @php
                                $roomPhotos = $km->fotoKamar->map(fn($f, $i) => [
                                    'url' => url('media/' . $f->path_foto),
                                    'caption' => $km->nama_kamar . ' (Foto ' . ($i + 1) . ')',
                                ])->values();
                                $roomThumb = $roomPhotos->isNotEmpty() ? $roomPhotos->first()['url'] : $fotoUtama;
                            @endphp
                            <div data-room-card data-room-id="{{ $km->id_kamar }}" data-name="{{ $km->nama_kamar }}" data-price="{{ (int) $km->harga }}" class="flex flex-col justify-between gap-4 rounded-2xl {{ $idx === 0 ? 'border-2 border-blue-600 bg-blue-50/20' : 'border border-slate-200 bg-white hover:border-slate-300' }} p-3.5 transition sm:flex-row sm:items-center">
                                <div class="flex items-center gap-3.5">
                                    <div onclick='openCustomGallery(@json($roomPhotos->isNotEmpty() ? $roomPhotos : [["url" => $roomThumb, "caption" => $km->nama_kamar]]))' class="cursor-pointer relative h-20 w-24 shrink-0 rounded-xl overflow-hidden bg-slate-100">
                                        <img src="{{ $roomThumb }}" alt="{{ $km->nama_kamar }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition hover:scale-105">
                                        @if ($roomPhotos->count() > 1)
                                            <span class="absolute bottom-1.5 right-1.5 rounded-md bg-slate-900/80 px-1.5 py-0.5 text-[9.5px] font-bold text-white">
                                                {{ $roomPhotos->count() }} Foto
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="text-sm font-bold text-slate-900">{{ $km->nama_kamar }}</h4>
                                            <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Tersedia</span>
                                        </div>
                                        <p class="mt-1 text-[11px] text-slate-500">
                                            Kapasitas {{ $km->kapasitas }} Orang
                                            @if ($roomPhotos->count() > 1)
                                                &bull; <button type="button" onclick='openCustomGallery(@json($roomPhotos))' class="font-semibold text-blue-600 hover:underline">Lihat {{ $roomPhotos->count() }} Foto Kamar</button>
                                            @endif
                                        </p>
                                        <p class="mt-2 text-sm font-extrabold text-slate-900">
                                            Rp {{ number_format($km->harga, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ bulan</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <a href="{{ route('public.detail-kamar', $km->id_kamar) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50">
                                        Detail Kamar
                                    </a>
                                    <button type="button" data-select-room class="{{ $idx === 0 ? 'inline-flex shrink-0 items-center justify-center gap-1 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-blue-700' : 'inline-flex shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50' }}">
                                        {!! $idx === 0 ? '&check; Terpilih' : 'Pilih Kamar' !!}
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-6 text-center text-xs text-slate-500">
                                Pengelola kos belum menambahkan unit kamar yang tersedia.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Lokasi & Titik Penting --}}
                <section class="order-3 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-[15px] font-bold text-slate-900">Lokasi &amp; Titik Google Maps</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $alamatKos }}</p>
                        </div>
                        <a href="{{ $gmapsExternalUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:underline shrink-0">
                            Buka Google Maps
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>

                    <div class="relative mt-4 h-64 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                        <iframe
                            title="Peta Lokasi {{ $namaKos }}"
                            src="{{ $gmapsEmbedUrl }}"
                            class="h-full w-full border-0"
                            allowfullscreen
                            loading="lazy">
                        </iframe>
                    </div>

                    <div id="nearbyPlacesGrid" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @if ($kos?->latitude && $kos?->longitude)
                            <div class="col-span-full rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-center text-xs text-slate-500">
                                Memuat tempat terdekat &amp; populer...
                            </div>
                        @else
                            <div class="col-span-full rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-center text-xs text-slate-500">
                                Koordinat lokasi kos belum diatur oleh pemilik kos.
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Ulasan & Rating Penghuni Kos --}}
                <section id="ulasan-kos" class="order-6 rounded-2xl border border-slate-200/80 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-[15px] font-bold text-slate-900">Ulasan &amp; Rating Penghuni</h3>
                            <p class="mt-0.5 text-xs text-slate-500">Hanya penghuni yang terdaftar di {{ $namaKos }} yang dapat memberikan ulasan.</p>
                        </div>
                        <div class="flex items-center gap-2 rounded-2xl bg-amber-50 border border-amber-200/80 px-4 py-2">
                            <svg class="h-5 w-5 fill-amber-400 text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <div class="leading-tight">
                                <span class="text-base font-extrabold text-slate-900">{{ number_format((float) ($ratingAvg ?? 0), 1) }}</span>
                                <span class="text-[11px] font-semibold text-slate-500"> / 5 ({{ $ulasanCount ?? 0 }} ulasan)</span>
                            </div>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-semibold text-emerald-700">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-xs font-semibold text-rose-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Info: Form ulasan ada di Portal Penghuni --}}
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50 px-4 py-3 text-xs text-slate-600 flex flex-wrap items-center justify-between gap-2">
                        <span>Ulasan ditulis oleh penghuni resmi melalui menu <strong>Informasi Kamar</strong> di Portal Penghuni.</span>
                        @if (!empty($canReview))
                            <a href="{{ route('penghuni.informasi-kamar') }}#ulasan-saya" class="font-bold text-blue-600 hover:underline">Tulis / Edit Ulasan &rarr;</a>
                        @elseif (!\Illuminate\Support\Facades\Auth::guard('penghuni')->check())
                            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk Portal Penghuni &rarr;</a>
                        @endif
                    </div>

                    {{-- Daftar Ulasan --}}
                    <div class="space-y-3">
                        @forelse ($ulasanList ?? [] as $ulasan)
                            @php
                                $namaP = $ulasan->penghuni?->nama ?? 'Penghuni';
                                $inisialP = strtoupper(substr($namaP, 0, 1));
                            @endphp
                            <article class="rounded-xl border border-slate-100 bg-slate-50/60 p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">{{ $inisialP }}</span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $namaP }}</p>
                                            <p class="text-[10.5px] text-slate-400">{{ $ulasan->created_at?->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-0.5 shrink-0" aria-label="{{ $ulasan->rating }} dari 5 bintang">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="h-3.5 w-3.5 {{ $i <= (int) $ulasan->rating ? 'fill-amber-400 text-amber-400' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mt-2.5 text-xs leading-relaxed text-slate-700">{{ $ulasan->komentar }}</p>
                            </article>
                        @empty
                            <p class="py-6 text-center text-xs text-slate-400">Belum ada ulasan untuk kos ini. Jadilah penghuni pertama yang memberi rating!</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Right Column (Sticky Booking Summary) --}}
            <aside class="space-y-4 lg:sticky lg:top-20 lg:col-span-4">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">FORMULIR SEWA</p>
                            <h3 class="mt-0.5 text-base font-extrabold text-slate-900">Ringkasan Penyewaan</h3>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                            &bull; Booking Instan
                        </span>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <div>
                            <label for="selectedRoomSelect" class="mb-1.5 block text-[11px] font-semibold text-slate-600">Tipe Kamar Pilihan :</label>
                            <select id="selectedRoomSelect" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                                @forelse ($dbKamar as $idx => $km)
                                    <option value="{{ (int) $km->harga }}" data-room-id="{{ $km->id_kamar }}" @selected($idx === 0)>{{ $km->nama_kamar }} — Rp {{ number_format($km->harga, 0, ',', '.') }}/bln</option>
                                @empty
                                    <option value="0" data-room-id="" selected>Belum ada kamar tersedia</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label for="startDateInput" class="mb-1.5 block text-[11px] font-semibold text-slate-600">Tanggal Mulai Ngekos</label>
                            <input id="startDateInput" type="date" value="2026-12-15" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <span class="mb-1.5 block text-[11px] font-semibold text-slate-600">Durasi Sewa</span>
                            <div class="grid grid-cols-3 gap-1.5" id="durationTabs">
                                @foreach ($durasiList as $dIdx => $dur)
                                    <button type="button" data-months="{{ $dur['bulan'] }}" data-discount="{{ $dur['diskon'] }}" class="{{ $dIdx === 0 ? 'rounded-xl bg-slate-900 py-2 text-[11px] font-bold text-white transition' : 'rounded-xl border border-slate-200 bg-white py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50' }}">{{ $dur['label'] }}</button>
                                @endforeach
                            </div>
                        </div>

                        @php
                            $biayaLayananKos = (int) ($kos?->biaya_layanan ?? 25000);
                            $depositKamarKos = (int) ($kos?->deposit_kamar ?? 250000);
                        @endphp
                        <div class="space-y-2 border-t border-slate-100 pt-3.5 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span id="rentLabel">Harga Sewa Kamar (1 Bulan)</span>
                                <span id="rentAmount" class="font-semibold text-slate-900">Rp 1.450.000</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Biaya Layanan &amp; Pemeliharaan</span>
                                <span class="font-semibold text-slate-900">Rp {{ number_format($biayaLayananKos, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Deposit Kamar <span class="font-semibold text-emerald-600">(Refundable)</span></span>
                                <span class="font-semibold text-slate-900">Rp {{ number_format($depositKamarKos, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex items-end justify-between border-t border-slate-100 pt-3.5">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Total Pembayaran Pertama</p>
                                <p class="text-[10px] font-semibold text-emerald-600">Bisa cicil via VA / E-Wallet</p>
                            </div>
                            <p id="totalAmount" class="text-lg font-extrabold tracking-tight text-slate-900">Rp 1.725.000</p>
                        </div>

                        <a id="btnAjukanSewaKos" href="{{ route('public.booking-kamar', $dbKamar->first()?->id_kamar) }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3.5 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800">
                            <span>Ajukan Sewa Kamar</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>

                        <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/70 p-3 text-[11px] leading-relaxed text-emerald-800">
                            Bebas biaya pembatalan hingga 48 jam sebelum tanggal masuk. Uang sewa dijamin aman di rekening penampung resmi Kosin Aja.
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    @include('public.partials.footer')

    {{-- Lightbox Modal Galeri Foto Kos & Kamar --}}
    <div id="galleryLightboxModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4 backdrop-blur-xs">
        <div class="relative w-full max-w-3xl rounded-2xl bg-slate-900 p-4 text-white shadow-2xl border border-white/10">
            <div class="flex items-center justify-between gap-3 pb-3">
                <p id="galleryModalCaption" class="text-xs font-bold text-slate-200 truncate">Foto Kos</p>
                <div class="flex items-center gap-2">
                    <span id="galleryModalCounter" class="text-[11px] font-semibold text-slate-400">1 / 1</span>
                    <button type="button" onclick="closeGalleryModal()" class="flex h-7 w-7 items-center justify-center rounded-full bg-white/10 text-sm font-bold text-white hover:bg-white/20">&times;</button>
                </div>
            </div>
            <div class="relative flex h-[340px] sm:h-[440px] items-center justify-center overflow-hidden rounded-xl bg-black/60">
                <img id="galleryModalImg" src="" alt="Preview Foto" class="max-h-full max-w-full object-contain">
                <button type="button" onclick="stepGallery(-1)" class="absolute left-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur-xs hover:bg-white/30">&lsaquo;</button>
                <button type="button" onclick="stepGallery(1)" class="absolute right-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white backdrop-blur-xs hover:bg-white/30">&rsaquo;</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@if ($kos?->latitude && $kos?->longitude)
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const grid = document.getElementById('nearbyPlacesGrid');
    if (!grid) return;

    const lat = {{ (float) $kos->latitude }};
    const lng = {{ (float) $kos->longitude }};
    const cacheKey = `kosin_nearby_v4_${lat.toFixed(4)}_${lng.toFixed(4)}`;

    function haversineMeters(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const toRad = (deg) => (deg * Math.PI) / 180;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);
        const a = Math.sin(dLat / 2) ** 2 +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLon / 2) ** 2;
        return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function formatKm(meters) {
        const km = meters / 1000;
        return km < 1 ? `${km.toFixed(2)} km` : `${km.toFixed(1)} km`;
    }

    function detectCategory(title) {
        const t = String(title || '').toLowerCase();
        if (/(universitas|institut|politeknik|akademi|sekolah tinggi|kampus|stikes|telkom university|\buin\b|\bitb\b|\bunpad\b)/i.test(t)) {
            return { label: 'Universitas / Kampus', priority: 1 };
        }
        if (/(^|\s)(sma|smk|smp|sdn|sd|ma|mts|mi|madrasah|sekolah|pesantren)(\s|$)/i.test(t)) {
            return { label: 'Sekolah', priority: 2 };
        }
        if (/(stasiun|terminal|bandara|pelabuhan|halte)/i.test(t)) {
            return { label: 'Transportasi', priority: 2 };
        }
        if (/(rumah sakit|\brs\b|\brsud\b|klinik|puskesmas)/i.test(t)) {
            return { label: 'Kesehatan', priority: 3 };
        }
        if (/(masjid|gereja|pura|vihara|klenteng)/i.test(t)) {
            return { label: 'Tempat Ibadah', priority: 4 };
        }
        if (/(mall|plaza|pasar|alun-alun|taman|museum|stadion|wisata|gedung)/i.test(t)) {
            return { label: 'Tempat Populer', priority: 3 };
        }
        return { label: 'Area Terdekat', priority: 5 };
    }

    function renderPlaces(places) {
        if (!Array.isArray(places) || places.length === 0) {
            grid.innerHTML = `
                <div class="col-span-full rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-center text-xs text-slate-500">
                    Belum ada data tempat penting/populer di sekitar koordinat ini.
                </div>
            `;
            return;
        }

        const enriched = places.map((p) => {
            const cat = detectCategory(p.title);
            return { ...p, label: cat.label, priority: cat.priority };
        });

        enriched.sort((a, b) => (a.priority - b.priority) || (a.dist - b.dist));

        const picked = [];
        const perLabelCount = {};
        for (const item of enriched) {
            const maxForLabel = item.label === 'Universitas / Kampus' ? 2 : 1;
            const currentCount = perLabelCount[item.label] || 0;
            if (currentCount < maxForLabel) {
                picked.push(item);
                perLabelCount[item.label] = currentCount + 1;
            }
            if (picked.length >= 6) break;
        }

        if (picked.length < 6) {
            for (const item of enriched) {
                if (!picked.includes(item)) {
                    picked.push(item);
                }
                if (picked.length >= 6) break;
            }
        }

        grid.innerHTML = picked.map((p) => {
            const minutes = Math.max(1, Math.round(p.dist / 400));
            const kmText = formatKm(p.dist);
            return `
                <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3" title="${escapeHtml(p.title)} (${kmText})">
                    <p class="text-xs font-bold text-slate-900">~${minutes} Menit &bull; ${kmText}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-slate-600 truncate">${escapeHtml(p.title)}</p>
                    <p class="text-[10px] text-slate-400">${escapeHtml(p.label)}</p>
                </div>
            `;
        }).join('');
    }

    try {
        const cached = sessionStorage.getItem(cacheKey);
        if (cached) {
            renderPlaces(JSON.parse(cached));
            return;
        }
    } catch (e) {}

    try {
        const photonQueries = ['universitas', 'stasiun', 'rumah sakit', 'mall'];
        const photonPromises = photonQueries.map((q) =>
            fetch(`https://photon.komoot.io/api/?q=${encodeURIComponent(q)}&lat=${lat}&lon=${lng}&limit=5`)
                .then((r) => r.json())
                .catch(() => ({ features: [] }))
        );
        const wikiPromise = fetch(`https://id.wikipedia.org/w/api.php?action=query&list=geosearch&gscoord=${lat}|${lng}&gsradius=10000&gslimit=30&format=json&origin=*`)
            .then((r) => r.json())
            .catch(() => ({ query: { geosearch: [] } }));

        const [wikiData, ...photonResults] = await Promise.all([wikiPromise, ...photonPromises]);

        const mapByTitle = new Map();

        for (const res of photonResults) {
            for (const f of (res?.features || [])) {
                const name = f?.properties?.name;
                const coords = f?.geometry?.coordinates;
                if (!name || !Array.isArray(coords) || coords.length < 2) continue;
                const dist = haversineMeters(lat, lng, coords[1], coords[0]);
                if (dist <= 30000 && !mapByTitle.has(name)) {
                    mapByTitle.set(name, { title: name, dist });
                }
            }
        }

        for (const item of (wikiData?.query?.geosearch || [])) {
            if (item?.title && !mapByTitle.has(item.title)) {
                mapByTitle.set(item.title, {
                    title: item.title,
                    dist: Number(item.dist || 500),
                });
            }
        }

        const places = Array.from(mapByTitle.values());

        if (places.length > 0) {
            try {
                sessionStorage.setItem(cacheKey, JSON.stringify(places));
            } catch (e) {}
            renderPlaces(places);
            return;
        }
    } catch (e) {}

    grid.innerHTML = `
        <div class="col-span-full rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-center text-xs text-slate-500">
            Tidak dapat memuat data tempat terdekat saat ini.
        </div>
    `;
});
</script>
@endif
<script>
const allKosPhotos = @json($galleryPhotos->values());
let activeGalleryList = allKosPhotos;
let activeGalleryIdx = 0;

function renderActiveGallerySlide() {
    if (!activeGalleryList || activeGalleryList.length === 0) return;
    const item = activeGalleryList[activeGalleryIdx] || activeGalleryList[0];
    document.getElementById('galleryModalImg').src = item.url;
    document.getElementById('galleryModalCaption').textContent = item.caption || 'Foto Kos';
    document.getElementById('galleryModalCounter').textContent = `${activeGalleryIdx + 1} / ${activeGalleryList.length}`;
}

function openGalleryModal(startIdx = 0) {
    activeGalleryList = allKosPhotos;
    activeGalleryIdx = startIdx;
    renderActiveGallerySlide();
    const m = document.getElementById('galleryLightboxModal');
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function openCustomGallery(photoList) {
    if (!photoList || photoList.length === 0) return;
    activeGalleryList = photoList;
    activeGalleryIdx = 0;
    renderActiveGallerySlide();
    const m = document.getElementById('galleryLightboxModal');
    m.classList.remove('hidden');
    m.classList.add('flex');
}

function stepGallery(delta) {
    if (!activeGalleryList || activeGalleryList.length === 0) return;
    activeGalleryIdx = (activeGalleryIdx + delta + activeGalleryList.length) % activeGalleryList.length;
    renderActiveGallerySlide();
}

function closeGalleryModal() {
    const m = document.getElementById('galleryLightboxModal');
    m.classList.add('hidden');
    m.classList.remove('flex');
}
document.addEventListener('DOMContentLoaded', function () {
    const roomSelect = document.getElementById('selectedRoomSelect');
    const roomCards = document.querySelectorAll('[data-room-card]');
    const durationBtns = document.querySelectorAll('#durationTabs button');
    const rentLabel = document.getElementById('rentLabel');
    const rentAmount = document.getElementById('rentAmount');
    const totalAmount = document.getElementById('totalAmount');

    let selectedMonths = {{ (int) ($durasiList->first()['bulan'] ?? 1) }};
    let selectedDiscount = {{ (float) ($durasiList->first()['diskon'] ?? 0) }};

    const formatRp = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

    const biayaLayananKos = {{ (int) ($kos?->biaya_layanan ?? 25000) }};
    const depositKamarKos = {{ (int) ($kos?->deposit_kamar ?? 250000) }};

    function recalculate() {
        const basePrice = Number(roomSelect.value || 0);
        const subtotal = basePrice * selectedMonths * (1 - selectedDiscount);
        const total = basePrice > 0 ? subtotal + biayaLayananKos + depositKamarKos : 0;
        rentLabel.textContent = `Harga Sewa Kamar (${selectedMonths} Bulan)`;
        rentAmount.textContent = formatRp(subtotal);
        totalAmount.textContent = formatRp(total);

        const ajukanBtn = document.getElementById('btnAjukanSewaKos');
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        const roomId = selectedOption?.getAttribute('data-room-id');
        const tanggal = encodeURIComponent(document.getElementById('startDateInput')?.value || '');
        if (ajukanBtn && roomId) {
            ajukanBtn.href = `{{ url('/booking-kamar') }}/${roomId}?tanggal=${tanggal}&durasi=${selectedMonths}`;
        }
    }

    roomCards.forEach((card) => {
        card.querySelector('[data-select-room]').addEventListener('click', () => {
            const targetId = card.dataset.roomId;
            for (let i = 0; i < roomSelect.options.length; i++) {
                if (roomSelect.options[i].getAttribute('data-room-id') === targetId) {
                    roomSelect.selectedIndex = i;
                    break;
                }
            }
            roomCards.forEach((c) => {
                const btn = c.querySelector('[data-select-room]');
                const active = c === card;
                c.classList.toggle('border-2', active);
                c.classList.toggle('border-blue-600', active);
                c.classList.toggle('bg-blue-50/20', active);
                c.classList.toggle('border', !active);
                c.classList.toggle('border-slate-200', !active);
                btn.className = active
                    ? 'inline-flex shrink-0 items-center justify-center gap-1 rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-blue-700'
                    : 'inline-flex shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50';
                btn.innerHTML = active ? '&check; Terpilih' : 'Pilih Kamar';
            });
            recalculate();
        });
    });

    roomSelect.addEventListener('change', recalculate);

    durationBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedMonths = Number(btn.dataset.months);
            selectedDiscount = Number(btn.dataset.discount);
            durationBtns.forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'rounded-xl bg-slate-900 py-2 text-[11px] font-bold text-white transition'
                    : 'rounded-xl border border-slate-200 bg-white py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50';
            });
            recalculate();
        });
    });

    recalculate();
});
</script>
@endpush
