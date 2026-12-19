@extends('layouts.admin-super')
@section('title', 'Detail Profil &amp; Status Akun Admin Kos � Kosin Aja')
@section('active_menu', 'admin-kos')

@push('styles')
<style>
    .hero-dark-card {
        background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.20) 0%, rgba(15, 23, 42, 0) 55%),
                    linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
    }
    .subtle-card {
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
    }
</style>
@endpush

@section('content')
@php
    $firstKos = $adminKos->kos->first();
    $properti = $firstKos
        ? $firstKos->nama_kos . ($adminKos->kos->count() > 1 ? ' (+' . ($adminKos->kos->count() - 1) . ' lainnya)' : '')
        : 'Belum ada properti';
    $alamat = $firstKos?->alamat ?: 'Belum mengatur alamat properti kos';

    $langgananTerbaru = $adminKos->langganan->first();
    $hasPaidSub = $adminKos->hasActiveSubscription();
    $isOnTrial = $adminKos->isOnTrial();
    $canDeactivate = $adminKos->canBeDeactivatedBySuperAdmin();

    if ($hasPaidSub && $langgananTerbaru?->paket) {
        $paketNama = $langgananTerbaru->paket->nama_paket;
        $masaBerlaku = $langgananTerbaru->tanggal_berakhir
            ? 'Aktif s/d ' . $langgananTerbaru->tanggal_berakhir->translatedFormat('d M Y')
            : 'Langganan Aktif';
    } elseif ($isOnTrial) {
        $paketNama = 'Uji Coba Gratis (1 Bulan)';
        $masaBerlaku = 'Sisa ' . $adminKos->trialDaysRemaining() . ' hari (s/d ' . $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y') . ')';
    } else {
        $paketNama = 'Uji Coba Habis (Belum Langganan)';
        $masaBerlaku = 'Berakhir ' . $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y');
    }

    $statusLabel = match ($adminKos->status_akun) {
        'aktif' => 'Aktif',
        'pending' => 'Menunggu Aktivasi',
        default => 'Nonaktif',
    };
    $kodeMitra = 'AK-' . str_pad((string) $adminKos->id_admin_kos, 4, '0', STR_PAD_LEFT);
    $terdaftarSejak = $adminKos->created_at ? $adminKos->created_at->translatedFormat('d M Y') : '-';

    $waDigits = preg_replace('/\D+/', '', (string) ($adminKos->no_hp ?? ''));
    if (str_starts_with($waDigits, '0')) {
        $waDigits = '62' . substr($waDigits, 1);
    }
@endphp
<header class="bg-white border-b border-slate-200/80 px-7 py-3.5 flex items-center justify-between">
            <div>
                <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-slate-400">DASHBOARD &rsaquo; DATA ADMIN KOS</p>
                <h1 class="text-[21px] font-bold text-slate-900">Mengelola Data Admin Kos</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="px-3.5 py-2 rounded-xl bg-[#EEF4FF] text-[#2563EB] text-[12px] font-semibold">Pendaftaran Mandiri Mitra</span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-[12px] font-semibold">Export Data CSV</span>
                <span class="w-10 h-10 rounded-full bg-[#0B0F19]"></span>
            </div>
        </header>

        <div class="px-7 py-5 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="hero-dark-card rounded-2xl p-5 text-white min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-400">TOTAL AKUN ADMIN KOS</span>
                    <div class="text-[30px] font-extrabold">{{ $totalMitra ?? 0 }} Mitra</div>
                    <p class="text-[11px] text-slate-400">100% data terintegrasi multi-tenant</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">AKUN AKTIF &amp; TERVERIFIKASI</span>
                    <div class="text-[30px] font-extrabold">{{ $totalAktif ?? 0 }} Akun</div>
                    <span class="text-[11px] font-semibold text-emerald-700">Status Akun: Aktif</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">MENUNGGU AKTIVASI</span>
                    <div class="text-[30px] font-extrabold">{{ $totalPending ?? 0 }} Akun</div>
                    <span class="text-[11px] font-semibold text-amber-700">Menunggu Verifikasi QRIS</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">AKUN DINONAKTIFKAN</span>
                    <div class="text-[30px] font-extrabold">{{ $totalNonaktif ?? 0 }} Akun</div>
                    <span class="text-[11px] text-slate-500">Masa langganan habis / ditangguhkan</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
                <div class="divide-y divide-slate-100">
                    @foreach ($tableRows ?? [] as $row)
                        <div class="py-3.5 flex items-center justify-between gap-4 text-[12.5px]">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full {{ $row['bg'] }} text-white text-[11px] font-bold flex items-center justify-center">{{ $row['initials'] }}</div>
                                <div>
                                    <div class="font-bold text-slate-900">{{ $row['nama'] }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $row['kontak'] }}</div>
                                </div>
                            </div>
                            <div class="hidden md:block">
                                <div class="font-bold text-slate-900">{{ $row['properti'] }}</div>
                                <div class="text-[11px] text-slate-400">{{ $row['alamat'] }}</div>
                            </div>
                            <div class="hidden sm:block text-right">
                                <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">{{ $row['paket'] }}</span>
                                <div class="text-[11px] text-slate-400 mt-1">{{ $row['masa'] }}</div>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl border border-slate-200 text-slate-700 text-[12px] font-semibold">Detail &amp; Kelola</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Blurred Modal Overlay --}}
<div id="detail-modal-backdrop"
     onclick="handleBackdropClick(event)"
     class="fixed inset-0 z-50 bg-slate-900/35 backdrop-blur-[5px] flex items-center justify-center p-4 overflow-y-auto">
    <div id="detail-modal-card"
         class="bg-white rounded-[24px] shadow-[0_24px_60px_rgba(15,23,42,0.22)] border border-slate-200/70 w-full max-w-[740px] p-6 sm:p-7 relative my-auto">

        {{-- Modal Header --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-[18px] sm:text-[19px] font-extrabold text-slate-900 tracking-tight leading-snug">
                    Detail Profil &amp; Status Akun Admin Kos
                </h2>

                <div class="mt-2">
                    <span id="modal-status-badge"
                          class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11.5px] font-bold
                          {{ $adminKos->status_akun === 'aktif' ? 'bg-emerald-50 border-emerald-200/80 text-emerald-700' : ($adminKos->status_akun === 'pending' ? 'bg-amber-50 border-amber-200/80 text-amber-700' : 'bg-rose-50 border-rose-200/80 text-rose-600') }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                        </svg>
                        <span id="modal-status-badge-text">Status Akun: {{ $statusLabel }}</span>
                    </span>
                </div>

                <p class="mt-2 text-[12px] text-slate-400 font-medium">
                    ID Mitra {{ $kodeMitra }} &bull; Terdaftar sejak {{ $terdaftarSejak }}
                </p>
            </div>

            <a href="{{ route('admin-super.admin-kos.index') }}"
               class="w-9 h-9 rounded-xl border border-slate-200/90 hover:bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center transition shrink-0"
               title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>

        <form id="statusAkunForm" method="POST" action="{{ route('admin-super.admin-kos.status', $adminKos->id_admin_kos) }}">
            @csrf
            @method('PATCH')

            @if (session('success'))
                <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-[12.5px] font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-2.5 text-[12.5px] font-semibold text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Two Column Detail Cards --}}
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Left Card: Data Akun Admin Kos --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-4 h-4 text-slate-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <h3 class="text-[13.5px] font-bold text-slate-900">Data Akun Admin Kos</h3>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NAMA LENGKAP</div>
                            <div class="text-[13px] font-bold text-slate-900 mt-0.5">{{ $adminKos->nama }}</div>
                        </div>

                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">ALAMAT EMAIL</div>
                            <div class="text-[13px] font-semibold text-slate-800 mt-0.5">{{ $adminKos->email }}</div>
                        </div>

                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NO. HP / WHATSAPP</div>
                            <div class="text-[13px] font-bold text-slate-900 mt-0.5 tabular-nums">{{ $adminKos->no_hp ?: '-' }}</div>
                        </div>

                        <div>
                            <label for="status-akun-select" class="block text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">
                                STATUS AKUN
                            </label>
                            <div class="relative mt-1.5">
                                <select id="status-akun-select"
                                        name="status_akun"
                                        onchange="updateSelectStyle(this)"
                                        class="w-full appearance-none rounded-xl border bg-white px-3.5 py-2.5 pr-9 text-[12.5px] font-bold focus:outline-none focus:ring-2 transition cursor-pointer
                                        {{ $adminKos->status_akun === 'aktif' ? 'border-emerald-400 text-emerald-700 focus:ring-emerald-500/20' : ($adminKos->status_akun === 'pending' ? 'border-amber-400 text-amber-700 focus:ring-amber-500/20' : 'border-rose-400 text-rose-600 focus:ring-rose-500/20') }}">
                                    <option value="pending" {{ $adminKos->status_akun === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi (Pending)</option>
                                    <option value="aktif" {{ $adminKos->status_akun === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $adminKos->status_akun === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                                </svg>
                            </div>
                            <p class="mt-1.5 text-[11px] text-slate-500">
                                @if ($adminKos->status_akun === 'pending')
                                    Akun mitra baru menunggu konfirmasi Super Admin. Ubah ke <strong>Aktif</strong> untuk menyetujui &amp; memulai Uji Coba 1 Bulan.
                                @elseif ($hasPaidSub)
                                    Mitra sedang berlangganan aktif. Super Admin tetap dapat menonaktifkan akun jika diperlukan.
                                @elseif ($isOnTrial)
                                    Mitra dalam masa Uji Coba 1 Bulan (sisa {{ $adminKos->trialDaysRemaining() }} hari). Super Admin dapat menonaktifkan akun kapan saja.
                                @else
                                    Masa uji coba 1 bulan telah berakhir dan mitra belum berlangganan.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Right Card: Informasi Properti & Paket --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-4 h-4 text-slate-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/>
                        </svg>
                        <h3 class="text-[13.5px] font-bold text-slate-900">Informasi Properti &amp; Paket</h3>
                    </div>

                    <div class="space-y-3.5">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NAMA PROPERTI KOS</div>
                            <div class="text-[13px] font-bold text-slate-900 mt-0.5">{{ $properti }}</div>
                        </div>

                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">ALAMAT KOS</div>
                            <div class="text-[13px] font-semibold text-slate-800 mt-0.5 leading-snug">{{ $alamat }}</div>
                        </div>

                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">PAKET BERLANGGANAN</div>
                            <div class="mt-1.5">
                                <a href="{{ route('admin-super.paket-langganan.index') }}"
                                   class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 hover:bg-blue-100/70 text-[#2563EB] text-[11.5px] font-bold transition">
                                    {{ $paketNama }}
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">MASA BERLAKU</div>
                            <div class="text-[13px] font-bold text-slate-900 mt-0.5 tabular-nums">{{ $masaBerlaku }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="mt-6 pt-1 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin-super.admin-kos.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition">
                    Tutup
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if ($waDigits)
                        <a href="https://wa.me/{{ $waDigits }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50/60 border border-emerald-300/90 hover:bg-emerald-50 text-emerald-700 text-[12.5px] font-semibold transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>Chat WhatsApp Mitra</span>
                        </a>
                    @endif

                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition shadow-sm cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Status Akun</span>
                    </button>
                </div>
            </div>
        </form>

        <div class="px-6 py-3 bg-rose-50/50 border-t border-rose-100 flex items-center justify-between">
            <span class="text-[12px] text-rose-700 font-medium">Hapus permanen akun Admin Kos beserta seluruh data terkait.</span>
            <form method="POST" action="{{ route('admin-super.admin-kos.destroy', $adminKos->id_admin_kos) }}" onsubmit="return confirm('Yakin ingin menghapus akun Admin Kos ini beserta seluruh datanya?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-[12px] font-bold transition shadow-sm cursor-pointer">
                    <span>Hapus Akun</span>
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function handleBackdropClick(e) {
        if (e.target && e.target.id === 'detail-modal-backdrop') {
            window.location.href = @json(route('admin-super.admin-kos.index'));
        }
    }

    function updateSelectStyle(select) {
        const val = select.value;
        select.classList.remove(
            'border-emerald-400', 'text-emerald-700', 'focus:ring-emerald-500/20',
            'border-amber-400', 'text-amber-700', 'focus:ring-amber-500/20',
            'border-rose-400', 'text-rose-600', 'focus:ring-rose-500/20'
        );
        if (val === 'aktif') {
            select.classList.add('border-emerald-400', 'text-emerald-700', 'focus:ring-emerald-500/20');
        } else if (val === 'pending') {
            select.classList.add('border-amber-400', 'text-amber-700', 'focus:ring-amber-500/20');
        } else {
            select.classList.add('border-rose-400', 'text-rose-600', 'focus:ring-rose-500/20');
        }
    }

    function saveAccountStatus() {
        const select = document.getElementById('status-akun-select');
        const badge = document.getElementById('modal-status-badge');
        const badgeText = document.getElementById('modal-status-badge-text');
        if (!select || !badge || !badgeText) return;

        const val = select.value;
        badgeText.textContent = `Status Akun: ${val}`;
        badge.classList.remove(
            'bg-emerald-50', 'border-emerald-200/80', 'text-emerald-700',
            'bg-amber-50', 'border-amber-200/80', 'text-amber-700',
            'bg-rose-50', 'border-rose-200/80', 'text-rose-600'
        );

        if (val === 'Aktif') {
            badge.classList.add('bg-emerald-50', 'border-emerald-200/80', 'text-emerald-700');
        } else if (val === 'Menunggu Aktivasi') {
            badge.classList.add('bg-amber-50', 'border-amber-200/80', 'text-amber-700');
        } else {
            badge.classList.add('bg-rose-50', 'border-rose-200/80', 'text-rose-600');
        }

        const toast = document.getElementById('toast-notice');
        const msg = document.getElementById('toast-message');
        if (toast && msg) {
            msg.textContent = `Status akun berhasil disimpan sebagai "${val}".`;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2600);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const statusForm = document.getElementById('statusAkunForm');
        const statusSelect = document.getElementById('status-akun-select');
        if (statusForm && statusSelect) {
            statusForm.addEventListener('submit', function (e) {
                if (statusForm.dataset.kosinConfirmed === '1') {
                    statusForm.dataset.kosinConfirmed = '';
                    return;
                }

                e.preventDefault();
                const selected = statusSelect.value;
                const msg = selected === 'nonaktif'
                    ? 'Yakin ingin menonaktifkan akun Admin Kos ini? Pemilik kos tidak akan bisa login sampai diaktifkan kembali.'
                    : (selected === 'aktif'
                        ? 'Yakin ingin mengaktifkan akun Admin Kos ini?'
                        : 'Yakin ingin mengubah status akun Admin Kos ini menjadi Menunggu Konfirmasi?');

                if (typeof window.showKosinConfirm === 'function') {
                    window.showKosinConfirm(msg, function () {
                        statusForm.dataset.kosinConfirmed = '1';
                        statusForm.submit();
                    });
                } else if (window.confirm(msg)) {
                    statusForm.dataset.kosinConfirmed = '1';
                    statusForm.submit();
                }
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.location.href = @json(route('admin-super.admin-kos.index'));
        }
    });
</script>
@endpush

