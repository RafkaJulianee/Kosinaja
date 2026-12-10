<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah / Edit Paket Berlangganan — Kosin Aja</title>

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
            background: radial-gradient(circle at 88% 14%, rgba(37, 99, 235, 0.22) 0%, rgba(15, 23, 42, 0) 55%),
                        linear-gradient(155deg, #0E1525 0%, #141E36 58%, #0B1120 100%);
        }
    </style>
</head>
<body class="bg-[#F4F6FA] text-slate-900 min-h-screen overflow-hidden">
@php
    $packages = [
        'starter' => [
            'nama' => 'Paket Starter',
            'harga' => '149.000',
            'durasi' => '30',
            'batas_kamar' => '15',
            'fitur' => "• Manajemen Data Kamar & Penghuni (maks. 15 kamar)\n• Tagihan & Verifikasi QRIS DANA\n• Kontrak Sewa Digital Standar\n• Laporan Kas Bulanan",
        ],
        'pro' => [
            'nama' => 'Paket Pro',
            'harga' => '349.000',
            'durasi' => '30',
            'batas_kamar' => '50',
            'fitur' => "• Manajemen hingga 50 unit kamar & kontrak digital\n• Tagihan sewa otomatis & verifikasi QRIS DANA\n• Pengingat tagihan via WhatsApp & export laporan PDF/Excel\n• Prioritas tampil di katalog kos & akses multi-admin",
        ],
        'enterprise' => [
            'nama' => 'Paket Enterprise',
            'harga' => '799.000',
            'durasi' => '30',
            'batas_kamar' => '999',
            'fitur' => "• Semua Fitur Paket Pro tanpa batas cabang kos\n• Analitik Okupansi & Arus Kas Lengkap\n• Dukungan Prioritas 24/7 & Dedicated CS\n• Custom Branding & Integrasi Domain",
        ],
    ];

    $selectedKey = strtolower($id ?? 'pro');
    $paket = $packages[$selectedKey] ?? $packages['pro'];
@endphp

{{-- Background Manajemen Paket Berlangganan (modal backdrop context) --}}
<div class="min-h-screen flex bg-[#F4F6FA] pointer-events-none select-none" aria-hidden="true">
    <aside class="hidden lg:flex w-[248px] shrink-0 bg-white border-r border-slate-200/80 flex-col justify-between">
        <div>
            <div class="px-5 pt-5 pb-4 flex items-center gap-2">
                <span class="text-[20px] font-extrabold tracking-tight text-slate-900">Kosin Aja</span>
                <span class="rounded-lg bg-[#EEF4FF] text-[#2563EB] px-2 py-0.5 text-[10px] font-extrabold">Admin Super</span>
            </div>
            <nav class="px-3.5 mt-2 space-y-1 text-[13px]">
                <div class="px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Dashboard</div>
                <div class="px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Data Admin Kos</div>
                <div class="px-3.5 py-2.5 rounded-xl bg-[#0B0F19] text-white font-semibold">Paket Berlangganan</div>
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">
                    <span>Verifikasi Pembayaran</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">4</span>
                </div>
                <div class="px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Transaksi Langganan</div>
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">
                    <span>Notifikasi</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">3</span>
                </div>
                <div class="px-3.5 py-2.5 rounded-xl text-slate-600 font-medium">Pengaturan Platform</div>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-100 space-y-3">
            <div class="flex items-center gap-3 p-1.5">
                <div class="w-9 h-9 rounded-full bg-[#0B0F19]"></div>
                <div>
                    <div class="text-[13px] font-bold text-slate-900">Rafka Julian</div>
                    <div class="text-[11px] text-slate-500">Admin Super</div>
                </div>
            </div>
            <div class="w-full py-2.5 px-3 rounded-xl bg-white border border-slate-200 text-center text-slate-700 text-[13px] font-semibold">Keluar</div>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-white border-b border-slate-200/80 px-7 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 text-[12px]">
                <span class="px-3 py-1.5 rounded-lg bg-[#0B0F19] text-white font-bold">Paket</span>
                <span class="px-3 py-1.5 text-slate-600 font-semibold">Transaksi</span>
                <span class="px-3 py-1.5 text-slate-600 font-semibold">Platform</span>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="px-4 py-2 rounded-xl bg-[#0B0F19] text-white text-[12px] font-bold">+ Tambah Paket Baru</span>
                <span class="w-9 h-9 rounded-full bg-[#0B0F19]"></span>
            </div>
        </header>

        <div class="px-7 py-5 space-y-5">
            <div class="flex items-end justify-between">
                <div>
                    <span class="px-2.5 py-0.5 rounded-md bg-[#EEF4FF] text-[#2563EB] text-[11px] font-bold">Konfigurasi Langganan</span>
                    <h1 class="mt-1.5 text-[26px] font-extrabold text-slate-900">Manajemen Paket Berlangganan</h1>
                    <p class="mt-1 text-[13px] text-slate-500">Atur skema tier harga, batas kapasitas kamar, serta hak akses fitur operasional mitra pemilik kos.</p>
                </div>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-[12px] font-bold text-slate-700">Sistem Billing Aktif (QRIS DANA 24/7)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] font-semibold text-slate-500">Total Paket Tersedia</span>
                    <div class="text-[26px] font-extrabold">3 Paket<br>Aktif</div>
                    <span class="text-[11px] text-slate-600">Starter, Pro &amp; Enterprise</span>
                </div>
                <div class="hero-dark-card rounded-2xl p-5 text-white min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] text-slate-300">Paket Paling Diminati</span>
                    <div class="text-[26px] font-extrabold">Paket Pro<br>(58,6%)</div>
                    <span class="text-[11px] text-emerald-300">34 Mitra Kos Aktif</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[164px] flex flex-col justify-between">
                    <span class="text-[12px] font-semibold text-slate-500">Rata-rata Nilai Langganan</span>
                    <div class="text-[26px] font-extrabold">Rp 365.000 <span class="text-[12px] font-medium text-slate-400">/ Bulan</span></div>
                    <span class="text-[10.5px] font-bold text-[#2563EB]">Metode QRIS DANA</span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Starter</div>
                    <div class="text-[30px] font-extrabold">Rp 149.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-3.5 py-2.5 text-[12.5px] font-bold">Batas Maksimal: 15 Kamar</div>
                    <div class="py-2.5 rounded-xl bg-[#F1F5F9] text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
                <div class="bg-white rounded-2xl border-2 border-[#2563EB] p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Pro</div>
                    <div class="text-[30px] font-extrabold text-[#2563EB]">Rp 349.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#EEF4FF] border border-blue-200 px-3.5 py-2.5 text-[12.5px] font-bold text-[#1D4ED8]">Batas Maksimal: 50 Kamar</div>
                    <div class="py-2.5 rounded-xl bg-[#0B0F19] text-white text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
                    <div class="text-[18px] font-extrabold">Paket Enterprise</div>
                    <div class="text-[30px] font-extrabold">Rp 799.000 <span class="text-[12px] text-slate-400">/ 30 Hari</span></div>
                    <div class="rounded-xl bg-[#F8FAFC] border border-slate-200 px-3.5 py-2.5 text-[12.5px] font-bold">Batas: 999 Kamar (Unlimited)</div>
                    <div class="py-2.5 rounded-xl bg-[#F1F5F9] text-center text-[12.5px] font-bold">Edit Paket</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Blurred Modal Overlay --}}
<div id="paket-edit-backdrop"
     onclick="handleBackdropClick(event)"
     class="fixed inset-0 z-50 bg-slate-900/35 backdrop-blur-[5px] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-[24px] shadow-[0_24px_60px_rgba(15,23,42,0.22)] border border-slate-200/70 w-full max-w-[540px] p-6 sm:p-7 relative my-auto">

        {{-- Modal Header --}}
        <div class="flex items-start justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-[18px] sm:text-[19px] font-extrabold text-slate-900 tracking-tight leading-snug">
                        Tambah / Edit Paket Berlangganan
                    </h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[10.5px] font-bold">
                        CRUD Paket SaaS
                    </span>
                </div>
                <p class="mt-1.5 text-[12.5px] text-slate-500 leading-relaxed">
                    Atur nama paket, harga, batas jumlah kamar, dan rincian fitur untuk mitra Admin Kos.
                </p>
            </div>

            <a href="{{ route('admin-super.paket-langganan.index') }}"
               class="w-9 h-9 rounded-full border border-slate-200/90 hover:bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center transition shrink-0"
               title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>

        {{-- Form --}}
        <form id="paket-edit-form" onsubmit="handleUpdatePaket(event)" class="mt-5 space-y-4">
            {{-- Nama Paket --}}
            <div>
                <label for="nama-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    NAMA PAKET
                </label>
                <input id="nama-paket"
                       name="nama_paket"
                       type="text"
                       required
                       value="{{ $paket['nama'] }}"
                       class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
            </div>

            {{-- Harga & Durasi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="harga-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        HARGA PAKET (RP)
                    </label>
                    <div class="mt-1.5 flex items-center rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-400 transition">
                        <span class="text-[12.5px] font-semibold text-slate-400 mr-2 select-none">Rp</span>
                        <input id="harga-paket"
                               name="harga_paket"
                               type="text"
                               required
                               value="{{ $paket['harga'] }}"
                               oninput="formatRupiahInput(this)"
                               class="w-full bg-transparent text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="durasi-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        DURASI MASA AKTIF (HARI)
                    </label>
                    <input id="durasi-paket"
                           name="durasi_hari"
                           type="number"
                           min="1"
                           required
                           value="{{ $paket['durasi'] }}"
                           class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                </div>
            </div>

            {{-- Batas Maksimal Kamar --}}
            <div>
                <label for="batas-kamar" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    BATAS MAKSIMAL KAMAR
                </label>
                <input id="batas-kamar"
                       name="batas_kamar"
                       type="number"
                       min="1"
                       required
                       value="{{ $paket['batas_kamar'] }}"
                       class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-2.5 text-[13px] font-bold text-slate-800 tabular-nums focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition">
                <p class="mt-1.5 text-[11px] text-slate-400">
                    Jumlah kamar maksimal yang dapat dikelola Admin Kos pada paket ini.
                </p>
            </div>

            {{-- Daftar Fitur Paket --}}
            <div>
                <label for="fitur-paket" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                    DAFTAR FITUR PAKET
                </label>
                <textarea id="fitur-paket"
                          name="fitur_paket"
                          rows="4"
                          required
                          class="mt-1.5 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3.5 py-3 text-[12.5px] font-medium text-slate-700 leading-relaxed focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition resize-y">{{ $paket['fitur'] }}</textarea>
            </div>

            {{-- Footer Buttons --}}
            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin-super.paket-langganan.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Paket Langganan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Toast --}}
<div id="toast-notice" class="fixed bottom-5 right-5 z-[60] hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-[#0B0F19] text-white text-[12px] font-semibold shadow-lg">
    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
    </svg>
    <span id="toast-message">Perubahan paket berhasil disimpan.</span>
</div>

<script>
    const indexUrl = @json(route('admin-super.paket-langganan.index'));

    function handleBackdropClick(e) {
        if (e.target && e.target.id === 'paket-edit-backdrop') {
            window.location.href = indexUrl;
        }
    }

    function formatRupiahInput(input) {
        const digits = input.value.replace(/\D/g, '');
        input.value = digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    }

    function handleUpdatePaket(e) {
        e.preventDefault();
        const nama = document.getElementById('nama-paket')?.value?.trim() || 'Paket';
        const toast = document.getElementById('toast-notice');
        const msg = document.getElementById('toast-message');
        if (toast && msg) {
            msg.textContent = `Perubahan ${nama} berhasil disimpan. Mengalihkan ke daftar paket...`;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
        }
        setTimeout(() => {
            window.location.href = indexUrl;
        }, 900);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            window.location.href = indexUrl;
        }
    });
</script>
</body>
</html>
