@extends('layouts.admin-super')
@section('title', 'Pusat Notifikasi Platform — Kosin Aja')
@section('active_menu', 'notifikasi')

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
{{-- Top Header Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
            <div class="px-4 sm:px-6 lg:px-7 py-3.5 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50" aria-label="Buka Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <p class="text-[11px] font-medium text-slate-400">
                            <a href="{{ route('admin-super.dashboard') }}" class="hover:text-slate-600 transition">Dashboard</a>
                            <span class="mx-1 text-slate-300">&rsaquo;</span>
                            <span class="font-semibold text-slate-700">Notifikasi</span>
                        </p>
                        <h1 class="text-[19px] sm:text-[21px] font-extrabold text-slate-900 tracking-tight leading-tight">
                            Pusat Notifikasi Platform
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 ml-auto">
                    <form method="POST" action="{{ route('admin-super.notifikasi.baca-semua') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 13l3 3 7-7M2 13l3 3M12 10l3-3"/>
                            </svg>
                            <span>Tandai Semua Dibaca</span>
                        </button>
                    </form>

                    <a href="{{ route('admin-super.profil') }}"
                       class="w-10 h-10 rounded-full bg-[#0B0F19] hover:bg-slate-800 text-white flex items-center justify-center transition shrink-0"
                       title="Profil Admin Super">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="px-4 sm:px-6 lg:px-7 py-5 space-y-5 max-w-[1440px] w-full mx-auto">
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-[12.5px] font-semibold text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Top 3 Summary Cards --}}
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Card 1: Dark Card - Notifikasi Belum Dibaca --}}
                <div class="hero-dark-card rounded-2xl p-5 text-white flex flex-col justify-between min-h-[144px] shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-300">Notifikasi Belum Dibaca</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-500/15 border border-amber-400/20 text-amber-400 flex items-center justify-center font-extrabold text-[14px] shrink-0">
                            !
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[23px] sm:text-[25px] font-extrabold tracking-tight tabular-nums">
                            <span id="kpi-unread-count">{{ $belumDibacaCount ?? 0 }}</span> Notifikasi Penting
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/20 text-amber-300 text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            {{ ($belumDibacaCount ?? 0) > 0 ? 'Memerlukan Tindakan Cepat' : 'Semua Sudah Dibaca' }}
                        </span>
                    </div>
                </div>

                {{-- Card 2: Aktivitas Hari Ini --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[144px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-500">Aktivitas Hari Ini ({{ now()->translatedFormat('d M Y') }})</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EEF4FF] text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[23px] sm:text-[25px] font-extrabold text-slate-900 tracking-tight tabular-nums">
                            {{ $hariIniCount ?? 0 }} Pemberitahuan Masuk
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                            Total {{ $totalNotifikasi ?? 0 }} Notifikasi Tercatat
                        </span>
                    </div>
                </div>

                {{-- Card 3: Kategori Terbanyak --}}
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 subtle-card flex flex-col justify-between min-h-[144px]">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-[12px] font-medium text-slate-500">Kategori Terbanyak</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.2"/>
                            </svg>
                        </span>
                    </div>

                    <div class="my-2">
                        <div class="text-[22px] sm:text-[24px] font-extrabold text-slate-900 tracking-tight">
                            {{ $kategoriTerbanyakLabel ?? 'Langganan & Sistem' }}
                        </div>
                    </div>

                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $kategoriTerbanyakCount ?? 0 }} Notifikasi di Kategori Ini
                        </span>
                    </div>
                </div>
            </section>

            {{-- Notification Feed Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 subtle-card overflow-hidden">
                {{-- Filter Tabs & Category Dropdown --}}
                <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2" role="tablist">
                        <button type="button"
                                onclick="setReadFilter('all', this)"
                                class="notif-tab px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer">
                            Semua Notifikasi ({{ $totalNotifikasi ?? 0 }})
                        </button>
                        <button type="button"
                                onclick="setReadFilter('unread', this)"
                                class="notif-tab inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2563EB]"></span>
                            <span>Belum Dibaca (<span id="tab-unread-count">{{ $belumDibacaCount ?? 0 }}</span>)</span>
                        </button>
                        <button type="button"
                                onclick="setReadFilter('read', this)"
                                class="notif-tab px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer">
                            Sudah Dibaca (<span id="tab-read-count">{{ $sudahDibacaCount ?? 0 }}</span>)
                        </button>
                    </div>

                    <div class="relative ml-auto">
                        <select id="category-filter"
                                onchange="applyNotifFilters()"
                                class="appearance-none pl-9 pr-8 py-2 rounded-xl bg-[#F8FAFC] border border-slate-200/90 text-[12px] font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 cursor-pointer transition">
                            <option value="all">Semua Kategori</option>
                            <option value="pembayaran">Pembayaran &amp; Verifikasi</option>
                            <option value="mitra">Mitra Admin Kos</option>
                            <option value="sistem">Langganan &amp; Sistem</option>
                        </select>
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <svg class="w-3.5 h-3.5 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                        </svg>
                    </div>
                </div>

                {{-- Notification List --}}
                <div id="notif-list" class="divide-y divide-slate-100">
                    @forelse ($notifikasiList ?? [] as $notif)
                        @php
                            $isUnread = $notif->status === 'belum_dibaca';
                            $text = strtolower(($notif->judul ?? '') . ' ' . ($notif->pesan ?? ''));
                            $category = (str_contains($text, 'bayar') || str_contains($text, 'qris') || str_contains($text, 'verifikasi') || str_contains($text, 'invoice'))
                                ? 'pembayaran'
                                : ((str_contains($text, 'mitra') || str_contains($text, 'kos') || str_contains($text, 'registrasi')) ? 'mitra' : 'sistem');
                            $actionRoute = match ($category) {
                                'pembayaran' => route('admin-super.verifikasi-pembayaran.index'),
                                'mitra' => route('admin-super.admin-kos.index'),
                                default => route('admin-super.transaksi-langganan'),
                            };
                            $actionLabel = match ($category) {
                                'pembayaran' => 'Tinjau Pembayaran',
                                'mitra' => 'Lihat Mitra',
                                default => 'Lihat Transaksi',
                            };
                            $waktuLabel = $notif->tanggal ? $notif->tanggal->translatedFormat('d M Y, H:i') . ' WIB' : '-';
                        @endphp
                        <div class="notif-item {{ $isUnread ? 'bg-[#F7FAFF] border-l-[3px] border-l-[#2563EB]' : 'bg-white hover:bg-slate-50/70' }} px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 transition"
                             data-read="{{ $isUnread ? 'unread' : 'read' }}"
                             data-category="{{ $category }}">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-9 h-9 rounded-xl {{ $isUnread ? 'bg-[#EEF4FF] text-[#2563EB]' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-[13.5px] font-bold text-slate-900">
                                            {{ $notif->judul }}
                                        </h3>
                                        @if ($isUnread)
                                            <span class="notif-badge px-2 py-0.5 rounded-full bg-[#EEF4FF] text-[#2563EB] text-[10.5px] font-bold">
                                                Belum Dibaca
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-semibold">
                                                Dibaca
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-[12.5px] text-slate-600 leading-relaxed">
                                        {{ $notif->pesan }}
                                    </p>
                                    <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                        </svg>
                                        {{ $waktuLabel }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0 ml-auto">
                                @if ($isUnread)
                                    <form method="POST" action="{{ route('admin-super.notifikasi.baca', $notif->id_notifikasi) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-3 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ $actionRoute }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12px] font-semibold transition shadow-sm">
                                    <span>{{ $actionLabel }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center text-[13px] text-slate-500">
                            Belum ada notifikasi sistem untuk Admin Super.
                        </div>
                    @endforelse
                </div>

                {{-- Empty State --}}
                <div id="notif-empty-state" class="hidden py-10 text-center text-[13px] text-slate-500">
                    Tidak ada notifikasi yang sesuai dengan filter saat ini.
                </div>

                {{-- Footer & Pagination --}}
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px]">
                    <p class="text-slate-500">
                        Menampilkan <span id="notif-visible-range" class="font-bold text-slate-800">{{ isset($notifikasiList) && $notifikasiList->count() > 0 ? $notifikasiList->firstItem() . '–' . $notifikasiList->lastItem() : '0' }}</span> dari <span class="font-bold text-slate-800">{{ isset($notifikasiList) ? $notifikasiList->total() : 0 }}</span> notifikasi sistem
                    </p>

                    @if (isset($notifikasiList) && $notifikasiList->hasPages())
                        <div>
                            {{ $notifikasiList->links() }}
                        </div>
                    @endif
                </div>
            </section>
        </main>
@endsection

@push('scripts')
<script>
    let activeReadFilter = 'all';

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const text = document.getElementById('toast-message');
        if (!toast || !text) return;
        text.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2600);
    }

    function setReadFilter(status, btn) {
        activeReadFilter = status;
        document.querySelectorAll('.notif-tab').forEach((el) => {
            el.className = 'notif-tab inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 text-[12px] font-semibold transition cursor-pointer';
        });
        btn.className = 'notif-tab inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold transition cursor-pointer';
        applyNotifFilters();
    }

    function applyNotifFilters() {
        const category = document.getElementById('category-filter')?.value || 'all';
        const items = document.querySelectorAll('.notif-item');
        let visible = 0;

        items.forEach((item) => {
            const matchRead = activeReadFilter === 'all' || item.dataset.read === activeReadFilter;
            const matchCategory = category === 'all' || item.dataset.category === category;
            const show = matchRead && matchCategory;
            item.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        const rangeEl = document.getElementById('notif-visible-range');
        const emptyEl = document.getElementById('notif-empty-state');
        if (rangeEl) rangeEl.textContent = visible > 0 ? `1–${visible}` : '0';
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    }

    function markAllNotificationsRead() {
        const items = document.querySelectorAll('.notif-item');
        let updated = 0;

        items.forEach((item) => {
            if (item.dataset.read === 'unread') {
                item.dataset.read = 'read';
                item.classList.remove('bg-[#F7FAFF]', 'border-l-[3px]', 'border-l-[#2563EB]');
                item.classList.add('bg-white', 'hover:bg-slate-50/70');
                const badge = item.querySelector('.notif-badge');
                if (badge) {
                    badge.className = 'px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-semibold';
                    badge.textContent = 'Dibaca';
                }
                updated++;
            }
        });

        const kpiUnread = document.getElementById('kpi-unread-count');
        const sideUnread = document.getElementById('sidebar-unread-badge');
        const tabUnread = document.getElementById('tab-unread-count');
        const tabRead = document.getElementById('tab-read-count');

        if (kpiUnread) kpiUnread.textContent = '0';
        if (sideUnread) sideUnread.textContent = '0';
        if (tabUnread) tabUnread.textContent = '0';
        if (tabRead) tabRead.textContent = '18';

        applyNotifFilters();
        showToast(updated > 0 ? 'Semua notifikasi ditandai sudah dibaca.' : 'Seluruh notifikasi sudah dibaca.');
    }
</script>
@endpush

