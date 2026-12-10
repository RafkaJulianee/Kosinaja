<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Pembayaran Resmi - KosinAja Admin Kos</title>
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
<body class="min-h-screen bg-[#F4F6FA] text-slate-900 py-8 px-4">

    <div class="max-w-[680px] mx-auto">
        <!-- Top Action Bar -->
        <div class="flex items-center justify-between gap-3 mb-5 print:hidden">
            <a href="{{ route('admin.verifikasi.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition-colors">
                <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Laporan Keuangan</span>
            </a>

            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition-colors shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8"></rect>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>

        <!-- Official Digital Receipt Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1220] text-white p-6 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[20px] font-bold tracking-tight">KosinAja</span>
                        <span class="px-2 py-0.5 rounded bg-blue-500/20 border border-blue-400/30 text-blue-300 text-[10.5px] font-semibold">Kwitansi Resmi</span>
                    </div>
                    <p class="text-[12px] text-slate-400 mt-1">Kos Melati Residence &bull; Jl. Talagasari No. 35, Kawali, Kab. Ciamis</p>
                </div>

                <div class="text-left sm:text-right">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-[11px] font-semibold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="9 12 11.5 14.5 15.5 9.5"></polyline></svg>
                        LUNAS &amp; TERVERIFIKASI
                    </span>
                    <p id="recPayId" class="text-[13px] font-bold text-white mt-1.5">#PAY-S-2026-040</p>
                </div>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[13px]">
                    <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">DITERIMA DARI</p>
                        <p id="recTenant" class="font-bold text-slate-900 text-[15px]">Siti Rahmawati</p>
                        <p id="recRoomRef" class="text-slate-600 text-[12px] mt-0.5">Kamar A-02 &bull; Ref #TGH-2026-083</p>
                    </div>
                    <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">INFORMASI PEMBAYARAN</p>
                        <p class="font-semibold text-slate-900">Metode: <span class="text-blue-600">QRIS DANA</span></p>
                        <p id="recDate" class="text-slate-600 text-[12px] mt-0.5">Tanggal: 30 Nov 2026, 16:45 WIB</p>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200/80 overflow-hidden">
                    <table class="w-full text-left text-[13px]">
                        <thead class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3 px-4">DESKRIPSI PEMBAYARAN</th>
                                <th class="py-3 px-4 text-right">JUMLAH</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-900">Pembayaran Sewa Kamar Bulanan</div>
                                    <div id="recSubDesc" class="text-[11.5px] text-slate-500 mt-0.5">Periode Desember 2026 &bull; Kos Melati Residence</div>
                                </td>
                                <td id="recAmount" class="py-3.5 px-4 text-right font-bold text-slate-900">Rp 1.500.000</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-slate-50/80 border-t border-slate-200/80">
                            <tr>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Total Diterima</td>
                                <td id="recTotal" class="py-3.5 px-4 text-right text-[16px] font-bold text-emerald-600">Rp 1.500.000</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 text-[11.5px] text-slate-500">
                    <div>
                        Diverifikasi secara digital oleh <strong class="text-slate-700">Budi Santoso (Admin Kos)</strong>
                    </div>
                    <div>
                        Dokumen ini sah tanpa tanda tangan basah.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const trxMap = {
            'PAY-S-2026-040': { id: '#PAY-S-2026-040', tenant: 'Siti Rahmawati', roomRef: 'Kamar A-02 • Ref #TGH-2026-083', date: 'Tanggal: 30 Nov 2026, 16:45 WIB', amount: 'Rp 1.500.000' },
            'PAY-S-2026-039': { id: '#PAY-S-2026-039', tenant: 'Dimas Anggara', roomRef: 'Kamar C-02 • Ref #TGH-2026-082', date: 'Tanggal: 29 Nov 2026, 11:20 WIB', amount: 'Rp 1.100.000' },
            'PAY-S-2026-038': { id: '#PAY-S-2026-038', tenant: 'Nadila Putri', roomRef: 'Kamar A-04 • Ref #TGH-2026-081', date: 'Tanggal: 28 Nov 2026, 09:15 WIB', amount: 'Rp 1.500.000' },
            'PAY-S-2026-037': { id: '#PAY-S-2026-037', tenant: 'Raka Pratama', roomRef: 'Kamar B-11 • Ref #TGH-2026-080', date: 'Tanggal: 27 Nov 2026, 14:30 WIB', amount: 'Rp 1.200.000' },
            'PAY-S-2026-036': { id: '#PAY-S-2026-036', tenant: 'Fajar Nugraha', roomRef: 'Kamar B-02 • Ref #TGH-2026-079', date: 'Tanggal: 26 Nov 2026, 18:05 WIB', amount: 'Rp 1.200.000' }
        };

        const params = new URLSearchParams(window.location.search);
        const trxId = params.get('id') || 'PAY-S-2026-040';
        const trx = trxMap[trxId] || trxMap['PAY-S-2026-040'];

        document.getElementById('recPayId').textContent = trx.id;
        document.getElementById('recTenant').textContent = trx.tenant;
        document.getElementById('recRoomRef').textContent = trx.roomRef;
        document.getElementById('recDate').textContent = trx.date;
        document.getElementById('recAmount').textContent = trx.amount;
        document.getElementById('recTotal').textContent = trx.amount;
    </script>
</body>
</html>

