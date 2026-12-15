@extends('layouts.admin-kos')
@section('title', 'Mengelola Pengaduan Penghuni - KosinAja Admin Kos')
@section('active_menu', 'pengaduan')

@php
    $list = collect($pengaduanList?->items() ?? $pengaduanList ?? []);
    $total = $list->count();
    $menunggu = $list->where('status', 'menunggu_penanganan')->count();
    $diproses = $list->where('status', 'diproses')->count();
    $selesai = $list->where('status', 'selesai')->count();
@endphp

@section('content')
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                            <span>&gt;</span>
                            <span class="text-slate-600">Pengaduan Penghuni</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Mengelola Pengaduan Penghuni
                        </h1>
                    </div>
                </div>

                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 border border-rose-200/80 text-rose-700 text-[12px] font-semibold">
                    {{ $menunggu }} Pengaduan Menunggu Penanganan
                </span>
            </header>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5">
                    <span class="text-[12.5px] font-medium text-slate-300">Menunggu Penanganan</span>
                    <div class="mt-3 text-[28px] font-bold">{{ $menunggu }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
                    <span class="text-[12.5px] font-medium text-slate-500">Sedang Diproses</span>
                    <div class="mt-3 text-[28px] font-bold text-blue-600">{{ $diproses }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
                    <span class="text-[12.5px] font-medium text-slate-500">Selesai Ditangani</span>
                    <div class="mt-3 text-[28px] font-bold text-emerald-600">{{ $selesai }}</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
                    <span class="text-[12.5px] font-medium text-slate-500">Total Pengaduan</span>
                    <div class="mt-3 text-[28px] font-bold text-slate-900">{{ $total }}</div>
                </div>
            </section>

            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setComplaintFilter('all')" data-cfilter="all" class="c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold bg-[#0B1220] text-white">Semua ({{ $total }})</button>
                        <button type="button" onclick="setComplaintFilter('menunggu_penanganan')" data-cfilter="menunggu_penanganan" class="c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium bg-slate-50 border border-slate-200 text-slate-600">Menunggu ({{ $menunggu }})</button>
                        <button type="button" onclick="setComplaintFilter('diproses')" data-cfilter="diproses" class="c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium bg-slate-50 border border-slate-200 text-slate-600">Diproses ({{ $diproses }})</button>
                        <button type="button" onclick="setComplaintFilter('selesai')" data-cfilter="selesai" class="c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium bg-slate-50 border border-slate-200 text-slate-600">Selesai ({{ $selesai }})</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[760px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">PENGHUNI &amp; KAMAR</th>
                                <th class="py-3 px-4">JUDUL &amp; KELUHAN</th>
                                <th class="py-3 px-4">TANGGAL</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[13px]">
                            @forelse ($list as $item)
                                @php
                                    $penghuni = $item->penghuni;
                                    $kamar = $item->kontrakSewa?->booking?->kamar;
                                @endphp
                                <tr data-c-row data-status="{{ $item->status }}" class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3.5 px-5 align-middle">
                                        <div class="font-bold text-slate-900">{{ $penghuni->nama ?? '-' }}</div>
                                        <div class="text-[11.5px] text-slate-500">{{ $kamar->nama_kamar ?? '-' }} &bull; {{ $kamar->kos->nama_kos ?? '' }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        <div class="font-bold text-slate-900">{{ $item->judul }}</div>
                                        <div class="text-[11.5px] text-slate-500 line-clamp-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 65) }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 align-middle text-slate-600">
                                        {{ $item->tanggal_pengaduan?->format('d M Y') ?? $item->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-4 align-middle">
                                        @if ($item->status === 'selesai')
                                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">Selesai</span>
                                        @elseif ($item->status === 'diproses')
                                            <span class="px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-semibold">Diproses</span>
                                        @elseif ($item->status === 'ditolak')
                                            <span class="px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">Ditolak</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 align-middle text-right">
                                        <a href="{{ route('admin.pengaduan.show', $item->id_pengaduan) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition">
                                            Detail &amp; Tanggapi
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400 text-[13px]">
                                        Belum ada pengaduan dari penghuni.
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
function setComplaintFilter(status) {
    document.querySelectorAll('.c-tab').forEach((btn) => {
        const active = btn.getAttribute('data-cfilter') === status;
        btn.className = active
            ? 'c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-semibold bg-[#0B1220] text-white'
            : 'c-tab px-3.5 py-1.5 rounded-xl text-[12.5px] font-medium bg-slate-50 border border-slate-200 text-slate-600';
    });
    document.querySelectorAll('[data-c-row]').forEach((row) => {
        row.classList.toggle('hidden', status !== 'all' && row.getAttribute('data-status') !== status);
    });
}
</script>
@endpush
