<section id="cari-kos" data-nav-section="cari-kos" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
    <!-- Section Header -->
    <div data-reveal class="mx-auto max-w-2xl text-center">
        <p class="text-[11px] font-extrabold uppercase tracking-widest text-brand-600">
            Rekomendasi Pilihan
        </p>
        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
            Temukan Kos Sesuai Kebutuhanmu
        </h2>
        <p class="mt-3 text-xs text-slate-500 sm:text-sm">
            Pilihan kos terverifikasi dengan fasilitas lengkap dan akses strategis di berbagai kota.
        </p>
    </div>

    <!-- Floating Pill Search & Filter Bar -->
    <form id="filterKosForm" data-reveal style="--reveal-delay: 80ms;" class="mx-auto mt-9 max-w-4xl rounded-3xl border border-slate-200/80 bg-white p-3 shadow-soft transition-shadow focus-within:ring-2 focus-within:ring-brand-600/20 md:rounded-full md:px-6 md:py-3">
        <div class="grid grid-cols-1 items-center gap-3 md:grid-cols-12 md:gap-4">
            <!-- Field 1: Lokasi -->
            <div class="flex items-center gap-3 px-2 md:col-span-4">
                <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <div class="w-full">
                    <label for="filterLokasi" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Lokasi / Nama Kos
                    </label>
                    <input
                        id="filterLokasi"
                        type="text"
                        placeholder="Cari nama kos atau kota..."
                        class="mt-0.5 w-full rounded-md border border-slate-200 px-2.5 py-1 text-xs font-semibold text-navy-900 placeholder-slate-400 transition focus:border-brand-600 focus:outline-none"
                    >
                </div>
            </div>

            <!-- Field 2: Tipe Kos -->
            <div class="flex items-center gap-3 border-slate-100 px-2 md:col-span-3 md:border-l md:pl-4">
                <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 10h2m2 0h2M9 14h2m2 0h2" />
                </svg>
                <div class="w-full">
                    <label for="filterTipe" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Tipe Kos
                    </label>
                    <select
                        id="filterTipe"
                        class="mt-0.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-navy-900 focus:border-brand-600 focus:outline-none"
                    >
                        <option value="semua">Semua Tipe</option>
                        <option value="campur">Kos Campur</option>
                        <option value="putri">Kos Putri</option>
                        <option value="eksklusif">Kos Co-Living</option>
                    </select>
                </div>
            </div>

            <!-- Field 3: Rentang Harga -->
            <div class="flex items-center gap-3 border-slate-100 px-2 md:col-span-3 md:border-l md:pl-4">
                <svg class="h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <rect x="2" y="6" width="20" height="12" rx="2" />
                    <circle cx="12" cy="12" r="2.5" />
                </svg>
                <div class="w-full">
                    <label for="filterHarga" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Rentang Harga
                    </label>
                    <select
                        id="filterHarga"
                        class="mt-0.5 w-full rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-navy-900 focus:border-brand-600 focus:outline-none"
                    >
                        <option value="semua">Semua Harga</option>
                        <option value="hemat">&lt; Rp 1.600.000</option>
                        <option value="menengah">Rp 1.600.000 - 2.000.000</option>
                        <option value="premium">&gt; Rp 2.000.000</option>
                    </select>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="md:col-span-2 md:text-right">
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-navy-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <span>Cari Kos</span>
                </button>
            </div>
        </div>
    </form>

    <!-- Kos Listing Cards from Database -->
    <div id="kosGrid" class="mt-10 grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($kosList ?? [] as $kos)
            @php
                $hargaMin = $kos->kamar->min('harga') ?? 0;
                $sisaKamar = $kos->kamar->count();
            @endphp
            <article
                data-kos-card
                data-reveal
                style="--reveal-delay: 80ms;"
                data-lokasi="{{ strtolower($kos->nama_kos . ' ' . $kos->alamat) }}"
                data-tipe="campur"
                data-harga="{{ $hargaMin }}"
                class="group flex flex-col overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card transition duration-300 hover:-translate-y-1.5 hover:shadow-float"
            >
                <div class="relative overflow-hidden">
                    <img
                        src="{{ $kos->gambar ? url('media/' . $kos->gambar) : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80' }}"
                        alt="{{ $kos->nama_kos }}"
                        width="800"
                        height="520"
                        loading="lazy"
                        decoding="async"
                        class="aspect-[16/10.5] w-full object-cover transition duration-500 group-hover:scale-105"
                    >
                    <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                        <span class="rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600 shadow-sm">
                            Terverifikasi
                        </span>
                        <span class="rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-navy-900 shadow-sm">
                            {{ $sisaKamar > 0 ? "Sisa {$sisaKamar} Kamar" : 'Baru Terdaftar' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-6">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-navy-900 truncate">Dikelola {{ $kos->adminKos->nama ?? 'Mitra KosinAja' }}</span>
                        @php
                            $avgRating = isset($kos->ulasan_avg_rating) && $kos->ulasan_avg_rating !== null ? round((float) $kos->ulasan_avg_rating, 1) : 0;
                            $cntUlasan = (int) ($kos->ulasan_count ?? 0);
                        @endphp
                        @if ($cntUlasan > 0)
                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 text-[11px] font-bold text-amber-700">
                                <svg class="h-3.5 w-3.5 fill-amber-400 text-amber-400" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span>{{ number_format($avgRating, 1) }}</span>
                                <span class="font-medium text-amber-600/80">({{ $cntUlasan }})</span>
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-brand-600">
                                BARU
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-2.5 text-lg font-extrabold tracking-tight text-navy-900">
                        {{ $kos->nama_kos }}
                    </h3>
                    <p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
                        <svg class="h-3.5 w-3.5 shrink-0 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="truncate">{{ $kos->alamat }}</span>
                    </p>

                    @if ($kos->fasilitas->isNotEmpty())
                        <div class="mt-3.5 flex flex-wrap items-center gap-1.5 border-t border-slate-100 pt-3">
                            @foreach ($kos->fasilitas->take(3) as $fas)
                                <span class="rounded-lg bg-slate-50 border border-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                    {{ $fas->nama_fasilitas }}
                                </span>
                            @endforeach
                            @if ($kos->fasilitas->count() > 3)
                                <span class="text-[11px] font-semibold text-slate-400">+{{ $kos->fasilitas->count() - 3 }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="mt-auto pt-4">
                        <div class="flex items-end justify-between border-t border-slate-100 pt-4">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</span>
                                @if ($hargaMin > 0)
                                    <p class="mt-0.5 text-lg font-extrabold tracking-tight text-navy-900">
                                        Rp {{ number_format($hargaMin, 0, ',', '.') }}<span class="text-xs font-medium text-slate-400">/bln</span>
                                    </p>
                                @else
                                    <p class="mt-0.5 text-sm font-bold text-slate-600">
                                        Hubungi Pengelola
                                    </p>
                                @endif
                            </div>
                            <a
                                href="{{ route('public.detail-kos', $kos->id_kos) }}"
                                class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-1.5 pl-3.5 pr-1.5 text-[11px] font-bold text-white transition hover:bg-slate-800"
                            >
                                <span>Lihat Detail</span>
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <p class="text-sm font-bold text-slate-800">Belum ada data kos yang tersedia.</p>
                <p class="mt-1 text-xs text-slate-500">Data kos akan otomatis tampil di sini setelah disimpan melalui menu Profil &amp; Fasilitas Kos di portal Admin Kos.</p>
            </div>
        @endforelse
    </div>

    @if (isset($kosList) && count($kosList) > 0)
        <div id="emptyFilterState" class="mt-8 hidden rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <p class="text-sm font-bold text-slate-800">Tidak ada kos yang cocok dengan pencarian Anda.</p>
            <button type="button" id="resetFilterBtn" class="mt-3 rounded-full bg-navy-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">
                Reset Filter
            </button>
        </div>
    @endif
</section>
