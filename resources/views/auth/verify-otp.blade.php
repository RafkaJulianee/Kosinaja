@extends('layouts.auth')
@section('title', ($heading ?? 'Verifikasi OTP Email') . ' — Kosin Aja')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-[#F4F6FA] px-4 py-10">
    <div class="w-full max-w-[440px] rounded-3xl bg-white border border-slate-200/80 shadow-xl p-7 sm:p-8">
        <div class="flex flex-col items-center text-center">
            <img src="{{ asset('images/Logo/removebg/Logo Doang hitam.png') }}" alt="Kosin Aja" class="w-12 h-12 object-contain mb-3">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200/80 px-3 py-1 text-[11px] font-bold text-blue-700">
                {{ $badge ?? 'Verifikasi Keamanan Email' }}
            </span>
            <h1 class="mt-3 text-xl font-extrabold text-slate-900 tracking-tight">{{ $heading ?? 'Masukkan Kode OTP' }}</h1>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                Kami telah mengirim 6 digit kode verifikasi ke<br>
                <strong class="text-slate-900">{{ $email }}</strong>
            </p>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        @if (!empty($mailIsLog))
            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-[11px] text-amber-800 leading-relaxed">
                <strong>Mode Testing:</strong> OTP tersimpan di <code>storage/logs/laravel.log</code>.
            </div>
        @endif

        <form method="POST" action="{{ $verifyRoute ?? route('register.otp.verify') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="otpInput" class="block text-xs font-bold text-slate-700 mb-1.5 text-center">Kode OTP 6 Digit</label>
                <input id="otpInput"
                       name="otp"
                       type="text"
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       autofocus
                       required
                       placeholder="••••••"
                       oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6);"
                       class="w-full rounded-2xl border border-slate-300 bg-slate-50/70 px-4 py-3.5 text-center text-2xl font-extrabold tracking-[0.55em] text-slate-900 focus:bg-white focus:border-slate-900 focus:outline-none">
            </div>

            <button type="submit" class="w-full rounded-xl bg-[#0B1220] hover:bg-slate-800 py-3.5 text-xs font-bold text-white shadow-sm transition cursor-pointer">
                {{ $buttonText ?? 'Verifikasi & Selesaikan Pendaftaran' }}
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
            <a href="{{ $backRoute ?? route('register') }}" class="font-semibold text-slate-500 hover:text-slate-900">&larr; {{ $backLabel ?? 'Ubah Data' }}</a>
            <form method="POST" action="{{ $resendRoute ?? route('register.otp.resend') }}">
                @csrf
                <button type="submit" class="font-bold text-blue-600 hover:underline cursor-pointer">Kirim Ulang Kode OTP</button>
            </form>
        </div>
    </div>
</div>
@endsection
