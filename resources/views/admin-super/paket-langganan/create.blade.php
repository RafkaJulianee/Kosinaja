<<<<<<< HEAD
﻿@extends('layouts.admin-super')
@section('title', 'Tambah Paket Berlangganan — Kosin Aja')
=======
@extends('layouts.admin-super')
@section('title', 'Tambah Paket Langganan — Kosin Aja')
>>>>>>> ce18b4be53834184ee96996581e6135256774272
@section('active_menu', 'paket-langganan')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-6 max-w-[1160px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PAKET BERLANGGANAN &rsaquo; TAMBAH BARU</p>
            <h1 class="text-[22px] font-extrabold text-slate-900 tracking-tight">Tambah Paket Langganan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Isi detail paket di kiri dan lihat pratinjau kartu paketnya secara langsung di kanan.</p>
        </div>
        <a href="{{ route('admin-super.paket-langganan.index') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali ke Daftar Paket
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<<<<<<< HEAD
        {{-- Form --}}
                @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
<form id="paket-form" action="{{ route('admin-super.paket-langganan.store') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            {{-- Nama Paket --}}
            <div>
                <label for="nama-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    NAMA PAKET
                </label>
                <input id="nama-paket"
                       name="nama_paket"
                       type="text"
                       required
                       value="Paket Pro"
                       placeholder="Contoh: Paket Pro"
                       class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
            </div>
=======
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Form Input --}}
        <section class="lg:col-span-7 rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
            <form method="POST" action="{{ route('admin-super.paket-langganan.store') }}" class="space-y-4">
                @csrf
>>>>>>> ce18b4be53834184ee96996581e6135256774272

                <div>
<<<<<<< HEAD
                    <label for="harga-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        HARGA PAKET (RP)
                    </label>
                    <div class="mt-1.5 flex items-center rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                        <span class="text-[12.5px] font-semibold text-slate-400 mr-2 select-none">Rp</span>
                        <input id="harga-paket"
                               name="harga"
                               type="text"
                               required
                               value="349.000"
                               oninput="formatRupiahInput(this)"
                               placeholder="349.000"
                               class="w-full bg-transparent text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none">
=======
                    <label for="nama_paket" class="block text-xs font-bold text-slate-800 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                    <input id="nama_paket" name="nama_paket" type="text" required value="{{ old('nama_paket') }}"
                           oninput="updatePreview()"
                           placeholder="Contoh: Paket Pemula, Paket Juragan, Paket Sultan"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="harga" class="block text-xs font-bold text-slate-800 mb-1.5">Harga (Rp) <span class="text-rose-500">*</span></label>
                        <input id="harga" name="harga" type="number" min="0" required value="{{ old('harga', 150000) }}"
                               oninput="updatePreview()"
                               placeholder="150000"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="durasi" class="block text-xs font-bold text-slate-800 mb-1.5">Durasi (Hari) <span class="text-rose-500">*</span></label>
                        <input id="durasi" name="durasi" type="number" min="1" required value="{{ old('durasi', 30) }}"
                               oninput="updatePreview()"
                               placeholder="30"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="batas_kamar" class="block text-xs font-bold text-slate-800 mb-1.5">Batas Kamar <span class="text-rose-500">*</span></label>
                        <input id="batas_kamar" name="batas_kamar" type="number" min="1" required value="{{ old('batas_kamar', 25) }}"
                               oninput="updatePreview()"
                               placeholder="25"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
>>>>>>> ce18b4be53834184ee96996581e6135256774272
                    </div>
                </div>

                <div>
<<<<<<< HEAD
                    <label for="durasi-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        DURASI MASA AKTIF (HARI)
                    </label>
                    <input id="durasi-paket"
                           name="durasi"
                           type="number"
                           min="1"
                           required
                           value="30"
                           class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                </div>
            </div>

            {{-- Batas Maksimal Kamar --}}
            <div>
                <label for="batas-kamar" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    BATAS MAKSIMAL KAMAR
                </label>
                <input id="batas-kamar"
                       name="batas_kamar"
                       type="number"
                       min="1"
                       required
                       value="50"
                       class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                <p class="mt-1.5 text-[11px] text-slate-400">
                    Jumlah kamar maksimal yang dapat dikelola Admin Kos pada paket ini.
                </p>
            </div>

            {{-- Daftar Fitur Paket --}}
            <div>
                <label for="fitur-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    DAFTAR FITUR PAKET
                </label>
                <textarea id="fitur-paket"
                          name="fitur"
                          rows="4"
                          required
                          class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-3 text-[12.5px] font-medium text-slate-700 leading-relaxed focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition resize-y">â€¢ Manajemen hingga 50 unit kamar &amp; kontrak digital
â€¢ Tagihan sewa otomatis &amp; verifikasi QRIS DANA
â€¢ Pengingat tagihan via WhatsApp &amp; export laporan PDF/Excel
â€¢ Prioritas tampil di katalog kos &amp; akses multi-admin</textarea>
            </div>

            {{-- Footer Buttons --}}
            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin-super.paket-langganan.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Paket Langganan</span>
                </button>
            </div>
        </form>
=======
                    <label for="fitur" class="block text-xs font-bold text-slate-800 mb-1.5">Daftar Fitur Paket (Pisahkan per baris atau koma)</label>
                    <textarea id="fitur" name="fitur" rows="5"
                              oninput="updatePreview()"
                              placeholder="Manajemen kamar & booking otomatis&#10;Generate tagihan bulanan 1 klik&#10;Pengingat tagihan via WhatsApp&#10;Laporan keuangan Export Excel & PDF&#10;Pembayaran otomatis Midtrans"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">{{ old('fitur') }}</textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin-super.paket-langganan.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Simpan Paket Langganan
                    </button>
                </div>
            </form>
        </section>

        {{-- Live Preview Card --}}
        <aside class="lg:col-span-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">PRATINJAU KARTU PAKET</p>
            <div class="rounded-2xl bg-[#0B1220] text-white border border-slate-800 p-6 shadow-lg">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 id="prevNama" class="text-lg font-extrabold tracking-tight">Paket Baru</h3>
                        <p id="prevMeta" class="text-[11.5px] text-slate-400 mt-0.5">Durasi aktif 30 hari &bull; Maks. 25 kamar</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-blue-500/20 border border-blue-400/30 text-blue-300 text-[10.5px] font-bold">
                        Preview
                    </span>
                </div>

                <div class="mt-5 pb-4 border-b border-white/10 flex items-baseline gap-1.5">
                    <span id="prevHarga" class="text-3xl font-extrabold tracking-tight tabular-nums">Rp 150.000</span>
                    <span id="prevDurasi" class="text-xs text-slate-400">/ 30 hari</span>
                </div>

                <div class="mt-4 space-y-2">
                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Fitur Termasuk</p>
                    <div id="prevFitur" class="space-y-1.5 text-[12.5px] text-slate-200">
                        <p class="text-xs text-slate-400">Ketik daftar fitur di sebelah kiri untuk melihat pratinjau.</p>
                    </div>
                </div>
            </div>
        </aside>
>>>>>>> ce18b4be53834184ee96996581e6135256774272
    </div>
</main>
@endsection

@push('scripts')
<script>
function updatePreview() {
    const nama = (document.getElementById('nama_paket')?.value || '').trim() || 'Paket Baru';
    const harga = Number(document.getElementById('harga')?.value || 0);
    const durasi = Number(document.getElementById('durasi')?.value || 30);
    const kamar = Number(document.getElementById('batas_kamar')?.value || 1);
    const fiturRaw = (document.getElementById('fitur')?.value || '').trim();

    document.getElementById('prevNama').textContent = nama;
    document.getElementById('prevMeta').textContent = `Durasi aktif ${durasi} hari • Maks. ${kamar} kamar`;
    document.getElementById('prevHarga').textContent = 'Rp ' + Math.round(harga).toLocaleString('id-ID');
    document.getElementById('prevDurasi').textContent = `/ ${durasi} hari`;

    const fiturWrap = document.getElementById('prevFitur');
    const items = fiturRaw.split(/[\r\n,]+/).map(s => s.trim()).filter(Boolean);
    if (items.length === 0) {
        fiturWrap.innerHTML = '<p class="text-xs text-slate-400">Akses penuh seluruh fitur operasional KosinAja.</p>';
    } else {
        fiturWrap.innerHTML = items.map(ft =>
            `<div class="flex items-start gap-2"><span class="text-emerald-400 font-bold">✓</span><span>${ft.replace(/</g, '&lt;')}</span></div>`
        ).join('');
    }
}
document.addEventListener('DOMContentLoaded', updatePreview);
</script>
@endpush
<<<<<<< HEAD




=======
>>>>>>> ce18b4be53834184ee96996581e6135256774272
