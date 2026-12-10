<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Tagihan Sewa Baru - KosinAja Admin Kos</title>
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

    <!-- Blurred Background (Tagihan & Verifikasi Page) -->
    <div aria-hidden="true" class="min-h-screen flex blur-[3px] opacity-80 pointer-events-none select-none">
        <!-- Sidebar Backdrop -->
        <aside class="hidden lg:flex w-[240px] shrink-0 bg-white border-r border-slate-200/80 flex-col justify-between p-4">
            <div>
                <div class="flex items-center justify-center gap-2.5 pt-1 pb-4">
                    <div class="text-[20px] font-bold leading-[1.08] text-slate-900 text-center">Kosin<br>Aja</div>
                    <span class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] border border-[#DBEAFE] text-[#2563EB] text-[11px] font-semibold leading-[1.15] text-center">Admin<br>Kos</span>
                </div>
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 px-3 py-2.5 mb-4 flex items-center justify-between gap-2">
                    <span class="text-[13px] font-semibold text-slate-800 truncate">Kos Melati Resi...</span>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[10.5px] font-semibold">Paket Pro &bull; Aktif</span>
                </div>
                <nav class="space-y-1 text-[13.5px] font-medium text-slate-600">
                    <div class="px-3.5 py-2.5 rounded-xl">Dashboard</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Profil &amp; Fasilitas Kos</div>
                    <div class="px-3.5 py-2.5 rounded-xl">Data Kamar</div>
                    <div class="px-3.5 py-2.5 rounded-xl flex justify-between"><span>Booking &amp; Penghuni</span><span class="w-5 h-5 rounded-md bg-amber-50 text-amber-600 text-[11px] flex items-center justify-center">2</span></div>
                    <div class="px-3.5 py-2.5 rounded-xl">Kontrak Sewa</div>
                    <div class="px-3.5 py-2.5 rounded-xl bg-[#0B1220] text-white flex justify-between"><span>Tagihan &amp; Verifikasi</span><span class="w-5 h-5 rounded-md bg-[#1D5BF5] text-white text-[11px] flex items-center justify-center">3</span></div>
                    <div class="px-3.5 py-2.5 rounded-xl flex justify-between"><span>Pengaduan</span><span class="w-5 h-5 rounded-md bg-rose-50 text-rose-600 text-[11px] flex items-center justify-center">2</span></div>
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
                <div class="text-[12.5px] text-slate-500">Dashboard &rsaquo; <span class="font-semibold text-slate-800">Tagihan &amp; Verifikasi</span></div>
                <div class="flex items-center gap-2.5">
                    <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-[12.5px] font-semibold">Export Rekap CSV</span>
                    <span class="px-4 py-2 rounded-xl bg-[#0B1220] text-white text-[12.5px] font-semibold">+ &nbsp;+ Buat Tagihan Baru</span>
                    <span class="w-9 h-9 rounded-full bg-[#0B1220]"></span>
                </div>
            </div>
            <div class="grid grid-cols-4 gap-4 mb-5">
                <div class="rounded-2xl bg-[#0B1220] text-white p-5 h-36">
                    <div class="text-[12px] text-slate-300">Total Tagihan Terbayar</div>
                    <div class="text-[24px] font-bold mt-2">Rp 28.500.000</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-36">
                    <div class="text-[12px] text-slate-600">Menunggu Verifikasi QRIS</div>
                    <div class="text-[22px] font-bold mt-2">3 Bukti Transfer</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-36">
                    <div class="text-[12px] text-slate-600">Belum Dibayar / Tempo</div>
                    <div class="text-[24px] font-bold mt-2">2 Tagihan</div>
                </div>
                <div class="rounded-2xl bg-white border border-slate-200 p-5 h-36">
                    <div class="text-[12px] text-slate-600">Metode Penerimaan Kos</div>
                    <div class="text-[24px] font-bold mt-2">QRIS DANA</div>
                </div>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-6 h-[420px]"></div>
        </div>
    </div>

    <!-- Centered Modal Overlay -->
    <div class="fixed inset-0 z-50 bg-slate-900/35 backdrop-blur-[2px] flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-[540px] w-full p-6 sm:p-7 shadow-2xl border border-slate-200/80 my-auto">

            <!-- Modal Header -->
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">Buat Tagihan Sewa Baru</h1>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-blue-50 border border-blue-200/80 text-blue-600 text-[11px] font-semibold">
                            Tagihan Bulanan
                        </span>
                    </div>
                    <p class="text-[12.5px] text-slate-500 mt-1">
                        Terbitkan tagihan sewa kamar berdasarkan kontrak aktif penghuni.
                    </p>
                </div>

                <a href="{{ route('admin.tagihan.index') }}" title="Tutup" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </a>
            </div>

            <!-- Form -->
            <form onsubmit="submitTagihan(event)" class="space-y-4">

                <!-- Pilih Kontrak Sewa Aktif -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="id_kontrak" class="text-[12.5px] font-semibold text-slate-700">Pilih Kontrak Sewa Aktif</label>
                        <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10.5px]">id_kontrak</span>
                    </div>
                    <div class="relative">
                        <select
                            id="id_kontrak"
                            onchange="syncContractAmount()"
                            class="w-full appearance-none rounded-xl bg-slate-50/70 border border-slate-200/90 pl-3.5 pr-9 py-2.5 text-[13px] font-semibold text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 cursor-pointer"
                        >
                            <option value="1200000" selected>#KTR-2026-021 &mdash; Raka Pratama (Kamar B-11)</option>
                            <option value="1500000">#KTR-2026-012 &mdash; Nadila Putri (Kamar A-04)</option>
                            <option value="1750000">#KTR-2026-008 &mdash; Dimas Anggara (Kamar C-02)</option>
                            <option value="1150000">#KTR-2026-015 &mdash; Fajar Nugraha (Kamar B-02)</option>
                            <option value="1500000">#KTR-2026-004 &mdash; Siti Nurhaliza (Kamar C-04)</option>
                        </select>
                        <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </div>
                </div>

                <!-- Tanggal Tagihan Terbit & Tanggal Jatuh Tempo -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-1 mb-1.5">
                            <label for="tanggal_tagihan" class="text-[12.5px] font-semibold text-slate-700 truncate">Tanggal Tagihan Terbit</label>
                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10px] shrink-0">tanggal_tagihan</span>
                        </div>
                        <input
                            id="tanggal_tagihan"
                            type="date"
                            value="2027-01-01"
                            required
                            class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-medium text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-1 mb-1.5">
                            <label for="tanggal_jatuh_tempo" class="text-[12.5px] font-semibold text-slate-700 truncate">Tanggal Jatuh Tempo</label>
                            <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10px] shrink-0">tanggal_jatuh_tempo</span>
                        </div>
                        <input
                            id="tanggal_jatuh_tempo"
                            type="date"
                            value="2027-01-05"
                            required
                            class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-medium text-slate-800 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10"
                        >
                    </div>
                </div>

                <!-- Jumlah Tagihan Sewa (Rp) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="jumlah_tagihan" class="text-[12.5px] font-semibold text-slate-700">Jumlah Tagihan Sewa (Rp)</label>
                        <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10.5px]">jumlah_tagihan</span>
                    </div>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[13px] font-medium text-slate-400 select-none">Rp</span>
                        <input
                            id="jumlah_tagihan"
                            type="text"
                            value="1.200.000"
                            oninput="formatAmountInput(this)"
                            required
                            class="w-full rounded-xl bg-slate-50/70 border border-slate-200/90 pl-10 pr-4 py-2.5 text-[14px] font-bold text-slate-900 focus:bg-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10"
                        >
                    </div>
                    <p class="mt-1.5 text-[11.5px] text-slate-400 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <span>Otomatis mengikuti nominal sewa pada kontrak terpilih.</span>
                    </p>
                </div>

                <!-- Status Awal Tagihan -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[12.5px] font-semibold text-slate-700">Status Awal Tagihan</span>
                        <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200/80 text-slate-500 font-mono text-[10.5px]">status</span>
                    </div>
                    <div class="rounded-xl bg-amber-50/80 border border-amber-200/90 px-3.5 py-2.5 flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-100/80 border border-amber-300/80 text-amber-800 text-[11.5px] font-semibold shrink-0">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            Belum Bayar
                        </span>
                        <span class="text-[12px] text-amber-800">
                            Notifikasi tagihan akan langsung dikirim ke akun Penghuni.
                        </span>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="pt-3 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.tagihan.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[13px] font-semibold transition-colors shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span>Terbitkan Tagihan</span>
                    </button>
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
        <span>Tagihan baru berhasil diterbitkan!</span>
    </div>

    <script>
        function syncContractAmount() {
            const raw = document.getElementById('id_kontrak').value;
            const formatted = Number(raw).toLocaleString('id-ID');
            document.getElementById('jumlah_tagihan').value = formatted;
        }

        function formatAmountInput(input) {
            const digits = input.value.replace(/\D/g, '');
            input.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        }

        function submitTagihan(e) {
            e.preventDefault();
            const toast = document.getElementById('toast');
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => {
                window.location.href = "{{ route('admin.tagihan.index') }}";
            }, 1000);
        }
    </script>
</body>
</html>
