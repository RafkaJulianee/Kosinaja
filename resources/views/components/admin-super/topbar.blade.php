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
    <div class="px-3.5 sm:px-6 lg:px-7 py-3 flex flex-wrap items-center justify-between gap-2.5">
        <div class="flex items-center gap-2.5 min-w-0">
            <x-ui.sidebar-toggle class="bg-transparent text-slate-600 shrink-0" />
            <div class="min-w-0">
                @if ($eyebrow)
                    <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400 truncate">{{ $eyebrow }}</p>
                @endif
                <h1 class="text-[17px] sm:text-[21px] font-bold text-slate-900 tracking-tight leading-tight truncate">{{ $title }}</h1>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 ml-auto max-w-full overflow-x-auto">
            {{ $slot }}
        </div>
    </div>
</header>
