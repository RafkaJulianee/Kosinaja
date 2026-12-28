<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran #{{ $nomorKwitansi }} - {{ $kos?->nama_kos ?? 'Kosin Aja' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <x-ui.tailwind-config />
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        @media print {
            body { background: #ffffff !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .receipt-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-6 px-4 text-slate-900">
    <div class="max-w-2xl mx-auto space-y-4">
        {{-- Action Bar (Hidden when printing) --}}
        <div class="no-print flex flex-wrap items-center justify-between gap-2">
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                &larr; Kembali
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>

        {{-- Receipt Card --}}
        <article class="receipt-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="bg-[#0B1220] text-white px-6 sm:px-8 py-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-sm font-extrabold">K</span>
                        <span class="text-base font-extrabold tracking-tight">Kosin Aja</span>
                    </div>
                    <p class="mt-2 text-xs text-slate-300">Kwitansi Bukti Pembayaran Sewa Kos</p>
                </div>

                <div class="text-left sm:text-right">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 px-3 py-1 text-[11px] font-extrabold tracking-wider text-emerald-300 uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        LUNAS
                    </span>
                    <p class="mt-2 text-xs font-bold text-white tabular-nums">{{ $nomorKwitansi }}</p>
                    <p class="text-[11px] text-slate-400">Invoice #INV-{{ str_pad((string) $tagihan->id_tagihan, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>

            {{-- Body --}}
            <div class="p-6 sm:p-8 space-y-6">
                {{-- Two-Column Meta --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pb-5 border-b border-slate-100">
                    <div>
                        <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Diterima Dari (Penghuni)</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $penghuni?->nama ?? '-' }}</p>
                        <p class="text-xs text-slate-600">{{ $penghuni?->email ?? '-' }}</p>
                        @if (!empty($penghuni?->no_hp))
                            <p class="text-xs text-slate-600 tabular-nums">{{ $penghuni->no_hp }}</p>
                        @endif
                    </div>

                    <div class="sm:text-right">
                        <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Properti &amp; Pengelola</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ $kos?->nama_kos ?? 'Kos' }}</p>
                        <p class="text-xs text-slate-600">{{ $kos?->alamat ?? '-' }}</p>
                        <p class="text-xs text-slate-500 mt-0.5">Pengelola: {{ $adminKos?->nama ?? '-' }}</p>
                    </div>
                </div>

                {{-- Detail Table --}}
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Keterangan Pembayaran</th>
                                <th class="py-3 px-4 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-900">Sewa Kamar {{ $kamar?->nama_kamar ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Tanggal Tagihan: {{ $tagihan->tanggal_tagihan ? $tagihan->tanggal_tagihan->translatedFormat('d M Y') : '-' }}
                                        &bull;
                                        Jatuh Tempo: {{ $tagihan->tanggal_jatuh_tempo ? $tagihan->tanggal_jatuh_tempo->translatedFormat('d M Y') : '-' }}
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $nominalBayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t border-slate-200">
                                <td class="py-3.5 px-4 text-xs font-extrabold uppercase tracking-wider text-slate-700">Total Dibayar</td>
                                <td class="py-3.5 px-4 text-right text-base font-extrabold text-emerald-700 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format((float) $nominalBayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Verification Info --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-emerald-50/70 border border-emerald-200/80 p-4 text-xs">
                    <div>
                        <p class="text-[10.5px] font-bold uppercase tracking-wider text-emerald-700">Status Pembayaran</p>
                        <p class="mt-0.5 font-extrabold text-emerald-900">Terverifikasi &amp; Lunas</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-[10.5px] font-bold uppercase tracking-wider text-emerald-700">Tanggal Lunas</p>
                        <p class="mt-0.5 font-extrabold text-emerald-900 tabular-nums">
                            {{ $tanggalLunas ? $tanggalLunas->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                        </p>
                    </div>
                </div>

                {{-- Footer Note --}}
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-[11px] text-slate-500">
                    <p class="max-w-sm leading-relaxed">
                        Kwitansi ini diterbitkan secara digital oleh platform <strong>Kosin Aja</strong> dan sah sebagai bukti pembayaran sewa kos yang telah diverifikasi pengelola.
                    </p>
                    <div class="sm:text-right shrink-0">
                        <p class="text-[10.5px] text-slate-400">Dicetak pada</p>
                        <p class="font-semibold text-slate-700 tabular-nums">{{ now()->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</body>
</html>
