@extends('layouts.admin-super')
<<<<<<< HEAD

@section('title', 'Profil Admin Super - KosinAja')
@section('active_menu', 'profil')

@section('content')
    <div class="p-6 sm:p-8 max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Profil Admin Super</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui informasi akun dan kata sandi Anda.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
            <form action="{{ route('admin-super.profil.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $adminSuper->nama) }}" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('nama') border-red-500 @enderror">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $adminSuper->email) }}" required
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="border-slate-100">

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">
                        Password Saat Ini <span class="text-slate-400 font-normal">(isi jika ingin mengganti password)</span>
                    </label>
                    <input type="password" name="current_password" id="current_password"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 @error('password') border-red-500 @enderror"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="rounded-xl bg-[#0B0F19] hover:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
=======
@section('title', 'Profil Admin Super - Kosin Aja')
@section('active_menu', 'pengaturan')

@section('content')
@php
    /** @var \App\Models\AdminSuper|null $adminSuper */
    $adminSuper = \Illuminate\Support\Facades\Auth::guard('admin_super')->user();
@endphp

<main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[900px] w-full mx-auto">
    <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PORTAL SUPER ADMIN &rsaquo; PROFIL</p>
        <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Profil Admin Super</h1>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="rounded-2xl bg-white border border-slate-200/80 p-6">
        <form method="POST" action="{{ route('admin-super.profil.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Nama Lengkap</label>
                    <input name="nama" type="text" required value="{{ old('nama', $adminSuper?->nama) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Alamat Email</label>
                    <input name="email" type="email" required value="{{ old('email', $adminSuper?->email) }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold text-slate-900">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Password Baru (Opsional)</label>
                    <input name="password" type="password" placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Konfirmasi Password Baru</label>
                    <input name="password_confirmation" type="password" placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <a href="{{ route('admin-super.dashboard') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">Kembali</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-xs font-bold cursor-pointer">
                    Simpan Profil
                </button>
            </div>
        </form>
    </section>
</main>
>>>>>>> ce18b4be53834184ee96996581e6135256774272
@endsection
