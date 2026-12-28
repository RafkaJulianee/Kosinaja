@extends('layouts.penghuni')

@section('title', 'Tagihan Sewa - Kosin Aja')
@section('active_menu', 'tagihan-sewa')

@push('styles')
    <x-ui.tailwind-config />
@endpush

@section('content')
@php
    $items = $tagihanList ?? collect();
    $unpaidItems = $items->whereIn('status', ['belum_bayar', 'terlambat']);
    $pendingItems = $items->where('status', 'menunggu_verifikasi');
    $paidItems = $items->where('status', 'lunas');
    $unpaidTotal = $unpaidItems->sum('jumlah_tagihan');
    $firstTagihan = $items->first();
    $namaKos = $firstTagihan?->kontrakSewa?->booking?->kamar?->kos?->nama_kos ?? 'Kos Anda';
@endphp

<main class="flex-1 px-4 sm:px-6 lg:px-7 py-5 max-w-[1440px] w-full mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PORTAL PENGHUNI &rsaquo; TAGIHAN SEWA</p>
            <h1 class="text-[21px] font-extrabold text-slate-900 tracking-tight">Tagihan Sewa</h1>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- 3 KPI Summary Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-[#0B1220] text-white p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TOTAL TAGIHAN BELUM DIBAYAR</span>
            <div class="mt-2 text-2xl font-extrabold tabular-nums">
                Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-[11px] text-slate-400">{{ $unpaidItems->count() }} tagihan aktif</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">MENUNGGU VERIFIKASI</span>
            <div class="mt-2 text-2xl font-extrabold text-slate-900 tabular-nums">{{ $pendingItems->count() }} Tagihan</div>
            <p class="mt-1 text-[11px] text-slate-500">Sedang dicek Admin Kos</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">TAGIHAN LUNAS</span>
            <div class="mt-2 text-2xl font-extrabold text-emerald-700 tabular-nums">{{ $paidItems->count() }} Tagihan</div>
            <p class="mt-1 text-[11px] text-slate-500">{{ $namaKos }}</p>
        </div>
    </section>

    {{-- Table --}}
    <section class="rounded-2xl bg-white border border-slate-200/80 p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[12.5px]">
                <thead>
                    <tr class="border-b border-slate-200 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">ID TAGIHAN</th>
                        <th class="py-3 px-4">KAMAR &amp; PERIODE</th>
                        <th class="py-3 px-4">JATUH TEMPO</th>
                        <th class="py-3 px-4">JUMLAH TAGIHAN</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 pl-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $t)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 pr-4 font-bold text-slate-900 tabular-nums">
                                #INV-{{ str_pad((string) $t->id_tagihan, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $t->kontrakSewa?->booking?->kamar?->nama_kamar ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $t->periode ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 tabular-nums">
                                {{ $t->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->translatedFormat('d M Y') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">
                                Rp {{ number_format((float) $t->jumlah_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                    {{ $t->status === 'lunas' ? 'bg-emerald-50 text-emerald-700' : ($t->status === 'menunggu_verifikasi' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ ucfirst(str_replace('_', ' ', $t->status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 pl-4 text-right whitespace-nowrap">
                                @if (in_array($t->status, ['belum_bayar', 'terlambat'], true))
                                    @php
                                        $adminBayar = $t->kontrakSewa?->booking?->kamar?->kos?->adminKos;
                                        $bankLabel = $adminBayar?->no_rekening
                                            ? (($adminBayar->nama_bank ?: 'Bank') . ' • ' . $adminBayar->no_rekening . ($adminBayar->atas_nama_rekening ? ' (a.n. ' . $adminBayar->atas_nama_rekening . ')' : ''))
                                            : '';
                                        $qrisUrl = !empty($adminBayar?->qris_image) ? url('media/' . $adminBayar->qris_image) : '';
                                        $bayarActionUrl = route('penghuni.tagihan-sewa.bayar', $t->id_tagihan);
                                        $bayarInvLabel = '#INV-' . str_pad((string) $t->id_tagihan, 4, '0', STR_PAD_LEFT);
                                    @endphp
                                    <button type="button"
                                            data-action="{{ $bayarActionUrl }}"
                                            data-amount="{{ (int) $t->jumlah_tagihan }}"
                                            data-invoice="{{ $bayarInvLabel }}"
                                            data-bank="{{ $bankLabel }}"
                                            data-norek="{{ $adminBayar?->no_rekening ?? '' }}"
                                            data-qris="{{ $qrisUrl }}"
                                            onclick="openBayarModalFromBtn(this)"
                                            class="px-3.5 py-1.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                                        Bayar &amp; Upload Bukti
                                    </button>
                                @elseif ($t->status === 'lunas')
                                    <button type="button"
                                            data-url="{{ route('penghuni.tagihan-sewa.kwitansi', $t->id_tagihan) }}"
                                            onclick="openKwitansiModal(this.dataset.url)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition cursor-pointer">
                                        <span>Kwitansi PDF</span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                Belum ada tagihan sewa untuk akun Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($items, 'hasPages') && $items->hasPages())
            <div class="mt-4 pt-3 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</main>
@endsection

@section('overlays')
<div id="bayarModal" onclick="if (event.target.id === 'bayarModal') closeBayarModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 p-4 backdrop-blur-xs">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Upload Bukti Pembayaran</h3>
                <p id="bayarInvoiceLabel" class="text-xs text-slate-500">#INV</p>
            </div>
            <button type="button" onclick="closeBayarModal()" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 cursor-pointer">&times;</button>
        </div>

        <form id="bayarForm" method="POST" action="#" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div id="bayarQrisBox" class="hidden rounded-xl border border-slate-200 bg-slate-50 p-3 text-center">
                <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 mb-2">Scan QRIS Pemilik Kos</span>
                <a id="bayarQrisLink" href="#" target="_blank" rel="noopener noreferrer" class="block mx-auto w-36 h-36 bg-white rounded-xl border border-slate-200 p-1.5">
                    <img id="bayarQrisImg" src="" alt="QRIS Kos" class="w-full h-full object-contain">
                </a>
                <p class="mt-1.5 text-[10.5px] text-slate-500">Klik QRIS untuk memperbesar gambar.</p>
            </div>

            <div id="bayarBankBox" class="hidden rounded-xl border border-blue-200 bg-blue-50/70 px-3.5 py-2.5 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Rekening Tujuan</p>
                    <p id="bayarBankLabel" class="text-xs font-extrabold text-slate-900 break-words"></p>
                </div>
                <button type="button" id="bayarCopyRekBtn" onclick="copyBayarRek()" class="shrink-0 px-2.5 py-1 rounded-lg bg-white border border-blue-200 text-blue-700 text-[11px] font-bold cursor-pointer">
                    Salin
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Bayar (Rp)</label>
                <input id="bayarJumlahInput" name="jumlah_bayar" type="number" min="1" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-bold text-slate-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Foto Bukti Transfer / QRIS</label>
                <input name="bukti_pembayaran" type="file" accept="image/*" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-[#0B1220] file:px-2.5 file:py-1 file:text-[11px] file:font-semibold file:text-white">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeBayarModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Kirim Pembayaran</button>
            </div>
        </form>
    </div>
</div>
<x-ui.kwitansi-modal />
@endsection

@push('scripts')
@if (config('services.midtrans.client_key'))
    <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif
<script>
const CSRF_TOKEN = @json(csrf_token());

function openBayarModalFromBtn(btn) {
    openBayarModal(
        btn.dataset.action || '#',
        btn.dataset.amount || '0',
        btn.dataset.invoice || '#INV',
        btn.dataset.bank || '',
        btn.dataset.norek || '',
        btn.dataset.qris || ''
    );
}

function openBayarModal(actionUrl, amount, invoiceNo, bankLabel = '', noRek = '', qrisUrl = '') {
    document.getElementById('bayarForm').action = actionUrl;
    document.getElementById('bayarJumlahInput').value = amount;
    document.getElementById('bayarInvoiceLabel').textContent = invoiceNo;

    const qrisBox = document.getElementById('bayarQrisBox');
    const qrisImg = document.getElementById('bayarQrisImg');
    const qrisLink = document.getElementById('bayarQrisLink');
    if (qrisBox && qrisImg && qrisLink && qrisUrl) {
        qrisImg.src = qrisUrl;
        qrisLink.href = qrisUrl;
        qrisBox.classList.remove('hidden');
    } else if (qrisBox) {
        qrisBox.classList.add('hidden');
    }

    const bankBox = document.getElementById('bayarBankBox');
    const bankLabelEl = document.getElementById('bayarBankLabel');
    if (bankBox && bankLabelEl && bankLabel) {
        bankLabelEl.textContent = bankLabel;
        bankBox.dataset.norek = noRek || '';
        bankBox.classList.remove('hidden');
    } else if (bankBox) {
        bankBox.classList.add('hidden');
    }

    const modal = document.getElementById('bayarModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function copyBayarRek() {
    const norek = document.getElementById('bayarBankBox')?.dataset?.norek || '';
    const btn = document.getElementById('bayarCopyRekBtn');
    if (!norek) return;
    navigator.clipboard?.writeText(norek);
    if (btn) {
        btn.textContent = 'Disalin!';
        setTimeout(() => btn.textContent = 'Salin', 1800);
    }
}

function closeBayarModal() {
    const modal = document.getElementById('bayarModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

async function payWithMidtrans(btn, tokenUrl, confirmUrl) {
    if (!window.snap) {
        alert('Script Midtrans Snap belum termuat. Pastikan MIDTRANS_CLIENT_KEY di .env sudah benar.');
        return;
    }

    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Memproses...';

    try {
        const res = await fetch(tokenUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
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
                await confirmMidtransPayment(confirmUrl, orderId, result?.transaction_status || 'settlement');
            },
            onPending: async function (result) {
                await confirmMidtransPayment(confirmUrl, orderId, result?.transaction_status || 'pending');
            },
            onError: function () {
                alert('Pembayaran Midtrans gagal atau dibatalkan.');
            },
            onClose: function () {
                // User menutup pop-up tanpa menyelesaikan pembayaran
            },
        });
    } catch (e) {
        alert('Terjadi kesalahan koneksi ke Midtrans.');
    } finally {
        btn.disabled = false;
        btn.textContent = originalText;
    }
}

async function confirmMidtransPayment(confirmUrl, orderId, txStatus = '') {
    try {
        const res = await fetch(confirmUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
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
