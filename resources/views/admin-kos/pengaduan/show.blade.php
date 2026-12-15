@extends('layouts.admin-kos')
@section('title', 'Detail & Tanggapi Pengaduan - KosinAja Admin Kos')
@section('active_menu', 'pengaduan')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">
    <x-admin-kos.page-header title="Detail Pengaduan Penghuni" :breadcrumb="[['label' => 'Dashboard', 'url' => route('admin.dashboard')], ['label' => 'Pengaduan', 'url' => route('admin.pengaduan.index')], ['label' => 'Detail']]">
        <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 text-[13px] font-semibold hover:bg-slate-50 transition">
            &larr; Kembali
        </a>
    </x-admin-kos.page-header>

    @if (session('success'))
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-12 items-start">
        <div class="lg:col-span-7 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">{{ $pengaduan->judul }}</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Oleh <strong>{{ $pengaduan->penghuni->nama ?? '-' }}</strong> &bull;
                        {{ $pengaduan->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }} &bull;
                        {{ $pengaduan->tanggal_pengaduan?->format('d M Y, H:i') ?? $pengaduan->created_at?->format('d M Y, H:i') }}
                    </p>
                </div>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold text-blue-700">
                    {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                </span>
            </div>

            <div class="mt-4 rounded-xl bg-slate-50/70 border border-slate-100 p-4 text-[13px] leading-relaxed text-slate-700">
                {{ $pengaduan->deskripsi }}
            </div>

            @if ($pengaduan->gambar)
                <div class="mt-4">
                    <p class="text-xs font-semibold text-slate-700 mb-2">Foto Lampiran Penghuni:</p>
                    <img src="{{ asset('storage/' . $pengaduan->gambar) }}" alt="Foto Pengaduan" class="max-h-72 rounded-xl border border-slate-200 object-cover">
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Perbarui Status &amp; Kirim Tanggapan</h3>

            <form action="{{ route('admin.pengaduan.update-status', $pengaduan->id_pengaduan) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="mb-1.5 block text-xs font-semibold text-slate-700">Status Penanganan</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        <option value="menunggu_penanganan" @selected($pengaduan->status === 'menunggu_penanganan')>Menunggu Penanganan</option>
                        <option value="diproses" @selected($pengaduan->status === 'diproses')>Sedang Diproses</option>
                        <option value="selesai" @selected($pengaduan->status === 'selesai')>Selesai</option>
                        <option value="ditolak" @selected($pengaduan->status === 'ditolak')>Ditolak</option>
                    </select>
                </div>

                <div>
                    <label for="tanggapan" class="mb-1.5 block text-xs font-semibold text-slate-700">Catatan / Tanggapan ke Penghuni</label>
                    <textarea id="tanggapan" name="tanggapan" rows="3" placeholder="Contoh: Teknisi AC akan datang besok pukul 10:00 WIB." class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none"></textarea>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#0B1220] py-2.5 text-xs font-bold text-white hover:bg-slate-800 transition">
                    Simpan Status Pengaduan
                </button>
            </form>
        </div>
    </div>
</main>
@endsection
