{{-- Tombol hamburger pembuka sidebar (hanya tampil di layar kecil). Kelas bisa ditimpa lewat atribut class. --}}
<button type="button"
        onclick="toggleSidebar(true)"
        aria-label="Buka Menu"
        {{ $attributes->merge(['class' => 'lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50']) }}>
    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
    </svg>
</button>
