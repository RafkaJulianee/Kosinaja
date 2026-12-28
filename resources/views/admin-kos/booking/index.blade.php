@extends('layouts.admin-kos')
@section('title', 'Mengelola Booking & Data Penghuni - KosinAja Admin Kos')
@section('active_menu', 'booking')

@php
    $bookings = collect($bookingList ?? []);
    $totalCount = $bookings->count();
    $menungguCount = $bookings->where('status', 'menunggu')->count();
    $disetujuiCount = $bookings->where('status', 'disetujui')->count();
    $ditolakCount = $bookings->where('status', 'ditolak')->count();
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
                        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                            <span>&gt;</span>
                            <span class="text-slate-600">Booking &amp; Penghuni</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Mengelola Booking &amp; Data Penghuni
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[12px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        {{ $menungguCount }} Pengajuan Booking Menunggu
                    </span>
                </div>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <span class="text-[12.5px] font-medium text-slate-300">Pengajuan Menunggu</span>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold leading-none tracking-tight">{{ $menungguCount }}</span>
                        <span class="text-[13px] text-slate-400">Pengajuan</span>
                    </div>
                    <div class="mt-3.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-400 text-[11px] font-medium">
                            Perlu Verifikasi
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
                    <span class="text-[12.5px] font-medium text-slate-500">Booking Disetujui</span>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">{{ $disetujuiCount }}</span>
                        <span class="text-[13px] text-slate-400">Penghuni Aktif</span>
                    </div>
                    <p class="mt-3.5 text-[11.5px] text-emerald-600 font-medium">Kontrak sewa otomatis dibuat</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
                    <span class="text-[12.5px] font-medium text-slate-500">Booking Ditolak</span>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">{{ $ditolakCount }}</span>
                        <span class="text-[13px] text-slate-400">Pengajuan</span>
                    </div>
                    <p class="mt-3.5 text-[11.5px] text-slate-400">Tidak disetujui pengelola</p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
                    <span class="text-[12.5px] font-medium text-slate-500">Total Pengajuan</span>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">{{ $totalCount }}</span>
                        <span class="text-[13px] text-slate-400">Data</span>
                    </div>
                    <p class="mt-3.5 text-[11.5px] text-slate-400">Semua riwayat booking masuk</p>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setBookingFilter('all')" data-bfilter="all" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white">
                            Semua ({{ $totalCount }})
                        </button>
                        <button type="button" onclick="setBookingFilter('menunggu')" data-bfilter="menunggu" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Menunggu ({{ $menungguCount }})
                        </button>
                        <button type="button" onclick="setBookingFilter('disetujui')" data-bfilter="disetujui" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Disetujui ({{ $disetujuiCount }})
                        </button>
                        <button type="button" onclick="setBookingFilter('ditolak')" data-bfilter="ditolak" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100">
                            Ditolak ({{ $ditolakCount }})
                        </button>
                    </div>

                    <input
                        id="bookingSearchInput"
                        type="text"
                        oninput="filterBookingRows()"
                        placeholder="Cari nama penghuni, email, atau kamar..."
                        class="w-full sm:w-[260px] px-3.5 py-1.5 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                    >
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">CALON PENGHUNI</th>
                                <th class="py-3 px-4">KAMAR &amp; DURASI</th>
                                <th class="py-3 px-4">TANGGAL MASUK</th>
                                <th class="py-3 px-4">TOTAL TAGIHAN AWAL</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[13px]">
                            @forelse ($bookings as $bk)
                                @php
                                    $penghuni = $bk->penghuni;
                                    $kamar = $bk->kamar;
                                @endphp
                                <tr data-booking-row data-status="{{ $bk->status }}" data-search="{{ strtolower(($penghuni->nama ?? '') . ' ' . ($penghuni->email ?? '') . ' ' . ($kamar->nama_kamar ?? '')) }}" class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-5 align-middle">
                                        <div class="font-bold text-slate-900">{{ $penghuni->nama ?? '-' }}</div>
                                        <div class="text-[11.5px] text-slate-500 mt-0.5">{{ $penghuni->email ?? '-' }} &bull; {{ $penghuni->no_hp ?? '-' }}</div>
                                        @if ($penghuni?->pekerjaan)
                                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $penghuni->pekerjaan }}{{ $penghuni->instansi ? ' • ' . $penghuni->instansi : '' }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-semibold text-slate-900">{{ $kamar->nama_kamar ?? '-' }}</div>
                                        <div class="text-[11.5px] text-slate-500 mt-0.5">{{ $bk->durasi_bulan ?? 1 }} Bulan</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle text-slate-700 font-medium">
                                        {{ $bk->tanggal_masuk ? $bk->tanggal_masuk->format('d M Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900">Rp {{ number_format($bk->total_tagihan ?? ($kamar->harga ?? 0), 0, ',', '.') }}</div>
                                        @if ($bk->bukti_pembayaran)
                                            @php $isMidtransPaid = str_starts_with((string) $bk->bukti_pembayaran, 'midtrans:'); @endphp
                                            <div class="mt-1 flex items-center gap-1.5 flex-wrap">
                                                @if ($isMidtransPaid)
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10.5px] font-bold">
                                                        ✓ Lunas Midtrans
                                                    </span>
                                                @else
                                                    @php
                                                        $buktiUrlModal = url('media/' . $bk->bukti_pembayaran);
                                                        $isPdfBukti = str_ends_with(strtolower((string) $bk->bukti_pembayaran), '.pdf') ? '1' : '0';
                                                        $nominalModal = 'Rp ' . number_format($bk->total_tagihan ?? ($kamar->harga ?? 0), 0, ',', '.');
                                                        $kamarLabelModal = ($kamar->kos->nama_kos ?? '-') . ' • ' . ($kamar->nama_kamar ?? '-');
                                                    @endphp
                                                    <button type="button"
                                                            data-url="{{ $buktiUrlModal }}"
                                                            data-nama="{{ $penghuni->nama ?? '-' }}"
                                                            data-kamar="{{ $kamarLabelModal }}"
                                                            data-nominal="{{ $nominalModal }}"
                                                            data-metode="{{ $bk->metode_pembayaran ?? 'Transfer / QRIS' }}"
                                                            data-pdf="{{ $isPdfBukti }}"
                                                            onclick="openBuktiModalFromBtn(this)"
                                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 border border-blue-200 text-blue-700 text-[10.5px] font-semibold hover:bg-blue-100 cursor-pointer">
                                                        Lihat Bukti
                                                    </button>
                                                    @if ($bk->status_pembayaran === 'lunas')
                                                        <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold">Lunas</span>
                                                    @else
                                                        <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold">Ada Bukti</span>
                                                    @endif
                                                @endif
                                            </div>
                                            @if ($bk->metode_pembayaran)
                                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $bk->metode_pembayaran }}</div>
                                            @endif
                                        @else
                                            <span class="text-[10.5px] text-slate-400">Belum ada bukti</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        @if ($bk->status === 'menunggu')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Menunggu
                                            </span>
                                        @elseif ($bk->status === 'disetujui')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ ucfirst($bk->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 align-middle text-right">
                                        @if ($bk->status === 'menunggu')
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <form action="{{ route('admin.booking.setujui', $bk->id_booking) }}" method="POST" onsubmit="return confirm('Setujui booking {{ $penghuni->nama ?? '' }}? Akun penghuni akan aktif dan kamar menjadi Terisi.')">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[12px] font-semibold transition">
                                                        Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.booking.tolak', $bk->id_booking) }}" method="POST" onsubmit="return confirm('Tolak pengajuan booking ini?')">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-[12px] font-semibold transition">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400 font-medium">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400 text-[13px]">
                                        Belum ada pengajuan booking masuk.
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

@section('overlays')
<div id="buktiPreviewModal" onclick="if (event.target.id === 'buktiPreviewModal') closeBuktiModal()" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-900/55 p-4 backdrop-blur-xs">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-start justify-between gap-3 px-5 py-4 border-b border-slate-100">
            <div class="min-w-0">
                <h3 class="text-sm font-extrabold text-slate-900">Detail Bukti Pembayaran</h3>
                <p id="buktiModalSubtitle" class="text-[11.5px] text-slate-500 truncate mt-0.5"></p>
            </div>
            <button type="button" onclick="closeBuktiModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold cursor-pointer shrink-0">&times;</button>
        </div>

        <div class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-3 rounded-xl bg-slate-50 border border-slate-200/80 p-3 text-xs">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nominal</p>
                    <p id="buktiModalNominal" class="font-extrabold text-slate-900 mt-0.5 tabular-nums"></p>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode</p>
                    <p id="buktiModalMetode" class="font-bold text-slate-700 mt-0.5"></p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center min-h-[240px] max-h-[60vh]">
                <img id="buktiModalImg" src="" alt="Bukti Pembayaran" class="hidden max-h-[60vh] w-auto object-contain">
                <iframe id="buktiModalPdf" src="" class="hidden w-full h-[55vh] border-0"></iframe>
            </div>

            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeBuktiModal()" class="px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openBuktiModalFromBtn(btn) {
    openBuktiModal(
        btn.dataset.url || '',
        btn.dataset.nama || '-',
        btn.dataset.kamar || '-',
        btn.dataset.nominal || '-',
        btn.dataset.metode || 'Transfer / QRIS',
        btn.dataset.pdf === '1'
    );
}

function openBuktiModal(url, nama, kamar, nominal, metode, isPdf) {
    document.getElementById('buktiModalSubtitle').textContent = `${nama} • ${kamar}`;
    document.getElementById('buktiModalNominal').textContent = nominal;
    document.getElementById('buktiModalMetode').textContent = metode;

    const img = document.getElementById('buktiModalImg');
    const pdf = document.getElementById('buktiModalPdf');

    if (isPdf) {
        img.classList.add('hidden');
        img.src = '';
        pdf.src = url;
        pdf.classList.remove('hidden');
    } else {
        pdf.classList.add('hidden');
        pdf.src = '';
        img.src = url;
        img.classList.remove('hidden');
    }

    const modal = document.getElementById('buktiPreviewModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeBuktiModal() {
    const modal = document.getElementById('buktiPreviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('buktiModalImg').src = '';
    document.getElementById('buktiModalPdf').src = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeBuktiModal();
});

let activeBookingFilter = 'all';

function setBookingFilter(status) {
    activeBookingFilter = status;
    document.querySelectorAll('.booking-tab').forEach((btn) => {
        const active = btn.getAttribute('data-bfilter') === status;
        btn.className = active
            ? 'booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold transition-colors bg-[#0B1220] text-white'
            : 'booking-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium transition-colors bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100';
    });
    filterBookingRows();
}

function filterBookingRows() {
    const q = (document.getElementById('bookingSearchInput')?.value || '').toLowerCase().trim();
    document.querySelectorAll('[data-booking-row]').forEach((row) => {
        const st = row.getAttribute('data-status');
        const sr = row.getAttribute('data-search') || '';
        const ok = (activeBookingFilter === 'all' || st === activeBookingFilter) && (!q || sr.includes(q));
        row.classList.toggle('hidden', !ok);
    });
}
</script>
@endpush
