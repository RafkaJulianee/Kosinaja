<style>
    .kosin-confirm-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(4px);
    }
    .kosin-confirm-backdrop.is-open {
        display: flex;
    }
    .kosin-confirm-card {
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
        font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        animation: kosinConfirmPop 0.16s ease-out;
    }
    @keyframes kosinConfirmPop {
        from { opacity: 0; transform: scale(0.95) translateY(6px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .kosin-confirm-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: #fef3c7;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }
    .kosin-confirm-title {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }
    .kosin-confirm-msg {
        margin: 8px 0 0;
        font-size: 13px;
        line-height: 1.55;
        color: #475569;
    }
    .kosin-confirm-actions {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    .kosin-confirm-btn {
        padding: 9px 16px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .kosin-confirm-cancel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
    }
    .kosin-confirm-cancel:hover {
        background: #f8fafc;
    }
    .kosin-confirm-ok {
        background: #0b1220;
        border: 1px solid #0b1220;
        color: #ffffff;
    }
    .kosin-confirm-ok:hover {
        background: #1e293b;
    }
</style>

<div id="kosinConfirmModal" class="kosin-confirm-backdrop" role="dialog" aria-modal="true" aria-labelledby="kosinConfirmTitle">
    <div class="kosin-confirm-card">
        <div class="kosin-confirm-icon">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </div>
        <h3 id="kosinConfirmTitle" class="kosin-confirm-title">Konfirmasi Tindakan</h3>
        <p id="kosinConfirmMessage" class="kosin-confirm-msg">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
        <div class="kosin-confirm-actions">
            <button type="button" id="kosinConfirmCancelBtn" class="kosin-confirm-btn kosin-confirm-cancel">Batal</button>
            <button type="button" id="kosinConfirmOkBtn" class="kosin-confirm-btn kosin-confirm-ok">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('kosinConfirmModal');
    const msgEl = document.getElementById('kosinConfirmMessage');
    const cancelBtn = document.getElementById('kosinConfirmCancelBtn');
    const okBtn = document.getElementById('kosinConfirmOkBtn');
    if (!modal || !msgEl || !cancelBtn || !okBtn) return;

    let pendingForm = null;

    function closeModal() {
        modal.classList.remove('is-open');
        pendingForm = null;
    }

    window.showKosinConfirm = function (message, onConfirm) {
        msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        modal.classList.add('is-open');
        okBtn.onclick = function () {
            modal.classList.remove('is-open');
            if (typeof onConfirm === 'function') onConfirm();
        };
    };

    cancelBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });

    // Otomatis ubah semua form yang memakai onsubmit="return confirm('...')" menjadi modal berdesain
    function bindConfirmForms(root) {
        (root || document).querySelectorAll('form[onsubmit]').forEach(function (form) {
            const raw = form.getAttribute('onsubmit') || '';
            const match = raw.match(/confirm\((['"])([\s\S]*?)\1\)/);
            if (!match) return;

            form.dataset.kosinConfirmMsg = match[2];
            form.removeAttribute('onsubmit');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindConfirmForms(document);
    });

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;

        if (!form.dataset.kosinConfirmMsg && form.hasAttribute('onsubmit')) {
            const raw = form.getAttribute('onsubmit') || '';
            const match = raw.match(/confirm\((['"])([\s\S]*?)\1\)/);
            if (match) {
                form.dataset.kosinConfirmMsg = match[2];
                form.removeAttribute('onsubmit');
            }
        }

        const message = form.dataset.kosinConfirmMsg;
        if (!message) return;

        if (form.dataset.kosinConfirmed === '1') {
            form.dataset.kosinConfirmed = '';
            return;
        }

        e.preventDefault();
        pendingForm = form;
        window.showKosinConfirm(message, function () {
            if (pendingForm) {
                pendingForm.dataset.kosinConfirmed = '1';
                pendingForm.submit();
            }
        });
    }, true);
})();
</script>
