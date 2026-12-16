<section id="paket-pemilik" data-nav-section="paket-pemilik" class="border-t border-slate-100 py-16 lg:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div data-reveal class="mx-auto max-w-2xl text-center">
            <span class="inline-block rounded-full bg-brand-50 px-4 py-1 text-[10px] font-extrabold uppercase tracking-widest text-brand-600">
                Sistem Otomasi Properti
            </span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-4xl">
                Ingin Mengelola Kos Anda Sendiri?
            </h2>
            <p class="mt-3 text-xs leading-relaxed text-slate-500 sm:text-sm">
                Pilih paket berlangganan SaaS untuk mengelola kamar, penghuni, tagihan otomatis, dan laporan keuangan secara digital.
            </p>
        </div>

        <!-- Pricing Tiers from Database -->
        @php
            $paketCollection = $paketList ?? collect();
            $maxAktif = $paketCollection->max('aktif_count') ?? 0;
            $popularPaketId = null;
            if ($maxAktif > 0) {
                $popularPaketId = $paketCollection->sortByDesc('aktif_count')->first()?->id_paket;
            } elseif ($paketCollection->count() >= 3) {
                $popularPaketId = $paketCollection->values()->get(1)?->id_paket;
            }
        @endphp

        <div class="mt-12 grid grid-cols-1 items-stretch gap-7 lg:grid-cols-3 lg:items-center">
            @forelse ($paketCollection as $index => $paket)
                @php
                    $isPopular = $popularPaketId && $paket->id_paket === $popularPaketId;
                    $fiturItems = collect(preg_split('/\r\n|\r|\n|,/', (string) ($paket->fitur ?? '')))
                        ->map(fn ($item) => trim($item))
                        ->filter()
                        ->values();
                    $durasiLabel = $paket->durasi === 30
                        ? '/bulan'
                        : ($paket->durasi % 30 === 0 ? '/ ' . ($paket->durasi / 30) . ' bulan' : '/ ' . $paket->durasi . ' hari');
                    $batasLabel = $paket->batas_kamar >= 999 ? 'Unlimited Kamar' : 'Maks. ' . $paket->batas_kamar . ' Kamar';
                @endphp

                <div data-reveal="{{ $isPopular ? 'scale' : 'up' }}" style="--reveal-delay: {{ ($index % 3) * 80 + 60 }}ms;"
                     class="relative flex flex-col justify-between rounded-3xl bg-white p-7 transition duration-300 hover:-translate-y-1.5 sm:p-8 {{ $isPopular ? 'border-2 border-brand-600 shadow-float lg:py-10' : 'border border-slate-200/80 shadow-card hover:shadow-float' }}">
                    @if ($isPopular)
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                            <span class="rounded-full bg-brand-600 px-4 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white shadow-sm">
                                Paling Populer
                            </span>
                        </div>
                    @endif

                    <div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21h16M6 21V5a2 2 0 012-2h8a2 2 0 012 2v16M10 9h4M10 13h4M10 17h4" />
                            </svg>
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-2">
                            <h3 class="text-lg font-extrabold text-navy-900">{{ $paket->nama_paket }}</h3>
                            <span class="rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider {{ $isPopular ? 'bg-brand-600 text-white' : 'bg-brand-50 text-brand-600' }}">
                                {{ $batasLabel }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs {{ $isPopular ? 'font-semibold text-brand-600' : 'text-slate-500' }}">
                            {{ $isPopular ? 'Paling diminati mitra pengelola kos aktif' : 'Durasi aktif ' . $paket->durasi . ' hari' }}
                        </p>

                        <div class="mt-5 flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold tracking-tight text-navy-900">Rp {{ number_format((float) $paket->harga, 0, ',', '.') }}</span>
                            <span class="text-xs font-medium text-slate-400">{{ $durasiLabel }}</span>
                        </div>

                        <ul class="mt-6 space-y-3.5 border-t border-slate-100 pt-6 text-xs text-slate-600">
                            @forelse ($fiturItems as $fitur)
                                <li class="flex items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                    <span>{{ $fitur }}</span>
                                </li>
                            @empty
                                <li class="flex items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.3 2.3 4.7-4.8"/></svg>
                                    <span>Kelola hingga {{ $paket->batas_kamar }} kamar &amp; pencatatan penghuni</span>
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <a href="{{ route('registrasi-mitra') }}" data-page-transition class="mt-8 inline-flex w-full items-center justify-center gap-3 rounded-full bg-navy-900 py-3 px-5 text-xs font-bold text-white shadow-soft transition hover:bg-slate-800">
                        <span>Pilih {{ $paket->nama_paket }}</span>
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </span>
                    </a>
                </div>
            @empty
                <div class="col-span-full rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center text-sm text-slate-500">
                    Paket langganan belum tersedia saat ini.
                </div>
            @endforelse
        </div>
    </div>
</section>
