@extends('layouts.admin-super')

@section('title', 'Pengaturan Rekening & QRIS - KosinAja')
@section('active_menu', 'pengaturan-pembayaran')

@section('content')
    <div class="p-6 sm:p-8 max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Pengaturan Rekening &amp; QRIS Platform</h1>
            <p class="mt-1 text-sm text-slate-500">Informasi ini akan ditampilkan kepada calon mitra saat melakukan pendaftaran langganan.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
            <form action="{{ route('admin-super.pengaturan-pembayaran.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_metode" class="block text-sm font-medium text-slate-700 mb-1">Nama Bank / E-Wallet</label>
                    <input type="text" name="nama_metode" id="nama_metode"
                        value="{{ old('nama_metode', $pengaturan->nama_metode ?? '') }}" required
                        placeholder="Contoh: BCA / QRIS DANA"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('nama_metode') border-red-500 @enderror">
                    @error('nama_metode')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_rekening" class="block text-sm font-medium text-slate-700 mb-1">Nomor Rekening / ID Merchant</label>
                    <input type="text" name="nomor_rekening" id="nomor_rekening"
                        value="{{ old('nomor_rekening', $pengaturan->nomor_rekening ?? '') }}" required
                        placeholder="Contoh: 1234567890"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('nomor_rekening') border-red-500 @enderror">
                    @error('nomor_rekening')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="atas_nama" class="block text-sm font-medium text-slate-700 mb-1">Atas Nama</label>
                    <input type="text" name="atas_nama" id="atas_nama"
                        value="{{ old('atas_nama', $pengaturan->atas_nama ?? '') }}" required
                        placeholder="Contoh: PT KosinAja Indonesia"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('atas_nama') border-red-500 @enderror">
                    @error('atas_nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gambar_qris" class="block text-sm font-medium text-slate-700 mb-1">
                        Gambar QRIS <span class="text-slate-400 font-normal">(Opsional, JPG/PNG maks. 2MB)</span>
                    </label>
                    @if (!empty($pengaturan?->gambar_qris))
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $pengaturan->gambar_qris) }}" alt="QRIS Platform"
                                class="h-40 w-40 object-contain rounded-xl border border-slate-200 p-2 bg-slate-50">
                        </div>
                    @endif
                    <input type="file" name="gambar_qris" id="gambar_qris" accept="image/*"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 @error('gambar_qris') border-red-500 @enderror">
                    @error('gambar_qris')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="rounded-xl bg-[#0B0F19] hover:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition cursor-pointer">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
