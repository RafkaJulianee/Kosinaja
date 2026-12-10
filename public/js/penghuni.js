function toggleSidebar(show) {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('mobileBackdrop');
    if (!sidebar || !backdrop) return;

    sidebar.classList.toggle('open', Boolean(show));
    backdrop.classList.toggle('show', Boolean(show));
}

function closeMobileSidebar() {
    if (window.innerWidth <= 960) {
        toggleSidebar(false);
    }
}

function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('open');
}

function handleBackdropClose(event, id) {
    if (event.target.id === id) {
        closeModal(id);
    }
}

let toastTimer;
function showToast(msg) {
    const toast = document.getElementById('toast');
    const toastText = document.getElementById('toastText');
    if (!toast || !toastText) return;

    toastText.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach((modal) => {
            modal.classList.remove('open');
        });
    }
});
