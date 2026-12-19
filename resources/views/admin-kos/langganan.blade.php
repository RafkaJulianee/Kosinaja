@extends('layouts.admin-kos')
@section('title', 'Paket & Langganan - Kosin Aja')
@section('active_menu', 'langganan')

@section('content')
@php
    /** @var \App\Models\AdminKos|null $adminKos */
    $adminKos = \Illuminate\Support\Facades\Auth::guard('admin_kos')->user();
    $pengaturan = \App\Models\PengaturanPlatform::current();
    $qrisUrl = !empty($pengaturan->qris_image) ? url('media/' . $pengaturan->qris_image) : null;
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
                    @php
                        $isCurrentPaket = $langgananAktif && $langgananAktif->id_paket === $pkt->id_paket;
                        $fiturItems = collect(preg_split('/[\r\n,]+/', (string) ($pkt->fitur ?? '')))
                            ->map(fn ($item) => trim($item))
                            ->filter()
                            ->values();
                    @endphp
                    <div class="rounded-2xl {{ $isCurrentPaket ? 'bg-[#0B1220] text-white border border-slate-800 shadow-lg' : 'bg-white text-slate-900 border border-slate-200/80 shadow-xs' }} p-6 flex flex-col justify-between transition hover:-translate-y-0.5">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-lg font-extrabold tracking-tight">{{ $pkt->nama_paket }}</h3>
                                        @if ($isCurrentPaket)
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[10px] font-bold">Aktif</span>
                                        @endif
                                    </div>
                                    <p class="text-[11.5px] {{ $isCurrentPaket ? 'text-slate-400' : 'text-slate-500' }} mt-0.5">
                                        Durasi aktif {{ $pkt->durasi }} hari &bull; Maks. {{ $pkt->batas_kamar }} kamar
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg {{ $isCurrentPaket ? 'bg-white/10 text-blue-300' : 'bg-blue-50 text-blue-700' }} text-[10.5px] font-bold shrink-0">
                                    Maks. {{ $pkt->batas_kamar }} Kamar
                                </span>
                            </div>

                            <div class="mt-4 pb-4 border-b {{ $isCurrentPaket ? 'border-white/10' : 'border-slate-100' }} flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold tracking-tight tabular-nums">
                                    Rp {{ number_format((float) $pkt->harga, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-slate-400">/ {{ $pkt->durasi }} hari</span>
                            </div>

                            <div class="mt-4 space-y-2">
                                <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Fitur Termasuk</p>
                                @forelse ($fiturItems as $ft)
                                    <div class="flex items-start gap-2 text-[12.5px] {{ $isCurrentPaket ? 'text-slate-200' : 'text-slate-600' }}">
                                        <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>{{ $ft }}</span>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400">Akses penuh seluruh fitur operasional KosinAja.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t {{ $isCurrentPaket ? 'border-white/10' : 'border-slate-100' }} flex flex-col gap-2">
                            @if (config('services.midtrans.client_key'))
                                <button type="button"
                                        onclick="payLanggananMidtrans(this, '{{ route('admin.langganan.midtrans-token', $pkt->id_paket) }}', '{{ route('admin.langganan.midtrans-confirm', $pkt->id_paket) }}')"
                                        class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
                                    Bayar Otomatis (Midtrans)
                                </button>
                            @endif
                            <button type="button"
                                    onclick="document.getElementById('id_paket_select').value = '{{ $pkt->id_paket }}'; document.getElementById('id_paket_select').focus();"
                                    class="w-full py-2 px-4 rounded-xl {{ $isCurrentPaket ? 'bg-white text-slate-900 hover:bg-slate-100' : 'bg-[#0B1220] hover:bg-slate-800 text-white' }} text-xs font-semibold transition cursor-pointer">
                                Bayar Manual (Upload Bukti)
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl bg-white border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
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

@push('scripts')
@if (config('services.midtrans.client_key'))
    <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif
<script>
const LANGGANAN_CSRF = @json(csrf_token());

async function payLanggananMidtrans(btn, tokenUrl, confirmUrl) {
    if (!window.snap) {
        alert('Script Midtrans Snap belum termuat. Pastikan MIDTRANS_CLIENT_KEY di .env sudah diisi.');
        return;
    }

    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
        const res = await fetch(tokenUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': LANGGANAN_CSRF,
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
        });
        const data = await res.json();
        if (!res.ok || !data.token) {
            alert(data.message || 'Gagal membuat transaksi Midtrans.');
            return;
        }

        const orderId = data.order_id;
        window.snap.pay(data.token, {
            onSuccess: async function (result) {
                await confirmLanggananMidtrans(confirmUrl, orderId, result?.transaction_status || 'settlement');
            },
            onPending: async function (result) {
                await confirmLanggananMidtrans(confirmUrl, orderId, result?.transaction_status || 'pending');
            },
            onError: function () {
                alert('Pembayaran Midtrans gagal atau dibatalkan.');
            },
            onClose: function () {},
        });
    } catch (e) {
        alert('Terjadi kesalahan koneksi ke Midtrans.');
    } finally {
        btn.disabled = false;
        btn.textContent = originalText;
    }
}

async function confirmLanggananMidtrans(confirmUrl, orderId, txStatus = '') {
    try {
        const res = await fetch(confirmUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': LANGGANAN_CSRF,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ order_id: orderId, transaction_status: txStatus }),
        });
        const data = await res.json();
        if (data.paid) {
            window.location.reload();
        } else {
            alert(data.message || 'Pembayaran masih menunggu penyelesaian.');
        }
    } catch (e) {
        alert('Gagal memverifikasi status pembayaran Midtrans.');
    }
}
</script>
@endpush
