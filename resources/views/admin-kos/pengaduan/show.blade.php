<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tindak Lanjut Laporan Pengaduan - KosinAja Admin Kos</title>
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

    <!-- Blurred Background (Pengaduan Index Page) -->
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
                    <span class="text-emerald-600 text-[11px] font-semibold mt-1 inline-block">&bull; Paket Pro &bull; Aktif</span>
                </div>
                <nav class="space-y-1 text-[13.5px] font-medium text-slate-600">
                    <div class="px-3.5 py-2.5 rounded-xl">Dashboard</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Profil &amp; Fasilitas Kos</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Data Kamar</div>
                    <div class="px-3.5 py-2.5 rounded-xl flex justify-between"><span>Booking &amp; Penghuni</span><span class="w-5 h-5 rounded-md bg-blue-50 text-blue-600 text-[11px] flex items-center justify-center">2</span></div>
                    <div class="px-3.5 py-2.5 rounded-xl">Kontrak Sewa</div>
                    <div class="px-3.5 py-2.5 rounded-xl flex justify-between"><span>Tagihan &amp; Verifikasi</span><span class="w-5 h-5 rounded-md bg-blue-50 text-blue-600 text-[11px] flex items-center justify-center">3</span></div>
                    <div class="px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white flex justify-between"><span>Pengaduan</span><span class="w-5 h-5 rounded-md bg-[#1D5BF5] text-white text-[11px] flex items-center justify-center">2</span></div>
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
                    <div class="text-[11.5px] text-slate-400">Dashboard &rsaquo; <span class="text-slate-700 font-semibold">Pengaduan</span></div>
                    <div class="text-[22px] font-bold text-slate-900 mt-0.5">Mengelola Pengaduan &amp; Laporan Kerusakan</div>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-rose-600 text-[12px] font-semibold">2 Keluhan Aktif Perlu Penanganan</span>
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-[12px] font-semibold">Export Log Perbaikan</span>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 h-32">
                    <div class="text-[11px] text-slate-400">TOTAL PENGADUAN MASUK</div>
                    <div class="text-[24px] font-bold mt-2">14 Laporan</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[11px] text-slate-500">LAPORAN BARU</div>
                    <div class="text-[24px] font-bold mt-2">1 Laporan</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[11px] text-slate-500">SEDANG DIPROSES</div>
                    <div class="text-[24px] font-bold mt-2">1 Laporan</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-32">
                    <div class="text-[11px] text-slate-500">RATA-RATA WAKTU RESPON</div>
                    <div class="text-[24px] font-bold mt-2">&lt; 4 Jam</div>
                </div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-6 h-[420px]"></div>
        </div>
    </div>

    <!-- Centered Modal Overlay -->
    <div class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-[2px] flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-[780px] w-full p-6 shadow-2xl border border-slate-200/80 my-auto">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-[17px] font-bold text-slate-900 tracking-tight">Tindak Lanjut Laporan Pengaduan</h1>
                        <span id="headerStatusBadge" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 text-[11px] font-semibold">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <span id="headerStatusText">Status: Baru</span>
                        </span>
                    </div>
                    <p class="text-[12px] text-slate-500 mt-1">
                        ID Laporan <span id="reportIdText" class="font-semibold text-slate-700">#ADU-2026-014</span> &bull; <span id="reportRoomTenant">Kamar C-02 (<strong>Dimas Anggara</strong>)</span>
                    </p>
                </div>

                <a href="{{ route('admin.pengaduan.index') }}" title="Tutup" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </a>
            </div>

            <!-- 2-Column Body -->
            <form onsubmit="submitStatus(event)">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5 mt-5">

                    <!-- Left Column: Foto Bukti Kerusakan -->
                    <div class="md:col-span-5 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[12.5px] font-semibold text-slate-700">Foto Bukti Kerusakan</span>
                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10px]">gambar</span>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-white overflow-hidden flex-1 flex flex-col justify-between p-3">
                            <!-- Photo Preview Box -->
                            <div class="relative rounded-xl overflow-hidden bg-slate-800 h-[195px]">
                                <!-- Clean SVG Illustration of Leaking Sink Pipe -->
                                <svg class="w-full h-full object-cover" viewBox="0 0 320 220" preserveAspectRatio="xMidYMid slice">
                                    <defs>
                                        <linearGradient id="wallGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#8B7355"/>
                                            <stop offset="100%" stop-color="#5C4938"/>
                                        </linearGradient>
                                        <linearGradient id="pipeGrad" x1="0" y1="0" x2="1" y2="0">
                                            <stop offset="0%" stop-color="#64748B"/>
                                            <stop offset="45%" stop-color="#E2E8F0"/>
                                            <stop offset="100%" stop-color="#475569"/>
                                        </linearGradient>
                                    </defs>
                                    <rect width="320" height="175" fill="url(#wallGrad)"/>
                                    <rect y="175" width="320" height="45" fill="#D6CFC2"/>
                                    <line x1="0" y1="195" x2="320" y2="195" stroke="#B8AFA0" stroke-width="1"/>
                                    <!-- Sink Bowl -->
                                    <ellipse cx="160" cy="8" rx="105" ry="38" fill="#F1F5F9" stroke="#CBD5E1" stroke-width="3"/>
                                    <!-- P-Trap Pipe -->
                                    <rect x="148" y="38" width="24" height="58" fill="url(#pipeGrad)"/>
                                    <rect x="142" y="54" width="36" height="10" rx="2" fill="#94A3B8"/>
                                    <path d="M160 96 C160 132, 210 132, 210 96 L210 78 L275 78 L275 96 L230 96 C230 152, 140 152, 140 96 Z" fill="url(#pipeGrad)"/>
                                    <rect x="142" y="88" width="36" height="10" rx="2" fill="#94A3B8"/>
                                    <!-- Water Droplets -->
                                    <path d="M158 142 C158 142, 152 152, 158 156 C164 152, 158 142, 158 142 Z" fill="#93C5FD" opacity="0.9"/>
                                    <path d="M158 166 C158 166, 154 173, 158 176 C162 173, 158 166, 158 166 Z" fill="#BFDBFE" opacity="0.85"/>
                                    <!-- Puddle -->
                                    <ellipse cx="158" cy="188" rx="34" ry="7" fill="#94A3B8" opacity="0.45"/>
                                </svg>

                                <!-- Filename overlay badge -->
                                <span id="photoFilename" class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-md bg-slate-900/75 backdrop-blur-xs text-white text-[10.5px] font-medium">
                                    Lampiran_Keran_C02.jpg
                                </span>
                            </div>

                            <!-- Photo Footer -->
                            <div class="pt-4 mt-2 flex items-center justify-between gap-2 text-[11.5px] text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                        <circle cx="12" cy="13" r="4"></circle>
                                    </svg>
                                    <span>1.4 MB &bull; JPG</span>
                                </span>
                                <button type="button" onclick="alert('Menampilkan foto bukti kerusakan dalam ukuran penuh.')" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11.5px] font-semibold transition-colors">
                                    <svg class="w-3 h-3 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <polyline points="9 21 3 21 3 15"></polyline>
                                        <line x1="21" y1="3" x2="14" y2="10"></line>
                                        <line x1="3" y1="21" x2="10" y2="14"></line>
                                    </svg>
                                    <span>Perbesar Foto</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Complaint Details & Status Update -->
                    <div class="md:col-span-7 space-y-4">
                        <!-- Complaint Info Box -->
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 space-y-3">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10.5px] font-bold tracking-wider text-slate-400 uppercase">JUDUL KELUHAN</span>
                                    <span class="px-2 py-0.5 rounded bg-white border border-slate-200/80 text-slate-500 font-mono text-[10px]">judul</span>
                                </div>
                                <h2 id="complaintTitle" class="text-[14.5px] font-bold text-slate-900 mt-1">Keran Kamar Mandi Bocor</h2>
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10.5px] font-bold tracking-wider text-slate-400 uppercase">DESKRIPSI LENGKAP</span>
                                    <span class="px-2 py-0.5 rounded bg-white border border-slate-200/80 text-slate-500 font-mono text-[10px]">deskripsi</span>
                                </div>
                                <p id="complaintDesc" class="text-[12.5px] text-slate-700 leading-relaxed mt-1">
                                    "Air terus menetes deras dari sambungan pipa keran wastafel sejak tadi malam sehingga lantai kamar mandi basah."
                                </p>
                            </div>

                            <div class="pt-2.5 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2 text-[11.5px]">
                                <span class="text-slate-400">Pelapor &amp; Tanggal:</span>
                                <span id="complaintMeta" class="inline-flex items-center gap-1.5 font-semibold text-slate-700">
                                    <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    Dimas Anggara &bull; 01 Des 2026, 08:10 WIB
                                </span>
                            </div>
                        </div>

                        <!-- Perbarui Status Penanganan -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[12.5px] font-semibold text-slate-700">Perbarui Status Penanganan</span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10px]">status</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" onclick="selectStatus('Baru')" data-status="Baru" class="status-opt py-2 px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold hover:bg-slate-50 transition-colors">
                                    Baru
                                </button>
                                <button type="button" onclick="selectStatus('Diproses')" data-status="Diproses" class="status-opt py-2 px-3 rounded-xl border-2 border-amber-400 bg-amber-50 text-amber-700 text-[12.5px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                                    </svg>
                                    <span>Diproses</span>
                                </button>
                                <button type="button" onclick="selectStatus('Selesai')" data-status="Selesai" class="status-opt py-2 px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold hover:bg-slate-50 transition-colors">
                                    Selesai
                                </button>
                            </div>
                        </div>

                        <!-- Pesan Tanggapan untuk Penghuni -->
                        <div>
                            <label for="responseMessage" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Pesan Tanggapan untuk Penghuni</label>
                            <textarea
                                id="responseMessage"
                                rows="3"
                                class="w-full rounded-xl bg-white border border-slate-200 px-3.5 py-2.5 text-[12.5px] text-slate-700 leading-relaxed focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 resize-none"
                            >Teknisi akan datang ke Kamar C-02 hari ini pukul 14.00 WIB untuk mengganti seal keran.</textarea>
                            <p class="mt-1.5 text-[11px] text-slate-400 flex items-start gap-1.5">
                                <svg class="w-3.5 h-3.5 text-blue-500 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                <span>Tanggapan ini akan otomatis muncul pada linimasa pengaduan aplikasi penghuni.</span>
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="pt-4 mt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('admin.pengaduan.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors">
                        Tutup
                    </a>

                    <div class="flex items-center gap-2.5 flex-wrap">
                        <button type="button" onclick="alert('Membuka WhatsApp penghuni...')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-emerald-300 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 text-[12.5px] font-semibold transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            <span>Chat WhatsApp Penghuni</span>
                        </button>

                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            <span>Simpan Status Pengaduan</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-5 right-5 z-[60] hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B1220] text-white text-[13px] font-medium shadow-lg border border-slate-700">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <polyline points="9 12 11.5 14.5 15.5 9.5"></polyline>
        </svg>
        <span>Status pengaduan berhasil disimpan!</span>
    </div>

    <script>
        let selectedStatus = 'Diproses';

        const complaintMap = {
            'ADU-2026-014': {
                id: '#ADU-2026-014',
                roomTenant: 'Kamar C-02 (<strong>Dimas Anggara</strong>)',
                title: 'Keran Kamar Mandi Bocor',
                desc: '"Air terus menetes deras dari sambungan pipa keran wastafel sejak tadi malam sehingga lantai kamar mandi basah."',
                meta: 'Dimas Anggara • 01 Des 2026, 08:10 WIB',
                photo: 'Lampiran_Keran_C02.jpg',
                headerStatus: 'Baru'
            },
            'ADU-2026-013': {
                id: '#ADU-2026-013',
                roomTenant: 'Kamar A-04 (<strong>Nadila Putri</strong>)',
                title: 'AC Kurang Dingin & Berisik',
                desc: '"Unit AC mengeluarkan suara dengung dan angin tidak dingin sejak kemarin sore."',
                meta: 'Nadila Putri • 30 Nov 2026, 14:25 WIB',
                photo: 'Lampiran_AC_A04.jpg',
                headerStatus: 'Diproses'
            },
            'ADU-2026-012': {
                id: '#ADU-2026-012',
                roomTenant: 'Kamar B-11 (<strong>Raka Pratama</strong>)',
                title: 'Lampu Utama Kamar Mati',
                desc: '"Bohlam lampu utama plafon redup lalu mati total saat dinyalakan."',
                meta: 'Raka Pratama • 28 Nov 2026, 09:15 WIB',
                photo: 'Lampiran_Lampu_B11.jpg',
                headerStatus: 'Selesai'
            }
        };

        const params = new URLSearchParams(window.location.search);
        const queryId = params.get('id') || 'ADU-2026-014';
        const data = complaintMap[queryId] || complaintMap['ADU-2026-014'];

        document.getElementById('reportIdText').textContent = data.id;
        document.getElementById('reportRoomTenant').innerHTML = data.roomTenant;
        document.getElementById('complaintTitle').textContent = data.title;
        document.getElementById('complaintDesc').textContent = data.desc;
        document.getElementById('complaintMeta').lastChild.textContent = ' ' + data.meta;
        document.getElementById('photoFilename').textContent = data.photo;
        document.getElementById('headerStatusText').textContent = `Status: ${data.headerStatus}`;

        function selectStatus(status) {
            selectedStatus = status;
            document.querySelectorAll('.status-opt').forEach(btn => {
                const s = btn.getAttribute('data-status');
                if (s === status) {
                    if (s === 'Diproses') {
                        btn.className = 'status-opt py-2 px-3 rounded-xl border-2 border-amber-400 bg-amber-50 text-amber-700 text-[12.5px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors';
                    } else if (s === 'Selesai') {
                        btn.className = 'status-opt py-2 px-3 rounded-xl border-2 border-emerald-500 bg-emerald-50 text-emerald-700 text-[12.5px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors';
                    } else {
                        btn.className = 'status-opt py-2 px-3 rounded-xl border-2 border-rose-400 bg-rose-50 text-rose-600 text-[12.5px] font-semibold inline-flex items-center justify-center gap-1.5 transition-colors';
                    }
                } else {
                    btn.className = 'status-opt py-2 px-3 rounded-xl border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold hover:bg-slate-50 inline-flex items-center justify-center gap-1.5 transition-colors';
                }
            });
        }

        function submitStatus(e) {
            e.preventDefault();
            document.getElementById('headerStatusText').textContent = `Status: ${selectedStatus}`;
            const toast = document.getElementById('toast');
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => {
                window.location.href = "{{ route('admin.pengaduan.index') }}";
            }, 1000);
        }
    </script>
</body>
</html>
