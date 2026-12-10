<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Profil &amp; Status Akun Admin Kos — Kosin Aja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        },
                    },
                },
            };
        </script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F4F6FA;
            color: #0F172A;
            -webkit-font-smoothing: antialiased;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        .hero-dark-card {
            background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.20) 0%, rgba(15, 23, 42, 0) 55%),
                        linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
        }
        .subtle-card {
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 14px rgba(15, 23, 42, 0.02);
        }
    </style>
</head>
<body class="bg-[#F4F6FA] text-slate-900 min-h-screen overflow-hidden">
@php
    $mitraList = [
        'mitra-01' => [
            'kode' => '#ADM-001',
            'terdaftar' => '12 Oktober 2026',
            'nama' => 'Budi Santoso',
            'email' => 'budi.melati@gmail.com',
            'wa' => '+62 812-3456-7890',
            'wa_link' => '6281234567890',
            'properti' => 'Kos Melati Residence',
            'alamat' => 'Jl. Talagasari No. 35, Kawali (24 Kamar)',
            'paket' => 'Paket Pro • Maks. 50 Kamar',
            'masa_berlaku' => '01 Des 2026 – 31 Des 2026',
            'status' => 'Aktif',
        ],
        'mitra-02' => [
            'kode' => '#ADM-002',
            'terdaftar' => '14 November 2025',
            'nama' => 'Hj. Siti Rahmawati',
            'email' => 'siti.rahma@kosinaja.id',
            'wa' => '+62 813-9876-5432',
            'wa_link' => '6281398765432',
            'properti' => 'Wisma Asri Panorama',
            'alamat' => 'Jl. Gejayan No. 12, Sleman (42 Kamar)',
            'paket' => 'Paket Juragan • Maks. 50 Kamar',
            'masa_berlaku' => '15 Okt 2026 – 14 Nov 2026',
            'status' => 'Aktif',
        ],
        'mitra-03' => [
            'kode' => '#ADM-003',
            'terdaftar' => '02 Desember 2026',
            'nama' => 'Hendrawan Putra',
            'email' => 'hendra.dago@yahoo.com',
            'wa' => '+62 857-2233-4455',
            'wa_link' => '6285722334455',
            'properti' => "D'Kost Singgah Dago",
            'alamat' => 'Jl. Ir. H. Djuanda No. 88, Bandung (65 Kamar)',
            'paket' => 'Paket Sultan • 100+ Kamar',
            'masa_berlaku' => 'Menunggu Pembayaran QRIS',
            'status' => 'Menunggu Aktivasi',
        ],
        'mitra-04' => [
            'kode' => '#ADM-004',
            'terdaftar' => '10 Juni 2026',
            'nama' => 'Drs. Bambang Wijaya',
            'email' => 'bambang.wijaya@outlook.com',
            'wa' => '+62 819-4455-6677',
            'wa_link' => '6281944556677',
            'properti' => 'Kencana Indah Kost',
            'alamat' => 'Jl. Sukarno Hatta No. 102, Malang (18 Kamar)',
            'paket' => 'Paket Pemula • Maks. 15 Kamar',
            'masa_berlaku' => 'Expired: 10 Des 2026',
            'status' => 'Nonaktif',
        ],
        'mitra-05' => [
            'kode' => '#ADM-005',
            'terdaftar' => '28 Agustus 2026',
            'nama' => 'dr. Amanda Clarissa',
            'email' => 'amanda.clara@gmail.com',
            'wa' => '+62 821-8899-0011',
            'wa_link' => '6282188990011',
            'properti' => 'The Green Pavillion BSD',
            'alamat' => 'Boulevard BSD Timur No. 4, Tangerang (36 Kamar)',
            'paket' => 'Paket Pro • Maks. 50 Kamar',
            'masa_berlaku' => '01 Des 2026 – 28 Feb 2027',
            'status' => 'Aktif',
        ],
        'mitra-06' => [
            'kode' => '#ADM-006',
            'terdaftar' => '19 Oktober 2025',
            'nama' => 'Reza Syahputra',
            'email' => 'reza.putra@gmail.com',
            'wa' => '+62 811-7766-5544',
            'wa_link' => '6281177665544',
            'properti' => 'Griya Pratama UI Depok',
            'alamat' => 'Jl. Margonda Raya No. 201, Depok (50 Kamar)',
            'paket' => 'Paket Juragan • Maks. 50 Kamar',
            'masa_berlaku' => '20 Sep 2026 – 19 Okt 2026',
            'status' => 'Aktif',
        ],
    ];

    $selectedId = $id ?? 'mitra-01';
    $mitra = $mitraList[$selectedId] ?? $mitraList['mitra-01'];

    $tableRows = [
        ['initials' => 'BS', 'bg' => 'bg-[#0F172A]', 'nama' => 'Budi Santoso', 'kontak' => 'budi.melati@gmail.com • 0812-3456-7890', 'properti' => 'Kos Melati Residence', 'alamat' => 'Jl. Talagasari No. 35, Kawali (24 Kamar)', 'paket' => 'Paket Pro', 'masa' => 's/d 31 Des 2026', 'status' => 'Aktif'],
        ['initials' => 'SR', 'bg' => 'bg-purple-600', 'nama' => 'Hj. Siti Rahmawati', 'kontak' => 'siti.rahma@kosinaja.id • 0813-9876-5432', 'properti' => 'Wisma Asri Panorama', 'alamat' => 'Jl. Gejayan No. 12, Sleman (42 Kamar)', 'paket' => 'Paket Juragan', 'masa' => 's/d 14 Nov 2026', 'status' => 'Aktif'],
        ['initials' => 'HP', 'bg' => 'bg-blue-700', 'nama' => 'Hendrawan Putra', 'kontak' => 'hendra.dago@yahoo.com • 0857-2233-4455', 'properti' => "D'Kost Singgah Dago", 'alamat' => 'Jl. Ir. H. Djuanda No. 88, Bandung (65 Kamar)', 'paket' => 'Paket Sultan', 'masa' => 'Menunggu Pembayaran QRIS', 'status' => 'Menunggu Aktivasi'],
        ['initials' => 'BW', 'bg' => 'bg-slate-400', 'nama' => 'Drs. Bambang Wijaya', 'kontak' => 'bambang.wijaya@outlook.com • 0819-4455-6677', 'properti' => 'Kencana Indah Kost', 'alamat' => 'Jl. Sukarno Hatta No. 102, Malang (18 Kamar)', 'paket' => 'Paket Pemula', 'masa' => 'Expired: 10 Des 2026', 'status' => 'Nonaktif'],
        ['initials' => 'AC', 'bg' => 'bg-emerald-700', 'nama' => 'dr. Amanda Clarissa', 'kontak' => 'amanda.clara@gmail.com • 0821-8899-0011', 'properti' => 'The Green Pavillion BSD', 'alamat' => 'Boulevard BSD Timur No. 4, Tangerang (36 Kamar)', 'paket' => 'Paket Pro', 'masa' => 's/d 28 Feb 2027', 'status' => 'Aktif'],
        ['initials' => 'RS', 'bg' => 'bg-indigo-800', 'nama' => 'Reza Syahputra', 'kontak' => 'reza.putra@gmail.com • 0811-7766-5544', 'properti' => 'Griya Pratama UI Depok', 'alamat' => 'Jl. Margonda Raya No. 201, Depok (50 Kamar)', 'paket' => 'Paket Juragan', 'masa' => 's/d 19 Okt 2026', 'status' => 'Aktif'],
    ];
@endphp

{{-- Background Data Admin Kos Page (for realistic modal context) --}}
<div class="min-h-screen flex bg-[#F4F6FA] pointer-events-none select-none" aria-hidden="true">
    <aside class="hidden lg:flex w-[248px] shrink-0 bg-white border-r border-slate-200/80 flex-col justify-between">
        <div>
            <div class="px-5 pt-5 pb-4 flex items-center gap-2.5">
                <div class="text-[20px] font-extrabold tracking-tight text-slate-900 leading-[1.05]">Kosin<br>Aja</div>
                <span class="inline-flex items-center justify-center rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2.5 py-1 text-[10px] font-extrabold tracking-wider uppercase">SUPER</span>
            </div>
            <nav class="px-3.5 mt-2 space-y-1 text-[13px]">
                <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Dashboard</div>
                <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white font-semibold">Data Admin Kos</div>
                <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Paket Berlangganan</div>
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">
                    <span>Verifikasi Pembayaran</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">4</span>
                </div>
                <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Transaksi Langganan</div>
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">
                    <span>Notifikasi</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">3</span>
                </div>
                <div class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Pengaturan Platform</div>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-100 space-y-3">
            <div class="flex items-center gap-3 p-1.5">
                <div class="w-9 h-9 rounded-full bg-[#0B0F19] text-white flex items-center justify-center"></div>
                <div>
                    <div class="text-[13px] font-bold text-slate-900">Rafka Julian</div>
                    <div class="text-[11px] text-slate-500">Admin Super</div>
                </div>
            </div>
            <div class="w-full py-2.5 px-3 rounded-xl bg-white border border-slate-200 text-center text-slate-700 text-[13px] font-semibold">Keluar</div>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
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
                    <div class="text-[30px] font-extrabold">64 Mitra</div>
                    <p class="text-[11px] text-slate-400">100% data terintegrasi multi-tenant</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">AKUN AKTIF &amp; TERVERIFIKASI</span>
                    <div class="text-[30px] font-extrabold">58 Akun</div>
                    <span class="text-[11px] font-semibold text-emerald-700">Status Akun: Aktif</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">MENUNGGU AKTIVASI</span>
                    <div class="text-[30px] font-extrabold">4 Akun</div>
                    <span class="text-[11px] font-semibold text-amber-700">Menunggu Verifikasi QRIS</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">AKUN DINONAKTIFKAN</span>
                    <div class="text-[30px] font-extrabold">2 Akun</div>
                    <span class="text-[11px] text-slate-500">Masa langganan habis / ditangguhkan</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
                <div class="divide-y divide-slate-100">
                    @foreach ($tableRows as $row)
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
                          {{ $mitra['status'] === 'Aktif' ? 'bg-emerald-50 border-emerald-200/80 text-emerald-700' : ($mitra['status'] === 'Menunggu Aktivasi' ? 'bg-amber-50 border-amber-200/80 text-amber-700' : 'bg-rose-50 border-rose-200/80 text-rose-600') }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8L15 10"/>
                        </svg>
                        <span id="modal-status-badge-text">Status Akun: {{ $mitra['status'] }}</span>
                    </span>
                </div>

                <p class="mt-2 text-[12px] text-slate-400 font-medium">
                    ID Mitra {{ $mitra['kode'] }} &bull; Terdaftar sejak {{ $mitra['terdaftar'] }}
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
                        <div class="text-[13px] font-bold text-slate-900 mt-0.5">{{ $mitra['nama'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">ALAMAT EMAIL</div>
                        <div class="text-[13px] font-semibold text-slate-800 mt-0.5">{{ $mitra['email'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NO. HP / WHATSAPP</div>
                        <div class="text-[13px] font-bold text-slate-900 mt-0.5 tabular-nums">{{ $mitra['wa'] }}</div>
                    </div>

                    <div>
                        <label for="status-akun-select" class="block text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">
                            STATUS AKUN
                        </label>
                        <div class="relative mt-1.5">
                            <select id="status-akun-select"
                                    onchange="updateSelectStyle(this)"
                                    class="w-full appearance-none rounded-xl border bg-white px-3.5 py-2.5 pr-9 text-[12.5px] font-bold focus:outline-none focus:ring-2 transition cursor-pointer
                                    {{ $mitra['status'] === 'Aktif' ? 'border-emerald-400 text-emerald-700 focus:ring-emerald-500/20' : ($mitra['status'] === 'Menunggu Aktivasi' ? 'border-amber-400 text-amber-700 focus:ring-amber-500/20' : 'border-rose-400 text-rose-600 focus:ring-rose-500/20') }}">
                                <option value="Aktif" {{ $mitra['status'] === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Menunggu Aktivasi" {{ $mitra['status'] === 'Menunggu Aktivasi' ? 'selected' : '' }}>Menunggu Aktivasi</option>
                                <option value="Nonaktif" {{ $mitra['status'] === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            <svg class="w-4 h-4 text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
                            </svg>
                        </div>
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
                        <div class="text-[13px] font-bold text-slate-900 mt-0.5">{{ $mitra['properti'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">ALAMAT KOS</div>
                        <div class="text-[13px] font-semibold text-slate-800 mt-0.5 leading-snug">{{ $mitra['alamat'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">PAKET BERLANGGANAN</div>
                        <div class="mt-1.5">
                            <a href="{{ route('admin-super.paket-langganan.index') }}"
                               class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 hover:bg-blue-100/70 text-[#2563EB] text-[11.5px] font-bold transition">
                                {{ $mitra['paket'] }}
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">MASA BERLAKU</div>
                        <div class="text-[13px] font-bold text-slate-900 mt-0.5 tabular-nums">{{ $mitra['masa_berlaku'] }}</div>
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
                <a href="https://wa.me/{{ $mitra['wa_link'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50/60 border border-emerald-300/90 hover:bg-emerald-50 text-emerald-700 text-[12.5px] font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span>Chat WhatsApp Mitra</span>
                </a>

                <button type="button"
                        onclick="saveAccountStatus()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-semibold transition shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Status Akun</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="toast-notice" class="fixed bottom-5 right-5 z-[60] hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold shadow-lg">
    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
    </svg>
    <span id="toast-message">Status akun berhasil diperbarui.</span>
</div>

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
        if (val === 'Aktif') {
            select.classList.add('border-emerald-400', 'text-emerald-700', 'focus:ring-emerald-500/20');
        } else if (val === 'Menunggu Aktivasi') {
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

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.location.href = @json(route('admin-super.admin-kos.index'));
        }
    });
</script>
</body>
</html>

