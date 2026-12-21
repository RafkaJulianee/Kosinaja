@extends('layouts.admin-super')
@section('title', 'Detail Verifikasi Pembayaran — Kosin Aja')
@section('active_menu', 'verifikasi-pembayaran')

@section('content')
@php
<<<<<<< HEAD
    $selectedId = $pembayaran->id_pembayaran;
    $statusLabel = match ($pembayaran->status) {
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        default => 'Menunggu',
    };
    $payment = [
        'id' => $pembayaran->id_pembayaran,
        'kode' => '#PAY-' . str_pad((string) $pembayaran->id_pembayaran, 4, '0', STR_PAD_LEFT),
        'properti' => $pembayaran->langganan?->adminKos?->kos?->first()?->nama_kos ?? 'Belum ada properti',
        'owner' => $pembayaran->langganan?->adminKos?->nama ?? '-',
        'nama' => $pembayaran->langganan?->adminKos?->nama ?? '-',
        'email' => $pembayaran->langganan?->adminKos?->email ?? '-',
        'wa' => $pembayaran->langganan?->adminKos?->no_hp ?? '-',
        'paket' => $pembayaran->langganan?->paket?->nama_paket ?? '-',
        'nominal' => 'Rp ' . number_format($pembayaran->jumlah_bayar, 0, ',', '.'),
        'metode' => 'Transfer / QRIS',
        'waktu' => optional($pembayaran->tanggal_pembayaran)->format('d M Y H:i') ?? '-',
        'waktu_bayar' => optional($pembayaran->tanggal_pembayaran)->format('d M Y H:i') ?? '-',
        'waktu_upload' => optional($pembayaran->created_at)->format('d M Y H:i') ?? '-',
        'status' => $statusLabel,
        'bukti' => $pembayaran->bukti_pembayaran ? asset('storage/' . $pembayaran->bukti_pembayaran) : '',
        'ref' => '#PAY-' . str_pad((string) $pembayaran->id_pembayaran, 4, '0', STR_PAD_LEFT),
        'bank' => '-',
        'rekening' => '-',
        'catatan' => '-',
    ];
=======
    $langganan = $pembayaran->langganan;
    $adminKos = $langganan?->adminKos;
    $paket = $langganan?->paket;
    $buktiUrl = $pembayaran->bukti_pembayaran ? url('media/' . $pembayaran->bukti_pembayaran) : null;
>>>>>>> ce18b4be53834184ee96996581e6135256774272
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
