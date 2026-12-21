@extends('layouts.admin-kos')
@section('title', 'Kirim Pengaduan Website - KosinAja Admin Kos')
@section('active_menu', 'pengaduan-sistem')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[900px] w-full mx-auto">
    <header class="mb-5">
        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600">Dashboard</a>
            <span>&gt;</span>
            <a href="{{ route('admin.pengaduan-sistem.index') }}" class="hover:text-slate-600">Pengaduan Website</a>
            <span>&gt;</span>
            <span class="text-slate-600">Buat Baru</span>
        </nav>
        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">Kirim Pengaduan Website</h1>
        <p class="text-[13px] text-slate-500 mt-1">Laporkan kendala teknis, bug, pembayaran langganan, atau masukan langsung ke Super Admin Kosin Aja.</p>
    </header>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.pengaduan-sistem.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl bg-white border border-slate-200/80 p-6 space-y-4">
        @csrf

        <div>
            <label for="judul" class="block text-xs font-bold text-slate-800 mb-1.5">Judul Pengaduan <span class="text-rose-500">*</span></label>
            <input id="judul" name="judul" type="text" required value="{{ old('judul') }}" placeholder="Contoh: Gagal mengunggah foto kamar" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-[13px] text-slate-900 focus:bg-white focus:border-slate-900 focus:outline-none">
        </div>

        <div>
            <label for="kategori" class="block text-xs font-bold text-slate-800 mb-1.5">Kategori</label>
            <select id="kategori" name="kategori" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-[13px] text-slate-900 focus:bg-white focus:border-slate-900 focus:outline-none">
                @foreach (['Bug / Error Website', 'Pembayaran & Langganan', 'Akun & Login', 'Saran Fitur', 'Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-xs font-bold text-slate-800 mb-1.5">Deskripsi Kendala <span class="text-rose-500">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Jelaskan kendala yang dialami secara rinci..." class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-[13px] text-slate-900 focus:bg-white focus:border-slate-900 focus:outline-none">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label for="lampiran" class="block text-xs font-bold text-slate-800 mb-1.5">Lampiran Screenshot / Bukti (Opsional)</label>
            <input id="lampiran" name="lampiran" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-[#0B1220] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau PDF (maks. 4MB).</p>
        </div>

        <div class="flex items-center justify-end gap-2.5 pt-2">
            <a href="{{ route('admin.pengaduan-sistem.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">Kirim Pengaduan</button>
        </div>
    </form>
</main>
@endsection
