@extends('layouts.admin-super')
@section('title', 'Detail Verifikasi Pembayaran � Kosin Aja')
@section('active_menu', 'verifikasi-pembayaran')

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
@php
    $selectedId = $pembayaran->id_pembayaran;
    $statusLabel = match ($pembayaran->status) {
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        default => 'Menunggu',
    };
    $payment = [
        'id' => $pembayaran->id_pembayaran,
        'kode' => '#PAY-' . str_pad((string) $pembayaran->id_pembayaran, 4, '0', STR_PAD_LEFT),
        'properti' => $pembayaran->langganan?->adminKos?->kos?->first()?->nama_kos ?? 'Belum ada properti',
        'owner' => $pembayaran->langganan?->adminKos?->nama ?? '-',
        'nama' => $pembayaran->langganan?->adminKos?->nama ?? '-',
        'email' => $pembayaran->langganan?->adminKos?->email ?? '-',
        'wa' => $pembayaran->langganan?->adminKos?->no_hp ?? '-',
        'paket' => $pembayaran->langganan?->paket?->nama_paket ?? '-',
        'nominal' => 'Rp ' . number_format($pembayaran->jumlah_bayar, 0, ',', '.'),
        'metode' => 'Transfer / QRIS',
        'waktu' => optional($pembayaran->tanggal_pembayaran)->format('d M Y H:i') ?? '-',
        'waktu_bayar' => optional($pembayaran->tanggal_pembayaran)->format('d M Y H:i') ?? '-',
        'waktu_upload' => optional($pembayaran->created_at)->format('d M Y H:i') ?? '-',
        'status' => $statusLabel,
        'bukti' => $pembayaran->bukti_pembayaran ? asset('storage/' . $pembayaran->bukti_pembayaran) : '',
        'ref' => '#PAY-' . str_pad((string) $pembayaran->id_pembayaran, 4, '0', STR_PAD_LEFT),
        'bank' => '-',
        'rekening' => '-',
        'catatan' => '-',
    ];
@endphp
<header class="bg-white border-b border-slate-200/80 px-7 py-3.5 flex items-center justify-between">
            <div>
                <p class="text-[10.5px] font-bold uppercase tracking-[0.08em] text-slate-400">DASHBOARD &rsaquo; VERIFIKASI PEMBAYARAN</p>
                <h1 class="text-[21px] font-bold text-slate-900">Memverifikasi Pembayaran Langganan</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[12px] font-semibold">4 Bukti Transfer Menunggu Konfirmasi</span>
                <span class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-[12px] font-semibold">Export Rekap CSV</span>
                <span class="w-10 h-10 rounded-full bg-[#0B0F19]"></span>
            </div>
        </header>

        <div class="px-7 py-5 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="hero-dark-card rounded-2xl p-5 text-white min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-400">MENUNGGU VERIFIKASI QRIS</span>
                    <div class="text-[27px] font-extrabold">4<br>Pembayaran</div>
                    <span class="text-[11px] text-emerald-300">Total Rp 1.396.000</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">DISETUJUI BULAN INI</span>
                    <div class="text-[27px] font-extrabold">54<br>Pembayaran</div>
                    <span class="text-[11px] text-emerald-700 font-semibold">Akun &amp; Paket Aktif</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">DITOLAK / BUKTI TIDAK VALID</span>
                    <div class="text-[27px] font-extrabold">2<br>Pembayaran</div>
                    <span class="text-[11px] text-slate-500">Menunggu upload ulang mitra</span>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 min-h-[168px] flex flex-col justify-between">
                    <span class="text-[11px] font-bold uppercase text-slate-500">KANAL PEMBAYARAN RESMI</span>
                    <div class="text-[26px] font-extrabold">QRIS DANA</div>
                    <span class="text-[11px] font-semibold text-[#2563EB]">Konfirmasi via WhatsApp</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Blurred Modal Overlay --}}
<div id="proof-modal-backdrop"
     onclick="handleBackdropClick(event)"
     class="fixed inset-0 z-50 bg-slate-900/35 backdrop-blur-[5px] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-[24px] shadow-[0_24px_60px_rgba(15,23,42,0.22)] border border-slate-200/70 w-full max-w-[900px] p-5 sm:p-7 relative my-auto">

        {{-- Modal Header --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-[18px] sm:text-[19px] font-extrabold text-slate-900 tracking-tight leading-snug">
                        Tinjau Bukti Pembayaran Langganan
                    </h2>

                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[11px] font-bold">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2"/>
                            <path stroke-linecap="round" d="M8 8h2v2H8zM14 8h2v2h-2zM8 14h2v2H8zM14 14h2v2h-2z"/>
                        </svg>
                        QRIS DANA
                    </span>

                    <span id="modal-pay-status-badge"
                          class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-bold
                          {{ $payment['status'] === 'Disetujui' ? 'bg-emerald-50 border-emerald-200/80 text-emerald-700' : ($payment['status'] === 'Ditolak' ? 'bg-rose-50 border-rose-200/80 text-rose-600' : 'bg-amber-50 border-amber-200/80 text-amber-700') }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                        <span id="modal-pay-status-text">{{ $payment['status'] }}</span>
                    </span>
                </div>

                <p class="mt-1.5 text-[12.5px] text-slate-400 font-medium">
                    ID Pembayaran {{ $payment['kode'] }} &bull; {{ $payment['properti'] }}
                </p>
            </div>

            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
               class="w-9 h-9 rounded-xl border border-slate-200/90 hover:bg-slate-50 text-slate-400 hover:text-slate-700 flex items-center justify-center transition shrink-0"
               title="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>

        {{-- Modal Content Grid --}}
        <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
            {{-- Left: Bukti Transfer Digital --}}
            <div class="lg:col-span-7 rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-[13px] font-bold text-slate-900">Bukti Transfer Digital</h3>
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[10.5px] font-bold tracking-wide">
                        QRIS / DANA
                    </span>
                </div>

                {{-- DANA Digital Receipt Card --}}
                <div id="receipt-card" class="mt-3.5 rounded-2xl border border-slate-200/90 overflow-hidden bg-white shadow-2xs">
                    {{-- DANA Blue Header --}}
                    <div class="bg-[#008CEB] px-4 py-3 flex items-center justify-between text-white">
                        <div class="flex items-center gap-2 text-[12.5px]">
                            <span class="font-extrabold tracking-wide">DANA</span>
                            <span class="text-white/75">&bull;</span>
                            <span class="font-medium text-white/95">QRIS Terverifikasi</span>
                        </div>
                        <span class="w-6 h-6 rounded-full bg-white/15 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </span>
                    </div>

                    {{-- Receipt Body --}}
                    <div class="p-5">
                        <div class="text-center">
                            <div class="w-11 h-11 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <p class="mt-2.5 text-[12px] font-medium text-slate-400">Pembayaran Berhasil</p>
                            <div class="mt-0.5 text-[26px] font-extrabold text-slate-900 tracking-tight tabular-nums">
                                {{ $payment['nominal'] }}
                            </div>
                        </div>

                        <div class="my-4 border-t border-slate-100"></div>

                        <dl class="space-y-2.5 text-[12px]">
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-400">Penerima</dt>
                                <dd class="font-bold text-slate-900 text-right">Kosin Aja Official</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-400">Perusahaan</dt>
                                <dd class="text-slate-500 text-right">PT Kosin Teknologi Nusantara</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-400">Merchant ID</dt>
                                <dd class="font-medium text-slate-600 tabular-nums text-right">MID-992817263</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-400">No. Referensi</dt>
                                <dd class="font-medium text-slate-600 tabular-nums text-right">{{ $payment['ref'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-slate-400">Waktu Bayar</dt>
                                <dd class="font-bold text-slate-900 tabular-nums text-right">{{ $payment['waktu_bayar'] }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center gap-2.5">
                            <button type="button"
                                    onclick="toggleZoomModal(true)"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>
                                </svg>
                                <span>Perbesar Bukti</span>
                            </button>

                            <button type="button"
                                    onclick="downloadReceiptFile()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12px] font-semibold transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
                                </svg>
                                <span>Unduh Foto</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Rincian Mitra & Catatan Verifikasi --}}
            <div class="lg:col-span-5 space-y-3.5">
                {{-- Rincian Pembayaran Mitra --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4 space-y-3">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NAMA MITRA ADMIN KOS</div>
                        <div class="text-[13px] font-bold text-slate-900 mt-0.5">{{ $payment['nama'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">PROPERTI KOS</div>
                        <div class="text-[13px] font-semibold text-slate-800 mt-0.5">{{ $payment['properti'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NO. WHATSAPP</div>
                        <div class="text-[12.5px] font-semibold text-slate-700 mt-0.5 tabular-nums">{{ $payment['wa'] }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">PAKET LANGGANAN</div>
                        <div class="mt-1">
                            <a href="{{ route('admin-super.paket-langganan.index') }}"
                               class="inline-flex items-center px-2.5 py-1 rounded-lg bg-[#EEF4FF] border border-blue-200/80 text-[#2563EB] text-[11px] font-bold hover:bg-blue-100/70 transition">
                                {{ $payment['paket'] }}
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 pt-1 border-t border-slate-100">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">TANGGAL UPLOAD</div>
                            <div class="text-[12px] font-semibold text-slate-700 mt-0.5">{{ $payment['waktu_upload'] }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-[0.06em] text-slate-400">NOMINAL</div>
                            <div class="text-[13px] font-extrabold text-slate-900 mt-0.5 tabular-nums">{{ $payment['nominal'] }}</div>
                        </div>
                    </div>
                </div>

                {{-- Blue Info Tip --}}
                <div class="rounded-2xl bg-[#F4F8FF] border border-blue-200/80 p-3.5 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#2563EB] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                    </svg>
                    <p class="text-[11.5px] text-slate-600 leading-relaxed">
                        Pastikan nominal dan nomor referensi pada mutasi <strong class="font-bold text-slate-800">QRIS DANA</strong> sesuai sebelum mengaktifkan paket.
                    </p>
                </div>

                {{-- Catatan Verifikasi --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white p-4">
                    <label for="catatan-verifikasi" class="block text-[10.5px] font-bold uppercase tracking-[0.06em] text-slate-500">
                        Catatan Verifikasi
                    </label>
                    <textarea id="catatan-verifikasi"
                              rows="3"
                              placeholder="Tulis catatan konfirmasi atau alasan penolakan bukti transfer (opsional)..."
                              class="mt-2 w-full rounded-xl bg-[#F8FAFC] border border-slate-200/90 px-3 py-2 text-[12px] text-slate-700 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition resize-none"></textarea>
                </div>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="mt-6 pt-1 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin-super.verifikasi-pembayaran.index') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 text-[12.5px] font-semibold transition">
                Tutup
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        onclick="updateVerificationStatus('Ditolak')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-rose-200/90 hover:bg-rose-50 text-rose-600 text-[12.5px] font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>Tolak Pembayaran</span>
                </button>

                <button type="button"
                        onclick="updateVerificationStatus('Disetujui')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B0F19] hover:bg-slate-800 text-white text-[12.5px] font-bold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Setujui &amp; Aktifkan Paket</span>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Zoom Receipt Preview Modal --}}
<div id="zoom-modal"
     onclick="if (event.target.id === 'zoom-modal') toggleZoomModal(false)"
     class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl relative">
        <div class="bg-[#008CEB] px-5 py-4 flex items-center justify-between text-white">
            <span class="font-extrabold text-[14px]">DANA &bull; Bukti Transaksi QRIS</span>
            <button type="button" onclick="toggleZoomModal(false)" class="p-1 rounded-lg hover:bg-white/15 cursor-pointer" aria-label="Tutup Zoom">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-[12px] text-slate-400">Pembayaran Berhasil</p>
                <div class="text-[32px] font-extrabold text-slate-900 tabular-nums">{{ $payment['nominal'] }}</div>
            </div>
            <div class="border-t border-slate-100 pt-4 text-left text-[12.5px] space-y-2">
                <div class="flex justify-between"><span class="text-slate-400">Penerima</span><span class="font-bold text-slate-900">Kosin Aja Official</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Merchant ID</span><span class="font-medium text-slate-700">MID-992817263</span></div>
                <div class="flex justify-between"><span class="text-slate-400">No. Referensi</span><span class="font-medium text-slate-700">{{ $payment['ref'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Waktu Bayar</span><span class="font-bold text-slate-900">{{ $payment['waktu_bayar'] }}</span></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const indexUrl = @json(route('admin-super.verifikasi-pembayaran.index'));

    function handleBackdropClick(e) {
        if (e.target && e.target.id === 'proof-modal-backdrop') {
            window.location.href = indexUrl;
        }
    }

    function toggleZoomModal(open) {
        const modal = document.getElementById('zoom-modal');
        if (!modal) return;
        modal.classList.toggle('hidden', !open);
        modal.classList.toggle('flex', open);
    }

    function showToast(message) {
        const toast = document.getElementById('toast-notice');
        const msg = document.getElementById('toast-message');
        if (!toast || !msg) return;
        msg.textContent = message;
        toast.classList.remove('hidden');
        toast.classList.add('flex');
        clearTimeout(window.__toastTimer);
        window.__toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
            toast.classList.remove('flex');
        }, 2600);
    }

    function updateVerificationStatus(newStatus) {
        const badge = document.getElementById('modal-pay-status-badge');
        const text = document.getElementById('modal-pay-status-text');
        if (!badge || !text) return;

        text.textContent = newStatus;
        badge.classList.remove(
            'bg-amber-50', 'border-amber-200/80', 'text-amber-700',
            'bg-emerald-50', 'border-emerald-200/80', 'text-emerald-700',
            'bg-rose-50', 'border-rose-200/80', 'text-rose-600'
        );

        if (newStatus === 'Disetujui') {
            badge.classList.add('bg-emerald-50', 'border-emerald-200/80', 'text-emerald-700');
            showToast('Pembayaran disetujui dan paket mitra telah diaktifkan.');
        } else {
            badge.classList.add('bg-rose-50', 'border-rose-200/80', 'text-rose-600');
            showToast('Pembayaran ditolak. Notifikasi upload ulang dikirim ke mitra.');
        }
    }

    function downloadReceiptFile() {
        const lines = [
            'BUKTI TRANSFER DIGITAL QRIS DANA - KOSIN AJA',
            'ID Pembayaran : ' + @json($payment['kode']),
            'Mitra         : ' + @json($payment['nama']) + ' (' + @json($payment['properti']) + ')',
            'Nominal       : ' + @json($payment['nominal']),
            'Merchant ID   : MID-992817263',
            'No. Referensi : ' + @json($payment['ref']),
            'Waktu Bayar   : ' + @json($payment['waktu_bayar']),
        ];
        const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = @json($selectedId) + '-bukti-qris.txt';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        showToast('Bukti transaksi digital berhasil diunduh.');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const zoom = document.getElementById('zoom-modal');
            if (zoom && !zoom.classList.contains('hidden')) {
                toggleZoomModal(false);
            } else {
                window.location.href = indexUrl;
            }
        }
    });
</script>
@endpush
