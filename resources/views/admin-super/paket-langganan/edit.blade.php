@extends('layouts.admin-super')
@section('title', 'Edit Paket Langganan — Kosin Aja')
@section('active_menu', 'paket-langganan')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-6 max-w-[780px] w-full mx-auto space-y-5">
    <div class="flex items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PAKET BERLANGGANAN &rsaquo; EDIT PAKET</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Edit Paket: {{ $paketLangganan->nama_paket }}</h1>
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

            <div>
                <label for="nama_paket" class="block text-xs font-bold text-slate-800 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                <input id="nama_paket" name="nama_paket" type="text" required value="{{ old('nama_paket', $paketLangganan->nama_paket) }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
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
                </div>
            </div>

            <div>
                <label for="fitur" class="block text-xs font-bold text-slate-800 mb-1.5">Daftar Fitur Paket (Opsional)</label>
                <textarea id="fitur" name="fitur" rows="4"
                          class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm font-medium text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">{{ old('fitur', $paketLangganan->fitur) }}</textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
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
