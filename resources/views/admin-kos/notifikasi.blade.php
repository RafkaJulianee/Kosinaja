@extends('layouts.admin-kos')
@section('title', 'Notifikasi - KosinAja')
@section('active_menu', 'notifikasi')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; NOTIFIKASI</p>
        <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Pusat Notifikasi Admin Kos</h1>
    </div>

    @php $items = $notifikasiList ?? collect(); @endphp

    <section class="rounded-2xl bg-white border border-slate-200/80 divide-y divide-slate-100">
        @forelse ($items as $n)
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 {{ $n->status === 'belum_dibaca' ? 'bg-blue-50/40' : '' }}">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ $n->judul }}</h3>
                    <p class="mt-1 text-xs text-slate-600">{{ $n->pesan }}</p>
                    <p class="mt-1.5 text-[11px] text-slate-400">
                        {{ $n->tanggal ? $n->tanggal->translatedFormat('d M Y, H:i') : '-' }}
                    </p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold shrink-0 {{ $n->status === 'belum_dibaca' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $n->status === 'belum_dibaca' ? 'Baru' : 'Dibaca' }}
                </span>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-slate-400">
                Belum ada notifikasi masuk.
            </div>
        @endforelse
    </section>
</main>
@endsection
