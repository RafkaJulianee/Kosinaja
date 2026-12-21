@extends('layouts.admin-super')
@section('title', 'Pengaduan Mitra - Kosin Aja')
@section('active_menu', 'pengaduan')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; PENGADUAN MITRA</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Pengaduan Website dari Admin Kos</h1>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-[#0B0F19] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengaduan</span>
            <div class="mt-2 text-3xl font-extrabold tabular-nums">{{ $totalPengaduan }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Menunggu</span>
            <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $menungguCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Diproses</span>
            <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $diprosesCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Selesai</span>
            <div class="mt-2 text-3xl font-extrabold text-slate-900 tabular-nums">{{ $selesaiCount }}</div>
        </div>
    </section>

    <section class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden">
        <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center gap-2">
            @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $val => $lbl)
                <a href="{{ route('admin-super.pengaduan.index', $val ? ['status' => $val] : []) }}"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ request('status', '') === $val ? 'bg-[#0B0F19] text-white' : 'bg-slate-50 border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                    {{ $lbl }}
                </a>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px] text-[13px]">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[10.5px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">Mitra Admin Kos</th>
                        <th class="py-3 px-4">Judul &amp; Kategori</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengaduanList as $item)
                        <tr class="hover:bg-slate-50/60">
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900">{{ $item->adminKos?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $item->adminKos?->kos?->first()?->nama_kos ?? ($item->adminKos?->email ?? '-') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $item->judul }}</div>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-semibold">{{ $item->kategori ?? 'Umum' }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item->status === 'selesai')
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">Selesai</span>
                                @elseif ($item->status === 'diproses')
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-[11px] font-semibold">Diproses</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-semibold">Menunggu</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 whitespace-nowrap">
                                {{ $item->created_at?->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <a href="{{ route('admin-super.pengaduan.show', $item->id_pengaduan_sistem) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-semibold">
                                    Tanggapi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada pengaduan website dari mitra Admin Kos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengaduanList->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $pengaduanList->links() }}</div>
        @endif
    </section>
</main>
@endsection
