@extends('layouts.auth')

@section('title', 'Atur Ulang Kata Sandi - Kosin Aja')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-7 shadow-xl">
        <div class="mb-5">
            <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-[11px] font-bold text-brand-600">
                Pemulihan Akun
            </span>
            <h1 class="mt-2.5 text-2xl font-extrabold text-navy-900">Atur Ulang Kata Sandi</h1>
            <p class="mt-1 text-xs text-slate-500">Masukkan kata sandi baru untuk akun <strong>{{ $email }}</strong>.</p>
        </div>

        @if (session('info'))
            <div class="mb-4 rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs font-medium text-blue-700">
                {{ session('info') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="mb-1 block text-xs font-semibold text-navy-900">Kata Sandi Baru</label>
                <input name="password" type="password" required placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold text-navy-900">Konfirmasi Kata Sandi Baru</label>
                <input name="password_confirmation" type="password" required placeholder="Ulangi kata sandi baru"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-navy-900 focus:border-navy-900 focus:bg-white focus:outline-none">
            </div>

            <button type="submit" class="w-full rounded-xl bg-navy-900 py-3 text-xs font-bold text-white hover:bg-navy-800 transition cursor-pointer">
                Simpan Kata Sandi Baru
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-navy-900">&larr; Kembali ke Halaman Masuk</a>
        </div>
    </div>
</div>
@endsection
