@extends('layouts.admin-kos')
@section('title', 'Verifikasi Pembayaran - KosinAja')
@section('active_menu', 'tagihan')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; VERIFIKASI PEMBAYARAN</p>
        <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Verifikasi Pembayaran Penghuni</h1>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @php $items = $pembayaranList ?? collect(); @endphp

    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">PENGHUNI &amp; KAMAR</th>
                        <th class="py-3 px-4">TANGGAL BAYAR</th>
                        <th class="py-3 px-4">NOMINAL</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 pl-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $p)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4">
                                <div class="font-bold text-slate-900">{{ $p->tagihan?->kontrakSewa?->booking?->penghuni?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->tagihan?->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                {{ $p->tanggal_pembayaran ? $p->tanggal_pembayaran->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $p->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    {{ $p->status === 'disetujui' ? 'bg-emerald-50 text-emerald-700' : ($p->status === 'menunggu_verifikasi' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-600') }}">
                                    {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    @if ($p->status === 'menunggu_verifikasi')
                                        <form method="POST" action="{{ route('admin.verifikasi.setujui', $p->id_pembayaran) }}" onsubmit="return confirm('Setujui pembayaran sewa ini dan masukkan ke pemasukan Dashboard?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                                                Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.verifikasi.tolak', $p->id_pembayaran) }}" onsubmit="return confirm('Tolak bukti pembayaran ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.verifikasi.show', $p->id_pembayaran) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Belum ada pembayaran sewa yang perlu diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection
