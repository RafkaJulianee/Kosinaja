@extends('layouts.admin-super')
@section('title', 'Transaksi Langganan � Kosin Aja')
@section('active_menu', 'transaksi-langganan')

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
                            <span class="text-slate-500">TRANSAKSI LANGGANAN</span>
                        </p>
                        <h1 class="text-[18px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight">
                            Mengelola Transaksi Langganan
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    {{-- Period Picker --}}
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                        <select id="periode-select"
                                onchange="window.location.href = this.value === 'all' ? '{{ route('admin-super.transaksi-langganan') }}' : '{{ route('admin-super.transaksi-langganan') }}?periode=' + encodeURIComponent(this.value)"
                                class="appearance-none pl-9 pr-4 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer transition">
                            <option value="all" {{ ($selectedPeriode ?? 'all') === 'all' ? 'selected' : '' }}>Semua Periode</option>
                            @foreach ($periodeOptions ?? [] as $ym)
                                @php
                                    $periodeLabel = \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y');
                                @endphp
                                <option value="{{ $ym }}" {{ ($selectedPeriode ?? 'all') === $ym ? 'selected' : '' }}>{{ $periodeLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Export Excel --}}
                    <button type="button"
                            onclick="exportExcelCsv()"
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="16" rx="2"/>
                            <path stroke-linecap="round" d="M3 10h18M9 4v16"/>
                        </svg>
                        <span>Export Excel</span>
                    </button>

                    {{-- Cetak Laporan PDF --}}
                    <button type="button"
                            onclick="window.print()"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-semibold transition shadow-sm cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 text-white/90 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/>
                            <rect x="6" y="14" width="12" height="6" rx="1"/>
                        </svg>
                        <span>Cetak Laporan PDF</span>
                    </button>

                    <a href="{{ route('admin-super.profil') }}"
                       class="w-10 h-10 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0 hidden sm:flex"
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
            {{-- Top 3 Summary Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Card 1: Dark Card - Total Pemasukan Langganan --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[156px] shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-300">Total Pemasukan Langganan ({{ $tahunIni ?? now()->year }})</span>
                        <span class="text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] sm:text-[28px] font-extrabold tracking-tight tabular-nums">
                            Rp {{ number_format((float) ($totalPemasukanTahunIni ?? 0), 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/20 text-emerald-300 text-[11px] font-semibold">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                            </svg>
                            Pembayaran Disetujui
                        </span>
                    </div>
                </div>

                {{-- Card 2: Pemasukan Bulan Ini --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[156px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-semibold text-slate-500">Pemasukan Bulan Ini ({{ now()->translatedFormat('M Y') }})</span>
                        <span class="text-[#2563EB]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 7-7M14 8h6v6"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] sm:text-[28px] font-extrabold text-slate-900 tracking-tight tabular-nums">
                            Rp {{ number_format((float) ($pemasukanBulanIni ?? 0), 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">
                            @if (($persenPertumbuhan ?? null) !== null)
                                {{ $persenPertumbuhan >= 0 ? '+' : '' }}{{ number_format($persenPertumbuhan, 1, ',', '.') }}% vs {{ $bulanLalu->translatedFormat('M Y') }}
                            @else
                                Data bulan berjalan
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Card 3: Langganan Aktif Berjalan --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[156px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-semibold text-slate-500">Langganan Aktif Berjalan</span>
                        <span class="text-slate-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 9A8 8 0 005.6 5.6L4 9m16 6l-1.6 3.4A8 8 0 014 15"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[26px] sm:text-[28px] font-extrabold text-slate-900 tracking-tight tabular-nums">
                            {{ $langgananAktifCount ?? 0 }} Paket Aktif
                        </div>
                    </div>

                    <div>
                        <p class="text-[11.5px] text-slate-500">
                            {{ $jatuhTempoCount ?? 0 }} langganan jatuh tempo dalam 7 hari
                        </p>
                    </div>
                </div>
            </section>

            {{-- Table & Filter Section --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    {{-- Filter Status Tabs --}}
                    <div class="flex flex-wrap items-center gap-1.5" role="tablist">
                        <button type="button"
                                onclick="setTxStatusFilter('all', this)"
                                class="tx-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                            Semua Transaksi ({{ $totalTransaksi ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setTxStatusFilter('aktif', this)"
                                class="tx-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Langganan Aktif ({{ $totalAktifTx ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setTxStatusFilter('berakhir', this)"
                                class="tx-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Berakhir / Lainnya ({{ $totalBerakhirTx ?? 0 }})
                        </button>
                    </div>

                    {{-- Package Filter & Search --}}
                    <div class="flex flex-wrap items-center gap-2.5 ml-auto w-full sm:w-auto">
                        <div class="relative">
                            <select id="paket-filter"
                                    onchange="applyTxFilters()"
                                    class="appearance-none pl-3.5 pr-8 py-2 rounded-xl bg-white border border-slate-200/90 text-[12px] font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer transition">
                                <option value="all">Semua Paket</option>
                                @foreach ($paketList ?? [] as $namaPaket)
                                    <option value="{{ strtolower($namaPaket) }}">{{ $namaPaket }}</option>
                                @endforeach
                            </select>
                            <svg class="w-3.5 h-3.5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </div>

                        <div class="relative flex-1 sm:flex-initial">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                            </svg>
                            <input id="tx-search"
                                   type="text"
                                   placeholder="Cari No. Invoice, nama kos, atau Admin..."
                                   class="w-full sm:w-60 lg:w-64 pl-10 pr-4 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                <th class="py-3 pr-4 whitespace-nowrap">NO. INVOICE &amp; TANGGAL</th>
                                <th class="py-3 px-4 whitespace-nowrap">ADMIN KOS &amp; PROPERTI</th>
                                <th class="py-3 px-4 whitespace-nowrap">PAKET &amp; MASA BERLAKU</th>
                                <th class="py-3 px-4 whitespace-nowrap">NOMINAL &amp; METODE</th>
                                <th class="py-3 px-4 whitespace-nowrap">STATUS LANGGANAN</th>
                                <th class="py-3 pl-4 text-right whitespace-nowrap">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="tx-table-body" class="divide-y divide-slate-100 text-[12.5px]">
                            @forelse ($transaksiList ?? [] as $pembayaran)
                                @php
                                    $langganan = $pembayaran->langganan;
                                    $adminKos = $langganan?->adminKos;
                                    $paket = $langganan?->paket;
                                    $firstKos = $adminKos?->kos?->first();

                                    $invoiceNo = '#INV-SUB-' . str_pad((string) $pembayaran->id_pembayaran_langganan, 4, '0', STR_PAD_LEFT);
                                    $tanggal = $pembayaran->tanggal_pembayaran
                                        ? $pembayaran->tanggal_pembayaran->translatedFormat('d M Y')
                                        : '-';
                                    $namaAdmin = $adminKos?->nama ?? 'Mitra Admin Kos';
                                    $properti = $firstKos?->nama_kos ?? ($adminKos?->email ?? '-');
                                    $paketNama = $paket?->nama_paket ?? 'Paket Langganan';
                                    $masa = ($langganan?->tanggal_mulai && $langganan?->tanggal_berakhir)
                                        ? $langganan->tanggal_mulai->translatedFormat('d M') . ' – ' . $langganan->tanggal_berakhir->translatedFormat('d M Y')
                                        : '-';
                                    $nominal = 'Rp ' . number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.');
                                    $metode = $pembayaran->bukti_pembayaran ? 'QRIS / Transfer (Bukti Terunggah)' : 'QRIS / Transfer';

                                    $isAktif = $langganan?->status === 'aktif';
                                    $statusKey = $isAktif ? 'aktif' : 'berakhir';
                                    $statusLabel = match (true) {
                                        $isAktif => 'Aktif',
                                        $pembayaran->status === 'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                        $pembayaran->status === 'ditolak' => 'Ditolak',
                                        default => 'Berakhir',
                                    };

                                    $txPayload = [
                                        'invoice' => $invoiceNo,
                                        'tanggal' => $tanggal,
                                        'nama' => $namaAdmin,
                                        'properti' => $properti,
                                        'paket' => $paketNama,
                                        'masa' => $masa,
                                        'nominal' => $nominal,
                                        'metode' => $metode,
                                        'status' => $statusLabel,
                                        'verifikasi_url' => route('admin-super.verifikasi-pembayaran.show', $pembayaran->id_pembayaran_langganan),
                                    ];
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition tx-row"
                                    data-status="{{ $statusKey }}"
                                    data-paket="{{ strtolower($paketNama) }}"
                                    data-search="{{ strtolower($invoiceNo . ' ' . $namaAdmin . ' ' . $properti . ' ' . $paketNama) }}"
                                    data-csv-invoice="{{ $invoiceNo }}"
                                    data-csv-tanggal="{{ $tanggal }}"
                                    data-csv-nama="{{ $namaAdmin }}"
                                    data-csv-properti="{{ $properti }}"
                                    data-csv-paket="{{ $paketNama }}"
                                    data-csv-masa="{{ $masa }}"
                                    data-csv-nominal="{{ $nominal }}"
                                    data-csv-status="{{ $statusLabel }}">
                                    <td class="py-3.5 pr-4 align-middle whitespace-nowrap">
                                        <button type="button"
                                                onclick='openInvoiceModal(@json($txPayload))'
                                                class="text-left font-bold text-slate-900 hover:text-[#2563EB] transition tabular-nums cursor-pointer">
                                            {{ $invoiceNo }}
                                        </button>
                                        <div class="text-[11px] text-slate-400 mt-0.5 tabular-nums">{{ $tanggal }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900 leading-snug">{{ $namaAdmin }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $properti }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">
                                            {{ $paketNama }}
                                        </span>
                                        <div class="text-[11px] text-slate-500 mt-1 tabular-nums">{{ $masa }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        <div class="font-bold text-slate-900 tabular-nums">{{ $nominal }}</div>
                                        <div class="text-[10.5px] font-semibold text-slate-400 mt-0.5">{{ $metode }}</div>
                                    </td>

                                    <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                        @if ($isAktif)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                                                </svg>
                                                Aktif
                                            </span>
                                        @elseif ($pembayaran->status === 'menunggu_verifikasi')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                                </svg>
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif ($pembayaran->status === 'ditolak')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 border border-slate-200/80 text-slate-500 text-[11px] font-semibold">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 103-6.7L3 8m0-5v5h5"/>
                                                    <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                                </svg>
                                                Berakhir
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 pl-4 align-middle text-right whitespace-nowrap">
                                        <button type="button"
                                                onclick='openInvoiceModal(@json($txPayload))'
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h8l4 4v14a1 1 0 01-1 1H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                                <path stroke-linecap="round" d="M9 12h6M9 16h4"/>
                                            </svg>
                                            <span>Invoice</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-[13px] text-slate-500">
                                        Belum ada riwayat transaksi langganan pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Empty State --}}
                <div id="tx-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
                    Tidak ada transaksi langganan yang cocok dengan filter atau pencarian.
                </div>

                {{-- Footer & Pagination --}}
                <div class="mt-4 pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                    <p class="text-slate-500">
                        Menampilkan <span id="tx-visible-range" class="font-bold text-slate-800">{{ isset($transaksiList) && $transaksiList->count() > 0 ? $transaksiList->firstItem() . '–' . $transaksiList->lastItem() : '0' }}</span> dari <span class="font-bold text-slate-800">{{ isset($transaksiList) ? $transaksiList->total() : 0 }}</span> riwayat transaksi langganan
                    </p>

                    @if (isset($transaksiList) && $transaksiList->hasPages())
                        <div>
                            {{ $transaksiList->links() }}
                        </div>
                    @endif
                </div>
            </section>
        </main>
@endsection

@section('overlays')
{{-- Invoice Modal --}}
<div id="invoice-modal"
     onclick="if (event.target.id === 'invoice-modal') closeInvoiceModal()"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-[4px] p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200/80 relative">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span class="px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[10.5px] font-bold uppercase">INVOICE LANGGANAN</span>
                <h3 id="inv-modal-number" class="mt-1.5 text-[18px] font-extrabold text-slate-900 tabular-nums">#INV-SUB-2026-142</h3>
                <p id="inv-modal-date" class="text-[12px] text-slate-400">01 Des 2026 &bull; QRIS DANA</p>
            </div>
            <button type="button" onclick="closeInvoiceModal()" class="w-8 h-8 rounded-xl border border-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center cursor-pointer" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mt-5 rounded-2xl bg-[#F8FAFC] border border-slate-200/80 p-4 space-y-2.5 text-[12.5px]">
            <div class="flex justify-between gap-3"><span class="text-slate-400">Mitra Admin Kos</span><span id="inv-modal-nama" class="font-bold text-slate-900 text-right">Budi Santoso</span></div>
            <div class="flex justify-between gap-3"><span class="text-slate-400">Properti Kos</span><span id="inv-modal-properti" class="font-semibold text-slate-700 text-right">Kos Melati Residence</span></div>
            <div class="flex justify-between gap-3"><span class="text-slate-400">Paket</span><span id="inv-modal-paket" class="font-bold text-[#2563EB] text-right">Paket Pro</span></div>
            <div class="flex justify-between gap-3"><span class="text-slate-400">Masa Berlaku</span><span id="inv-modal-masa" class="font-medium text-slate-700 text-right">01 Des – 31 Des 2026</span></div>
            <div class="pt-2.5 border-t border-slate-200/80 flex justify-between gap-3 items-center">
                <span class="font-bold text-slate-600">Total Dibayar</span>
                <span id="inv-modal-nominal" class="text-[18px] font-extrabold text-slate-900 tabular-nums">Rp 349.000</span>
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between gap-3">
            <button type="button" onclick="closeInvoiceModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 text-[12px] font-semibold hover:bg-slate-50 cursor-pointer">
                Tutup
            </button>
            <div class="flex items-center gap-2">
                <a id="inv-modal-verifikasi-link"
                   href="#"
                   class="px-3.5 py-2 rounded-xl bg-[#EEF4FF] hover:bg-blue-100/70 text-[#2563EB] text-[12px] font-bold transition">
                    Lihat Bukti QRIS
                </a>
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-bold cursor-pointer">
                    Cetak Invoice
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let activeTxStatus = 'all';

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
        }, 2600);
    }

    function setTxStatusFilter(status, btn) {
        activeTxStatus = status;
        document.querySelectorAll('.tx-tab').forEach((el) => {
            el.className = 'tx-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
        });
        btn.className = 'tx-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer';
        applyTxFilters();
    }

    function applyTxFilters() {
        const paket = document.getElementById('paket-filter')?.value || 'all';
        const q = (document.getElementById('tx-search')?.value || '').trim().toLowerCase();
        const rows = document.querySelectorAll('.tx-row');
        let visible = 0;

        rows.forEach((row) => {
            const matchStatus = activeTxStatus === 'all' || row.dataset.status === activeTxStatus;
            const matchPaket = paket === 'all' || row.dataset.paket === paket;
            const matchSearch = !q || (row.dataset.search || '').includes(q);
            const show = matchStatus && matchPaket && matchSearch;
            row.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        const rangeEl = document.getElementById('tx-visible-range');
        const emptyEl = document.getElementById('tx-empty-state');
        if (rangeEl) rangeEl.textContent = visible > 0 ? `1–${visible}` : '0';
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    function exportExcelCsv() {
        const rows = Array.from(document.querySelectorAll('.tx-row')).filter((r) => !r.classList.contains('hidden'));
        const csvLines = [['No. Invoice', 'Tanggal', 'Admin Kos', 'Properti', 'Paket', 'Masa Berlaku', 'Nominal', 'Status'].join(',')];
        rows.forEach((r) => {
            const cols = [
                r.dataset.csvInvoice,
                r.dataset.csvTanggal,
                r.dataset.csvNama,
                r.dataset.csvProperti,
                r.dataset.csvPaket,
                r.dataset.csvMasa,
                r.dataset.csvNominal,
                r.dataset.csvStatus,
            ].map((val) => `"${String(val || '').replace(/"/g, '""')}"`);
            csvLines.push(cols.join(','));
        });
        const blob = new Blob([csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'transaksi-langganan.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        showToast(`Berhasil mengekspor ${rows.length} transaksi langganan.`);
    }

    function openInvoiceModal(tx) {
        document.getElementById('inv-modal-number').textContent = tx.invoice;
        document.getElementById('inv-modal-date').textContent = `${tx.tanggal} • ${tx.metode}`;
        document.getElementById('inv-modal-nama').textContent = tx.nama;
        document.getElementById('inv-modal-properti').textContent = tx.properti;
        document.getElementById('inv-modal-paket').textContent = tx.paket;
        document.getElementById('inv-modal-masa').textContent = tx.masa;
        document.getElementById('inv-modal-nominal').textContent = tx.nominal;
        const verifikasiLink = document.getElementById('inv-modal-verifikasi-link');
        if (verifikasiLink && tx.verifikasi_url) {
            verifikasiLink.href = tx.verifikasi_url;
        }
        const modal = document.getElementById('invoice-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeInvoiceModal() {
        const modal = document.getElementById('invoice-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('tx-search')?.addEventListener('input', applyTxFilters);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeInvoiceModal();
    });
</script>
@endpush
