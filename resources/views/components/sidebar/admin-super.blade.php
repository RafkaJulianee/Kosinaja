@props(['active' => 'dashboard'])

@php
    $superBadges = \Illuminate\Support\Facades\Cache::remember('kosin_badges_admin_super', 15, function () {
        $hasPengaduanSistem = \Illuminate\Support\Facades\Cache::remember(
            'kosin_schema_tb_pengaduan_sistem',
            600,
            fn () => \Illuminate\Support\Facades\Schema::hasTable('tb_pengaduan_sistem')
        );

        return [
            'pending_langganan' => \App\Models\PembayaranLangganan::where('status', 'menunggu_verifikasi')->count(),
            'pending_mitra' => \App\Models\AdminKos::where('status_akun', 'pending')->count(),
            'pending_pengaduan' => $hasPengaduanSistem
                ? \App\Models\PengaduanSistem::where('status', 'menunggu')->count()
                : 0,
            'unread_notif' => \App\Models\Notifikasi::whereNotNull('id_admin_super')->where('status', 'belum_dibaca')->count(),
        ];
    });
    $pendingLanggananCount = $superBadges['pending_langganan'];
    $pendingPengaduanSistemCount = $superBadges['pending_pengaduan'];
    $superUnreadNotif = $superBadges['unread_notif'];

    $itemClass = fn (string $key) => $active === $key
        ? 'flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white text-[13px] font-semibold shadow-sm transition'
        : 'flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 text-[13px] font-medium transition';
@endphp

<div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] z-[65] hidden lg:hidden"></div>

<aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-[70] h-[100dvh] w-[256px] lg:w-[248px] shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
    <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain pb-3">
        <div class="px-5 pt-5 pb-4 flex items-center justify-between">
            <a href="{{ route('admin-super.dashboard') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/Logo/removebg/Logo Doang hitam.png') }}" alt="Kosin Aja" class="w-12 h-12 object-contain shrink-0">
                <div class="text-[18px] font-extrabold tracking-tight text-slate-900 leading-[1.1]">
                    Kosin<br>Aja
                </div>
            </a>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100" aria-label="Tutup Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="px-3.5 mt-2 space-y-1">
            <a href="{{ route('admin-super.dashboard') }}" class="{{ $itemClass('dashboard') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}" class="{{ $itemClass('verifikasi-pembayaran') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/></svg>
                    <span>Verifikasi Pembayaran</span>
                </span>
                @if ($pendingLanggananCount > 0)
                    <span id="sidebar-pending-badge" class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">{{ $pendingLanggananCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin-super.admin-kos.index') }}" class="{{ $itemClass('admin-kos') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1m-6 4h1m4 0h1m-5 8v-4h4v4"/></svg>
                    <span>Data Admin Kos</span>
                </span>
            </a>

            <a href="{{ route('admin-super.pengaduan.index') }}" class="{{ $itemClass('pengaduan') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span>Pengaduan Mitra</span>
                </span>
                @if ($pendingPengaduanSistemCount > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-rose-50 border border-rose-200 text-rose-600 text-[11px] font-bold">{{ $pendingPengaduanSistemCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin-super.transaksi-langganan') }}" class="{{ $itemClass('transaksi-langganan') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10a2 2 0 012 2v16l-3-2-3 2-3-2-3 2V5a2 2 0 012-2zM9.5 8.5h5M9.5 12h5M9.5 15.5h3"/></svg>
                    <span>Transaksi Langganan</span>
                </span>
            </a>

            <a href="{{ route('admin-super.laporan-pendapatan') }}" class="{{ $itemClass('laporan-keuangan') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 14l4-4 4 3 5-6"/></svg>
                    <span>Laporan Keuangan</span>
                </span>
            </a>

            <a href="{{ route('admin-super.notifikasi') }}" class="{{ $itemClass('notifikasi') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span>Notifikasi</span>
                </span>
                @if ($superUnreadNotif > 0)
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">{{ $superUnreadNotif }}</span>
                @endif
            </a>

            <a href="{{ route('admin-super.paket-langganan.index') }}" class="{{ $itemClass('paket-langganan') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3L3 7.5 12 12l9-4.5L12 3zM3 12l9 4.5 9-4.5M3 16.5l9 4.5 9-4.5"/></svg>
                    <span>Paket Berlangganan</span>
                </span>
            </a>

            <a href="{{ route('admin-super.pengaturan-platform') }}" class="{{ $itemClass('pengaturan') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.3 4.3c.4-1.7 2.9-1.7 3.4 0a1.7 1.7 0 002.6 1.1c1.5-.9 3.3.9 2.4 2.4a1.7 1.7 0 001.1 2.6c1.7.4 1.7 2.9 0 3.4a1.7 1.7 0 00-1.1 2.6c.9 1.5-.9 3.3-2.4 2.4a1.7 1.7 0 00-2.6 1.1c-.4 1.7-2.9 1.7-3.4 0a1.7 1.7 0 00-2.6-1.1c-1.5.9-3.3-.9-2.4-2.4a1.7 1.7 0 00-1.1-2.6c-1.7-.4-1.7-2.9 0-3.4a1.7 1.7 0 001.1-2.6c-.9-1.5.9-3.3 2.4-2.4 1 .6 2.3.1 2.6-1.1z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Pengaturan Platform</span>
                </span>
            </a>
        </nav>
    </div>

    <div class="p-4 pb-[calc(16px+env(safe-area-inset-bottom))] lg:pb-4 border-t border-slate-100 space-y-3 shrink-0 bg-white">
        <a href="{{ route('admin-super.profil') }}" class="flex items-center gap-3 p-1.5 rounded-xl hover:bg-slate-50 transition">
            <div class="w-9 h-9 rounded-full bg-[#0B0F19] text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-[13px] font-bold text-slate-900 truncate">Rafka Julian</div>
                <div class="text-[11px] text-slate-500 truncate">Admin Super</div>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun ini?')">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-[#F3F6FB] hover:bg-slate-200/80 text-slate-700 text-[13px] font-semibold transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
