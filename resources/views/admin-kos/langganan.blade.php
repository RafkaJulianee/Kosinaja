@extends('layouts.admin-kos')
@section('title', 'Paket & Langganan - Kosin Aja')
@section('active_menu', 'langganan')

@section('content')
@php
    /** @var \App\Models\AdminKos|null $adminKos */
    $adminKos = \Illuminate\Support\Facades\Auth::guard('admin_kos')->user();
    $pengaturan = \App\Models\PengaturanPlatform::current();
    $qrisUrl = !empty($pengaturan->qris_image) ? asset('storage/' . $pengaturan->qris_image) : null;
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PORTAL ADMIN KOS &rsaquo; LANGGANAN</p>
            <h1 class="text-[20px] sm:text-[22px] font-extrabold text-slate-900 tracking-tight">Paket &amp; Masa Uji Coba</h1>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Status Card --}}
    <section class="rounded-2xl bg-[#0B1220] text-white p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">STATUS KEANGGOTAAN MITRA</span>
            @if ($langgananAktif && $langgananAktif->paket)
                <h2 class="mt-1 text-xl sm:text-2xl font-extrabold">{{ $langgananAktif->paket->nama_paket }} (Aktif)</h2>
                <p class="mt-1 text-xs text-slate-300">
                    Berlaku hingga {{ $langgananAktif->tanggal_berakhir ? $langgananAktif->tanggal_berakhir->translatedFormat('d M Y') : '-' }}
                    &bull; Batas {{ $langgananAktif->paket->batas_kamar }} Kamar
                </p>
            @elseif ($adminKos && $adminKos->isOnTrial())
                <h2 class="mt-1 text-xl sm:text-2xl font-extrabold">Uji Coba Gratis 1 Bulan — Sisa {{ $adminKos->trialDaysRemaining() }} Hari</h2>
                <p class="mt-1 text-xs text-slate-300">
                    Berlaku hingga {{ $adminKos->effectiveTrialEndsAt()->translatedFormat('d M Y') }}. Pilih paket sebelum masa uji coba berakhir agar akun tetap aktif.
                </p>
            @else
                <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-rose-300">Masa Uji Coba 1 Bulan Telah Berakhir</h2>
                <p class="mt-1 text-xs text-slate-300">
                    Segera pilih paket langganan di bawah ini agar akun tidak dinonaktifkan oleh Admin Super.
                </p>
            @endif
        </div>
    </section>

    {{-- Paket & Form Pembayaran QRIS --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <section class="lg:col-span-8 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900">Pilih Paket Berlangganan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($paketList as $pkt)
                    <div class="rounded-2xl bg-white border border-slate-200/80 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-extrabold text-slate-900">{{ $pkt->nama_paket }}</h3>
                                <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">
                                    Maks. {{ $pkt->batas_kamar }} Kamar
                                </span>
                            </div>
                            <div class="mt-3 flex items-baseline gap-1">
                                <span class="text-2xl font-extrabold text-slate-900">Rp {{ number_format((float) $pkt->harga, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400">/ {{ $pkt->durasi }} hari</span>
                            </div>
                            @if ($pkt->fitur)
                                <p class="mt-3 text-xs text-slate-600 whitespace-pre-line leading-relaxed">{{ $pkt->fitur }}</p>
                            @endif
                        </div>

                        <button type="button"
                                onclick="document.getElementById('id_paket_select').value = '{{ $pkt->id_paket }}'; document.getElementById('id_paket_select').focus();"
                                class="mt-5 w-full py-2.5 px-4 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                            Pilih {{ $pkt->nama_paket }}
                        </button>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-6 text-center text-xs text-slate-500">
                        Belum ada paket langganan tersedia.
                    </div>
                @endforelse
            </div>

            {{-- Riwayat Pengajuan --}}
            <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
                <h3 class="text-sm font-extrabold text-slate-900 mb-3">Riwayat Langganan</h3>
                <div class="divide-y divide-slate-100 text-xs">
                    @forelse ($riwayatLangganan as $rw)
                        <div class="py-3 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="font-bold text-slate-900">{{ $rw->paket?->nama_paket ?? 'Paket' }}</div>
                                <div class="text-[11px] text-slate-400">
                                    {{ $rw->created_at ? $rw->created_at->translatedFormat('d M Y') : '-' }}
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                {{ $rw->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : ($rw->status === 'pending' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                {{ ucfirst($rw->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="py-3 text-slate-500">Belum ada pengajuan paket berbayar.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Form Upload Bukti QRIS --}}
        <section class="lg:col-span-4 rounded-2xl bg-white border border-slate-200/80 p-5 space-y-4">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Pembayaran QRIS Resmi</h2>
                <p class="mt-0.5 text-xs text-slate-500">{{ $pengaturan->pesan_instruksi }}</p>
            </div>

            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 text-center">
                @if ($qrisUrl)
                    <img src="{{ $qrisUrl }}" alt="QRIS Resmi" class="mx-auto w-40 h-40 object-contain rounded-lg bg-white p-1.5 border border-slate-200">
                @endif
                <div class="mt-2 text-xs font-extrabold text-slate-900">{{ $pengaturan->merchant_qris }}</div>
                @if ($pengaturan->nomor_dana)
                    <div class="text-[11px] text-slate-500">DANA / NMID: {{ $pengaturan->nomor_dana }}</div>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.langganan.store') }}" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label for="id_paket_select" class="block text-xs font-bold text-slate-800 mb-1">Paket yang Dipilih</label>
                    <select id="id_paket_select" name="id_paket" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800">
                        <option value="">-- Pilih Paket --</option>
                        @foreach ($paketList as $pkt)
                            <option value="{{ $pkt->id_paket }}">{{ $pkt->nama_paket }} — Rp {{ number_format((float) $pkt->harga, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="bukti_langganan" class="block text-xs font-bold text-slate-800 mb-1">Unggah Bukti Pembayaran</label>
                    <input id="bukti_langganan" name="bukti_pembayaran" type="file" accept="image/*" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-[#0B1220] file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-white">
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
                    Kirim Pengajuan Langganan
                </button>
            </form>
        </section>
    </div>
</main>
@endsection
