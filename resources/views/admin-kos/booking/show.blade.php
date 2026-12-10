<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau &amp; Konfirmasi Pengajuan Booking - KosinAja Admin Kos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #F4F6FA;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="min-h-screen bg-[#F4F6FA] text-slate-900 overflow-hidden">

    <!-- Blurred Background (Booking & Penghuni Page) -->
    <div aria-hidden="true" class="min-h-screen flex blur-[3px] opacity-80 pointer-events-none select-none">
        <!-- Sidebar Backdrop -->
        <aside class="hidden lg:flex w-[240px] shrink-0 bg-white border-r border-slate-200/80 flex-col justify-between p-4">
            <div>
                <div class="flex items-center justify-center gap-2.5 pt-1 pb-4">
                    <div class="text-[20px] font-bold leading-[1.08] text-slate-900 text-center">Kosin<br>Aja</div>
                    <span class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] border border-[#DBEAFE] text-[#2563EB] text-[11px] font-semibold leading-[1.15] text-center">Admin<br>Kos</span>
                </div>
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3 mb-4">
                    <p class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati Residence</p>
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-medium mt-1.5">Paket Pro &bull; Aktif</span>
                </div>
                <nav class="space-y-1 text-[13.5px] font-medium text-slate-600">
                    <div class="px-3.5 py-2.5 rounded-xl">Dashboard</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Profil &amp; Fasilitas Kos</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Data Kamar</div>
                    <div class="px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white flex justify-between"><span>Booking &amp; Penghuni</span><span class="w-5 h-5 rounded-md bg-[#1D5BF5] text-white text-[11px] flex items-center justify-center">2</span></div>
                    <div class="px-3.5 py-2.5 rounded-xl">Kontrak Sewa</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Tagihan &amp; Verifikasi</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Pengaduan</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Laporan Keuangan</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Notifikasi</div>
                </nav>
            </div>
            <div class="pt-4 border-t border-slate-200/80">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-[#0B1220]"></div>
                    <div>
                        <p class="text-[13px] font-semibold text-slate-900">Budi Santoso</p>
                        <p class="text-[11.5px] text-slate-500">Admin Kos</p>
                    </div>
                </div>
                <div class="w-full py-2 rounded-xl border border-slate-200 text-center text-[13px] font-medium text-slate-700">Keluar</div>
            </div>
        </aside>

        <!-- Main Backdrop -->
        <div class="flex-1 px-6 py-5">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <div class="text-[11.5px] text-slate-400">Dashboard &gt; <span class="text-slate-600 font-medium">Booking &amp; Penghuni</span></div>
                    <div class="text-[22px] font-bold text-slate-900 mt-0.5">Mengelola Booking &amp; Data Penghuni</div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-1.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[12px] font-semibold">2 Pengajuan Booking Menunggu</span>
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-[12.5px] font-semibold">Export Data CSV</span>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 h-32">
                    <div class="text-[12px] text-slate-300">Pengajuan Booking Baru</div>
                    <div class="text-[24px] font-bold mt-2">2 Pengajuan</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[12px] text-slate-600">Penghuni Aktif</div>
                    <div class="text-[24px] font-bold mt-2">20 Penghuni</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[12px] text-slate-600">Booking Disetujui</div>
                    <div class="text-[24px] font-bold mt-2">4 Booking</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[12px] text-slate-600">Booking Ditolak</div>
                    <div class="text-[24px] font-bold mt-2">1 Booking</div>
                </div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-6 h-[420px]"></div>
        </div>
    </div>

    <!-- Centered Modal Overlay -->
    <div class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-[2px] flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-[780px] w-full p-6 sm:p-7 shadow-2xl border border-slate-200/80 my-auto">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-[17px] font-bold text-slate-900 tracking-tight">Tinjau &amp; Konfirmasi Pengajuan Booking</h1>
                        <span id="bookingStatusBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span id="bookingStatusText">Menunggu Persetujuan</span>
                        </span>
                    </div>
                    <p class="text-[12px] text-slate-500 mt-1">
                        ID Booking <span id="bookingId" class="font-semibold text-slate-700">#BKG-2026-019</span> &bull; Diajukan pada <span id="bookingSubmittedAt">01 Des 2026, 14:20 WIB</span>
                    </p>
                </div>

                <a href="{{ route('admin.booking.index') }}" title="Tutup" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </a>
            </div>

            <!-- 2-Column Info Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">

                <!-- Left Card: DATA AKUN CALON PENGHUNI -->
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
                    <h2 class="flex items-center gap-1.5 text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase mb-3.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>DATA AKUN CALON PENGHUNI</span>
                    </h2>

                    <div class="space-y-2.5 text-[12.5px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Nama Lengkap</span>
                            <span id="tenantName" class="font-bold text-slate-900 text-right">Raka Pratama</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Alamat Email</span>
                            <span id="tenantEmail" class="font-medium text-slate-700 text-right">raka.p@gmail.com</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">No. HP / WhatsApp</span>
                            <div class="flex items-center gap-2">
                                <span id="tenantPhone" class="font-semibold text-slate-800">0857-2211-8899</span>
                                <a href="#" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10.5px] font-semibold hover:bg-emerald-100">
                                    Chat WA
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-0.5">
                            <span class="text-slate-500">Status Akun</span>
                            <span id="accountStatusBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                Menunggu Aktivasi
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Card: DETAIL KAMAR & JADWAL MASUK -->
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
                    <h2 class="flex items-center gap-1.5 text-[11px] font-bold tracking-[0.05em] text-slate-500 uppercase mb-3.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 17v-6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v6"></path>
                            <path d="M2 14h20"></path>
                            <path d="M6 17v2M18 17v2"></path>
                        </svg>
                        <span>DETAIL KAMAR &amp; JADWAL MASUK</span>
                    </h2>

                    <div class="space-y-2.5 text-[12.5px]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Kamar Dipilih</span>
                            <span class="text-right"><strong id="roomName" class="text-slate-900">Kamar B-11</strong> <span class="text-slate-400">&bull;</span> <span id="roomCapacity" class="text-slate-600">Kapasitas 1 Orang</span></span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Harga Sewa Bulanan</span>
                            <span id="roomPrice" class="font-bold text-[#1D5BF5] text-right">Rp 1.200.000 / bulan</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Tanggal Rencana Masuk</span>
                            <span id="moveInDate" class="font-bold text-slate-900 text-right">05 Desember 2026</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500">Durasi Kontrak Awal</span>
                            <span class="text-right"><strong class="text-slate-900">1 Bulan</strong> <span class="text-slate-400">&bull;</span> <span id="contractEnd" class="text-slate-600">s/d 05 Januari 2027</span></span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Blue Info Banner -->
            <div class="mt-4 rounded-xl bg-blue-50/80 border border-blue-200/80 p-3.5 flex items-start gap-2.5 text-[12px] text-blue-700 leading-relaxed">
                <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
                <span>
                    Menyetujui booking ini akan otomatis mengaktifkan akun Penghuni, mengubah status <strong id="bannerRoom">Kamar B-11</strong> menjadi Terisi, dan membuat draf Kontrak Sewa serta Tagihan pertama.
                </span>
            </div>

            <!-- Footer Buttons -->
            <div class="pt-4 mt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin.booking.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors">
                    Tutup
                </a>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <button type="button" onclick="handleDecision('rejected')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-rose-600 text-[12.5px] font-semibold transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Tolak Booking</span>
                    </button>

                    <button type="button" onclick="handleDecision('approved')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Setujui Booking &amp; Buat Kontrak</span>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 z-[60] hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B1220] text-white text-[13px] font-medium shadow-lg border border-slate-700">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
        </svg>
        <span id="toastText">Booking disetujui &amp; draf kontrak dibuat!</span>
    </div>

    <script>
        const bookingMap = {
            'Raka Pratama': {
                id: '#BKG-2026-019',
                submitted: '01 Des 2026, 14:20 WIB',
                email: 'raka.p@gmail.com',
                phone: '0857-2211-8899',
                room: 'Kamar B-11',
                price: 'Rp 1.200.000 / bulan',
                moveIn: '05 Desember 2026',
                end: 's/d 05 Januari 2027',
                status: 'Menunggu Persetujuan',
                accountStatus: 'Menunggu Aktivasi'
            },
            'Siti Nurhaliza': {
                id: '#BKG-2026-020',
                submitted: '01 Des 2026, 16:05 WIB',
                email: 'siti.nur@yahoo.com',
                phone: '0812-4433-2211',
                room: 'Kamar C-04',
                price: 'Rp 1.500.000 / bulan',
                moveIn: '10 Desember 2026',
                end: 's/d 10 Januari 2027',
                status: 'Menunggu Persetujuan',
                accountStatus: 'Menunggu Aktivasi'
            },
            'Nadila Putri': {
                id: '#BKG-2026-015',
                submitted: '25 Okt 2026, 10:15 WIB',
                email: 'nadila.putri@gmail.com',
                phone: '0813-8877-6655',
                room: 'Kamar A-04',
                price: 'Rp 1.500.000 / bulan',
                moveIn: '01 November 2026',
                end: 's/d 01 Desember 2026',
                status: 'Penghuni Aktif',
                accountStatus: 'Aktif'
            }
        };

        const params = new URLSearchParams(window.location.search);
        const nameParam = params.get('name') || 'Raka Pratama';
        const data = bookingMap[nameParam] || {
            ...bookingMap['Raka Pratama'],
            id: '#BKG-2026-019'
        };

        document.getElementById('bookingId').textContent = data.id;
        document.getElementById('bookingSubmittedAt').textContent = data.submitted;
        document.getElementById('tenantName').textContent = nameParam;
        document.getElementById('tenantEmail').textContent = data.email;
        document.getElementById('tenantPhone').textContent = data.phone;
        document.getElementById('roomName').textContent = data.room;
        document.getElementById('bannerRoom').textContent = data.room;
        document.getElementById('roomPrice').textContent = data.price;
        document.getElementById('moveInDate').textContent = data.moveIn;
        document.getElementById('contractEnd').textContent = data.end;
        document.getElementById('bookingStatusText').textContent = data.status;
        document.getElementById('accountStatusBadge').textContent = data.accountStatus;

        function handleDecision(type) {
            const toast = document.getElementById('toast');
            document.getElementById('toastText').textContent =
                type === 'approved'
                    ? 'Booking disetujui & draf kontrak dibuat!'
                    : 'Pengajuan booking telah ditolak.';
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => {
                window.location.href = "{{ route('admin.booking.index') }}";
            }, 1000);
        }
    </script>
</body>
</html>

