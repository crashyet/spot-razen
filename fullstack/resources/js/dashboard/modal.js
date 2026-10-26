// Pengendali universal modal dialog form dengan backdrop blur dan auto-open
export const initModalController = () => {
    let activeModalTrigger = null;

    const openModalEl = (modal, trigger = null) => {
        if (!modal) return;
        if (trigger) activeModalTrigger = trigger;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        
        // Pindahkan fokus ke input pertama untuk kemudahan akses
        setTimeout(() => {
            const firstInput = modal.querySelector('input:not([type="hidden"]), select, textarea, button:not([data-modal-close])');
            if (firstInput) {
                firstInput.focus();
            }
        }, 50);
    };

    const closeModalEl = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        const remainingOpen = document.querySelectorAll('.app-modal:not(.hidden), .audit-modal:not(.hidden)');
        if (remainingOpen.length === 0) {
            document.body.classList.remove('overflow-hidden');
        }
        if (activeModalTrigger && typeof activeModalTrigger.focus === 'function') {
            activeModalTrigger.focus();
            activeModalTrigger = null;
        }
    };

    // Event delegation untuk tombol pembuka dan penutup modal
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            const modal = document.getElementById(openBtn.getAttribute('data-modal-open'));
            if (modal) {
                openModalEl(modal, openBtn);
            }
            return;
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            const targetId = closeBtn.getAttribute('data-modal-close');
            const modal = targetId ? document.getElementById(targetId) : closeBtn.closest('.app-modal, .audit-modal');
            if (modal) {
                closeModalEl(modal);
            }
            return;
        }

        // Tutup jika klik area latar belakang (kecuali modal statis)
        if (e.target.classList.contains('app-modal') || e.target.classList.contains('audit-modal')) {
            if (e.target.getAttribute('data-backdrop') !== 'static') {
                closeModalEl(e.target);
            }
        }
    });

    // Tangani tombol Escape untuk menutup modal teratas
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.app-modal:not(.hidden), .audit-modal:not(.hidden)');
            if (openModals.length > 0) {
                const topModal = openModals[openModals.length - 1];
                if (topModal.getAttribute('data-backdrop') !== 'static') {
                    closeModalEl(topModal);
                }
            }
        }
    });

    // Buka otomatis modal jika terdapat kesalahan validasi server
    const autoOpenModal = document.querySelector('.app-modal[data-auto-open="true"]');
    if (autoOpenModal) {
        openModalEl(autoOpenModal);
    }
};
