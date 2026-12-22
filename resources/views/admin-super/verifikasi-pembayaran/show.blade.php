@extends('layouts.admin-super')
@section('title', 'Detail Verifikasi Pembayaran — Kosin Aja')
@section('active_menu', 'verifikasi-pembayaran')

@section('content')
@php
    $langganan = $pembayaran->langganan;
    $adminKos = $langganan?->adminKos;
    $paket = $langganan?->paket;
    $buktiRaw = (string) ($pembayaran->bukti_pembayaran ?? '');
    $isMidtrans = $buktiRaw === '' || str_starts_with($buktiRaw, 'midtrans:');
    $buktiUrl = ! $isMidtrans ? url('media/' . $buktiRaw) : null;
@endphp

<main class="px-4 sm:px-6 lg:px-7 py-6 max-w-[920px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">VERIFIKASI PEMBAYARAN &rsaquo; DETAIL</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">
                Pembayaran #PAY-{{ str_pad((string) $pembayaran->id_pembayaran_langganan, 4, '0', STR_PAD_LEFT) }}
            </h1>
        </div>
        <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1220] text-white p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MITRA ADMIN KOS</p>
                <h2 class="text-lg font-extrabold mt-0.5">{{ $adminKos?->nama ?? '-' }}</h2>
                <p class="text-xs text-slate-300">{{ $adminKos?->email ?? '-' }} &bull; {{ $adminKos?->no_hp ?: '-' }}</p>
            </div>

            <div class="text-left sm:text-right">
                @if ($pembayaran->status === 'disetujui')
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-xs font-bold">Disetujui</span>
                @elseif ($pembayaran->status === 'ditolak')
                    <span class="px-3 py-1 rounded-full bg-rose-500/20 border border-rose-400/30 text-rose-300 text-xs font-bold">Ditolak</span>
                @else
                    <span class="px-3 py-1 rounded-full bg-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold">Menunggu Verifikasi</span>
                @endif
                <div class="mt-2 text-2xl font-extrabold tabular-nums">
                    Rp {{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Paket Berlangganan</p>
                    <p class="text-sm font-extrabold text-slate-900">{{ $paket?->nama_paket ?? '-' }}</p>
                    <p class="text-slate-500">Durasi {{ $paket?->durasi ?? 30 }} hari &bull; Maks. {{ $paket?->batas_kamar ?? '-' }} kamar</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Waktu Pembayaran</p>
                    <p class="text-sm font-extrabold text-slate-900">
                        {{ $pembayaran->tanggal_pembayaran ? $pembayaran->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                    </p>
                    <p class="text-slate-500">Status Langganan: {{ ucfirst($langganan?->status ?? '-') }}</p>
                </div>
            </div>

            @if ($buktiUrl)
                <div class="rounded-xl border border-slate-200 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Bukti Transfer / Pembayaran</p>
                    <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer">
                        <img src="{{ $buktiUrl }}" alt="Bukti Pembayaran" class="max-h-96 rounded-xl border border-slate-200 object-contain">
                    </a>
                </div>
            @else
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0 font-bold">✓</span>
                    <div>
                        <p class="text-xs font-extrabold text-emerald-900">Pembayaran Otomatis via Midtrans Gateway</p>
                        <p class="text-[11.5px] text-emerald-700">Transaksi diverifikasi otomatis oleh Midtrans sehingga tidak memerlukan unggahan bukti transfer manual.</p>
                    </div>
                </div>
            @endif

            @if ($pembayaran->status === 'menunggu_verifikasi')
                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2.5">
                    <form method="POST" action="{{ route('admin-super.verifikasi-pembayaran.tolak', $pembayaran) }}"
                          onsubmit="return confirm('Yakin ingin menolak pembayaran langganan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                            Tolak Pembayaran
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin-super.verifikasi-pembayaran.setujui', $pembayaran) }}"
                          onsubmit="return confirm('Setujui pembayaran ini dan aktifkan paket langganan Admin Kos?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                            Setujui &amp; Aktifkan Paket
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
