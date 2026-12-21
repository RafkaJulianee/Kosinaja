@extends('layouts.admin-kos')
@section('title', 'Pengaduan Website - KosinAja Admin Kos')
@section('active_menu', 'pengaduan-sistem')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
        <div class="flex items-start gap-3">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div>
                <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600">Dashboard</a>
                    <span>&gt;</span>
                    <span class="text-slate-600">Pengaduan Website</span>
                </nav>
                <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">Pengaduan Website ke Super Admin</h1>
            </div>
        </div>
        <a href="{{ route('admin.pengaduan-sistem.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition">
            <span>+ Kirim Pengaduan</span>
        </a>
    </header>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl bg-white border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[720px] text-[13px]">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">Judul &amp; Kategori</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggapan Super Admin</th>
                        <th class="py-3 px-5 text-right">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengaduanList as $item)
                        <tr class="hover:bg-slate-50/60 align-top">
                            <td class="py-3.5 px-5">
                                <div class="font-bold text-slate-900">{{ $item->judul }}</div>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-semibold">{{ $item->kategori ?? 'Umum' }}</span>
                                @if ($item->lampiran)
                                    <div class="mt-1.5">
                                        <a href="{{ url('media/' . $item->lampiran) }}" target="_blank" class="text-[11px] font-semibold text-blue-600 hover:underline">Lihat Lampiran</a>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 max-w-[280px]">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 140) }}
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
                            <td class="py-3.5 px-4 text-slate-700 max-w-[260px]">
                                {{ $item->tanggapan ?: 'Belum ada tanggapan.' }}
                            </td>
                            <td class="py-3.5 px-5 text-right text-xs text-slate-500 whitespace-nowrap">
                                {{ $item->created_at?->translatedFormat('d M Y, H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada pengaduan website yang dikirim.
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
