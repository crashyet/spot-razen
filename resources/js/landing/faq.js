// Pengendali interaksi FAQ 2 kolom: tab kategori dan accordion kanan
function initFaqAccordion() {
    const tabButtons = document.querySelectorAll('[data-faq-tab]');
    const faqCards = document.querySelectorAll('.faq-card');
    if (!faqCards.length) return;

    const activeTabClasses = ['bg-[#1D2F8C]', 'text-white', 'shadow-sm', 'font-semibold'];
    const inactiveTabClasses = ['bg-white', 'text-slate-700', 'border', 'border-slate-200', 'hover:bg-slate-100', 'font-medium'];

    function activateCard(targetIndex) {
        faqCards.forEach((card, index) => {
            const question = card.querySelector('.faq-question');
            const iconPlus = card.querySelector('.faq-icon-plus');
            const iconMinus = card.querySelector('.faq-icon-minus');
            const iconContainer = card.querySelector('.faq-icon-container');
            const answer = card.querySelector('.faq-answer');

            if (index === targetIndex) {
                // Terapkan status aktif solid Navy kompak
                card.classList.remove('bg-white', 'border', 'border-slate-200', 'py-3', 'px-4', 'hover:border-slate-300');
                card.classList.add('bg-[#1D2F8C]', 'text-white', 'shadow-sm', 'p-4', 'sm:p-5', 'is-active');

                if (question) {
                    question.classList.remove('text-slate-800', 'font-semibold');
                    question.classList.add('text-white', 'font-bold');
                }
                if (iconPlus) iconPlus.classList.add('hidden');
                if (iconMinus) iconMinus.classList.remove('hidden');
                if (iconContainer) {
                    iconContainer.classList.remove('bg-slate-100', 'text-slate-500');
                    iconContainer.classList.add('bg-white/20', 'text-white');
                }
                if (answer) answer.classList.remove('hidden');
            } else {
                // Kembalikan status ke inaktif ramping
                card.classList.remove('bg-[#1D2F8C]', 'text-white', 'shadow-sm', 'p-4', 'sm:p-5', 'is-active');
                card.classList.add('bg-white', 'border', 'border-slate-200', 'py-3', 'px-4', 'hover:border-slate-300');

                if (question) {
                    question.classList.remove('text-white', 'font-bold');
                    question.classList.add('text-slate-800', 'font-semibold');
                }
                if (iconPlus) iconPlus.classList.remove('hidden');
                if (iconMinus) iconMinus.classList.add('hidden');
                if (iconContainer) {
                    iconContainer.classList.remove('bg-white/20', 'text-white');
                    iconContainer.classList.add('bg-slate-100', 'text-slate-500');
                }
                if (answer) answer.classList.add('hidden');
            }
        });

        // Sinkronisasi status tombol tab kategori sidebar
        tabButtons.forEach((tab, index) => {
            if (index === targetIndex) {
                tab.classList.remove(...inactiveTabClasses);
                tab.classList.add(...activeTabClasses);
                tab.setAttribute('aria-selected', 'true');
            } else {
                tab.classList.remove(...activeTabClasses);
                tab.classList.add(...inactiveTabClasses);
                tab.setAttribute('aria-selected', 'false');
            }
        });
    }

    // Pasang pendengar klik pada tombol tab kategori
    tabButtons.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            activateCard(index);
        });
    });

    // Pasang pendengar klik pada kartu accordion kanan
    faqCards.forEach((card, index) => {
        card.addEventListener('click', () => {
            activateCard(index);
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFaqAccordion);
} else {
    initFaqAccordion();
}

export { initFaqAccordion };
