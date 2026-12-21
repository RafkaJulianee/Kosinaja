@extends('layouts.admin-kos')
@section('title', 'Kontrak Sewa - KosinAja')
@section('active_menu', 'kontrak')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; KONTRAK SEWA</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Kontrak Sewa Penghuni</h1>
        </div>
    </div>

    @php
        $items = $kontrakList ?? collect();
        $aktifCount = $items->where('status', 'aktif')->count();
        $berakhirCount = $items->where('status', '!=', 'aktif')->count();
    @endphp

    {{-- KPI Summary --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-[#0B1220] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL KONTRAK AKTIF</span>
            <div class="mt-2 text-2xl font-extrabold tabular-nums">{{ $aktifCount }} Kontrak</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">KONTRAK BERAKHIR / SELESAI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $berakhirCount }} Kontrak</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL SEMUA KONTRAK</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $items->count() }} Kontrak</div>
        </div>
    </section>

    {{-- Table --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID KONTRAK</th>
                        <th class="py-3 px-4">PENGHUNI &amp; KAMAR</th>
                        <th class="py-3 px-4">PERIODE SEWA</th>
                        <th class="py-3 px-4">TOTAL HARGA</th>
                        <th class="py-3 px-4">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $k)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-900 tabular-nums">
                                <a href="{{ route('admin.kontrak.show', $k) }}" class="text-blue-600 hover:underline">
                                    #KTR-{{ str_pad((string) $k->id_kontrak, 4, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $k->booking?->penghuni?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $k->booking?->kamar?->nama_kamar ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                {{ $k->tanggal_mulai ? \Carbon\Carbon::parse($k->tanggal_mulai)->translatedFormat('d M Y') : '-' }}
                                &ndash;
                                {{ $k->tanggal_berakhir ? \Carbon\Carbon::parse($k->tanggal_berakhir)->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $k->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $k->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($k->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada kontrak sewa. Kontrak akan otomatis dibuat saat Anda menyetujui pengajuan booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
