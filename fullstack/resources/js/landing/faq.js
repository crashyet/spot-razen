/**
 * FAQ Multi-Open Accordion Engine — Skyshi Multi-Open Architecture
 * Allows multiple questions to remain open simultaneously with full keyboard accessibility.
 */

export function initFaqAccordion() {
    const detailsList = document.querySelectorAll('#faq details');
    if (!detailsList.length) return;

    detailsList.forEach((detail) => {
        if (detail.dataset.faqInitialized === 'true') return;
        detail.dataset.faqInitialized = 'true';

        const summary = detail.querySelector('summary');
        if (!summary) return;

        // Native <details> menangani toggle buka/tutup secara otomatis.
        // Skyshi mengizinkan banyak item terbuka bersamaan tanpa saling menutup.
        summary.addEventListener('keydown', (e) => {
            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                detail.open = !detail.open;
            }
        });
    });
}
