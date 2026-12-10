@extends('layouts.admin-kos')
@section('title', 'Mengelola Booking & Data Penghuni - KosinAja Admin Kos')
@section('active_menu', 'booking')

@section('content')
<!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Top Header Bar -->
            <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-5">
                <div class="flex items-start gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <div>
                        <nav class="flex items-center gap-1.5 text-[11.5px] font-medium text-slate-400">
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                            <span>&gt;</span>
                            <span class="text-slate-600">Booking &amp; Penghuni</span>
                        </nav>
                        <h1 class="text-[22px] font-bold text-slate-900 tracking-tight mt-0.5">
                            Mengelola Booking &amp; Data Penghuni
                        </h1>
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[12px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        2 Pengajuan Booking Menunggu
                    </span>

                    <button type="button" onclick="exportCsv()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Export Data CSV</span>
                    </button>
                </div>
            </header>

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Pengajuan Booking Baru -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-300 leading-snug">Pengajuan Booking<br>Baru</span>
                        <div class="w-8 h-8 rounded-lg bg-slate-800/90 border border-slate-700/80 text-slate-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                <line x1="23" y1="11" x2="17" y2="11"></line>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold leading-none tracking-tight">2</span>
                        <span class="text-[13px] text-slate-400">Pengajuan</span>
                    </div>

                    <div class="mt-3.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-400 text-[11px] font-medium">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Menunggu Persetujuan
                        </span>
                    </div>
                </div>

                <!-- Card 2: Penghuni Aktif -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600">Penghuni Aktif</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">20</span>
                        <span class="text-[13px] text-slate-500">Penghuni</span>
                    </div>

                    <div class="mt-3.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            Status Akun: Aktif
                        </span>
                    </div>
                </div>

                <!-- Card 3: Booking Disetujui (Bulan Ini) -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600 leading-snug">Booking Disetujui<br>(Bulan Ini)</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">4</span>
                        <span class="text-[13px] text-slate-500">Booking</span>
                    </div>

                    <p class="mt-3 text-[11.5px] text-slate-500 leading-snug">
                        Otomatis menghasilkan Kontrak Sewa
                    </p>
                </div>

                <!-- Card 4: Booking Ditolak -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12.5px] font-medium text-slate-600">Booking Ditolak</span>
                        <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200/80 text-slate-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 flex items-baseline gap-1.5">
                        <span class="text-[28px] font-bold text-slate-900 leading-none tracking-tight">1</span>
                        <span class="text-[13px] text-slate-500">Booking</span>
                    </div>

                    <p class="mt-3 text-[11.5px] text-slate-500">
                        Unit kamar dialihkan
                    </p>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="setBookingFilter('all')" data-filter="all" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-semibold transition-colors bg-[#0B1220] text-white leading-tight text-center">
                            Semua Data<br>(22)
                        </button>
                        <button type="button" onclick="setBookingFilter('pending')" data-filter="pending" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 leading-tight text-center">
                            Pengajuan Booking<br>(2)
                        </button>
                        <button type="button" onclick="setBookingFilter('active')" data-filter="active" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 leading-tight text-center">
                            Penghuni Aktif<br>(20)
                        </button>
                        <button type="button" onclick="setBookingFilter('rejected')" data-filter="rejected" class="booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 leading-tight text-center">
                            Ditolak / Nonaktif<br>(1)
                        </button>
                    </div>

                    <div class="relative w-full sm:w-auto">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input
                            id="bookingSearchInput"
                            type="text"
                            oninput="renderBookings()"
                            placeholder="Cari nama penghuni, email, no. HP, atau..."
                            class="w-full sm:w-[235px] pl-9 pr-3.5 py-2 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                        >
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">NAMA &amp; KONTAK PENGHUNI</th>
                                <th class="py-3 px-4">KAMAR PILIHAN</th>
                                <th class="py-3 px-4">TANGGAL BOOKING &amp; MASUK</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="bookingTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div>
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;6</span> dari <span class="font-semibold text-slate-700">22</span> data booking &amp; penghuni
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">4</button>
                    </div>
                </div>

            </section>

        </main>
    </div>
@endsection

@push('scripts')
<script>
let currentBookingFilter = 'all';
        const bookingShowUrl = "{{ route('admin.booking.show') }}";

        const bookings = [
            {
                name: 'Raka Pratama',
                email: 'raka.p@gmail.com',
                phone: '0857-2211-8899',
                room: 'Kamar B-11',
                price: 'Rp 1.200.000 / bln',
                moveIn: '05 Des 2026',
                bookingDate: '01 Des 2026',
                status: 'pending'
            },
            {
                name: 'Siti Nurhaliza',
                email: 'siti.nur@yahoo.com',
                phone: '0812-4433-2211',
                room: 'Kamar C-04',
                price: 'Rp 1.500.000 / bln',
                moveIn: '10 Des 2026',
                bookingDate: '01 Des 2026',
                status: 'pending'
            },
            {
                name: 'Nadila Putri',
                email: 'nadila.putri@gmail.com',
                phone: '0813-8877-6655',
                room: 'Kamar A-04',
                price: 'Rp 1.500.000 / bln',
                moveIn: '01 Nov 2026',
                bookingDate: '25 Okt 2026',
                status: 'active'
            },
            {
                name: 'Fajar Nugraha',
                email: 'fajar.nugraha@outlook.com',
                phone: '0821-9988-7766',
                room: 'Kamar B-02',
                price: 'Rp 1.350.000 / bln',
                moveIn: '15 Okt 2026',
                bookingDate: '08 Okt 2026',
                status: 'active'
            },
            {
                name: 'Dimas Anggara',
                email: 'dimas.anggara@gmail.com',
                phone: '0856-1234-5678',
                room: 'Kamar C-02',
                price: 'Rp 1.750.000 / bln',
                moveIn: '01 Sep 2026',
                bookingDate: '20 Agu 2026',
                status: 'active'
            },
            {
                name: 'Anisa Larasati',
                email: 'anisa.l@gmail.com',
                phone: '0878-3322-1100',
                room: 'Kamar A-09',
                price: 'Rp 850.000 / bln',
                moveIn: '01 Jul 2026',
                bookingDate: '22 Jun 2026',
                status: 'active'
            }
        ];

        function setBookingFilter(filter) {
            currentBookingFilter = filter;
            document.querySelectorAll('.booking-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-filter') === filter;
                if (isSelected) {
                    btn.className = 'booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-semibold transition-colors bg-[#0B1220] text-white leading-tight text-center';
                } else {
                    btn.className = 'booking-tab px-3.5 py-1.5 rounded-xl text-[12px] font-medium transition-colors bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 leading-tight text-center';
                }
            });
            renderBookings();
        }

        function renderBookings() {
            const query = document.getElementById('bookingSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('bookingTableBody');

            const filtered = bookings
                .map((b, idx) => ({ ...b, originalIndex: idx }))
                .filter(b => {
                    if (currentBookingFilter !== 'all' && b.status !== currentBookingFilter) return false;
                    if (query) {
                        const text = `${b.name} ${b.email} ${b.phone} ${b.room}`.toLowerCase();
                        if (!text.includes(query)) return false;
                    }
                    return true;
                });

            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-400 text-[13px]">
                            Tidak ada data booking atau penghuni yang sesuai.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(b => {
                let statusHtml = '';
                let actionHtml = '';

                const detailUrl = `${bookingShowUrl}?name=${encodeURIComponent(b.name)}`;
                if (b.status === 'pending') {
                    statusHtml = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11.5px] font-medium whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Menunggu Konfirmasi
                        </span>
                    `;
                    actionHtml = `
                        <a href="${detailUrl}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors whitespace-nowrap shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            <span>Tinjau &amp; Konfirmasi</span>
                        </a>
                    `;
                } else if (b.status === 'active') {
                    statusHtml = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11.5px] font-semibold whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            Penghuni Aktif
                        </span>
                    `;
                    actionHtml = `
                        <a href="${detailUrl}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <span>Detail Penghuni</span>
                        </a>
                    `;
                } else {
                    statusHtml = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11.5px] font-semibold whitespace-nowrap">
                            Ditolak
                        </span>
                    `;
                    actionHtml = `
                        <a href="${detailUrl}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors whitespace-nowrap">
                            <span>Detail</span>
                        </a>
                    `;
                }

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 align-middle">
                            <div class="font-bold text-slate-900">${b.name}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5 leading-snug">${b.email} &bull;<br>${b.phone}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${b.room}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">${b.price}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">Masuk: ${b.moveIn}</div>
                            <div class="text-[11.5px] text-slate-500 mt-0.5">Booking: ${b.bookingDate}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            ${statusHtml}
                        </td>
                        <td class="py-3.5 px-5 align-middle text-right">
                            ${actionHtml}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function exportCsv() {
            const header = 'Nama,Email,No HP,Kamar,Harga,Tanggal Masuk,Tanggal Booking,Status\n';
            const rows = bookings.map(b => `"${b.name}","${b.email}","${b.phone}","${b.room}","${b.price}","${b.moveIn}","${b.bookingDate}","${b.status}"`).join('\n');
            const blob = new Blob([header + rows], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'data-booking-penghuni.csv';
            a.click();
            URL.revokeObjectURL(url);
        }

        renderBookings();
</script>
@endpush
