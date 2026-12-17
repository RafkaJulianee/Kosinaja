@extends('layouts.admin-super')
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
@endsection
