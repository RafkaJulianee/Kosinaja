@props(['active' => 'dashboard'])

@php
    $authAdminKos = \Illuminate\Support\Facades\Auth::guard('admin_kos')->user();
    $sidebarKos = $authAdminKos
        ? \App\Models\Kos::where('id_admin_kos', $authAdminKos->id_admin_kos)->first()
        : null;

    $sidebarBadges = $authAdminKos
        ? \Illuminate\Support\Facades\Cache::remember('kosin_badges_admin_kos_' . $authAdminKos->id_admin_kos, 15, fn () => [
            'booking' => \App\Models\Booking::whereHas('kamar.kos', fn ($q) => $q->where('id_admin_kos', $authAdminKos->id_admin_kos))->where('status', 'menunggu')->count(),
            'tagihan' => \App\Models\Tagihan::whereHas('kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $authAdminKos->id_admin_kos))->where('status', 'menunggu_verifikasi')->count(),
            'pengaduan' => \App\Models\Pengaduan::whereHas('kontrakSewa.booking.kamar.kos', fn ($q) => $q->where('id_admin_kos', $authAdminKos->id_admin_kos))->where('status', 'menunggu_penanganan')->count(),
            'notif' => \App\Models\Notifikasi::where('id_admin_kos', $authAdminKos->id_admin_kos)->where('status', 'belum_dibaca')->count(),
        ])
        : ['booking' => 0, 'tagihan' => 0, 'pengaduan' => 0, 'notif' => 0];

    $pendingBookingCount = $sidebarBadges['booking'];
    $pendingTagihanCount = $sidebarBadges['tagihan'];
    $pendingPengaduanCount = $sidebarBadges['pengaduan'];

    $itemClass = fn (string $key) => $active === $key
        ? 'flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white text-[13.5px] font-medium shadow-sm'
        : 'flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 text-[13.5px] font-medium transition-colors';
@endphp

<div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/40 z-[65] hidden lg:hidden backdrop-blur-[1px]"></div>

<aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-[70] h-[100dvh] w-[256px] lg:w-[240px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
    <div class="p-4 flex-1 min-h-0 overflow-y-auto overscroll-contain">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-start gap-2.5 px-1.5 pt-1 pb-4">
            <img src="{{ asset('images/Logo/removebg/Logo Doang hitam.png') }}" alt="Kosin Aja" class="w-12 h-12 object-contain shrink-0">
            <div class="text-[18px] font-extrabold leading-[1.1] tracking-tight text-slate-900">
                Kosin<br>Aja
            </div>
        </a>

        <div class="rounded-2xl bg-white border border-slate-200/90 p-3.5 mb-4 shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0 text-blue-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Properti Aktif</p>
                    <p id="sidebarKosName" class="text-[13px] font-bold text-slate-900 truncate leading-tight">
                        {{ $sidebarKos?->nama_kos ?: 'Kos Belum Diatur' }}
                    </p>
                </div>
            </div>
            <div class="mt-2.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full {{ $sidebarKos ? 'bg-emerald-50 border border-emerald-200/80 text-emerald-700' : 'bg-amber-50 border border-amber-200/80 text-amber-700' }} text-[10.5px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full {{ $sidebarKos ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $sidebarKos ? 'Terdaftar di Katalog' : 'Lengkapi Profil Kos' }}
                </span>
            </div>
        </div>

        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="{{ $itemClass('dashboard') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <a href="{{ route('admin.booking.index') }}" class="{{ $itemClass('booking') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span class="truncate">Booking &amp; Penghuni</span>
                </span>
                @if ($pendingBookingCount > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-md bg-amber-50 border border-amber-200 text-amber-600 text-[11px] font-semibold shrink-0">{{ $pendingBookingCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.tagihan.index') }}" class="{{ $itemClass('tagihan') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span class="truncate">Tagihan &amp; Verifikasi</span>
                </span>
                @if ($pendingTagihanCount > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-md bg-blue-50 border border-blue-200 text-blue-600 text-[11px] font-semibold shrink-0">{{ $pendingTagihanCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.pengaduan.index') }}" class="{{ $itemClass('pengaduan') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    <span>Pengaduan</span>
                </span>
                @if ($pendingPengaduanCount > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-md bg-rose-50 border border-rose-200 text-rose-600 text-[11px] font-semibold shrink-0">{{ $pendingPengaduanCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.kamar.index') }}" class="{{ $itemClass('kamar') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 17v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6M2 14h20M4 9V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2M6 17v2M18 17v2"/></svg>
                    <span>Data Kamar</span>
                </span>
            </a>

            <a href="{{ route('admin.kontrak.index') }}" class="{{ $itemClass('kontrak') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="14" y2="17"/></svg>
                    <span>Kontrak Sewa</span>
                </span>
            </a>

            <a href="{{ route('admin.laporan-keuangan.index') }}" class="{{ $itemClass('laporan-keuangan') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 3 5-6"/></svg>
                    <span class="truncate">Laporan Keuangan</span>
                </span>
            </a>

            <a href="{{ route('admin.notifikasi') }}" class="{{ $itemClass('notifikasi') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <span>Notifikasi</span>
                </span>
            </a>

            <a href="{{ route('admin.profil') }}" class="{{ $itemClass('profil') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 13v.01M9 17v.01"/></svg>
                    <span class="truncate">Profil &amp; Fasilitas Kos</span>
                </span>
            </a>

            <a href="{{ route('admin.langganan') }}" class="{{ $itemClass('langganan') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <span class="truncate">Paket &amp; Langganan</span>
                </span>
            </a>

            <a href="{{ route('admin.pengaduan-sistem.index') }}" class="{{ $itemClass('pengaduan-sistem') }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span class="truncate">Pengaduan Website</span>
                </span>
            </a>
        </nav>
    </div>

    <div class="p-4 pb-[calc(16px+env(safe-area-inset-bottom))] lg:pb-4 border-t border-slate-200/80 bg-white shrink-0">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0">
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-[13px] font-semibold text-slate-900 truncate">{{ $authAdminKos?->nama ?? 'Admin Kos' }}</p>
                <p class="text-[11.5px] text-slate-500 truncate">{{ $authAdminKos?->email ?? 'Admin Kos' }}</p>
            </div>
        </div>

        <div class="space-y-2">
            <button type="button" onclick="if (typeof toggleSidebar === 'function' && window.innerWidth < 1024) toggleSidebar(false); if (window.startAdminTour) window.startAdminTour();" class="w-full py-2 px-3 rounded-xl border border-blue-200/80 bg-blue-50/70 hover:bg-blue-100/70 text-blue-700 text-[12.5px] font-semibold flex items-center justify-center gap-2 transition-colors cursor-pointer">
                <span>? Panduan Fitur</span>
            </button>

            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun ini?')">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                    <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>
