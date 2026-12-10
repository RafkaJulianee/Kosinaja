@props([
    'title',
    'eyebrow' => null,
])

{{--
    Topbar sticky Portal Admin Super.
    - eyebrow : teks uppercase kecil di atas judul
    - slot    : aksi sisi kanan (search, lonceng notifikasi, tombol, avatar)
--}}
<header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
    <div class="px-4 sm:px-6 lg:px-7 py-3.5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <x-ui.sidebar-toggle class="bg-transparent text-slate-600" />
            <div>
                @if ($eyebrow)
                    <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400">{{ $eyebrow }}</p>
                @endif
                <h1 class="text-[19px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight">{{ $title }}</h1>
            </div>
        </div>

        <div class="flex items-center gap-2.5 sm:gap-3 ml-auto">
            {{ $slot }}
        </div>
    </div>
</header>
