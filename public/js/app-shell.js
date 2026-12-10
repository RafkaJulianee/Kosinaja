/**
 * KosinAja - App Shell (panel Admin Kos & Admin Super)
 * Fungsi bersama untuk sidebar responsif dan toast notifikasi.
 * Dipakai oleh layouts/admin-kos.blade.php dan layouts/admin-super.blade.php.
 */

/**
 * Buka / tutup sidebar di layar kecil.
 * toggleSidebar(true)  -> buka
 * toggleSidebar(false) -> tutup
 * toggleSidebar()      -> balik kondisi saat ini
 */
function toggleSidebar(open) {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;

    const shouldOpen = typeof open === 'boolean'
        ? open
        : sidebar.classList.contains('-translate-x-full');

    sidebar.classList.toggle('-translate-x-full', !shouldOpen);
    backdrop.classList.toggle('hidden', !shouldOpen);
}

/** Tampilkan toast singkat (3 detik) di pojok kanan bawah. */
function showToast(message) {
    const toast = document.getElementById('toast-notice');
    const text = document.getElementById('toast-message');
    if (!toast || !text) return;

    text.textContent = message;
    toast.classList.remove('hidden');
    toast.classList.add('flex');

    clearTimeout(window.__toastTimer);
    window.__toastTimer = setTimeout(function () {
        toast.classList.add('hidden');
        toast.classList.remove('flex');
    }, 3000);
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') toggleSidebar(false);
});
