@extends('layouts.admin-super')
@section('title', 'Laporan Pendapatan - Kosin Aja')
@section('active_menu', 'transaksi-langganan')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; LAPORAN PENDAPATAN</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Laporan Pendapatan Platform</h1>
        </div>
        <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer">
            Cetak Laporan PDF
        </button>
    </div>

    {{-- Filter Tanggal & Total --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
        <div class="lg:col-span-4 rounded-2xl bg-[#0B0F19] text-white p-5 flex flex-col justify-between">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL PENDAPATAN TERVERIFIKASI</span>
            <div class="mt-2 text-2xl sm:text-3xl font-extrabold tabular-nums">
                Rp {{ number_format((float) ($totalPendapatan ?? 0), 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">Berdasarkan filter tanggal yang dipilih</p>
        </div>

        <form method="GET" action="{{ route('admin-super.laporan-pendapatan') }}" class="lg:col-span-8 rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
            </div>
            <div class="flex-1 min-w-[160px]">
                <label class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">
                Filter
            </button>
            <a href="{{ route('admin-super.laporan-pendapatan') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </form>
    </section>

    {{-- Table --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">TANGGAL</th>
                        <th class="py-3 px-4">MITRA ADMIN KOS</th>
                        <th class="py-3 px-4">PAKET</th>
                        <th class="py-3 pl-4 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksi ?? [] as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 text-slate-600 tabular-nums">
                                {{ $item->tanggal_pembayaran ? $item->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">
                                {{ $item->langganan?->adminKos?->nama ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold">
                                    {{ $item->langganan?->paket?->nama_paket ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $item->jumlah_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400">
                                Belum ada transaksi pendapatan disetujui pada rentang tanggal ini.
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
