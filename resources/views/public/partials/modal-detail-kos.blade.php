<div id="detailModal" role="dialog" aria-modal="true" aria-labelledby="modalKosTitle" class="fixed inset-0 z-50 flex items-center justify-center bg-navy-950/60 p-4 backdrop-blur-sm">
    <div id="detailModalCard" class="w-full max-w-md rounded-3xl bg-white p-6 shadow-float sm:p-7">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="rounded-full bg-brand-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-600">
                    Detail Properti Kos
                </span>
                <h3 id="modalKosTitle" class="mt-2 text-lg font-extrabold text-navy-900"></h3>
                <p id="modalKosLokasi" class="mt-1 text-xs text-slate-500"></p>
            </div>
            <button type="button" id="closeModalBtn" aria-label="Tutup detail kos" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200">
                &times;
            </button>
        </div>

        <div class="mt-5 rounded-2xl bg-slate-50 p-4">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Fasilitas Unggulan</p>
            <p id="modalKosFasilitas" class="mt-1 text-xs leading-relaxed text-slate-700"></p>
        </div>

        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga Sewa</p>
                <p id="modalKosHarga" class="text-base font-extrabold text-navy-900"></p>
            </div>
            <a href="{{ route('login') }}" data-page-transition class="inline-flex items-center gap-2.5 rounded-full bg-navy-900 py-2 pl-4 pr-2 text-xs font-bold text-white transition hover:bg-slate-800">
                <span>Ajukan Sewa</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-600 text-white">
                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </span>
            </a>
        </div>
    </div>
</div>
