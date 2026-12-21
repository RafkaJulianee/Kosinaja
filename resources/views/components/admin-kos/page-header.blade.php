@props([
    'title',
    'breadcrumb' => [],
    'eyebrow' => null,
    'class' => 'mb-5',
])

{{--
    Header halaman Portal Admin Kos.
    - breadcrumb : array label halaman setelah Dashboard, mis. ['Booking & Penghuni'] atau [['label' => 'Tagihan', 'url' => route('admin.tagihan.index')], 'Buat Tagihan']
    - eyebrow    : teks uppercase kecil di atas judul (dipakai jika breadcrumb kosong)
    - slot       : aksi di sisi kanan (badge, tombol)
--}}
<header class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 {{ $class }}">
    <div class="flex items-start gap-2.5 min-w-0">
        <x-ui.sidebar-toggle class="mt-0.5 shrink-0" />
        <div class="min-w-0">
            @if (! empty($breadcrumb))
                <nav class="flex flex-wrap items-center gap-1 text-[11px] font-medium text-slate-400" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-600 transition-colors">Dashboard</a>
                    @foreach ($breadcrumb as $crumb)
                        <span>&gt;</span>
                        @if (is_array($crumb) && ! empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="hover:text-slate-600 transition-colors">{{ $crumb['label'] }}</a>
                        @else
                            <span class="text-slate-600 truncate">{{ is_array($crumb) ? $crumb['label'] : $crumb }}</span>
                        @endif
                    @endforeach
                </nav>
            @elseif ($eyebrow)
                <p class="text-[10.5px] font-semibold tracking-[0.06em] text-slate-500 uppercase">{{ $eyebrow }}</p>
            @endif
            <h1 class="text-[18px] sm:text-[22px] font-bold text-slate-900 tracking-tight leading-snug mt-0.5">{{ $title }}</h1>
        </div>
    </div>

    @if (! $slot->isEmpty())
        <div class="flex items-center gap-2 flex-wrap">
            {{ $slot }}
        </div>
    @endif
</header>
