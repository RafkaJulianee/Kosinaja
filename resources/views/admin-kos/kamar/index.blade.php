@extends('layouts.admin-kos')
@section('title', 'Mengelola Data Kamar - KosinAja Admin Kos')
@section('active_menu', 'kamar')

@php
    $kamarCollection = collect($kamarList ?? []);
    $totalKamar = $kamarCollection->count();
    $tersediaCount = $kamarCollection->where('status', 'tersedia')->count();
    $terisiCount = $kamarCollection->where('status', 'terisi')->count();
    $perbaikanCount = $kamarCollection->where('status', 'perbaikan')->count();
    $okupansi = $totalKamar > 0 ? round(($terisiCount / $totalKamar) * 100, 1) : 0;
@endphp

@section('content')
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Top Header Bar -->
            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.06em] text-slate-400 uppercase">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">DASHBOARD</a>
                            <span>&gt;</span>
                            <span class="text-slate-500">DATA KAMAR</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Mengelola Data Kamar
                        </h1>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <a href="{{ route('admin.kamar.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Tambah Kamar</span>
                    </a>
                </div>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 flex flex-wrap items-center justify-between gap-2">
                    <span>{{ session('error') }}</span>
                    <a href="{{ route('admin.langganan') }}" class="font-bold underline hover:opacity-80">Upgrade Paket &rarr;</a>
                </div>
            @endif

            @if (isset($kuotaKamar))
                @php
                    $pct = $kuotaKamar['batas_kamar'] > 0 ? min(100, (int) round(($kuotaKamar['terpakai'] / $kuotaKamar['batas_kamar']) * 100)) : 0;
                    $barColor = $kuotaKamar['penuh'] ? 'bg-rose-500' : ($pct >= 80 ? 'bg-amber-500' : 'bg-emerald-500');
                @endphp
                <div class="mb-5 rounded-2xl border {{ $kuotaKamar['penuh'] ? 'border-rose-200 bg-rose-50/70' : 'border-slate-200/80 bg-white' }} p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-slate-900">
                            <span>Kuota Kamar {{ $kuotaKamar['nama_paket'] }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] {{ $kuotaKamar['penuh'] ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $kuotaKamar['terpakai'] }} / {{ $kuotaKamar['batas_kamar'] }} Kamar
                            </span>
                        </div>
                        <div class="mt-2 h-2 w-full max-w-md rounded-full bg-slate-200/80 overflow-hidden">
                            <div class="h-full rounded-full {{ $barColor }} transition-all" style="width: {{ $pct }}%"></div>
                        </div>
                        <p class="mt-1.5 text-[11.5px] text-slate-500">
                            @if ($kuotaKamar['penuh'])
                                Batas kamar paket Anda sudah penuh. Upgrade paket untuk menambah kamar baru.
                            @else
                                Tersisa <strong>{{ $kuotaKamar['sisa'] }} slot kamar</strong> lagi sesuai paket Anda.
                            @endif
                        </p>
                    </div>
                    @if ($kuotaKamar['penuh'] || $pct >= 80)
                        <a href="{{ route('admin.langganan') }}" class="inline-flex shrink-0 items-center justify-center px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition">
                            Upgrade Paket &rarr;
                        </a>
                    @endif
                </div>
            @endif

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-400 uppercase">TOTAL UNIT KAMAR</span>
                        <svg class="w-4 h-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                    </div>
                    <div class="mt-2.5 text-[26px] font-bold leading-tight tracking-tight">{{ $totalKamar }} Kamar</div>
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium">
                            Okupansi {{ $okupansi }}%
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">KAMAR TERSEDIA</span>
                        <svg class="w-4 h-4 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 15.5 9.5"/></svg>
                    </div>
                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">{{ $tersediaCount }} Kamar</div>
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                            Siap Dibooking
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">KAMAR TERISI</span>
                        <svg class="w-4 h-4 text-blue-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </div>
                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">{{ $terisiCount }} Kamar</div>
                    <p class="mt-3.5 text-[11.5px] text-slate-500">Kontrak sewa aktif berjalan</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase">DALAM PERBAIKAN</span>
                        <svg class="w-4 h-4 text-rose-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    </div>
                    <div class="mt-2.5 text-[26px] font-bold text-slate-900 leading-tight tracking-tight">{{ $perbaikanCount }} Kamar</div>
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                            Maintenance
                        </span>
                    </div>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setRoomFilter('all')" data-filter="all" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua Kamar ({{ $totalKamar }})
                        </button>
                        <button type="button" onclick="setRoomFilter('tersedia')" data-filter="tersedia" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Tersedia ({{ $tersediaCount }})
                        </button>
                        <button type="button" onclick="setRoomFilter('terisi')" data-filter="terisi" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Terisi ({{ $terisiCount }})
                        </button>
                        <button type="button" onclick="setRoomFilter('perbaikan')" data-filter="perbaikan" class="room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Perbaikan ({{ $perbaikanCount }})
                        </button>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            id="roomSearchInput"
                            type="text"
                            oninput="filterRoomRows()"
                            placeholder="Cari nama kamar atau harga..."
                            class="w-full sm:w-[240px] pl-9 pr-3.5 py-1.5 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- Mobile Card List (1 Kamar = 1 Card) -->
                <div class="md:hidden p-3.5 space-y-3">
                    @forelse ($kamarCollection as $km)
                        @php
                            $photos = $km->fotoKamar;
                            $firstPhoto = $photos->first();
                        @endphp
                        <article data-room-row data-status="{{ $km->status }}" data-search="{{ strtolower($km->nama_kamar . ' ' . ($km->kos->nama_kos ?? '') . ' ' . $km->harga) }}" class="rounded-2xl border border-slate-200/90 bg-white p-3.5 shadow-[0_2px_10px_rgba(15,23,42,0.04)] space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="relative w-20 h-20 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 flex items-center justify-center">
                                    @if ($firstPhoto)
                                        <img src="{{ url('media/' . $firstPhoto->path_foto) }}" alt="{{ $km->nama_kamar }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                        @if ($photos->count() > 1)
                                            <span class="absolute bottom-1 right-1 rounded bg-slate-900/80 px-1.5 py-0.5 text-[9.5px] font-bold text-white">
                                                +{{ $photos->count() - 1 }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-[10.5px] font-medium text-slate-400">No Foto</span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-[14px] font-extrabold text-slate-900 truncate">{{ $km->nama_kamar }}</h3>
                                        @if ($km->status === 'tersedia')
                                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10.5px] font-bold">
                                                Tersedia
                                            </span>
                                        @elseif ($km->status === 'terisi')
                                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-600 text-[10.5px] font-bold">
                                                Terisi
                                            </span>
                                        @else
                                            <span class="shrink-0 inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-600 text-[10.5px] font-bold">
                                                Perbaikan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11.5px] text-slate-500 mt-0.5 truncate">{{ $km->kos->nama_kos ?? '-' }} &bull; {{ $km->kapasitas }} Orang &bull; {{ $photos->count() }} Foto</p>
                                    <p class="mt-2 text-[15px] font-extrabold text-slate-900 tabular-nums">
                                        Rp {{ number_format($km->harga, 0, ',', '.') }}
                                        <span class="text-[11px] font-medium text-slate-400">/ bulan</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100">
                                <a href="{{ route('admin.kamar.edit', $km->id_kamar) }}" class="flex-1 inline-flex items-center justify-center rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold py-2.5 transition">
                                    Edit Kamar
                                </a>
                                <form action="{{ route('admin.kamar.destroy', $km->id_kamar) }}" method="POST" onsubmit="return confirm('Hapus {{ $km->nama_kamar }} beserta semua fotonya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus Kamar" class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-xs font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="py-10 text-center">
                            <p class="text-[13.5px] font-semibold text-slate-700">Belum ada unit kamar ditambahkan.</p>
                            <a href="{{ route('admin.kamar.create') }}" class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] text-white text-xs font-semibold">
                                + Tambah Kamar Pertama
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Table (Desktop) -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[780px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">FOTO &amp; NAMA KAMAR</th>
                                <th class="py-3 px-4">KAPASITAS</th>
                                <th class="py-3 px-4">HARGA SEWA / BULAN</th>
                                <th class="py-3 px-4">STATUS KAMAR</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="roomTableBody" class="divide-y divide-slate-100 text-[13px]">
                            @forelse ($kamarCollection as $km)
                                @php
                                    $photos = $km->fotoKamar;
                                    $firstPhoto = $photos->first();
                                @endphp
                                <tr data-room-row data-status="{{ $km->status }}" data-search="{{ strtolower($km->nama_kamar . ' ' . ($km->kos->nama_kos ?? '') . ' ' . $km->harga) }}" class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-5 align-middle">
                                        <div class="flex items-center gap-3.5">
                                            <div class="relative w-14 h-12 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 flex items-center justify-center">
                                                @if ($firstPhoto)
                                                    <img src="{{ url('media/' . $firstPhoto->path_foto) }}" alt="{{ $km->nama_kamar }}" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                                    @if ($photos->count() > 1)
                                                        <span class="absolute bottom-1 right-1 rounded bg-slate-900/80 px-1 py-0.2 text-[9px] font-bold text-white">
                                                            +{{ $photos->count() - 1 }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-[10px] font-medium text-slate-400">No Foto</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $km->nama_kamar }}</div>
                                                <div class="text-[11.5px] text-slate-500 mt-0.5">
                                                    {{ $km->kos->nama_kos ?? '-' }} &bull; {{ $photos->count() }} Foto
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle font-medium text-slate-700">
                                        {{ $km->kapasitas }} Orang
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900">Rp {{ number_format($km->harga, 0, ',', '.') }}</div>
                                        <div class="text-[11.5px] text-slate-400">/ bulan</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        @if ($km->status === 'tersedia')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11.5px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia
                                            </span>
                                        @elseif ($km->status === 'terisi')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-600 text-[11.5px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Terisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11.5px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Perbaikan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 align-middle text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.kamar.edit', $km->id_kamar) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 text-[12px] font-semibold transition-colors">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.kamar.destroy', $km->id_kamar) }}" method="POST" onsubmit="return confirm('Hapus {{ $km->nama_kamar }} beserta semua fotonya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Kamar" class="w-8 h-8 rounded-lg bg-rose-50/80 border border-rose-200/80 hover:bg-rose-100 text-rose-500 flex items-center justify-center transition-colors">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center">
                                        <p class="text-[13.5px] font-semibold text-slate-700">Belum ada unit kamar ditambahkan.</p>
                                        <p class="text-xs text-slate-400 mt-1">Klik tombol Tambah Kamar untuk mulai menambahkan kamar dan foto-fotonya.</p>
                                        <a href="{{ route('admin.kamar.create') }}" class="mt-3.5 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] text-white text-xs font-semibold hover:bg-slate-800 transition">
                                            + Tambah Kamar Pertama
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </section>

        </main>
    </div>
@endsection

@push('scripts')
<script>
let currentFilter = 'all';

function setRoomFilter(filter) {
    currentFilter = filter;
    document.querySelectorAll('.room-tab').forEach((btn) => {
        const isSelected = btn.getAttribute('data-filter') === filter;
        btn.className = isSelected
            ? 'room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white'
            : 'room-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100';
    });
    filterRoomRows();
}

function filterRoomRows() {
    const q = (document.getElementById('roomSearchInput')?.value || '').toLowerCase().trim();
    document.querySelectorAll('[data-room-row]').forEach((row) => {
        const st = row.getAttribute('data-status');
        const sr = row.getAttribute('data-search') || '';
        const matchStatus = currentFilter === 'all' || st === currentFilter;
        const matchSearch = !q || sr.includes(q);
        row.classList.toggle('hidden', !(matchStatus && matchSearch));
    });
}
</script>
@endpush
