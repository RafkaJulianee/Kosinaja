<div id="kwitansiPreviewModal" onclick="if (event.target.id === 'kwitansiPreviewModal') closeKwitansiModal()" class="fixed inset-0 z-[90] hidden items-center justify-center bg-slate-900/55 p-3 sm:p-5 backdrop-blur-xs">
    <div class="w-full max-w-3xl rounded-2xl bg-white shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-slate-100 bg-white shrink-0">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Detail Kwitansi Pembayaran</h3>
                <p class="text-[11px] text-slate-500">Bukti lunas resmi siap cetak atau simpan PDF.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="printKwitansiModal()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#0B1220] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"></polyline>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                        <rect x="6" y="14" width="12" height="8"></rect>
                    </svg>
                    <span>Cetak / PDF</span>
                </button>
                <button type="button" onclick="closeKwitansiModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 font-bold cursor-pointer">&times;</button>
            </div>
        </div>

        <div class="flex-1 bg-slate-100 overflow-hidden min-h-[65vh]">
            <iframe id="kwitansiModalIframe" src="" title="Kwitansi Pembayaran" class="w-full h-[72vh] border-0 bg-slate-100"></iframe>
        </div>
    </div>
</div>

<script>
function openKwitansiModal(url) {
    const iframe = document.getElementById('kwitansiModalIframe');
    const modal = document.getElementById('kwitansiPreviewModal');
    if (!iframe || !modal || !url) return;
    iframe.src = url;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeKwitansiModal() {
    const iframe = document.getElementById('kwitansiModalIframe');
    const modal = document.getElementById('kwitansiPreviewModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    if (iframe) iframe.src = '';
}

function printKwitansiModal() {
    const iframe = document.getElementById('kwitansiModalIframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
    }
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeKwitansiModal();
});
</script>
