@extends('layouts.admin-super')
@section('title', 'Edit Paket Langganan — Kosin Aja')
@section('active_menu', 'paket-langganan')

@section('content')
<<<<<<< HEAD
<header class="bg-white border-b border-slate-200/80 px-7 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 text-[12px]">
                <span class="px-3 py-1.5 rounded-lg bg-[#0B0F19] text-white font-bold">Paket</span>
                <span class="px-3 py-1.5 text-slate-600 font-semibold">Transaksi</span>
                <span class="px-3 py-1.5 text-slate-600 font-semibold">Platform</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="px-4 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-bold">+ Tambah Paket Baru</span>
                <span class="w-9 h-9 rounded-full bg-[#0B0F19]"></span>
            </div>
        </header>

        <div class="px-7 py-5 space-y-5">
            <div class="flex items-end justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">Konfigurasi Langganan</span>
                    <h1 class="mt-1.5 text-[26px] font-extrabold text-slate-900">Manajemen Paket Berlangganan</h1>
                    <p class="mt-1 text-[13px] text-slate-500">Atur skema tier harga, batas kapasitas kamar, serta hak akses fitur operasional mitra pemilik kos.</p>
                </div>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-[12px] font-bold text-slate-700">Sistem Billing Aktif (QRIS DANA 24/7)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] font-semibold text-slate-500">Total Paket Tersedia</span>
                    <div class="text-[26px] font-extrabold">3 Paket<br>Aktif</div>
                    <span class="text-[11px] text-slate-600">Starter, Pro &amp; Enterprise</span>
                </div>
                <div class="hero-dark-card rounded-2xl p-5 text-white min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] text-slate-300">Paket Paling Diminati</span>
                    <div class="text-[26px] font-extrabold">Paket Pro<br>(58,6%)</div>
                    <span class="text-[11px] text-emerald-300">34 Mitra Kos Aktif</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] font-semibold text-slate-500">Rata-rata Nilai Langganan</span>
                    <div class="text-[26px] font-extrabold">Rp 365.000 <span class="text-[12px] font-medium text-slate-400">/ Bulan</span></div>
                    <span class="text-[10.5px] font-bold text-[#2563EB]">Metode QRIS DANA</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Starter</div>
                    <div class="text-[30px] font-extrabold">Rp 149.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-3.5 py-2.5 text-[12.5px] font-bold">Batas Maksimal: 15 Kamar</div>
                    <div class="py-2.5 rounded-xl bg-[#F1F5F9] text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
                <div class="bg-white rounded-2xl border-2 border-[#2563EB] p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Pro</div>
                    <div class="text-[30px] font-extrabold text-[#2563EB]">Rp 349.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#EEF4FF] border border-blue-200 px-3.5 py-2.5 text-[12.5px] font-bold text-[#1D4ED8]">Batas Maksimal: 50 Kamar</div>
                    <div class="py-2.5 rounded-xl bg-[#0B0F19] text-white text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Enterprise</div>
                    <div class="text-[30px] font-extrabold">Rp 799.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-3.5 py-2.5 text-[12.5px] font-bold">Batas: 999 Kamar (Unlimited)</div>
                    <div class="py-2.5 rounded-xl bg-[#F1F5F9] text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
            </div>
=======
<main class="px-4 sm:px-6 lg:px-7 py-6 max-w-[780px] w-full mx-auto space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PAKET BERLANGGANAN &rsaquo; EDIT PAKET</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Edit Paket: {{ $paketLangganan->nama_paket }}</h1>
>>>>>>> ce18b4be53834184ee96996581e6135256774272
        </div>
        <a href="{{ route('admin-super.paket-langganan.index') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
            &larr; Kembali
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

    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
        <form method="POST" action="{{ route('admin-super.paket-langganan.update', $paketLangganan) }}" class="space-y-4">
            @csrf
            @method('PUT')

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

        <form id="paket-edit-form" action="{{ route('admin-super.paket-langganan.update', $paketLangganan) }}" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')
            {{-- Nama Paket --}}
            <div>
                <label for="nama-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    NAMA PAKET
                </label>
                <input id="nama-paket"
                       name="nama_paket"
                       type="text"
                       required
                       value="{{ old('nama_paket', $paketLangganan->nama_paket) }}"
                       class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
=======
            <div>
                <label for="nama_paket" class="block text-xs font-bold text-slate-800 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                <input id="nama_paket" name="nama_paket" type="text" required value="{{ old('nama_paket', $paketLangganan->nama_paket) }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
>>>>>>> ce18b4be53834184ee96996581e6135256774272
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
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
                               value="{{ old('harga', $paketLangganan->harga) }}"
                               oninput="formatRupiahInput(this)"
                               class="w-full bg-transparent text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="durasi-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        DURASI MASA AKTIF (HARI)
                    </label>
                    <input id="durasi-paket"
                           name="durasi"
                           type="number"
                           min="1"
                           required
                           value="{{ old('durasi', $paketLangganan->durasi) }}"
                           class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
=======
                    <label for="harga" class="block text-xs font-bold text-slate-800 mb-1.5">Harga (Rp) <span class="text-rose-500">*</span></label>
                    <input id="harga" name="harga" type="number" min="0" required value="{{ old('harga', (int) $paketLangganan->harga) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="durasi" class="block text-xs font-bold text-slate-800 mb-1.5">Durasi (Hari) <span class="text-rose-500">*</span></label>
                    <input id="durasi" name="durasi" type="number" min="1" required value="{{ old('durasi', $paketLangganan->durasi) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="batas_kamar" class="block text-xs font-bold text-slate-800 mb-1.5">Batas Kamar <span class="text-rose-500">*</span></label>
                    <input id="batas_kamar" name="batas_kamar" type="number" min="1" required value="{{ old('batas_kamar', $paketLangganan->batas_kamar) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
>>>>>>> ce18b4be53834184ee96996581e6135256774272
                </div>
            </div>

            <div>
<<<<<<< HEAD
                <label for="batas-kamar" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    BATAS MAKSIMAL KAMAR
                </label>
                <input id="batas-kamar"
                       name="batas_kamar"
                       type="number"
                       min="1"
                       required
                       value="{{ old('batas_kamar', $paketLangganan->batas_kamar) }}"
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
                          class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-3 text-[12.5px] font-medium text-slate-700 leading-relaxed focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition resize-y">{{ old('fitur', $paketLangganan->fitur) }}</textarea>
            </div>

            {{-- Footer Buttons --}}
            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
=======
                <label for="fitur" class="block text-xs font-bold text-slate-800 mb-1.5">Daftar Fitur Paket (Opsional)</label>
                <textarea id="fitur" name="fitur" rows="4"
                          class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">{{ old('fitur', $paketLangganan->fitur) }}</textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
>>>>>>> ce18b4be53834184ee96996581e6135256774272
                <a href="{{ route('admin-super.paket-langganan.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </section>
</main>
@endsection
