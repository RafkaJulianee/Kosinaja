@extends('layouts.public')

@php
    $kos = $kamar->kos;
    $namaKos = $kos->nama_kos ?? 'Kos';
    $alamatKos = $kos->alamat ?? '-';
    $pengelola = $kos?->adminKos?->nama ?? 'Pengelola Kos';
    $kosFoto = ($kos && $kos->gambar)
        ? url('media/' . $kos->gambar)
        : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1200&q=80';

    $roomPhotos = $kamar->fotoKamar->map(fn ($f, $i) => [
        'url' => url('media/' . $f->path_foto),
        'caption' => $kamar->nama_kamar . ' — Foto ' . ($i + 1),
    ])->values();

    if ($roomPhotos->isEmpty()) {
        $roomPhotos = collect([[
            'url' => $kosFoto,
            'caption' => $kamar->nama_kamar,
        ]]);
    }

    $mainPhoto = $roomPhotos->first()['url'];
    $hargaKamar = (int) $kamar->harga;
    $durasiList = ($kos && $kos->durasiSewa->isNotEmpty())
        ? $kos->durasiSewa->map(fn($d) => [
            'bulan' => $d->jumlah_bulan,
            'label' => $d->label . ($d->diskon_persen > 0 ? " (-{$d->diskon_persen}%)" : ''),
            'diskon' => $d->diskon_persen / 100,
        ])->values()
        : collect([
            ['bulan' => 1, 'label' => '1 Bulan', 'diskon' => 0],
            ['bulan' => 6, 'label' => '6 Bulan', 'diskon' => 0],
            ['bulan' => 12, 'label' => '1 Thn (-10%)', 'diskon' => 0.1],
        ]);
@endphp

@section('title', $kamar->nama_kamar . ' — ' . $namaKos . ' | KosinAja')

@section('content')
    @include('public.partials.navbar')

    <main class="mx-auto max-w-[1200px] px-4 pt-24 pb-10 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('public.landing') }}" class="transition hover:text-slate-900">Beranda</a>
            <span class="text-slate-300">&rsaquo;</span>
            <a href="{{ route('public.detail-kos', $kos->id_kos) }}" class="transition hover:text-slate-900">{{ $namaKos }}</a>
            <span class="text-slate-300">&rsaquo;</span>
            <span class="font-semibold text-slate-900">{{ $kamar->nama_kamar }}</span>
        </nav>

        {{-- Badges & Title --}}
        <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    @if ($kamar->status === 'tersedia')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Tersedia
                        </span>
                    @elseif ($kamar->status === 'terisi')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">
                            Terisi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700">
                            Dalam Perbaikan
                        </span>
                    @endif
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                        Kapasitas {{ $kamar->kapasitas }} Orang
                    </span>
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">
                        {{ $roomPhotos->count() }} Foto Kamar
                    </span>
                </div>

                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-[28px]">
                    {{ $kamar->nama_kamar }}
                </h1>
                <p class="mt-1.5 text-xs text-slate-600">
                    Bagian dari <a href="{{ route('public.detail-kos', $kos->id_kos) }}" class="font-bold text-blue-600 hover:underline">{{ $namaKos }}</a> &bull; {{ $alamatKos }}
                </p>
            </div>

            <a href="{{ route('public.detail-kos', $kos->id_kos) }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50">
                &larr; Kembali ke Detail Kos
            </a>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left Column: Galeri Foto Kamar + Spesifikasi + Fasilitas --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Galeri Foto Kamar --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                    <div class="relative h-[280px] overflow-hidden rounded-xl bg-slate-100 sm:h-[380px]">
                        <img id="activeRoomPhoto" src="{{ $mainPhoto }}" alt="{{ $kamar->nama_kamar }}" class="h-full w-full object-cover">
                        <span id="activeRoomCaption" class="absolute bottom-3 left-3 rounded-lg bg-slate-900/75 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-xs">
                            {{ $roomPhotos->first()['caption'] }}
                        </span>
                    </div>

                    @if ($roomPhotos->count() > 1)
                        <div class="mt-3 grid grid-cols-4 gap-2.5 sm:grid-cols-5">
                            @foreach ($roomPhotos as $idx => $foto)
                                <button
                                    type="button"
                                    onclick="selectRoomPhoto('{{ $foto['url'] }}', '{{ addslashes($foto['caption']) }}', this)"
                                    class="room-thumb aspect-square overflow-hidden rounded-xl border-2 {{ $idx === 0 ? 'border-blue-600' : 'border-transparent opacity-75 hover:opacity-100' }} bg-slate-100 transition"
                                >
                                    <img src="{{ $foto['url'] }}" alt="{{ $foto['caption'] }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Ringkasan Informasi Kamar --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <h2 class="text-[15px] font-bold text-slate-900">Informasi &amp; Spesifikasi Kamar</h2>

                    <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                            <p class="text-[11px] font-medium text-slate-400">Harga Sewa</p>
                            <p class="mt-0.5 text-sm font-extrabold text-slate-900">Rp {{ number_format($hargaKamar, 0, ',', '.') }}<span class="text-[11px] font-normal text-slate-500">/bln</span></p>
                        </div>
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                            <p class="text-[11px] font-medium text-slate-400">Kapasitas</p>
                            <p class="mt-0.5 text-sm font-extrabold text-slate-900">{{ $kamar->kapasitas }} Orang</p>
                        </div>
                        <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                            <p class="text-[11px] font-medium text-slate-400">Pengelola</p>
                            <p class="mt-0.5 text-sm font-bold text-slate-900 truncate">{{ $pengelola }}</p>
                        </div>
                    </div>

                    @if ($kos && $kos->deskripsi)
                        <div class="mt-5 border-t border-slate-100 pt-4">
                            <h3 class="text-xs font-bold text-slate-900">Tentang {{ $namaKos }}</h3>
                            <p class="mt-1.5 text-[13px] leading-relaxed text-slate-600">{{ $kos->deskripsi }}</p>
                        </div>
                    @endif
                </section>

                {{-- Fasilitas Kos --}}
                <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                    <h2 class="text-[15px] font-bold text-slate-900">Fasilitas yang Tersedia</h2>
                    @if ($kos && $kos->fasilitas->isNotEmpty())
                        <ul class="mt-4 grid grid-cols-1 gap-2.5 text-xs text-slate-700 sm:grid-cols-2">
                            @foreach ($kos->fasilitas as $fas)
                                <li class="flex items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/60 px-3.5 py-2.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                    <span class="font-medium">{{ $fas->nama_fasilitas }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-2 text-xs text-slate-500">Belum ada daftar fasilitas yang ditambahkan pengelola.</p>
                    @endif
                </section>

                {{-- Peraturan Kos --}}
                @if ($kos && $kos->peraturan->isNotEmpty())
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <h2 class="text-[15px] font-bold text-slate-900">Peraturan &amp; Ketertiban Kos</h2>
                        <ul class="mt-4 grid grid-cols-1 gap-2.5 text-xs text-slate-600 sm:grid-cols-2">
                            @foreach ($kos->peraturan as $per)
                                <li class="flex items-start gap-2.5 rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                                    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400"></span>
                                    <span class="leading-relaxed">{{ $per->nama_peraturan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>

            {{-- Right Column: Ringkasan Penyewaan --}}
            <aside class="space-y-4 lg:sticky lg:top-20 lg:col-span-4">
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">FORMULIR SEWA</p>
                            <h3 class="mt-0.5 text-base font-extrabold text-slate-900">Ringkasan Penyewaan</h3>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                            &bull; Booking Instan
                        </span>
                    </div>

                    <div class="mt-4 space-y-3.5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5">
                            <p class="text-[10.5px] font-semibold text-slate-400">Kamar Dipilih</p>
                            <p class="text-xs font-bold text-slate-900">{{ $kamar->nama_kamar }}</p>
                        </div>

                        <div>
                            <label for="kamarStartDate" class="mb-1.5 block text-[11px] font-semibold text-slate-600">Tanggal Mulai Ngekos</label>
                            <input id="kamarStartDate" type="date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-slate-900 focus:bg-white focus:outline-none">
                        </div>

                        <div>
                            <span class="mb-1.5 block text-[11px] font-semibold text-slate-600">Durasi Sewa</span>
                            <div class="grid grid-cols-3 gap-1.5" id="kamarDurationTabs">
                                @foreach ($durasiList as $dIdx => $dur)
                                    <button type="button" data-months="{{ $dur['bulan'] }}" data-discount="{{ $dur['diskon'] }}" class="{{ $dIdx === 0 ? 'rounded-xl bg-slate-900 py-2 text-[11px] font-bold text-white transition' : 'rounded-xl border border-slate-200 bg-white py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50' }}">{{ $dur['label'] }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-2 border-t border-slate-100 pt-3.5 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span id="kamarRentLabel">Harga Sewa Kamar (1 Bulan)</span>
                                <span id="kamarRentAmount" class="font-semibold text-slate-900">Rp {{ number_format($hargaKamar, 0, ',', '.') }}</span>
                            </div>
                            @php
                                $biayaLayananKamar = (int) ($kamar?->kos?->biaya_layanan ?? 25000);
                                $depositKamarVal = (int) ($kamar?->kos?->deposit_kamar ?? 250000);
                            @endphp
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Biaya Layanan &amp; Pemeliharaan</span>
                                <span class="font-semibold text-slate-900">Rp {{ number_format($biayaLayananKamar, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Deposit Kamar <span class="font-semibold text-emerald-600">(Refundable)</span></span>
                                <span class="font-semibold text-slate-900">Rp {{ number_format($depositKamarVal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex items-end justify-between border-t border-slate-100 pt-3.5">
                            <div>
                                <p class="text-xs font-bold text-slate-900">Total Pembayaran Pertama</p>
                                <p class="text-[10px] font-semibold text-emerald-600">Bisa cicil via VA / E-Wallet</p>
                            </div>
                            <p id="kamarTotalAmount" class="text-lg font-extrabold tracking-tight text-slate-900">Rp {{ number_format($hargaKamar + 275000, 0, ',', '.') }}</p>
                        </div>

                        @if ($kamar->status === 'tersedia')
                            <a id="btnAjukanKamar" href="{{ route('public.booking-kamar', $kamar->id_kamar) }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3.5 text-xs font-bold text-white shadow-sm transition hover:bg-slate-800">
                                <span>Ajukan Sewa Kamar</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                        @else
                            <button type="button" disabled class="inline-flex w-full items-center justify-center rounded-xl bg-slate-200 px-5 py-3.5 text-xs font-bold text-slate-500 cursor-not-allowed">
                                Kamar Sedang Tidak Tersedia
                            </button>
                        @endif

                        <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/70 p-3 text-[11px] leading-relaxed text-emerald-800">
                            Bebas biaya pembatalan hingga 48 jam sebelum tanggal masuk. Uang sewa dijamin aman di rekening penampung resmi Kosin Aja.
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    @include('public.partials.footer')
@endsection

@push('scripts')
<script>
function selectRoomPhoto(url, caption, btnEl) {
    document.getElementById('activeRoomPhoto').src = url;
    document.getElementById('activeRoomCaption').textContent = caption;
    document.querySelectorAll('.room-thumb').forEach((b) => {
        b.classList.remove('border-blue-600');
        b.classList.add('border-transparent', 'opacity-75');
    });
    if (btnEl) {
        btnEl.classList.add('border-blue-600');
        btnEl.classList.remove('border-transparent', 'opacity-75');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const basePrice = {{ $hargaKamar }};
    const baseBookingUrl = @json(route('public.booking-kamar', $kamar->id_kamar));
    const dateInput = document.getElementById('kamarStartDate');
    const ajukanBtn = document.getElementById('btnAjukanKamar');
    let months = {{ (int) ($durasiList->first()['bulan'] ?? 1) }};
    let discount = {{ (float) ($durasiList->first()['diskon'] ?? 0) }};

    const formatRp = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    const biayaLayananKamar = {{ (int) ($kamar?->kos?->biaya_layanan ?? 25000) }};
    const depositKamarVal = {{ (int) ($kamar?->kos?->deposit_kamar ?? 250000) }};

    function updateSummary() {
        const subtotal = basePrice * months * (1 - discount);
        const total = basePrice > 0 ? subtotal + biayaLayananKamar + depositKamarVal : 0;
        document.getElementById('kamarRentLabel').textContent = `Harga Sewa Kamar (${months} Bulan)`;
        document.getElementById('kamarRentAmount').textContent = formatRp(subtotal);
        document.getElementById('kamarTotalAmount').textContent = formatRp(total);

        if (ajukanBtn) {
            const tanggal = encodeURIComponent(dateInput?.value || '');
            ajukanBtn.href = `${baseBookingUrl}?tanggal=${tanggal}&durasi=${months}`;
        }
    }

    document.querySelectorAll('#kamarDurationTabs button').forEach((btn) => {
        btn.addEventListener('click', () => {
            months = Number(btn.dataset.months);
            discount = Number(btn.dataset.discount);
            document.querySelectorAll('#kamarDurationTabs button').forEach((b) => {
                const active = b === btn;
                b.className = active
                    ? 'rounded-xl bg-slate-900 py-2 text-[11px] font-bold text-white transition'
                    : 'rounded-xl border border-slate-200 bg-white py-2 text-[11px] font-semibold text-slate-600 transition hover:bg-slate-50';
            });
            updateSummary();
        });
    });

    if (dateInput) {
        dateInput.addEventListener('change', updateSummary);
    }

    updateSummary();
});
</script>
@endpush
