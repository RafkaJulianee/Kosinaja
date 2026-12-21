@extends('layouts.admin-super')
@section('title', 'Laporan Keuangan - Kosin Aja')
@section('active_menu', 'laporan-keuangan')

@php
    $bulanNames = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; LAPORAN KEUANGAN</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Laporan Keuangan Platform</h1>
            <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi pendapatan langganan mitra Admin Kos yang telah terverifikasi.</p>
        </div>
        <div class="flex items-center gap-2 print:hidden">
            <a href="{{ route('admin-super.laporan-pendapatan.export', request()->query()) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                Export Excel (.csv)
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer transition">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- KPI Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-[#0B0F19] text-white p-5 flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL PENDAPATAN</span>
            <div class="mt-2 text-2xl font-extrabold tabular-nums">
                Rp {{ number_format((float) ($totalPendapatan ?? 0), 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">Periode {{ $bulan ? ($bulanNames[$bulan] ?? '') . ' ' : 'Tahun ' }}{{ $tahun }}</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">TRANSAKSI TERVERIFIKASI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $totalTransaksi ?? 0 }}</div>
            <p class="mt-1 text-[11px] text-emerald-600 font-semibold">Status disetujui</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">RATA-RATA TRANSAKSI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp {{ number_format((float) ($rataRataTransaksi ?? 0), 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">Per pembayaran langganan</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">MENUNGGU VERIFIKASI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp {{ number_format((float) ($totalPendingNominal ?? 0), 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">Belum masuk pendapatan bersih</p>
        </div>
    </section>

    {{-- Filter Bulan/Tahun & Tanggal --}}
    <form method="GET" action="{{ route('admin-super.laporan-pendapatan') }}" class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-wrap items-end gap-3 print:hidden">
        <div class="w-40">
            <label class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
            <select name="bulan" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
                <option value="">Semua Bulan</option>
                @foreach ($bulanNames as $num => $name)
                    <option value="{{ $num }}" {{ (int) ($bulan ?? 0) === $num ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-32">
            <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
            <select name="tahun" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
                @foreach ($availableYears ?? [now()->year] as $yr)
                    <option value="{{ $yr }}" {{ (int) ($tahun ?? now()->year) === $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
        </div>
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">
            Terapkan Filter
        </button>
        <a href="{{ route('admin-super.laporan-pendapatan') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
            Reset
        </a>
    </form>

    {{-- Table --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px] min-w-[680px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">TANGGAL</th>
                        <th class="py-3 px-4">MITRA ADMIN KOS</th>
                        <th class="py-3 px-4">PROPERTI KOS</th>
                        <th class="py-3 px-4">PAKET</th>
                        <th class="py-3 pl-4 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi ?? [] as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 text-slate-600 tabular-nums whitespace-nowrap">
                                {{ $item->tanggal_pembayaran ? $item->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $item->langganan?->adminKos?->nama ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $item->langganan?->adminKos?->kos?->first()?->nama_kos ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold">
                                    {{ $item->langganan?->paket?->nama_paket ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $item->jumlah_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada transaksi pendapatan disetujui pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (isset($transaksi) && method_exists($transaksi, 'hasPages') && $transaksi->hasPages())
            <div class="mt-4 pt-3 border-t border-slate-100">
                {{ $transaksi->links() }}
            </div>
        @endif
    </section>
</main>
@endsection
