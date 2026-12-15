@extends('layouts.public')

@section('title', 'Registrasi Mitra - KosinAja')

@section('content')
    @include('public.partials.navbar')

    <main class="py-12 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Pendaftaran Mitra KosinAja</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Daftarkan akun Admin Kos Anda dan pilih paket langganan untuk mulai mengelola properti kos.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('registrasi-mitra.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                        class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('nama') border-red-500 @enderror"
                        placeholder="Masukkan nama lengkap Anda">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror"
                        placeholder="email@contoh.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" required
                        class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('no_hp') border-red-500 @enderror"
                        placeholder="081234567890">
                    @error('no_hp')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" id="password" required
                            class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Ulangi password">
                    </div>
                </div>

                <div>
                    <label for="id_paket" class="block text-sm font-medium text-gray-700 mb-1">Paket Langganan</label>
                    <select name="id_paket" id="id_paket" required
                        class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('id_paket') border-red-500 @enderror">
                        <option value="">-- Pilih Paket Langganan --</option>
                        @foreach ($paketList ?? [] as $paket)
                            <option value="{{ $paket->id_paket }}"
                                {{ (string) old('id_paket', request('paket')) === (string) $paket->id_paket ? 'selected' : '' }}>
                                {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_paket')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                @if (!empty($pengaturanPembayaran))
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-sm">
                        <p class="font-semibold text-slate-900 mb-1">Informasi Pembayaran Langganan</p>
                        <p class="text-slate-600">Metode: <span class="font-medium text-slate-900">{{ $pengaturanPembayaran->nama_metode }}</span></p>
                        <p class="text-slate-600">No. Rekening / ID: <span class="font-medium text-slate-900">{{ $pengaturanPembayaran->nomor_rekening }}</span></p>
                        <p class="text-slate-600">Atas Nama: <span class="font-medium text-slate-900">{{ $pengaturanPembayaran->atas_nama }}</span></p>
                        @if (!empty($pengaturanPembayaran->gambar_qris))
                            <div class="mt-3">
                                <img src="{{ asset('storage/' . $pengaturanPembayaran->gambar_qris) }}" alt="QRIS Pembayaran"
                                    class="h-40 w-40 object-contain rounded-lg border border-slate-200 bg-white p-1.5">
                            </div>
                        @endif
                    </div>
                @endif

                <div>
                    <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700 mb-1">
                        Bukti Pembayaran <span class="text-gray-400 font-normal">(Opsional, JPG/PNG maks. 2MB)</span>
                    </label>
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/*"
                        class="w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-600 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('bukti_pembayaran') border-red-500 @enderror">
                    @error('bukti_pembayaran')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Daftar Sekarang
                    </button>
                </div>

                <p class="text-center text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Masuk di sini</a>
                </p>
            </form>
        </div>
    </main>

    @include('public.partials.footer')
@endsection
