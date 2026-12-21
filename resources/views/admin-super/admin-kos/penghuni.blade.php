@extends('layouts.admin-super')
@section('title', 'Data Penghuni Kos - ' . $adminKos->nama . ' - Kosin Aja')
@section('active_menu', 'admin-kos')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                <a href="{{ route('admin-super.admin-kos.index') }}" class="hover:text-slate-600">DATA ADMIN KOS</a> &rsaquo; DATA PENGHUNI
            </p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Data Penghuni — {{ $adminKos->nama }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Properti: {{ $adminKos->kos->pluck('nama_kos')->join(', ') ?: 'Belum ada properti' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin-super.admin-kos.show', $adminKos->id_admin_kos) }}" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
                Detail Mitra
            </a>
            <a href="{{ route('admin-super.admin-kos.index') }}" class="px-3.5 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-semibold">
                &larr; Kembali
            </a>
        </div>
    </div>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-[#0B0F19] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Penghuni</span>
            <div class="mt-2 text-3xl font-extrabold tabular-nums">{{ $totalPenghuni }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Akun Penghuni Aktif</span>
            <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $aktifCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Menunggu / Nonaktif</span>
            <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $pendingCount }}</div>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px] text-[13px]">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">Nama Penghuni</th>
                        <th class="py-3 px-4">Kontak</th>
                        <th class="py-3 px-4">Kos &amp; Kamar</th>
                        <th class="py-3 px-4">Tgl Masuk</th>
                        <th class="py-3 px-4">Status Akun</th>
                        <th class="py-3 px-5">Status Sewa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $bk)
                        @php $p = $bk->penghuni; @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900">{{ $p?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p?->pekerjaan ?: '-' }}{{ $p?->instansi ? ' • ' . $p->instansi : '' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-slate-800 font-medium">{{ $p?->email ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $p?->no_hp ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $bk->kamar?->kos?->nama_kos ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $bk->kamar?->nama_kamar ?? '-' }} ({{ $bk->durasi_bulan ?? 1 }} bln)</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">
                                {{ $bk->tanggal_masuk ? $bk->tanggal_masuk->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($p?->status_akun === 'aktif')
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">Aktif</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">{{ ucfirst($p?->status_akun ?? 'Pending') }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                @if ($bk->kontrakSewa)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-semibold">Kontrak {{ ucfirst($bk->kontrakSewa->status) }}</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold">Booking {{ ucfirst($bk->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada penghuni atau pengajuan booking pada properti Admin Kos ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
