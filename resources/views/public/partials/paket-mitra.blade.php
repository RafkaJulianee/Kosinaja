<section id="paket-pemilik" data-nav-section="paket-pemilik" class="border-t border-slate-100 py-14 lg:py-20">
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
                     class="relative flex flex-col justify-between rounded-3xl p-7 transition duration-300 hover:-translate-y-1.5 sm:p-8 {{ $isPopular ? 'bg-[#0B1220] text-white border border-slate-800 shadow-float lg:py-10' : 'bg-white text-slate-900 border border-slate-200/80 shadow-card hover:shadow-float' }}">
                    @if ($isPopular)
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                            <span class="rounded-full bg-brand-600 px-4 py-1 text-[10px] font-extrabold uppercase tracking-widest text-white shadow-sm">
                                Paling Populer
                            </span>
                        </div>
                    @endif

                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="text-lg font-extrabold tracking-tight {{ $isPopular ? 'text-white' : 'text-navy-900' }}">{{ $paket->nama_paket }}</h3>
                                <p class="mt-0.5 text-xs {{ $isPopular ? 'text-slate-400' : 'text-slate-500' }}">
                                    Durasi aktif {{ $paket->durasi }} hari &bull; {{ $batasLabel }}
                                </p>
                            </div>
                            <span class="rounded-lg px-2.5 py-1 text-[10.5px] font-bold shrink-0 {{ $isPopular ? 'bg-blue-500/20 border border-blue-400/30 text-blue-300' : 'bg-brand-50 text-brand-600' }}">
                                {{ $batasLabel }}
                            </span>
                        </div>

                        <div class="mt-5 pb-5 border-b {{ $isPopular ? 'border-white/10' : 'border-slate-100' }} flex items-baseline gap-1.5">
                            <span class="text-3xl font-extrabold tracking-tight tabular-nums {{ $isPopular ? 'text-white' : 'text-navy-900' }}">Rp {{ number_format((float) $paket->harga, 0, ',', '.') }}</span>
                            <span class="text-xs font-medium text-slate-400">{{ $durasiLabel }}</span>
                        </div>

                        <p class="mt-5 text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Fitur Termasuk</p>
                        <ul class="mt-3 space-y-2.5 text-xs {{ $isPopular ? 'text-slate-200' : 'text-slate-600' }}">
                            @forelse ($fiturItems as $fitur)
                                <li class="flex items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $fitur }}</span>
                                </li>
                            @empty
                                <li class="flex items-start gap-2.5">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <span>Kelola hingga {{ $paket->batas_kamar }} kamar &amp; pencatatan penghuni</span>
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <a href="{{ route('registrasi-mitra') }}" data-page-transition class="mt-8 inline-flex w-full items-center justify-center gap-3 rounded-full py-3 px-5 text-xs font-bold shadow-soft transition {{ $isPopular ? 'bg-white text-slate-900 hover:bg-slate-100' : 'bg-navy-900 text-white hover:bg-slate-800' }}">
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
