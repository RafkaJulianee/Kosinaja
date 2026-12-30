/*
|--------------------------------------------------------------------------
| Kosin Aja — Global Form Enhancer
| 1. Keeps form values on validation error (sessionStorage draft backup)
| 2. Shows instant image preview for every <input type="file"> image upload
|--------------------------------------------------------------------------
*/
(function () {
    const DRAFT_PREFIX = 'kosin_form_draft:';
    const SKIP_INPUT_IDS = new Set([
        'kosPhotoInput',
        'qrisImageInput',
        'kamarFotoInput',
        'kamarFotoBaruInput',
        'fotoKtp',
    ]);

    function getDraftKey(form, idx) {
        const action = form.getAttribute('action') || location.pathname;
        return DRAFT_PREFIX + location.pathname + ':' + action + ':' + idx;
    }

    function hasValidationErrors() {
        return Boolean(
            document.querySelector('.bg-rose-50, [data-validation-error], .text-rose-700 ul')
        );
    }

    function hasSuccessBanner() {
        return Boolean(document.querySelector('.bg-emerald-50'));
    }

    function initDraftPersistence() {
        const forms = Array.from(document.querySelectorAll('form'));
        const isErrorPage = hasValidationErrors();
        const isSuccessPage = hasSuccessBanner();

        forms.forEach((form, idx) => {
            const method = (form.getAttribute('method') || 'GET').toUpperCase();
            if (method !== 'POST' && method !== 'PUT' && method !== 'PATCH') return;
            if (form.dataset.noDraft === '1') return;

            const key = getDraftKey(form, idx);

            if (isSuccessPage && !isErrorPage) {
                try { sessionStorage.removeItem(key); } catch (e) {}
            }

            if (isErrorPage) {
                try {
                    const saved = JSON.parse(sessionStorage.getItem(key) || 'null');
                    if (saved && typeof saved === 'object') {
                        Object.entries(saved).forEach(([name, value]) => {
                            const field = form.elements.namedItem(name);
                            if (!field) return;
                            if (field instanceof RadioNodeList) return;
                            if (field.type === 'file' || field.type === 'password' || field.type === 'hidden') return;
                            if (field.type === 'checkbox') {
                                field.checked = Boolean(value);
                                return;
                            }
                            if ((field.value === '' || field.value === null) && value !== '') {
                                field.value = value;
                                field.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });
                    }
                } catch (e) {}
            }

            const saveDraft = () => {
                try {
                    const data = {};
                    Array.from(form.elements).forEach((el) => {
                        if (!el.name || el.disabled) return;
                        if (el.type === 'file' || el.type === 'password' || el.type === 'hidden' || el.type === 'submit' || el.type === 'button') return;
                        if (el.name === '_token' || el.name === '_method') return;
                        data[el.name] = el.type === 'checkbox' ? el.checked : el.value;
                    });
                    sessionStorage.setItem(key, JSON.stringify(data));
                } catch (e) {}
            };

            form.addEventListener('input', saveDraft);
            form.addEventListener('change', saveDraft);
        });
    }

    function formatSize(bytes) {
        if (!bytes || bytes < 1024) return (bytes || 0) + ' B';
        const kb = bytes / 1024;
        if (kb < 1024) return kb.toFixed(0) + ' KB';
        return (kb / 1024).toFixed(2) + ' MB';
    }

    function attachImagePreview(input) {
        if (input.dataset.previewBound === '1') return;
        if (SKIP_INPUT_IDS.has(input.id)) return;
        if (input.hasAttribute('onchange') && /preview|Photo|Qris|Foto/i.test(input.getAttribute('onchange') || '')) return;

        const accept = (input.getAttribute('accept') || '').toLowerCase();
        const name = (input.getAttribute('name') || '').toLowerCase();
        const looksLikeImage = accept.includes('image') || accept.includes('jpg') || accept.includes('png') || accept.includes('jpeg') || accept.includes('webp')
            || /bukti|foto|gambar|qris|avatar|lampiran|image/.test(name);
        if (!looksLikeImage) return;

        input.dataset.previewBound = '1';

        input.addEventListener('change', function () {
            const parent = input.closest('label') ? input.closest('label').parentElement : input.parentElement;
            if (!parent) return;

            let box = parent.querySelector('[data-auto-img-preview="' + (input.id || input.name || 'file') + '"]');
            const file = input.files && input.files[0];

            if (!file) {
                if (box) box.remove();
                return;
            }

            const isImg = file.type && file.type.startsWith('image/');
            if (!isImg) {
                if (box) box.remove();
                return;
            }

            if (!box) {
                box = document.createElement('div');
                box.setAttribute('data-auto-img-preview', input.id || input.name || 'file');
                box.style.cssText = 'margin-top:8px;display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:12px;border:1px solid #e2e8f0;background:#f8fafc;';
                parent.appendChild(box);
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                box.innerHTML = '';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Preview';
                img.style.cssText = 'width:56px;height:56px;border-radius:10px;object-fit:cover;border:1px solid #e2e8f0;background:#fff;flex-shrink:0;';

                const meta = document.createElement('div');
                meta.style.cssText = 'min-width:0;flex:1;';

                const title = document.createElement('div');
                title.textContent = file.name;
                title.style.cssText = 'font-size:12px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;';

                const sub = document.createElement('div');
                sub.textContent = 'Preview siap diupload • ' + formatSize(file.size);
                sub.style.cssText = 'font-size:11px;color:#64748b;margin-top:2px;';

                meta.appendChild(title);
                meta.appendChild(sub);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = 'Hapus';
                btn.style.cssText = 'padding:5px 10px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:700;cursor:pointer;flex-shrink:0;';
                btn.addEventListener('click', function () {
                    input.value = '';
                    box.remove();
                });

                box.appendChild(img);
                box.appendChild(meta);
                box.appendChild(btn);
            };
            reader.readAsDataURL(file);
        });
    }

    function initImagePreviews() {
        document.querySelectorAll('input[type="file"]').forEach(attachImagePreview);
    }

    function initMobileTableCards() {
        document.querySelectorAll('table').forEach((table) => {
            if (table.closest('.receipt-card')) return;
            const thead = table.querySelector('thead');
            const tbody = table.querySelector('tbody');
            if (!thead || !tbody) return;

            const headers = Array.from(thead.querySelectorAll('th')).map((th) =>
                (th.textContent || '').replace(/\s+/g, ' ').trim()
            );
            if (!headers.length) return;

            tbody.querySelectorAll('tr').forEach((tr) => {
                const cells = tr.querySelectorAll('td');
                if (cells.length === 1 && cells[0].hasAttribute('colspan')) return;
                cells.forEach((td, i) => {
                    if (!td.hasAttribute('data-label') && headers[i]) {
                        td.setAttribute('data-label', headers[i]);
                    }
                });
            });

            table.classList.add('ka-mobile-cards');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDraftPersistence();
        initImagePreviews();
        initMobileTableCards();
    });
})();
