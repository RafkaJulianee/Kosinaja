@extends('layouts.admin-kos')
@section('title', 'Laporan Keuangan - KosinAja')
@section('active_menu', 'laporan-keuangan')

@section('content')
@php
    $namaBulan = [
        '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
        '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
        '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    $periodeLabel = $bulan === 'semua'
        ? "Semua Bulan {$tahun}"
        : (($namaBulan[(string) $bulan] ?? 'Bulan') . " {$tahun}");
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; LAPORAN KEUANGAN</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Laporan Keuangan Kos</h1>
            <p class="text-xs text-slate-500 mt-0.5">Periode: <strong class="text-slate-800">{{ $periodeLabel }}</strong></p>
        </div>

        <div class="flex flex-wrap items-center gap-2 print:hidden">
            <a href="{{ route('admin.laporan-keuangan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-xs">
                <span>Export Excel (.csv)</span>
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    {{-- Filter Periode --}}
    <form method="GET" action="{{ route('admin.laporan-keuangan.index') }}" class="rounded-2xl bg-white border border-slate-200/80 p-4 flex flex-wrap items-end gap-3 print:hidden">
        <div>
            <label for="filterBulan" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Bulan</label>
            <select id="filterBulan" name="bulan" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
                <option value="semua" {{ $bulan === 'semua' ? 'selected' : '' }}>Semua Bulan</option>
                @foreach ($namaBulan as $num => $label)
                    <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filterTahun" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tahun</label>
            <select id="filterTahun" name="tahun" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800">
                @for ($y = now()->year + 1; $y >= now()->year - 3; $y--)
                    <option value="{{ $y }}" {{ (int) $tahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
            Tampilkan
        </button>
    </form>

    {{-- KPI Ringkasan --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-[#0B1220] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL PEMASUKAN TERVERIFIKASI</span>
            <div class="mt-2 text-2xl font-extrabold tabular-nums">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">{{ $jumlahTransaksi }} transaksi lunas pada periode ini</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TAGIHAN BELUM LUNAS</span>
            <div class="mt-2 text-2xl font-extrabold text-amber-600 tabular-nums">
                Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-500">{{ $jumlahBelumLunas }} tagihan menunggu pembayaran</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">POTENSI TOTAL PERIODE</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp {{ number_format($totalPemasukan + $totalBelumLunas, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-500">Gabungan pemasukan lunas &amp; piutang sewa</p>
        </div>
    </section>

    {{-- Tabel Rincian Transaksi --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-extrabold text-slate-900">Rincian Pemasukan Sewa ({{ $periodeLabel }})</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID</th>
                        <th class="py-3 px-4">TANGGAL BAYAR</th>
                        <th class="py-3 px-4">PENGHUNI</th>
                        <th class="py-3 px-4">PROPERTI &amp; KAMAR</th>
                        <th class="py-3 pl-4 text-right">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transaksiList as $p)
                        @php $bk = $p->tagihan?->kontrakSewa?->booking; @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 pr-4 font-bold text-slate-900 tabular-nums">
                                #PAY-{{ str_pad((string) $p->id_pembayaran, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 tabular-nums">
                                {{ $p->tanggal_pembayaran ? $p->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900">
                                {{ $bk?->penghuni?->nama ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $bk?->kamar?->kos?->nama_kos ?? '-' }} &bull; {{ $bk?->kamar?->nama_kamar ?? '-' }}
                            </td>
                            <td class="py-3 pl-4 text-right font-bold text-emerald-700 tabular-nums">
                                Rp {{ number_format((float) $p->jumlah_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada pemasukan sewa terverifikasi pada periode {{ $periodeLabel }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($transaksiList->isNotEmpty())
                    <tfoot>
                        <tr class="border-t-2 border-slate-200 bg-slate-50/70">
                            <td colspan="4" class="py-3 px-4 font-extrabold text-slate-900">Total Pemasukan ({{ $periodeLabel }})</td>
                            <td class="py-3 pl-4 text-right font-extrabold text-emerald-700 tabular-nums">
                                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>
</main>
@endsection
