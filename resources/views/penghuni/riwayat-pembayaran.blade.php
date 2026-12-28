@extends('layouts.penghuni')

@section('title', 'Riwayat Pembayaran - Kosin Aja')
@section('active_menu', 'riwayat-pembayaran')

@push('styles')
    <x-ui.tailwind-config />
@endpush

@section('content')
@php
    $items = $pembayaranList ?? collect();
    $approvedItems = $items->where('status', 'disetujui');
    $pendingItems = $items->where('status', 'menunggu_verifikasi');
    $totalDisetujui = $approvedItems->sum('jumlah_bayar');
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PORTAL PENGHUNI &rsaquo; RIWAYAT PEMBAYARAN</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Riwayat Pembayaran</h1>
        </div>
    </div>

    {{-- 3 KPI Summary Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-[#0B1220] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL PEMBAYARAN DISETUJUI</span>
            <div class="mt-2 text-2xl font-extrabold tabular-nums">
                Rp {{ number_format((float) $totalDisetujui, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">{{ $approvedItems->count() }} transaksi berhasil</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MENUNGGU VERIFIKASI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $pendingItems->count() }} Transaksi</div>
            <p class="mt-1 text-[11px] text-slate-500">Sedang diperiksa Admin Kos</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL RIWAYAT</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $items->count() }} Transaksi</div>
            <p class="mt-1 text-[11px] text-slate-500">Seluruh catatan pembayaran</p>
        </div>
    </section>

    {{-- Table --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID PEMBAYARAN</th>
                        <th class="py-3 px-4">KOS &amp; KAMAR</th>
                        <th class="py-3 px-4">TANGGAL BAYAR</th>
                        <th class="py-3 px-4">NOMINAL</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 pl-4 text-right">KWITANSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $p)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-900 tabular-nums">
                                #PAY-{{ str_pad((string) $p->id_pembayaran, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $p->tagihan?->kontrakSewa?->booking?->kamar?->kos?->nama_kos ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->tagihan?->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }} &bull; {{ $p->tagihan?->periode ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                {{ $p->tanggal_pembayaran ? $p->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $p->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    {{ $p->status === 'disetujui' ? 'bg-emerald-50 text-emerald-700' : ($p->status === 'menunggu_verifikasi' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-600') }}">
                                    {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                @if ($p->status === 'disetujui' && $p->tagihan && $p->tagihan->status === 'lunas')
                                    <button type="button"
                                            data-url="{{ route('penghuni.tagihan-sewa.kwitansi', $p->tagihan->id_tagihan) }}"
                                            onclick="openKwitansiModal(this.dataset.url)"
                                            class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition cursor-pointer">
                                        Cetak PDF
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada riwayat pembayaran untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($items, 'hasPages') && $items->hasPages())
            <div class="mt-4 pt-3 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</main>
@endsection

@section('overlays')
<x-ui.kwitansi-modal />
@endsection
