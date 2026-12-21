{{-- Browser Notification (Pop-up Notifikasi Sistem HP/Laptop) --}}
<div id="kosinNotifBanner"
     style="display:none; position:fixed; right:16px; bottom:84px; z-index:9990; max-width:340px;"
     class="rounded-2xl bg-white border border-slate-200 shadow-xl p-4 font-sans">
    <div class="flex items-start gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-[13px] font-extrabold text-slate-900 leading-snug">Aktifkan Notifikasi Perangkat</p>
            <p class="text-[11.5px] text-slate-500 mt-0.5 leading-relaxed">
                Terima pemberitahuan langsung seperti notifikasi HP saat ada booking, pembayaran, atau info baru.
            </p>
            <div class="mt-3 flex items-center gap-2">
                <button type="button" id="kosinNotifAllowBtn"
                        class="px-3 py-1.5 rounded-lg bg-[#0B1220] hover:bg-slate-800 text-white text-[11.5px] font-bold transition cursor-pointer">
                    Aktifkan
                </button>
                <button type="button" id="kosinNotifDismissBtn"
                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11.5px] font-semibold transition cursor-pointer">
                    Nanti
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Fallback In-App Toast saat notifikasi baru masuk --}}
<a id="kosinLiveNotifToast"
   href="#"
   style="display:none; position:fixed; right:16px; top:16px; z-index:9995; max-width:340px;"
   class="rounded-2xl bg-[#0B1220] text-white shadow-2xl border border-slate-700/80 p-3.5 transition hover:bg-slate-800">
    <div class="flex items-start gap-2.5">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 mt-1.5 shrink-0"></span>
        <div class="min-w-0">
            <p id="kosinLiveNotifTitle" class="text-[12.5px] font-bold leading-snug truncate"></p>
            <p id="kosinLiveNotifBody" class="text-[11.5px] text-slate-300 mt-0.5 line-clamp-2 leading-relaxed"></p>
        </div>
    </div>
</a>

<script>
(function () {
    const POLL_URL = @json(route('notifikasi.poll'));
    const ICON_URL = @json(asset('images/Logo/Logo Doang putih.png'));
    const POLL_MS = 20000;

    const banner = document.getElementById('kosinNotifBanner');
    const allowBtn = document.getElementById('kosinNotifAllowBtn');
    const dismissBtn = document.getElementById('kosinNotifDismissBtn');
    const toastEl = document.getElementById('kosinLiveNotifToast');
    const toastTitle = document.getElementById('kosinLiveNotifTitle');
    const toastBody = document.getElementById('kosinLiveNotifBody');

    const supportsNative = ('Notification' in window);
    let toastTimer = null;

    function showInAppToast(title, body, url) {
        if (!toastEl || !toastTitle || !toastBody) return;
        toastTitle.textContent = title || 'Notifikasi Baru';
        toastBody.textContent = body || '';
        toastEl.href = url || '#';
        toastEl.style.display = 'block';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toastEl.style.display = 'none';
        }, 6000);
    }

    function showDeviceNotification(item, targetUrl) {
        showInAppToast(item.judul, item.pesan, targetUrl);

        if (supportsNative && Notification.permission === 'granted') {
            try {
                const n = new Notification(item.judul || 'KosinAja', {
                    body: item.pesan || '',
                    icon: ICON_URL,
                    tag: 'kosin-notif-' + item.id,
                });
                n.onclick = function () {
                    window.focus();
                    if (targetUrl) window.location.href = targetUrl;
                    n.close();
                };
            } catch (e) {}
        }
    }

    if (supportsNative && Notification.permission === 'default' && localStorage.getItem('kosin_notif_dismissed') !== '1') {
        if (banner) banner.style.display = 'block';
    }

    if (allowBtn) {
        allowBtn.addEventListener('click', function () {
            if (!supportsNative) return;
            Notification.requestPermission().then(function (perm) {
                if (banner) banner.style.display = 'none';
                if (perm === 'granted') {
                    try {
                        new Notification('Notifikasi KosinAja Aktif', {
                            body: 'Anda akan menerima pemberitahuan langsung di perangkat ini.',
                            icon: ICON_URL,
                        });
                    } catch (e) {}
                }
            });
        });
    }

    if (dismissBtn) {
        dismissBtn.addEventListener('click', function () {
            localStorage.setItem('kosin_notif_dismissed', '1');
            if (banner) banner.style.display = 'none';
        });
    }

    async function pollNotifications() {
        if (document.hidden) return;
        try {
            const res = await fetch(POLL_URL, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!res.ok) return;

            const data = await res.json();
            if (!data || !data.role || !Array.isArray(data.items) || data.items.length === 0) return;

            const storageKey = 'kosin_last_notif_id_' + data.role;
            const storedRaw = localStorage.getItem(storageKey);
            const newestId = Math.max.apply(null, data.items.map(function (i) { return Number(i.id) || 0; }));

            // Inisialisasi pertama: simpan ID terbaru agar notifikasi lama tidak muncul sekaligus
            if (storedRaw === null) {
                localStorage.setItem(storageKey, String(newestId));
                return;
            }

            const lastId = Number(storedRaw) || 0;
            const freshItems = data.items
                .filter(function (i) { return (Number(i.id) || 0) > lastId; })
                .sort(function (a, b) { return (Number(a.id) || 0) - (Number(b.id) || 0); });

            if (freshItems.length > 0) {
                localStorage.setItem(storageKey, String(newestId));
                freshItems.forEach(function (item) {
                    showDeviceNotification(item, data.target_url);
                });
            }
        } catch (e) {}
    }

    pollNotifications();
    setInterval(pollNotifications, POLL_MS);
})();
</script>
