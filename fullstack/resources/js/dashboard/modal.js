// Pengendali universal modal dialog form dengan backdrop blur, focus trap, dan auto-open
export const initModalController = () => {
    let activeModalTrigger = null;

    // Ambil semua elemen fokus interaktif di dalam modal
    const getFocusableElements = (modal) => {
        const selector = 'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';
        return Array.from(modal.querySelectorAll(selector)).filter((el) => {
            return el.offsetWidth > 0 || el.offsetHeight > 0 || el.getClientRects().length > 0;
        });
    };

    // Nonaktifkan aksesibilitas elemen latar belakang tanpa menonaktifkan kontainer modal (U12)
    const setBackgroundInert = (modal) => {
        let current = modal;
        while (current && current !== document.body) {
            const parent = current.parentElement;
            if (!parent) break;
            Array.from(parent.children).forEach((child) => {
                if (child !== current && !child.contains(modal) && !child.hasAttribute('inert')) {
                    child.setAttribute('inert', '');
                    child.setAttribute('data-modal-inert', 'true');
                }
            });
            current = parent;
        }
    };

    const clearBackgroundInert = () => {
        document.querySelectorAll('[data-modal-inert="true"]').forEach((el) => {
            el.removeAttribute('inert');
            el.removeAttribute('data-modal-inert');
        });
    };

    const openModalEl = (modal, trigger = null) => {
        if (!modal) return;
        if (trigger) activeModalTrigger = trigger;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');

        // Terapkan isolasi background yang aman tanpa menonaktifkan modal
        setBackgroundInert(modal);

        // Pindahkan fokus ke input bermasalah atau input pertama untuk kemudahan akses (R09 & U12)
        setTimeout(() => {
            const errorInput = modal.querySelector('.border-red-400, [aria-invalid="true"]');
            if (errorInput) {
                errorInput.focus();
                return;
            }
            const focusables = getFocusableElements(modal);
            if (focusables.length > 0) {
                focusables[0].focus();
            } else {
                modal.focus();
            }
        }, 50);
    };

    const closeModalEl = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        const remainingOpen = document.querySelectorAll('.app-modal:not(.hidden), .audit-modal:not(.hidden), [aria-modal="true"]:not(.hidden)');
        if (remainingOpen.length === 0) {
            document.body.classList.remove('overflow-hidden');
            clearBackgroundInert();
        }

        if (activeModalTrigger && typeof activeModalTrigger.focus === 'function') {
            activeModalTrigger.focus();
            activeModalTrigger = null;
        }
    };

    // Event delegation untuk tombol pembuka dan penutup modal
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-modal-open], [data-action="open-modal"]');
        if (openBtn) {
            const targetId = openBtn.getAttribute('data-modal-open') || openBtn.getAttribute('data-target');
            const modal = document.getElementById(targetId);
            if (modal) {
                openModalEl(modal, openBtn);
            }
            return;
        }

        const closeBtn = e.target?.closest ? e.target.closest('[data-modal-close], [data-action="close-modal"]') : null;
        if (closeBtn) {
            const targetId = closeBtn.getAttribute('data-modal-close') || closeBtn.getAttribute('data-target');
            const modal = targetId ? document.getElementById(targetId) : closeBtn.closest('.app-modal, .audit-modal, [role="dialog"]');
            if (modal) {
                closeModalEl(modal);
            }
            return;
        }

        // Tutup jika klik area latar belakang (kecuali modal statis)
        if (e.target?.classList && (e.target.classList.contains('app-modal') || e.target.classList.contains('audit-modal'))) {
            if (e.target.getAttribute('data-backdrop') !== 'static') {
                closeModalEl(e.target);
            }
        }
    });

    // Tangani navigasi keyboard: Focus trap dengan tombol Tab dan penutupan dengan Escape
    document.addEventListener('keydown', (e) => {
        const openModals = Array.from(document.querySelectorAll('.app-modal:not(.hidden), .audit-modal:not(.hidden), [aria-modal="true"]:not(.hidden)'));
        if (openModals.length === 0) return;

        let topModal = document.activeElement?.closest ? document.activeElement.closest('.app-modal:not(.hidden), .audit-modal:not(.hidden), [aria-modal="true"]:not(.hidden)') : null;
        if (!topModal) {
            topModal = openModals[openModals.length - 1];
        }

        if (e.key === 'Escape') {
            if (topModal.getAttribute('data-backdrop') !== 'static') {
                closeModalEl(topModal);
            }
            return;
        }

        // Penjebak fokus (focus trap) agar fokus tidak kabur ke elemen latar belakang
        if (e.key === 'Tab') {
            const focusables = getFocusableElements(topModal);
            if (focusables.length === 0) {
                e.preventDefault();
                return;
            }

            const firstEl = focusables[0];
            const lastEl = focusables[focusables.length - 1];

            if (e.shiftKey) {
                if (document.activeElement === firstEl || document.activeElement === topModal || !topModal.contains(document.activeElement)) {
                    e.preventDefault();
                    lastEl.focus();
                }
            } else {
                if (document.activeElement === lastEl || !topModal.contains(document.activeElement)) {
                    e.preventDefault();
                    firstEl.focus();
                }
            }
        }
    });

    // Buka otomatis modal jika terdapat kesalahan validasi server (R09)
    const autoOpenModal = document.querySelector('.app-modal[data-auto-open="true"], [role="dialog"][data-auto-open="true"]');
    if (autoOpenModal) {
        openModalEl(autoOpenModal);
    }
};
