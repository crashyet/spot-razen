// Inisialisasi dialog konfirmasi formulir berbasis modal Smart Service
const initConfirmHandler = () => {
    let pendingForm = null;
    let pendingSubmitter = null;
    const modal = document.getElementById('app-confirm-modal');
    const modalMessage = document.getElementById('confirm-modal-message');
    const modalTitle = document.getElementById('confirm-modal-title');
    const confirmBtn = document.getElementById('confirm-modal-btn');
    const cancelBtn = document.getElementById('confirm-modal-cancel');
    const closeBtn = document.getElementById('confirm-modal-close');

    // Menutup modal konfirmasi dan mengembalikan status penundaan
    const hideConfirmModal = () => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        pendingForm = null;
        pendingSubmitter = null;
    };

    if (cancelBtn) cancelBtn.addEventListener('click', hideConfirmModal);
    if (closeBtn) closeBtn.addEventListener('click', hideConfirmModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) hideConfirmModal();
        });
    }

    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (pendingForm) {
                const formToSubmit = pendingForm;
                const submitterToPass = pendingSubmitter;
                pendingForm = null;
                pendingSubmitter = null;
                hideConfirmModal();
                formToSubmit.dataset.confirmed = 'true';
                if (submitterToPass) {
                    formToSubmit.requestSubmit(submitterToPass);
                } else {
                    formToSubmit.requestSubmit();
                }
            }
        });
    }

    // Intersepsi formulir dengan atribut data-confirm
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const submitter = event.submitter;
        const message = (submitter && submitter.getAttribute('data-confirm')) || form.getAttribute('data-confirm');
        if (!message) return;

        if (form.dataset.confirmed === 'true') {
            form.removeAttribute('data-confirmed');
            return;
        }

        event.preventDefault();

        if (modal && modalMessage) {
            pendingForm = form;
            pendingSubmitter = submitter;
            modalMessage.textContent = message;

            // Atur gaya tombol konfirmasi berdasarkan kata kunci pesan
            const isDestructive = /hapus|arsip|nonaktif|delete|archive/i.test(message);
            if (isDestructive && confirmBtn) {
                confirmBtn.className = 'px-4 py-2 rounded-xl bg-red-600 text-xs sm:text-sm font-semibold text-white hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-600';
                if (modalTitle) modalTitle.textContent = 'Konfirmasi Tindakan Penting';
            } else if (confirmBtn) {
                confirmBtn.className = 'px-4 py-2 rounded-xl bg-[#1D2F8C] text-xs sm:text-sm font-semibold text-white hover:bg-[#17266F] transition-colors focus:outline-none focus:ring-2 focus:ring-[#1D2F8C]';
                if (modalTitle) modalTitle.textContent = 'Konfirmasi Perubahan Status';
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            if (confirmBtn) confirmBtn.focus();
        } else if (!window.confirm(message)) {
            event.preventDefault();
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initConfirmHandler);
} else {
    initConfirmHandler();
}

export default initConfirmHandler;
