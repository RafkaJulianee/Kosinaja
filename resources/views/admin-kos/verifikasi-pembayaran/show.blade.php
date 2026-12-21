@extends('layouts.admin-kos')
@section('title', 'Detail Pembayaran Sewa - KosinAja')
@section('active_menu', 'tagihan')

@section('content')
@php
    $tagihan = $pembayaran->tagihan;
    $kontrak = $tagihan?->kontrakSewa;
    $booking = $kontrak?->booking;
    $penghuni = $booking?->penghuni;
    $kamar = $booking?->kamar;
    $kos = $kamar?->kos;
    $buktiUrl = $pembayaran->bukti_pembayaran ? url('media/' . $pembayaran->bukti_pembayaran) : null;
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[960px] w-full mx-auto space-y-5">
    {{-- Top Action Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('admin.verifikasi.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors">
            <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Verifikasi Pembayaran</span>
        </a>

        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm cursor-pointer">
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    {{-- Detail & Receipt Card --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1220] text-white p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[20px] font-bold tracking-tight">KosinAja</span>
                    <span class="px-2 py-0.5 rounded bg-blue-500/20 border border-blue-400/30 text-blue-300 text-[10.5px] font-semibold">Bukti &amp; Kwitansi Pembayaran</span>
                </div>
                <p class="text-[12px] text-slate-400 mt-1">
                    {{ $kos?->nama_kos ?? 'Properti Kos' }} &bull; {{ $kos?->alamat ?? '-' }}
                </p>
            </div>

            <div class="text-left sm:text-right">
                @if ($pembayaran->status === 'disetujui')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-semibold">
                        LUNAS &amp; TERVERIFIKASI
                    </span>
                @elseif ($pembayaran->status === 'menunggu_verifikasi')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-[11px] font-semibold">
                        MENUNGGU VERIFIKASI
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-[11px] font-semibold">
                        DITOLAK
                    </span>
                @endif
                <p class="text-[13px] font-bold text-white mt-1.5 tabular-nums">#PAY-{{ str_pad((string) $pembayaran->id_pembayaran, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px]">
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">DITERIMA DARI</p>
                    <p class="font-bold text-slate-900 text-[15px]">{{ $penghuni?->nama ?? '-' }}</p>
                    <p class="text-slate-600 text-[12px] mt-0.5">
                        {{ $kamar?->nama_kamar ?? '-' }} &bull; Ref #INV-{{ str_pad((string) ($tagihan?->id_tagihan ?? 0), 4, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">INFORMASI PEMBAYARAN</p>
                    <p class="font-semibold text-slate-900">Nominal: <span class="text-emerald-700 font-bold tabular-nums">Rp {{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}</span></p>
                    <p class="text-slate-600 text-[12px] mt-0.5">
                        Tanggal: {{ $pembayaran->tanggal_pembayaran ? $pembayaran->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                    </p>
                </div>
            </div>

            @if ($buktiUrl)
                <div class="rounded-xl border border-slate-200/80 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">BUKTI TRANSFER / PEMBAYARAN</p>
                    <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer" class="inline-block">
                        <img src="{{ $buktiUrl }}" alt="Bukti Pembayaran" class="max-h-96 rounded-xl border border-slate-200 object-contain">
                    </a>
                </div>
            @endif

            @if ($pembayaran->status === 'menunggu_verifikasi')
                <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2 border-t border-slate-100 print:hidden">
                    <form method="POST" action="{{ route('admin.verifikasi.tolak', $pembayaran->id_pembayaran) }}" onsubmit="return confirm('Yakin ingin menolak bukti pembayaran ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                            Tolak Pembayaran
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.verifikasi.setujui', $pembayaran->id_pembayaran) }}" onsubmit="return confirm('Setujui pembayaran ini? Status tagihan akan menjadi lunas dan pemasukan masuk ke Dashboard.')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm cursor-pointer">
                            Setujui Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
