@extends('layouts.admin-super')
@section('title', 'Verifikasi Pembayaran QRIS ï¿½ Kosin Aja')
@section('active_menu', 'verifikasi-pembayaran')

@push('styles')
<style>
    .hero-dark-card {
        background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.20) 0%, rgba(15, 23, 42, 0) 55%),
                    linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
    }
    .subtle-card {
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
    }
</style>
@endpush

@section('content')
{{-- Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.08em] text-slate-400">
                            <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">DASHBOARD</a>
                            <span class="mx-1 text-slate-300">&rsaquo;</span>
                            <span class="text-slate-500">VERIFIKASI PEMBAYARAN</span>
                        </p>
                        <h1 class="text-[18px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight">
                            Memverifikasi Pembayaran Langganan
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <button type="button"
                            onclick="filterByStatusTab('menunggu')"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200/80 hover:bg-emerald-100/70 text-emerald-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                        <span>4 Bukti Transfer Menunggu Konfirmasi</span>
                    </button>

                    <button type="button"
                            onclick="exportRekapCsv()"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                        </svg>
                        <span>Export Rekap CSV</span>
                    </button>

                    <a href="{{ route('admin-super.profil') }}"
                       class="w-10 h-10 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
                       title="Profil Admin Super">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            {{-- 4 KPI Summary Cards --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                {{-- Card 1: Dark Card - Menunggu Verifikasi QRIS --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[168px] shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400 leading-snug">
                            MENUNGGU VERIFIKASI<br>QRIS
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-white/10 text-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[27px] font-extrabold tracking-tight leading-[1.12] tabular-nums">
                            4<br>Pembayaran
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold tabular-nums">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.2"/>
                            </svg>
                            Total Rp 1.396.000
                        </span>
                    </div>
                </div>

                {{-- Card 2: Disetujui Bulan Ini --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            DISETUJUI BULAN INI
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[27px] font-extrabold text-slate-900 tracking-tight leading-[1.12] tabular-nums">
                            54<br>Pembayaran
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                            </svg>
                            Akun &amp; Paket Aktif
                        </span>
                    </div>
                </div>

                {{-- Card 3: Ditolak / Bukti Tidak Valid --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            DITOLAK / BUKTI TIDAK<br>VALID
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" d="M9.5 9.5l5 5m0-5l-5 5"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[27px] font-extrabold text-slate-900 tracking-tight leading-[1.12] tabular-nums">
                            2<br>Pembayaran
                        </div>
                    </div>

                    <div>
                        <p class="text-[11px] text-slate-500">
                            Menunggu upload ulang mitra
                        </p>
                    </div>
                </div>

                {{-- Card 4: Kanal Pembayaran Resmi --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[168px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                            KANAL PEMBAYARAN<br>RESMI
                        </span>
                        <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                                <path stroke-linecap="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] font-extrabold text-slate-900 tracking-tight">
                            QRIS DANA
                        </div>
                    </div>

                    <div>
                        <a href="{{ route('admin-super.pengaturan-platform') }}"
                           class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] hover:bg-blue-100/70 text-[#2563EB] text-[11px] font-semibold transition">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>Konfirmasi via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Table & Filter Section --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    {{-- Filter Status Tabs --}}
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist">
                        <button type="button"
                                data-tab="all"
                                onclick="setPaymentFilter('all', this)"
                                class="pay-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                            Semua Antrean (60)
                        </button>
                        <button type="button"
                                data-tab="menunggu"
                                onclick="setPaymentFilter('menunggu', this)"
                                class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Menunggu Verifikasi (4)
                        </button>
                        <button type="button"
                                data-tab="disetujui"
                                onclick="setPaymentFilter('disetujui', this)"
                                class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Disetujui (54)
                        </button>
                        <button type="button"
                                data-tab="ditolak"
                                onclick="setPaymentFilter('ditolak', this)"
                                class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Ditolak (2)
                        </button>
                    </div>

                    {{-- Search Box --}}
                    <div class="relative w-full sm:w-auto ml-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                        </svg>
                        <input id="payment-search"
                               type="text"
                               placeholder="Cari ID pembayaran, nama Admin Kos, atau properti..."
                               class="w-full sm:w-64 lg:w-72 pl-10 pr-4 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                    </div>
                </div>

                {{-- Table --}}
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                <th class="py-3 pr-4 whitespace-nowrap">ID &amp; TANGGAL BAYAR</th>
                                <th class="py-3 px-4 whitespace-nowrap">MITRA ADMIN KOS</th>
                                <th class="py-3 px-4 whitespace-nowrap">PAKET LANGGANAN</th>
                                <th class="py-3 px-4 whitespace-nowrap">JUMLAH &amp; METODE</th>
                                <th class="py-3 px-4 whitespace-nowrap">STATUS</th>
                                <th class="py-3 pl-4 text-right whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                                                <tbody id="payment-table-body" class="divide-y divide-slate-100 text-[12.5px]">
                            @forelse ($pembayaranList as $item)
                                @php
                                    $kode = '#PAY-' . str_pad((string) $item->id_pembayaran, 4, '0', STR_PAD_LEFT);
                                    $tanggal = optional($item->tanggal_pembayaran)->format('d M Y H:i') ?? '-';
                                    $nama = $item->langganan?->adminKos?->nama ?? '-';
                                    $properti = $item->langganan?->adminKos?->kos?->first()?->nama_kos ?? 'Belum ada properti';
                                    $paket = $item->langganan?->paket?->nama_paket ?? '-';
                                    $jumlah = 'Rp ' . number_format($item->jumlah_bayar, 0, ',', '.');
                                    $statusKey = $item->status === 'menunggu_verifikasi' ? 'menunggu' : $item->status;
                                    $statusLabel = match ($item->status) {
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        default => 'Menunggu',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition payment-row"
                                    data-status="{{ $statusKey }}"
                                    data-search="{{ strtolower($kode . ' ' . $nama . ' ' . $properti . ' ' . $paket) }}"
                                    data-csv-kode="{{ $kode }}"
                                    data-csv-tanggal="{{ $tanggal }}"
                                    data-csv-nama="{{ $nama }}"
                                    data-csv-properti="{{ $properti }}"
                                    data-csv-paket="{{ $paket }}"
                                    data-csv-jumlah="{{ $jumlah }}"
                                    data-csv-status="{{ $statusLabel }}">
                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item) }}"
                                           class="font-bold text-[#2563EB] hover:text-blue-700 hover:underline tabular-nums leading-tight block">
                                            {{ $kode }}
                                        </a>
                                        <div class="text-[11px] text-slate-400 mt-0.5 tabular-nums">{{ $tanggal }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900 leading-snug">{{ $nama }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $properti }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">
                                            {{ $paket }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap">
                                        <div class="font-bold text-slate-900 tabular-nums">{{ $jumlah }}</div>
                                        <div class="text-[10.5px] font-semibold text-slate-400 mt-0.5">TRANSFER / QRIS</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        @if ($statusKey === 'menunggu')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Menunggu
                                            </span>
                                        @elseif ($statusKey === 'disetujui')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Disetujui
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-middle text-right whitespace-nowrap space-x-1.5">
                                        @if ($statusKey === 'menunggu')
                                            <form action="{{ route('admin-super.verifikasi-pembayaran.setujui', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[12px] font-semibold transition cursor-pointer">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('admin-super.verifikasi-pembayaran.tolak', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[12px] font-semibold transition cursor-pointer">
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition">
                                            <span>Detail</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-sm text-slate-500">
                                        Belum ada data pembayaran langganan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Empty State --}}
                <div id="payment-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
                    Tidak ada pembayaran langganan yang cocok dengan filter atau pencarian.
                </div>

                {{-- Footer & Pagination --}}
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                    <p class="text-slate-500">
                        Menampilkan <span id="payment-visible-range" class="font-bold text-slate-800">1&ndash;6</span> dari <span class="font-bold text-slate-800">60</span> data pembayaran langganan
                    </p>

                    <div class="flex items-center gap-1">
                        <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center bg-[#0B0F19] text-white font-bold text-[12px] tabular-nums">1</button>
                        <button type="button" onclick="showToast('Halaman 2 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">2</button>
                        <button type="button" onclick="showToast('Halaman 3 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">3</button>
                        <span class="px-1.5 text-slate-400">...</span>
                        <button type="button" onclick="showToast('Halaman 10 adalah preview statis frontend.')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-100 font-semibold text-[12px] tabular-nums transition cursor-pointer">10</button>
                    </div>
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>
    let activePayFilter = 'all';

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const text = document.getElementById('toast-message');
        if (!toast || !text) return;
        text.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2600);
    }

    function filterByStatusTab(statusKey) {
        const btn = document.querySelector(`.pay-tab[data-tab="${statusKey}"]`);
        if (btn) setPaymentFilter(statusKey, btn);
    }

    function setPaymentFilter(statusKey, btn) {
        activePayFilter = statusKey;
        document.querySelectorAll('.pay-tab').forEach((el) => {
            el.className = 'pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
        });
        btn.className = 'pay-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer';
        applyPaymentFilters();
    }

    function applyPaymentFilters() {
        const q = (document.getElementById('payment-search')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('.pay-row');
        let visible = 0;

        rows.forEach((row) => {
            const matchStatus = activePayFilter === 'all' || row.dataset.status === activePayFilter;
            const matchSearch = !q || (row.dataset.search || '').includes(q);
            const show = matchStatus && matchSearch;
            row.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        const rangeEl = document.getElementById('payment-visible-range');
        const emptyEl = document.getElementById('payment-empty-state');
        if (rangeEl) rangeEl.textContent = visible > 0 ? `1â€“${visible}` : '0';
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    function exportRekapCsv() {
        const rows = Array.from(document.querySelectorAll('.pay-row')).filter((r) => !r.classList.contains('hidden'));
        const csvLines = [['ID Pembayaran', 'Tanggal Bayar', 'Nama Mitra', 'Properti Kos', 'Paket', 'Jumlah', 'Status'].join(',')];
        rows.forEach((r) => {
            const cols = [
                r.dataset.csvKode,
                r.dataset.csvTanggal,
                r.dataset.csvNama,
                r.dataset.csvProperti,
                r.dataset.csvPaket,
                r.dataset.csvJumlah,
                r.dataset.csvStatus,
            ].map((val) => `"${String(val || '').replace(/"/g, '""')}"`);
            csvLines.push(cols.join(','));
        });
        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'rekap-verifikasi-pembayaran.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        showToast(`Berhasil mengunduh ${rows.length} data rekap pembayaran (CSV).`);
    }

    document.getElementById('payment-search')?.addEventListener('input', applyPaymentFilters);
</script>
@endpush


