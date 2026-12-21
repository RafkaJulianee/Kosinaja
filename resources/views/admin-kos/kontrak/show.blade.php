@extends('layouts.admin-kos')
@section('title', 'Detail Kontrak Sewa - KosinAja')
@section('active_menu', 'kontrak')

@section('content')
@php
    $booking = $kontrak->booking;
    $penghuni = $booking?->penghuni;
    $kamar = $booking?->kamar;
    $kos = $kamar?->kos;
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[960px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">KONTRAK SEWA &rsaquo; DETAIL</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">
                Kontrak #KTR-{{ str_pad((string) $kontrak->id_kontrak, 4, '0', STR_PAD_LEFT) }}
            </h1>
        </div>
        <a href="{{ route('admin.kontrak.index') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Penghuni</p>
                <p class="text-sm font-extrabold text-slate-900">{{ $penghuni?->nama ?? '-' }}</p>
                <p class="text-slate-500">{{ $penghuni?->email ?? '-' }} &bull; {{ $penghuni?->no_hp ?: '-' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Properti &amp; Kamar</p>
                <p class="text-sm font-extrabold text-slate-900">{{ $kamar?->nama_kamar ?? '-' }}</p>
                <p class="text-slate-500">{{ $kos?->nama_kos ?? '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Periode Sewa</p>
                <p class="mt-1 font-bold text-slate-900">
                    {{ $kontrak->tanggal_mulai ? \Carbon\Carbon::parse($kontrak->tanggal_mulai)->translatedFormat('d M Y') : '-' }}
                    &ndash;
                    {{ $kontrak->tanggal_berakhir ? \Carbon\Carbon::parse($kontrak->tanggal_berakhir)->translatedFormat('d M Y') : '-' }}
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Total Harga Kontrak</p>
                <p class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">
                    Rp {{ number_format((float) $kontrak->total_harga, 0, ',', '.') }}
                </p>
            </div>
            <div class="rounded-xl border border-slate-200 p-4">
                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Status Kontrak</p>
                <span class="mt-1 inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold {{ $kontrak->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                    {{ ucfirst($kontrak->status) }}
                </span>
            </div>
        </div>

        <div>
            <h2 class="text-sm font-extrabold text-slate-900 mb-3">Daftar Tagihan Terkait</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-2.5 pr-4">ID Tagihan</th>
                            <th class="py-2.5 px-4">Jatuh Tempo</th>
                            <th class="py-2.5 px-4">Jumlah</th>
                            <th class="py-2.5 pl-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kontrak->tagihan as $t)
                            <tr>
                                <td class="py-3 pr-4 font-bold text-slate-900">#INV-{{ str_pad((string) $t->id_tagihan, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3 px-4 text-slate-600">{{ $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-' }}</td>
                                <td class="py-3 px-4 font-bold text-slate-900 tabular-nums">Rp {{ number_format((float) $t->jumlah_tagihan, 0, ',', '.') }}</td>
                                <td class="py-3 pl-4 text-right">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada tagihan untuk kontrak ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
@endsection
