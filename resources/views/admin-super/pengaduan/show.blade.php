@extends('layouts.admin-super')
@section('title', 'Detail Pengaduan Mitra - Kosin Aja')
@section('active_menu', 'pengaduan')

@section('content')
<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[960px] w-full mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                <a href="{{ route('admin-super.pengaduan.index') }}" class="hover:text-slate-600">PENGADUAN MITRA</a> &rsaquo; DETAIL
            </p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">{{ $pengaduan->judul }}</h1>
        </div>
        <a href="{{ route('admin-super.pengaduan.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700">
            &larr; Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <div class="text-xs font-bold text-slate-900">{{ $pengaduan->adminKos?->nama ?? '-' }}</div>
                <div class="text-[11.5px] text-slate-500">{{ $pengaduan->adminKos?->email ?? '-' }} &bull; {{ $pengaduan->adminKos?->kos?->first()?->nama_kos ?? 'Belum ada properti' }}</div>
            </div>
            <div class="text-right">
                <span class="inline-block px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $pengaduan->kategori ?? 'Umum' }}</span>
                <div class="text-[11px] text-slate-400 mt-1">{{ $pengaduan->created_at?->translatedFormat('d M Y, H:i') }}</div>
            </div>
        </div>

        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi Kendala</p>
            <p class="text-[13.5px] text-slate-800 whitespace-pre-line leading-relaxed">{{ $pengaduan->deskripsi }}</p>
        </div>

        @if ($pengaduan->lampiran)
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Lampiran</p>
                <a href="{{ url('media/' . $pengaduan->lampiran) }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                    Buka Lampiran / Screenshot
                </a>
            </div>
        @endif
    </section>

    <form action="{{ route('admin-super.pengaduan.update-status', $pengaduan->id_pengaduan_sistem) }}" method="POST" class="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-4">
        @csrf
        @method('PATCH')

        <h2 class="text-sm font-bold text-slate-900">Perbarui Status &amp; Kirim Tanggapan</h2>

        <div>
            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">Status Penanganan</label>
            <select id="status" name="status" class="w-full sm:w-64 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-semibold text-slate-900">
                <option value="menunggu" {{ $pengaduan->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ $pengaduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div>
            <label for="tanggapan" class="block text-xs font-bold text-slate-700 mb-1.5">Tanggapan untuk Admin Kos</label>
            <textarea id="tanggapan" name="tanggapan" rows="4" placeholder="Tulis penjelasan atau solusi untuk mitra Admin Kos..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-[13px] text-slate-900 focus:bg-white focus:border-slate-900 focus:outline-none">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer">
                Simpan &amp; Kirim Notifikasi
            </button>
        </div>
    </form>
</main>
@endsection
