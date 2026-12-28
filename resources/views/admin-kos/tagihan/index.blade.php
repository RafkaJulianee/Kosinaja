@extends('layouts.admin-kos')
@section('title', 'Tagihan Sewa - KosinAja')
@section('active_menu', 'tagihan')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">DASHBOARD &rsaquo; TAGIHAN SEWA</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Tagihan &amp; Verifikasi</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.laporan-keuangan.index') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                Laporan Keuangan
            </a>
            <form method="POST" action="{{ route('admin.tagihan.generate-bulanan') }}" onsubmit="return confirm('Buat tagihan bulan ini secara otomatis untuk semua kontrak aktif yang belum ditagih?')">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
                    Generate Tagihan Bulan Ini
                </button>
            </form>
            <a href="{{ route('admin.tagihan.create') }}" class="px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition">
                + Buat Tagihan Baru
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @php $items = $tagihanList ?? collect(); @endphp

    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">PENGHUNI &amp; KAMAR</th>
                        <th class="py-3 px-4">PERIODE</th>
                        <th class="py-3 px-4">JUMLAH TAGIHAN</th>
                        <th class="py-3 px-4">JATUH TEMPO</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 pl-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $t)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4">
                                <div class="font-bold text-slate-900">{{ $t->kontrakSewa?->booking?->penghuni?->nama ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $t->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">{{ $t->periode ?? '-' }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $t->jumlah_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                {{ $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($t->status === 'menunggu_verifikasi' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                @if ($t->status !== 'lunas')
                                    @php
                                        $penghuniWa = $t->kontrakSewa?->booking?->penghuni;
                                        $kamarWa = $t->kontrakSewa?->booking?->kamar;
                                        $adminWa = \Illuminate\Support\Facades\Auth::guard('admin_kos')->user();
                                        $rawPhone = preg_replace('/\D+/', '', (string) ($penghuniWa?->no_hp ?? ''));
                                        if (str_starts_with($rawPhone, '0')) {
                                            $rawPhone = '62' . substr($rawPhone, 1);
                                        } elseif (str_starts_with($rawPhone, '8')) {
                                            $rawPhone = '62' . $rawPhone;
                                        }
                                        $isPhoneValid = (bool) preg_match('/^628\d{8,12}$/', $rawPhone);
                                        $jtLabel = $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-';
                                        $rekeningInfo = $adminWa?->no_rekening
                                            ? " ke " . ($adminWa->nama_bank ?: 'Bank') . " " . $adminWa->no_rekening . ($adminWa->atas_nama_rekening ? " a.n. " . $adminWa->atas_nama_rekening : "")
                                            : "";
                                        $waText = "Halo Kak " . ($penghuniWa?->nama ?? 'Penghuni')
                                            . ", pengingat tagihan sewa " . ($kamarWa?->kos?->nama_kos ?? 'Kos')
                                            . " (" . ($kamarWa?->nama_kamar ?? '-') . ") sebesar Rp "
                                            . number_format((float) $t->jumlah_tagihan, 0, ',', '.')
                                            . ", jatuh tempo " . $jtLabel
                                            . ". Silakan transfer" . $rekeningInfo
                                            . " lalu unggah bukti bayar di portal Kosin Aja. Terima kasih.";
                                    @endphp
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($isPhoneValid)
                                            <a href="https://wa.me/{{ $rawPhone }}?text={{ urlencode($waText) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="px-2.5 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition">
                                                Ingatkan WA
                                            </a>
                                        @else
                                            <span class="px-2.5 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-[11px] font-semibold" title="Format nomor HP penghuni tidak valid (harus 08... / 10-14 digit)">
                                                No. WA Invalid
                                            </span>
                                        @endif
                                        <form method="POST" action="{{ route('admin.tagihan.lunas', $t->id_tagihan) }}" class="inline" onsubmit="return confirm('Tandai tagihan ini lunas dan masukkan nominalnya ke pemasukan Dashboard?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                                                Tandai Lunas
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <span class="text-xs font-semibold text-emerald-600">Lunas</span>
                                        <button type="button"
                                                data-url="{{ route('admin.tagihan.kwitansi', $t->id_tagihan) }}"
                                                onclick="openKwitansiModal(this.dataset.url)"
                                                class="px-2.5 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition cursor-pointer">
                                            Kwitansi PDF
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada tagihan sewa tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection

@section('overlays')
<x-ui.kwitansi-modal />
@endsection
