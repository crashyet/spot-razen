/**
 * Cara Kerja — 5 Simple Steps Sticky Stacking Engine (Skyshi Replica)
 * Manages sticky card elevation and active state during scroll.
 */

export function initCaraKerja() {
    const stepCards = document.querySelectorAll('.sticky-step-card');
    if (!stepCards.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Pemantauan posisi sticky untuk efek elevasi kartu aktif
    const updateStuckStates = () => {
        stepCards.forEach((card) => {
            const rect = card.getBoundingClientRect();
            const computedTop = parseInt(window.getComputedStyle(card).top, 10) || 104;
            // Jika kartu telah mencapai atau melewati target sticky top
            if (rect.top <= computedTop + 2) {
                card.classList.add('is-stuck');
            } else {
                card.classList.remove('is-stuck');
            }
        });
    };

    window.addEventListener('scroll', updateStuckStates, { passive: true });
    updateStuckStates();
}
