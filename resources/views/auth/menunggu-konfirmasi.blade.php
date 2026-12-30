@extends('layouts.auth')

@section('title', 'Menunggu Konfirmasi Akun - Kosin Aja')

@section('content')
@php
    $info = $pendingInfo ?? [];
    $role = $info['role'] ?? 'penghuni';
    $isAdminKos = $role === 'admin_kos';
    $email = $info['email'] ?? null;
    $nama = $info['nama'] ?? null;
    $verifikator = $isAdminKos ? 'Super Admin' : 'Admin Kos';
    $roleLabel = $isAdminKos ? 'Pemilik / Admin Kos (Uji Coba 1 Bulan)' : 'Penghuni Kos';
    $detailText = $isAdminKos
        ? 'Tim Super Admin sedang meninjau pendaftaran properti kos Anda. Setelah disetujui, Anda dapat langsung masuk ke dashboard dan menikmati Uji Coba Gratis 1 Bulan.'
        : 'Admin Kos sedang memeriksa data pengajuan kamar dan bukti pembayaran awal Anda. Setelah disetujui, akun Anda langsung aktif dan tagihan bulan pertama otomatis berstatus Lunas.';
@endphp

<div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-lg rounded-3xl bg-white border border-slate-200/90 shadow-[0_16px_44px_-16px_rgba(15,23,42,0.12)] overflow-hidden">
        {{-- Top Accent Header --}}
        <div class="bg-[#0B1220] px-6 sm:px-8 py-6 text-center text-white">
            <div class="mx-auto mb-3 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-400/15 border border-amber-300/30 text-amber-300">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path d="M12 7v5l3 2"></path>
                </svg>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-400/20 border border-amber-300/30 px-3 py-1 text-[11px] font-bold text-amber-200 uppercase tracking-wider">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                Menunggu Verifikasi
            </span>
            <h1 class="mt-3 text-xl sm:text-2xl font-extrabold tracking-tight">
                Akun Anda Sedang Ditinjau
            </h1>
            <p class="mt-1.5 text-xs sm:text-[13px] text-slate-300 leading-relaxed max-w-md mx-auto">
                {{ $detailText }}
            </p>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            {{-- 3-Step Progress Stepper --}}
            <div class="space-y-3">
                <div class="flex items-start gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 text-xs font-extrabold">
                        ✓
                    </span>
                    <div class="pt-0.5">
                        <p class="text-[13px] font-bold text-slate-900">1. Pendaftaran &amp; Verifikasi Email</p>
                        <p class="text-xs text-slate-500">Data akun Anda sudah berhasil dikirim ke sistem.</p>
                    </div>
                </div>

                <div class="ml-3.5 h-4 w-px bg-slate-200"></div>

                <div class="flex items-start gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-100 border border-amber-300 text-amber-700 text-xs font-extrabold">
                        2
                    </span>
                    <div class="pt-0.5">
                        <p class="text-[13px] font-bold text-slate-900">2. Konfirmasi {{ $verifikator }} <span class="ml-1 rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-bold text-amber-700">Proses</span></p>
                        <p class="text-xs text-slate-500">Menunggu persetujuan {{ $verifikator }} (estimasi maks. 1&times;24 jam).</p>
                    </div>
                </div>

                <div class="ml-3.5 h-4 w-px bg-slate-200"></div>

                <div class="flex items-start gap-3">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 text-xs font-extrabold">
                        3
                    </span>
                    <div class="pt-0.5">
                        <p class="text-[13px] font-bold text-slate-500">3. Akun Aktif &amp; Siap Masuk</p>
                        <p class="text-xs text-slate-400">Anda dapat masuk ke dashboard setelah dikonfirmasi.</p>
                    </div>
                </div>
            </div>

            {{-- Account Summary Box --}}
            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-2 text-xs">
                @if ($nama)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Nama</span>
                        <span class="font-bold text-slate-900 text-right">{{ $nama }}</span>
                    </div>
                @endif
                @if ($email)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Email</span>
                        <span class="font-bold text-slate-900 text-right break-all">{{ $email }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Jenis Akun</span>
                    <span class="font-bold text-slate-900 text-right">{{ $roleLabel }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Menunggu Dari</span>
                    <span class="font-bold text-amber-700 text-right">{{ $verifikator }}</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('login') }}" class="flex-1 inline-flex items-center justify-center rounded-xl bg-[#0B1220] hover:bg-slate-800 px-4 py-3 text-xs sm:text-[13px] font-bold text-white transition">
                    Cek Status / Coba Masuk
                </a>
                <a href="{{ route('public.landing') }}" class="flex-1 inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-3 text-xs sm:text-[13px] font-bold text-slate-700 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
