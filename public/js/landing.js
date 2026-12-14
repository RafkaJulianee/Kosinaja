/**
 * KosinAja - Public Landing Page Script
 * Mengelola navigasi sticky, sliding pill, smooth scroll, scroll-spy,
 * filter katalog kos, dan modal preview detail kos.
 */
(function () {
    const header = document.getElementById('mainHeader');
    const progressBar = document.getElementById('navProgressBar');
    const navPill = document.getElementById('navPillIndicator');
    const navItems = document.querySelectorAll('[data-nav-item]');
    const mobileNavItems = document.querySelectorAll('[data-mobile-nav]');
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileIconOpen = document.getElementById('mobileIconOpen');
    const mobileIconClose = document.getElementById('mobileIconClose');

    let activeSectionId = 'beranda';
    let isProgrammaticScroll = false;
    let scrollAnimationId = null;

    // 1. Page Enter Animation
    function markPageReady() {
        document.body.classList.remove('page-leaving');
        requestAnimationFrame(function () {
            document.body.classList.add('page-ready');
        });
    }

    window.addEventListener('pageshow', markPageReady);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', markPageReady);
    } else {
        markPageReady();
    }

    // 2. Sticky Navbar Elevation on Scroll
    function updateHeaderScrollState() {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 24);
    }

    window.addEventListener('scroll', updateHeaderScrollState, { passive: true });
    updateHeaderScrollState();

    // 3. Sliding Pill Indicator & Active Nav State
    function movePillTo(sectionId) {
        activeSectionId = sectionId;

        navItems.forEach(function (item) {
            const isActive = item.getAttribute('data-nav-item') === sectionId;
            item.classList.toggle('text-brand-600', isActive);
            item.classList.toggle('font-bold', isActive);
            item.classList.toggle('text-slate-600', !isActive);
            item.classList.toggle('font-semibold', !isActive);

            if (isActive && navPill) {
                navPill.style.width = item.offsetWidth + 'px';
                navPill.style.transform = 'translateX(' + item.offsetLeft + 'px)';
                navPill.style.opacity = '1';
            }
        });

        mobileNavItems.forEach(function (item) {
            const isActive = item.getAttribute('data-mobile-nav') === sectionId;
            item.classList.toggle('bg-brand-50', isActive);
            item.classList.toggle('text-brand-600', isActive);
            item.classList.toggle('text-slate-700', !isActive);
        });
    }

    window.addEventListener('resize', function () {
        movePillTo(activeSectionId);
    });
    window.addEventListener('load', function () {
        onScrollSpy();
        movePillTo(activeSectionId);
    });
    setTimeout(function () {
        movePillTo(activeSectionId);
    }, 60);

    // 4. Mobile Menu Toggle
    function closeMobileMenu() {
        if (!mobileMenu || !mobileBtn) return;
        mobileMenu.classList.remove('is-open');
        mobileBtn.setAttribute('aria-expanded', 'false');
        if (mobileIconOpen) mobileIconOpen.classList.remove('hidden');
        if (mobileIconClose) mobileIconClose.classList.add('hidden');
    }

    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', function () {
            const willOpen = !mobileMenu.classList.contains('is-open');
            mobileMenu.classList.toggle('is-open', willOpen);
            mobileBtn.setAttribute('aria-expanded', String(willOpen));
            if (mobileIconOpen) mobileIconOpen.classList.toggle('hidden', willOpen);
            if (mobileIconClose) mobileIconClose.classList.toggle('hidden', !willOpen);
        });
    }

    // 5. Top Progress Bar
    function runTopProgressBar() {
        if (!progressBar) return;
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        progressBar.style.opacity = '1';

        requestAnimationFrame(function () {
            progressBar.style.transition = 'width 0.28s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease';
            progressBar.style.width = '100%';
            setTimeout(function () {
                progressBar.style.opacity = '0';
            }, 260);
        });
    }

    // 6. Smooth Scroll Animation
    function easeInOutCubic(t) {
        return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    }

    function getScrollTop() {
        return window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
    }

    function animateScrollToSection(targetId, focusSearchInput) {
        const targetEl = document.getElementById(targetId);
        if (!targetEl) return;

        closeMobileMenu();
        movePillTo(targetId);
        runTopProgressBar();

        const headerOffset = targetId === 'beranda' ? 0 : 88;
        const startY = getScrollTop();
        const targetY = Math.max(0, targetEl.getBoundingClientRect().top + startY - headerOffset);
        const distance = targetY - startY;

        if (Math.abs(distance) < 4) {
            if (focusSearchInput) {
                const input = document.getElementById('filterLokasi');
                if (input) input.focus();
            }
            return;
        }

        if (scrollAnimationId) {
            cancelAnimationFrame(scrollAnimationId);
        }

        document.documentElement.style.scrollBehavior = 'auto';
        isProgrammaticScroll = true;

        const duration = Math.min(900, Math.max(550, Math.abs(distance) * 0.38));
        let startTime = null;

        function step(timestamp) {
            if (startTime === null) startTime = timestamp;
            const elapsed = timestamp - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeInOutCubic(progress);

            window.scrollTo(0, startY + distance * eased);

            if (progress < 1) {
                scrollAnimationId = requestAnimationFrame(step);
            } else {
                window.scrollTo(0, targetY);
                isProgrammaticScroll = false;
                scrollAnimationId = null;
                history.replaceState(null, '', '#' + targetId);
                if (focusSearchInput) {
                    const input = document.getElementById('filterLokasi');
                    if (input) input.focus({ preventScroll: true });
                }
            }
        }

        scrollAnimationId = requestAnimationFrame(step);
    }

    document.querySelectorAll('[data-section-link]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const targetId = link.getAttribute('data-section-link');
            if (!targetId || !document.getElementById(targetId)) return;
            e.preventDefault();
            const focusSearch = link.getAttribute('data-focus-search') === 'true';
            animateScrollToSection(targetId, focusSearch);
        });
    });

    // 7. ScrollSpy Otomatis
    const trackedSections = Array.from(document.querySelectorAll('[data-nav-section]'));
    function onScrollSpy() {
        if (isProgrammaticScroll) return;
        const probeY = window.scrollY + window.innerHeight * 0.32;
        let current = 'beranda';

        trackedSections.forEach(function (sec) {
            const secTop = sec.getBoundingClientRect().top + window.scrollY;
            if (secTop <= probeY) {
                current = sec.getAttribute('data-nav-section') || current;
            }
        });

        if (current !== activeSectionId) {
            movePillTo(current);
        }
    }
    window.addEventListener('scroll', onScrollSpy, { passive: true });

    // 8. Transisi Pindah Halaman
    document.querySelectorAll('a[data-page-transition]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
                return;
            }
            e.preventDefault();
            closeMobileMenu();
            runTopProgressBar();

            document.body.classList.add('page-leaving');
            setTimeout(function () {
                window.location.href = href;
            }, 220);
        });
    });

    // 9. Scroll-Reveal Observer
    const revealElements = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealElements.forEach(function (el) {
            revealObserver.observe(el);
        });
    } else {
        revealElements.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }

    // 10. Filter Katalog Kos
    const filterForm = document.getElementById('filterKosForm');
    const inputLokasi = document.getElementById('filterLokasi');
    const selectTipe = document.getElementById('filterTipe');
    const selectHarga = document.getElementById('filterHarga');
    const cards = document.querySelectorAll('[data-kos-card]');
    const emptyState = document.getElementById('emptyFilterState');
    const resetBtn = document.getElementById('resetFilterBtn');

    function applyFilter() {
        const q = (inputLokasi.value || '').trim().toLowerCase();
        const tipe = selectTipe.value;
        const harga = selectHarga.value;
        let visibleCount = 0;

        cards.forEach(function (card) {
            const cardLokasi = card.getAttribute('data-lokasi') || '';
            const cardTipe = card.getAttribute('data-tipe') || '';
            const cardHarga = parseInt(card.getAttribute('data-harga') || '0', 10);

            const matchLokasi = !q || cardLokasi.includes(q);
            const matchTipe = tipe === 'semua' || cardTipe === tipe;
            let matchHarga = true;
            if (harga === 'hemat') matchHarga = cardHarga < 1600000;
            if (harga === 'menengah') matchHarga = cardHarga >= 1600000 && cardHarga <= 2000000;
            if (harga === 'premium') matchHarga = cardHarga > 2000000;

            if (matchLokasi && matchTipe && matchHarga) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    if (filterForm) {
        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            applyFilter();
        });
        selectTipe.addEventListener('change', applyFilter);
        selectHarga.addEventListener('change', applyFilter);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            inputLokasi.value = '';
            selectTipe.value = 'semua';
            selectHarga.value = 'semua';
            applyFilter();
        });
    }

    // 11. Modal Preview Detail Kos
    const modal = document.getElementById('detailModal');
    const closeBtn = document.getElementById('closeModalBtn');
    const titleEl = document.getElementById('modalKosTitle');
    const lokasiEl = document.getElementById('modalKosLokasi');
    const hargaEl = document.getElementById('modalKosHarga');
    const fasilitasEl = document.getElementById('modalKosFasilitas');

    document.querySelectorAll('[data-open-detail]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const parts = (btn.getAttribute('data-open-detail') || '').split('|');
            titleEl.textContent = parts[0] || '';
            lokasiEl.textContent = parts[1] || '';
            hargaEl.textContent = parts[2] || '';
            fasilitasEl.textContent = parts[3] || '';
            modal.classList.add('is-open');
        });
    });

    function closeModal() {
        if (modal) modal.classList.remove('is-open');
    }

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
})();
