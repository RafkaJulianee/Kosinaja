@extends('layouts.penghuni')

@section('title', 'Beranda Penghuni - Kosin Aja')
@section('active_menu', 'beranda')

@push('styles')
    <x-ui.tailwind-config />
@endpush

@section('content')
@php
    $kamar = $kontrakAktif?->booking?->kamar;
    $kos = $kamar?->kos;
    $totalUnpaid = ($tagihanBelumLunas ?? collect())->sum('jumlah_tagihan');
    $unpaidCount = ($tagihanBelumLunas ?? collect())->count();
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    {{-- Welcome Hero Card --}}
    <section class="rounded-3xl bg-gradient-to-br from-[#0B1220] via-[#121D33] to-[#1A2947] text-white p-6 sm:p-7 shadow-md">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[11px] font-semibold text-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    {{ $kontrakAktif ? 'Penghuni Aktif' : 'Portal Penghuni' }}
                </span>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight">
                    Selamat Datang, {{ $penghuni->nama }}!
                </h1>
                <p class="text-xs sm:text-[13px] text-slate-300">
                    @if ($kontrakAktif && $kamar && $kos)
                        {{ $kamar->nama_kamar }} &bull; {{ $kos->nama_kos }}
                        @if ($kontrakAktif->tanggal_berakhir)
                            &bull; Kontrak s/d {{ \Carbon\Carbon::parse($kontrakAktif->tanggal_berakhir)->translatedFormat('d M Y') }}
                        @endif
                    @else
                        Belum ada kontrak sewa aktif saat ini.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($unpaidCount > 0)
                    <a href="{{ route('penghuni.tagihan-sewa') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#2563EB] hover:bg-blue-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition">
                        <span>Bayar Tagihan ({{ $unpaidCount }})</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif
                <a href="{{ route('penghuni.informasi-kamar') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 text-xs font-bold text-white transition">
                    <span>Info Kamar</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 4 Status Summary Cards --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <a href="{{ route('penghuni.tagihan-sewa') }}" class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 hover:border-blue-300 transition shadow-2xs">
            <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">TAGIHAN BELUM LUNAS</span>
            <div class="mt-2 text-lg sm:text-xl font-extrabold text-slate-900 tabular-nums">
                Rp {{ number_format((float) $totalUnpaid, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] {{ $unpaidCount > 0 ? 'text-amber-600 font-semibold' : 'text-emerald-600 font-semibold' }}">
                {{ $unpaidCount > 0 ? $unpaidCount . ' tagihan perlu dibayar' : 'Semua tagihan lunas' }}
            </p>
        </a>

        <a href="{{ route('penghuni.kontrak-sewa') }}" class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 hover:border-blue-300 transition shadow-2xs">
            <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">STATUS KONTRAK</span>
            <div class="mt-2 text-lg sm:text-xl font-extrabold {{ $kontrakAktif ? 'text-emerald-700' : 'text-slate-700' }}">
                {{ $kontrakAktif ? 'Aktif' : 'Belum Ada' }}
            </div>
            <p class="mt-1 text-[11px] text-slate-500 truncate">
                {{ $kontrakAktif && $kontrakAktif->tanggal_berakhir ? 's/d ' . \Carbon\Carbon::parse($kontrakAktif->tanggal_berakhir)->translatedFormat('d M Y') : 'Lihat detail kontrak' }}
            </p>
        </a>

        <a href="{{ route('penghuni.pengaduan') }}" class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 hover:border-blue-300 transition shadow-2xs">
            <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">PENGADUAN AKTIF</span>
            <div class="mt-2 text-lg sm:text-xl font-extrabold text-slate-900 tabular-nums">
                {{ $pengaduanAktif ?? 0 }} Laporan
            </div>
            <p class="mt-1 text-[11px] text-slate-500">Sedang diproses</p>
        </a>

        <a href="{{ route('penghuni.notifikasi') }}" class="rounded-2xl bg-white border border-slate-200/80 p-4 sm:p-5 hover:border-blue-300 transition shadow-2xs">
            <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">NOTIFIKASI BARU</span>
            <div class="mt-2 text-lg sm:text-xl font-extrabold text-slate-900 tabular-nums">
                {{ $notifikasiBelumDibaca ?? 0 }} Pesan
            </div>
            <p class="mt-1 text-[11px] text-slate-500">Belum dibaca</p>
        </a>
    </section>

    {{-- Aksi Cepat --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
        <h2 class="text-sm font-extrabold text-slate-900 mb-3.5">Aksi Cepat</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('penghuni.tagihan-sewa') }}" class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-blue-50/70 hover:border-blue-200 p-3.5 transition">
                <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 font-bold text-xs">Rp</span>
                <span class="text-xs font-bold text-slate-800">Bayar Tagihan</span>
            </a>
            <a href="{{ route('penghuni.pengaduan.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-rose-50/70 hover:border-rose-200 p-3.5 transition">
                <span class="w-9 h-9 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 font-bold text-xs">!</span>
                <span class="text-xs font-bold text-slate-800">Buat Keluhan</span>
            </a>
            <a href="{{ route('penghuni.riwayat-pembayaran') }}" class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-emerald-50/70 hover:border-emerald-200 p-3.5 transition">
                <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 font-bold text-xs">&#10003;</span>
                <span class="text-xs font-bold text-slate-800">Riwayat Bayar</span>
            </a>
            <a href="{{ route('penghuni.profil') }}" class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 hover:bg-slate-100 p-3.5 transition">
                <span class="w-9 h-9 rounded-lg bg-slate-200 text-slate-700 flex items-center justify-center shrink-0 font-bold text-xs">&#9786;</span>
                <span class="text-xs font-bold text-slate-800">Profil Saya</span>
            </a>
        </div>
    </section>

    {{-- Tagihan Perlu Dibayar --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
        <div class="flex items-center justify-between gap-2 mb-3">
            <h2 class="text-sm font-extrabold text-slate-900">Tagihan Perlu Dibayar</h2>
            <a href="{{ route('penghuni.tagihan-sewa') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua &rarr;</a>
        </div>

        <div class="divide-y divide-slate-100 text-xs">
            @forelse ($tagihanBelumLunas ?? [] as $t)
                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-slate-900">{{ $t->periode ?? 'Tagihan Sewa' }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Jatuh tempo: {{ $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-' }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-slate-900 tabular-nums">Rp {{ number_format((float) $t->jumlah_tagihan, 0, ',', '.') }}</span>
                        <a href="{{ route('penghuni.tagihan-sewa') }}" class="px-3 py-1.5 rounded-lg bg-[#0B1220] text-white text-[11px] font-bold hover:bg-slate-800 transition">
                            Bayar
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    Tidak ada tagihan yang perlu dibayar saat ini.
                </div>
            @endforelse
        </div>
    </section>
</main>
@endsection
