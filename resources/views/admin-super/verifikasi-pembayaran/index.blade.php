@extends('layouts.admin-super')
@section('title', 'Verifikasi Pembayaran - Kosin Aja')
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
<x-admin-super.topbar title="Memverifikasi Pembayaran Langganan" eyebrow="DASHBOARD › VERIFIKASI PEMBAYARAN">
    <button type="button"
            onclick="filterByStatusTab('menunggu')"
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-200/80 hover:bg-emerald-100/70 text-emerald-700 text-[11.5px] font-semibold transition cursor-pointer whitespace-nowrap">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/>
            <path stroke-linecap="round" d="M12 7v5l3 2"/>
        </svg>
        <span>{{ $totalMenunggu ?? 0 }} Menunggu Konfirmasi</span>
    </button>

    <button type="button"
            onclick="exportRekapCsv()"
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold transition cursor-pointer whitespace-nowrap">
        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
        </svg>
        <span>Export CSV</span>
    </button>

    <a href="{{ route('admin-super.profil') }}"
       class="w-9 h-9 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
       title="Profil Admin Super">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
    </a>
</x-admin-super.topbar>

<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-[12.5px] font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-[12.5px] font-semibold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- 4 KPI Summary Cards (Real Database Counts) --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[156px] shadow-md">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-400 leading-snug">
                    MENUNGGU VERIFIKASI
                </span>
                <span class="w-8 h-8 rounded-xl bg-white/10 text-slate-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </div>

            <div class="my-2">
                <div class="text-[28px] font-extrabold tracking-tight leading-tight tabular-nums">
                    {{ $totalMenunggu ?? 0 }} <span class="text-sm font-semibold text-slate-300">Pembayaran</span>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold tabular-nums">
                    Total Rp {{ number_format((float) ($nominalMenunggu ?? 0), 0, ',', '.') }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[156px]">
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
                <div class="text-[28px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                    {{ $disetujuiBulanIni ?? 0 }} <span class="text-sm font-semibold text-slate-400">Pembayaran</span>
                </div>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                    Total disetujui: {{ $totalDisetujui ?? 0 }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[156px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                    DITOLAK / TIDAK VALID
                </span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M9.5 9.5l5 5m0-5l-5 5"/>
                    </svg>
                </span>
            </div>

            <div class="my-2">
                <div class="text-[28px] font-extrabold text-slate-900 tracking-tight leading-tight tabular-nums">
                    {{ $totalDitolak ?? 0 }} <span class="text-sm font-semibold text-slate-400">Pembayaran</span>
                </div>
            </div>

            <div>
                <p class="text-[11px] text-slate-500">Menunggu pengajuan ulang mitra</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[156px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[11px] font-bold uppercase tracking-[0.06em] text-slate-500 leading-snug">
                    KANAL PEMBAYARAN
                </span>
                <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </span>
            </div>

            <div class="my-2">
                <div class="text-[22px] font-extrabold text-slate-900 tracking-tight leading-tight">
                    Midtrans &amp; Manual
                </div>
            </div>

            <div>
                <a href="{{ route('admin-super.pengaturan-platform') }}"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] hover:bg-blue-100/70 text-[#2563EB] text-[11px] font-semibold transition">
                    <span>Pengaturan Pembayaran</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Table & Filter Section --}}
    <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5" role="tablist">
                <button type="button"
                        data-tab="all"
                        onclick="setPaymentFilter('all', this)"
                        class="pay-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                    Semua ({{ $totalSemua ?? 0 }})
                </button>
                <button type="button"
                        data-tab="menunggu"
                        onclick="setPaymentFilter('menunggu', this)"
                        class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                    Menunggu ({{ $totalMenunggu ?? 0 }})
                </button>
                <button type="button"
                        data-tab="disetujui"
                        onclick="setPaymentFilter('disetujui', this)"
                        class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                    Disetujui ({{ $totalDisetujui ?? 0 }})
                </button>
                <button type="button"
                        data-tab="ditolak"
                        onclick="setPaymentFilter('ditolak', this)"
                        class="pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                    Ditolak ({{ $totalDitolak ?? 0 }})
                </button>
            </div>

            <div class="relative w-full sm:w-auto ml-auto">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
                <input id="payment-search"
                       type="text"
                       oninput="applyPaymentFilters()"
                       placeholder="Cari ID, nama Admin Kos, atau paket..."
                       class="w-full sm:w-64 lg:w-72 pl-10 pr-4 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[740px]">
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
                            $adminKos = $item->langganan?->adminKos;
                            $properti = $adminKos?->kos?->first()?->nama_kos ?? 'Belum ada properti';
                            $paketNama = $item->langganan?->paket?->nama_paket ?? '-';
                            $kode = 'PAY-' . str_pad((string) $item->id_pembayaran_langganan, 4, '0', STR_PAD_LEFT);
                            $tanggal = $item->tanggal_pembayaran ? $item->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-';
                            $jumlahFmt = 'Rp ' . number_format((float) $item->jumlah_bayar, 0, ',', '.');
                            $isMidtrans = ! $item->bukti_pembayaran || str_starts_with((string) $item->bukti_pembayaran, 'midtrans:');
                            $metode = $isMidtrans ? 'Midtrans Gateway' : 'Transfer / Bukti Manual';
                            $statusKey = match ($item->status) {
                                'disetujui' => 'disetujui',
                                'ditolak' => 'ditolak',
                                default => 'menunggu',
                            };
                            $statusLabel = match ($statusKey) {
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                default => 'Menunggu',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition pay-row"
                            data-status="{{ $statusKey }}"
                            data-search="{{ strtolower($kode . ' ' . ($adminKos?->nama ?? '') . ' ' . $properti . ' ' . $paketNama . ' ' . $metode) }}"
                            data-csv-kode="{{ $kode }}"
                            data-csv-tanggal="{{ $tanggal }}"
                            data-csv-nama="{{ $adminKos?->nama ?? '-' }}"
                            data-csv-properti="{{ $properti }}"
                            data-csv-paket="{{ $paketNama }}"
                            data-csv-jumlah="{{ $jumlahFmt }}"
                            data-csv-status="{{ $statusLabel }}">
                            <td class="py-3.5 pr-4 align-middle whitespace-nowrap">
                                <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item->id_pembayaran_langganan) }}"
                                   class="font-bold text-slate-900 hover:text-[#2563EB] transition tabular-nums">
                                    #{{ $kode }}
                                </a>
                                <div class="text-[11px] text-slate-400 mt-0.5 tabular-nums">{{ $tanggal }}</div>
                            </td>

                            <td class="py-3.5 px-4 align-middle">
                                <div class="font-bold text-slate-900 leading-snug">{{ $adminKos?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $properti }}</div>
                            </td>

                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">
                                    {{ $paketNama }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                <div class="font-bold text-slate-900 tabular-nums">{{ $jumlahFmt }}</div>
                                <div class="text-[10.5px] font-semibold {{ $isMidtrans ? 'text-emerald-600' : 'text-slate-400' }} mt-0.5">
                                    {{ $metode }}
                                </div>
                            </td>

                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                @if ($statusKey === 'menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Menunggu
                                    </span>
                                @elseif ($statusKey === 'disetujui')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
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

                            <td class="py-3.5 pl-4 align-middle text-right whitespace-nowrap">
                                @if ($statusKey === 'menunggu')
                                    <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item->id_pembayaran_langganan) }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-semibold transition shadow-sm">
                                        <span>Tinjau Bukti</span>
                                    </a>
                                @else
                                    <a href="{{ route('admin-super.verifikasi-pembayaran.show', $item->id_pembayaran_langganan) }}"
                                       class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[13px] text-slate-400">
                                Belum ada data pembayaran langganan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="payment-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
            Tidak ada pembayaran langganan yang cocok dengan filter atau pencarian.
        </div>

        @if ($pembayaranList->hasPages())
            <div class="mt-4 pt-3 border-t border-slate-100">
                {{ $pembayaranList->links() }}
            </div>
        @endif
    </section>
</main>
@endsection

@push('scripts')
<script>
let activePaymentTab = 'all';

function setPaymentFilter(status, btn) {
    activePaymentTab = status;
    document.querySelectorAll('.pay-tab').forEach((el) => {
        const isActive = el === btn || el.getAttribute('data-tab') === status;
        el.className = isActive
            ? 'pay-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer'
            : 'pay-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
    });
    applyPaymentFilters();
}

function filterByStatusTab(status) {
    const target = document.querySelector(`.pay-tab[data-tab="${status}"]`);
    setPaymentFilter(status, target);
}

function applyPaymentFilters() {
    const q = (document.getElementById('payment-search')?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.pay-row');
    let visibleCount = 0;

    rows.forEach((row) => {
        const st = row.getAttribute('data-status');
        const sr = row.getAttribute('data-search') || '';
        const show = (activePaymentTab === 'all' || st === activePaymentTab) && (!q || sr.includes(q));
        row.classList.toggle('hidden', !show);
        if (show) visibleCount++;
    });

    const emptyEl = document.getElementById('payment-empty-state');
    if (emptyEl && rows.length > 0) {
        emptyEl.classList.toggle('hidden', visibleCount > 0);
    }
}

function exportRekapCsv() {
    const rows = Array.from(document.querySelectorAll('.pay-row:not(.hidden)'));
    const csvRows = [['ID', 'Tanggal', 'Mitra Admin Kos', 'Properti', 'Paket', 'Jumlah', 'Status']];
    rows.forEach((r) => {
        csvRows.push([
            r.dataset.csvKode,
            r.dataset.csvTanggal,
            r.dataset.csvNama,
            r.dataset.csvProperti,
            r.dataset.csvPaket,
            r.dataset.csvJumlah,
            r.dataset.csvStatus,
        ]);
    });
    const csvContent = '\uFEFF' + csvRows.map((row) => row.map((v) => '"' + String(v || '').replace(/"/g, '""') + '"').join(',')).join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'rekap-verifikasi-pembayaran.csv';
    a.click();
    URL.revokeObjectURL(url);
}
</script>
@endpush
