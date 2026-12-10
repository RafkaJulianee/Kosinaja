@extends('layouts.admin-kos')
@section('title', 'Tagihan & Verifikasi - KosinAja Admin Kos')
@section('active_menu', 'tagihan')

@section('content')
<!-- Main Content -->
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto">

            <!-- Top Header Bar -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <nav class="flex items-center gap-2 text-[12.5px] font-medium text-slate-400">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                        <span>&rsaquo;</span>
                        <span class="font-semibold text-slate-800">Tagihan &amp; Verifikasi</span>
                    </nav>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" onclick="exportInvoicesCsv()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        <span>Export Rekap CSV</span>
                    </button>

                    <a href="{{ route('admin.tagihan.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                        <span>+ &nbsp;+ Buat Tagihan Baru</span>
                    </a>

                    <button type="button" class="w-9 h-9 rounded-full bg-[#0B1220] text-white flex items-center justify-center shrink-0 hover:opacity-90 transition-opacity">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Row 1: 4 Summary KPI Cards -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <!-- Card 1: Dark Card - Total Tagihan Terbayar -->
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 flex flex-col justify-between shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-300 leading-snug">Total Tagihan Terbayar<br>(Des 2026)</span>
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2l2.4 2.4L17.8 4l.4 3.4L21 9.6l-1.8 3 .8 3.3-3.2 1.2L15 20l-3-1.5L9 20l-1.8-2.9L4 15.9l.8-3.3-1.8-3 2.8-2.2.4-3.4 3.4.4L12 2z"></path>
                            <polyline points="9 12 11 14 15 10"></polyline>
                        </svg>
                    </div>

                    <div class="mt-2.5">
                        <div class="text-[20px] font-bold leading-tight">Rp</div>
                        <div class="text-[24px] font-bold leading-tight tracking-tight">28.500.000</div>
                    </div>

                    <div class="mt-3.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-medium">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                            </svg>
                            19 dari 22 Tagihan Lunas
                        </span>
                    </div>
                </div>

                <!-- Card 2: Menunggu Verifikasi QRIS -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600 leading-snug">Menunggu Verifikasi<br>QRIS</span>
                        <div class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                <path d="M14 14h3v3h-3z"></path>
                                <path d="M17 17h4v4h-4z"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-2.5 text-[22px] font-bold text-slate-900 leading-tight tracking-tight">
                        3 Bukti<br>Transfer
                    </div>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Perlu Tinjau Segera
                        </span>
                    </div>
                </div>

                <!-- Card 3: Belum Dibayar / Tempo -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Belum Dibayar / Tempo</span>
                        <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 text-rose-500 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 text-[24px] font-bold text-slate-900 leading-tight tracking-tight">2 Tagihan</div>

                    <div class="mt-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            Total Rp 2.350.000
                        </span>
                    </div>
                </div>

                <!-- Card 4: Metode Penerimaan Kos -->
                <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between shadow-[0_1px_2px_rgba(0,0,0,0.02)]">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-[12px] font-medium text-slate-600">Metode Penerimaan Kos</span>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <polyline points="9 12 11 14 15 10"></polyline>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-3 text-[24px] font-bold text-slate-900 leading-tight tracking-tight">QRIS DANA</div>

                    <div class="mt-4 flex items-center gap-1.5 text-[11.5px] text-slate-500 leading-snug">
                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                        <span>Notifikasi instan via WhatsApp</span>
                    </div>
                </div>
            </section>

            <!-- Main Table Card -->
            <section class="rounded-2xl bg-white border border-slate-200/80 shadow-[0_1px_2px_rgba(0,0,0,0.02)] overflow-hidden">

                <!-- Filter Tabs & Search Bar -->
                <div class="p-4 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/80 flex-wrap">
                        <button type="button" onclick="setInvoiceFilter('all')" data-filter="all" class="invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white leading-tight text-center">
                            Semua Tagihan<br>(24)
                        </button>
                        <button type="button" onclick="setInvoiceFilter('pending')" data-filter="pending" class="invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900 leading-tight text-center">
                            Menunggu Verifikasi<br>(3)
                        </button>
                        <button type="button" onclick="setInvoiceFilter('unpaid')" data-filter="unpaid" class="invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900 leading-tight text-center">
                            Belum Lunas<br>(2)
                        </button>
                        <button type="button" onclick="setInvoiceFilter('paid')" data-filter="paid" class="invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900 leading-tight text-center">
                            Lunas<br>(19)
                        </button>
                    </div>

                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <div class="relative flex-1 sm:flex-initial">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                            <input
                                id="invoiceSearchInput"
                                type="text"
                                oninput="renderInvoices()"
                                placeholder="Cari ID tagihan, nama penghuni, kamar..."
                                class="w-full sm:w-[235px] pl-9 pr-3.5 py-2 rounded-xl bg-slate-50/80 border border-slate-200/90 text-[12px] text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-500"
                            >
                        </div>

                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors shrink-0">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                            </svg>
                            <span>Filter</span>
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[880px]">
                        <thead>
                            <tr class="bg-slate-50/60 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">ID TAGIHAN &amp;<br>KONTRAK</th>
                                <th class="py-3 px-4">PENGHUNI &amp; KAMAR</th>
                                <th class="py-3 px-4">TANGGAL &amp; JATUH<br>TEMPO</th>
                                <th class="py-3 px-4">JUMLAH<br>TAGIHAN</th>
                                <th class="py-3 px-4">STATUS</th>
                                <th class="py-3 px-5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="invoiceTableBody" class="divide-y divide-slate-100 text-[13px]"></tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[12px] text-slate-500">
                    <div>
                        Menampilkan <span class="font-semibold text-slate-700">1&ndash;6</span> dari <span class="font-semibold text-slate-700">24</span> data tagihan sewa
                    </div>

                    <div class="flex items-center gap-1.5">
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-400 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button type="button" class="w-8 h-8 rounded-lg bg-[#0B1220] text-white text-[12px] font-semibold flex items-center justify-center">1</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">2</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">3</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-[12px] font-medium flex items-center justify-center transition-colors">4</button>
                        <button type="button" class="w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>

            </section>

        </main>
    </div>

    <!-- Modal Verifikasi Bukti Pembayaran Sewa -->
    <div id="invoiceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-[780px] w-full p-6 shadow-2xl border border-slate-200/80 my-auto">
            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 id="invModalTitle" class="text-[17px] font-bold text-slate-900">Verifikasi Bukti Pembayaran Sewa</h3>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200/80 text-blue-600 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                <path d="M14 14h3v3h-3z"></path>
                            </svg>
                            QRIS DANA
                        </span>
                        <span id="invModalStatusBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            Menunggu Verifikasi
                        </span>
                    </div>
                    <p class="text-[12px] text-slate-500 mt-1">
                        ID Pembayaran <span id="invPayId" class="font-semibold text-slate-700">#PAY-S-2026-041</span> &bull; Tagihan <span id="invModalId" class="font-semibold text-slate-700">#TGH-2026-084</span>
                    </p>
                </div>

                <button type="button" onclick="closeInvoiceModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- 2-Column Body -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 mt-5">
                <!-- Left Column: Bukti Transfer QRIS DANA -->
                <div class="md:col-span-5">
                    <div class="flex items-start justify-between gap-2 mb-2.5">
                        <span class="text-[12px] font-semibold text-slate-700 leading-snug">Bukti Transfer QRIS DANA<br>Penghuni</span>
                        <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10px] shrink-0">bukti_pembayaran</span>
                    </div>

                    <!-- DANA Receipt Card -->
                    <div class="rounded-xl border border-slate-200 overflow-hidden bg-white shadow-2xs">
                        <div class="bg-[#108EE9] text-white px-3.5 py-2 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                <span class="text-[13px] font-extrabold tracking-tight">DANA</span>
                                <span class="px-1.5 py-0.5 rounded bg-white/20 text-[9.5px] font-bold tracking-wider">QRIS</span>
                            </div>
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
                                </svg>
                                Berhasil
                            </span>
                        </div>

                        <div class="p-4 text-center border-b border-dashed border-slate-200">
                            <div class="w-8 h-8 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-500 mx-auto flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-2">Total Pembayaran</p>
                            <div id="receiptAmount" class="text-[20px] font-bold text-slate-900 mt-0.5">Rp 1.500.000</div>
                            <span class="inline-block mt-2 px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold tracking-wide">
                                KOS MELATI RESIDENCE (QRIS DANA)
                            </span>
                        </div>

                        <div class="px-3.5 py-3 space-y-1.5 text-[11px]">
                            <div class="flex justify-between gap-2">
                                <span class="text-slate-400">ID Transaksi</span>
                                <span class="font-semibold text-slate-700">#TRX-20261201-99812</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-slate-400">Waktu Transaksi</span>
                                <span class="font-medium text-slate-700">01 Des 2026 &bull; 10:14:32 WIB</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-slate-400">Sumber Dana</span>
                                <span class="font-medium text-slate-700">Saldo DANA / Bank BCA</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-slate-400">Ref Bank</span>
                                <span class="font-medium text-slate-700">098234812391</span>
                            </div>
                        </div>

                        <div class="px-3.5 pb-3.5 grid grid-cols-2 gap-2">
                            <button type="button" onclick="alert('Menampilkan pratinjau ukuran penuh bukti transfer.')" class="py-1.5 px-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-semibold inline-flex items-center justify-center gap-1 transition-colors">
                                <svg class="w-3 h-3 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="15 3 21 3 21 9"></polyline>
                                    <polyline points="9 21 3 21 3 15"></polyline>
                                    <line x1="21" y1="3" x2="14" y2="10"></line>
                                    <line x1="3" y1="21" x2="10" y2="14"></line>
                                </svg>
                                <span>Perbesar Bukti</span>
                            </button>
                            <button type="button" onclick="alert('Mengunduh foto bukti transfer...')" class="py-1.5 px-2.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11px] font-semibold inline-flex items-center justify-center gap-1 transition-colors">
                                <svg class="w-3 h-3 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                <span>Unduh Foto</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Rincian Tagihan & Keputusan Verifikasi -->
                <div class="md:col-span-7 space-y-3.5">
                    <h4 class="text-[12.5px] font-semibold text-slate-700">Rincian Tagihan &amp; Keputusan Verifikasi</h4>

                    <div class="rounded-xl border border-slate-200/90 bg-slate-50/50 divide-y divide-slate-200/70 text-[12.5px]">
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500">Nama Penghuni</span>
                            <span id="invModalTenant" class="font-bold text-slate-900">Nadila Putri</span>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500">Unit Kamar</span>
                            <span id="invModalRoomRef" class="font-semibold text-slate-800">Kamar A-04 &bull; #KTR-2026-012</span>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500">No. WhatsApp</span>
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-slate-800">0821-8899-4433</span>
                                <a href="#" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10.5px] font-semibold hover:bg-emerald-100">
                                    Chat WA
                                </a>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-500">Tanggal Bayar</span>
                            <span class="font-medium text-slate-800">01 Des 2026, 10:15 WIB</span>
                        </div>
                        <div class="px-3.5 py-3 flex items-center justify-between gap-2 bg-white rounded-b-xl">
                            <span class="font-semibold text-slate-800">Nominal Dibayar</span>
                            <span id="invModalAmount" class="text-[15.5px] font-bold text-[#1D5BF5]">Rp 1.500.000</span>
                        </div>
                    </div>

                    <!-- Blue Info Banner -->
                    <div class="rounded-xl bg-blue-50/80 border border-blue-200/80 p-3 flex items-start gap-2.5 text-[11.5px] text-blue-700 leading-relaxed">
                        <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <span>
                            Menyetujui pembayaran akan otomatis mengubah status Tagihan <strong id="invInfoId">#TGH-2026-084</strong> menjadi <strong class="text-emerald-700">Lunas</strong> dan mengirim notifikasi ke Penghuni.
                        </span>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="verifyNotes" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Catatan Verifikasi / Alasan Penolakan (Opsional)</label>
                        <textarea
                            id="verifyNotes"
                            rows="2"
                            placeholder="Tulis catatan jika bukti transfer ditolak..."
                            class="w-full rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-[12.5px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 resize-none"
                        ></textarea>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div id="invModalActions" class="pt-4 mt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let currentInvoiceFilter = 'all';

        const invoices = [
            {
                id: '#TGH-2026-084',
                ref: 'Ref: #KTR-2026-012',
                initials: 'NP',
                avatarClass: 'bg-blue-50 text-blue-600 border-blue-100',
                name: 'Nadila Putri',
                room: 'Kamar A-04',
                due: 'Jatuh Tempo: 05 Des 2026',
                dueLate: false,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.500.000',
                method: 'QRIS DANA',
                status: 'pending'
            },
            {
                id: '#TGH-2026-083',
                ref: 'Ref: #KTR-2026-021',
                initials: 'RP',
                avatarClass: 'bg-blue-50 text-blue-600 border-blue-100',
                name: 'Raka Pratama',
                room: 'Kamar B-11',
                due: 'Jatuh Tempo: 05 Des 2026',
                dueLate: false,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.200.000',
                method: 'QRIS DANA',
                status: 'pending'
            },
            {
                id: '#TGH-2026-082',
                ref: 'Ref: #KTR-2026-008',
                initials: 'DA',
                avatarClass: 'bg-slate-100 text-slate-600 border-slate-200/80',
                name: 'Dimas Anggara',
                room: 'Kamar C-02',
                due: 'Jatuh Tempo: 05 Des 2026',
                dueLate: false,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.750.000',
                method: 'QRIS DANA',
                status: 'paid'
            },
            {
                id: '#TGH-2026-081',
                ref: 'Ref: #KTR-2026-015',
                initials: 'FN',
                avatarClass: 'bg-rose-50 text-rose-500 border-rose-100',
                name: 'Fajar Nugraha',
                room: 'Kamar B-02',
                due: 'Jatuh Tempo: 03 Des 2026',
                dueLate: true,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.150.000',
                method: 'QRIS DANA',
                status: 'unpaid'
            },
            {
                id: '#TGH-2026-080',
                ref: 'Ref: #KTR-2026-004',
                initials: 'SN',
                avatarClass: 'bg-slate-100 text-slate-600 border-slate-200/80',
                name: 'Siti Nurhaliza',
                room: 'Kamar C-04',
                due: 'Jatuh Tempo: 05 Des 2026',
                dueLate: false,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.500.000',
                method: 'QRIS DANA',
                status: 'paid'
            },
            {
                id: '#TGH-2026-079',
                ref: 'Ref: #KTR-2026-009',
                initials: 'AL',
                avatarClass: 'bg-slate-100 text-slate-600 border-slate-200/80',
                name: 'Anisa Larasati',
                room: 'Kamar A-09',
                due: 'Jatuh Tempo: 05 Des 2026',
                dueLate: false,
                issued: 'Terbit: 01 Des 2026',
                amount: 'Rp 1.300.000',
                method: 'QRIS DANA',
                status: 'paid'
            }
        ];

        function setInvoiceFilter(filter) {
            currentInvoiceFilter = filter;
            document.querySelectorAll('.invoice-tab').forEach(btn => {
                const isSelected = btn.getAttribute('data-filter') === filter;
                if (isSelected) {
                    btn.className = 'invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-semibold transition-colors bg-[#0B1220] text-white leading-tight text-center';
                } else {
                    btn.className = 'invoice-tab px-3.5 py-1.5 rounded-lg text-[12px] font-medium transition-colors text-slate-600 hover:text-slate-900 leading-tight text-center';
                }
            });
            renderInvoices();
        }

        function renderInvoices() {
            const query = document.getElementById('invoiceSearchInput').value.toLowerCase().trim();
            const tbody = document.getElementById('invoiceTableBody');

            const filtered = invoices
                .map((inv, idx) => ({ ...inv, originalIndex: idx }))
                .filter(inv => {
                    if (currentInvoiceFilter !== 'all' && inv.status !== currentInvoiceFilter) return false;
                    if (query) {
                        const text = `${inv.id} ${inv.ref} ${inv.name} ${inv.room}`.toLowerCase();
                        if (!text.includes(query)) return false;
                    }
                    return true;
                });

            if (filtered.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400 text-[13px]">
                            Tidak ada data tagihan yang sesuai.
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filtered.map(inv => {
                let statusBadge = '';
                let actionBtn = '';

                if (inv.status === 'pending') {
                    statusBadge = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11.5px] font-medium whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            Menunggu Verifikasi
                        </span>
                    `;
                    actionBtn = `
                        <button type="button" onclick="openInvoiceModal(${inv.originalIndex})" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12px] font-semibold transition-colors whitespace-nowrap shadow-2xs">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <span>Verifikasi</span>
                        </button>
                    `;
                } else if (inv.status === 'paid') {
                    statusBadge = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11.5px] font-semibold whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                            Lunas
                        </span>
                    `;
                    actionBtn = `
                        <button type="button" onclick="openInvoiceModal(${inv.originalIndex})" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition-colors whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="8" y1="13" x2="16" y2="13"></line></svg>
                            <span>Kwitansi</span>
                        </button>
                    `;
                } else {
                    statusBadge = `
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11.5px] font-semibold whitespace-nowrap">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            Belum Bayar
                        </span>
                    `;
                    actionBtn = `
                        <button type="button" onclick="remindTenant('${inv.name}')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold leading-tight text-left transition-colors whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                            <span>Ingatkan<br>WA</span>
                        </button>
                    `;
                }

                const dueClass = inv.dueLate ? 'font-semibold text-rose-600' : 'font-semibold text-slate-800';

                return `
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-3.5 px-5 align-middle">
                            <div class="font-bold text-slate-900">${inv.id}</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">${inv.ref}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full border ${inv.avatarClass} text-[11px] font-bold flex items-center justify-center shrink-0">
                                    ${inv.initials}
                                </span>
                                <div>
                                    <div class="font-bold text-slate-900">${inv.name}</div>
                                    <div class="text-[11.5px] text-slate-500">${inv.room}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="${dueClass}">${inv.due}</div>
                            <div class="text-[11.5px] text-slate-400 mt-0.5">${inv.issued}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            <div class="font-bold text-slate-900">${inv.amount}</div>
                            <div class="text-[11px] font-medium text-slate-400 mt-0.5">${inv.method}</div>
                        </td>
                        <td class="py-3.5 px-4 align-middle">
                            ${statusBadge}
                        </td>
                        <td class="py-3.5 px-5 align-middle text-right">
                            ${actionBtn}
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function openInvoiceModal(index) {
            const inv = invoices[index];
            if (!inv) return;
            document.getElementById('invModalTitle').textContent = inv.status === 'pending' ? 'Verifikasi Bukti Pembayaran Sewa' : 'Kwitansi Pembayaran Digital';
            document.getElementById('invModalId').textContent = inv.id;
            document.getElementById('invInfoId').textContent = inv.id;
            document.getElementById('invModalTenant').textContent = inv.name;
            document.getElementById('invModalRoomRef').textContent = `${inv.room} • ${inv.ref.replace('Ref: ', '')}`;
            document.getElementById('invModalAmount').textContent = inv.amount;
            document.getElementById('receiptAmount').textContent = inv.amount;
            document.getElementById('verifyNotes').value = '';

            const badge = document.getElementById('invModalStatusBadge');
            if (inv.status === 'pending') {
                badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold';
                badge.textContent = 'Menunggu Verifikasi';
            } else {
                badge.className = 'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold';
                badge.textContent = 'Lunas';
            }

            const actions = document.getElementById('invModalActions');
            if (inv.status === 'pending') {
                actions.innerHTML = `
                    <button type="button" onclick="closeInvoiceModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold">Tutup</button>
                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="rejectInvoice(${index})" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-600 text-[12.5px] font-semibold">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                            <span>Tolak Bukti</span>
                        </button>
                        <button type="button" onclick="approveInvoice(${index})" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Setujui Pembayaran (Lunas)</span>
                        </button>
                    </div>
                `;
            } else {
                actions.innerHTML = `
                    <button type="button" onclick="closeInvoiceModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold">Tutup</button>
                    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold">Cetak Kwitansi</button>
                `;
            }

            const modal = document.getElementById('invoiceModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function rejectInvoice(index) {
            invoices[index].status = 'unpaid';
            closeInvoiceModal();
            renderInvoices();
        }

        function approveInvoice(index) {
            invoices[index].status = 'paid';
            closeInvoiceModal();
            renderInvoices();
        }

        function closeInvoiceModal() {
            const modal = document.getElementById('invoiceModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function remindTenant(name) {
            alert(`Pengingat tagihan WhatsApp telah dikirim ke ${name}.`);
        }

        function exportInvoicesCsv() {
            const header = 'ID Tagihan,Referensi,Penghuni,Kamar,Jatuh Tempo,Jumlah,Metode,Status\n';
            const rows = invoices.map(i => `"${i.id}","${i.ref}","${i.name}","${i.room}","${i.due}","${i.amount}","${i.method}","${i.status}"`).join('\n');
            const blob = new Blob([header + rows], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'rekap-tagihan-kos.csv';
            a.click();
            URL.revokeObjectURL(url);
        }

        renderInvoices();
</script>
@endpush
