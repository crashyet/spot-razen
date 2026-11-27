/**
 * Cara Kerja — 5 Simple Steps Sticky Stacking Engine (Skyshi Replica)
 * Manages sticky card elevation and active state during scroll with rAF throttling.
 */

export function initCaraKerja() {
    const stepCards = document.querySelectorAll('.sticky-step-card');
    if (!stepCards.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Cache computed top values untuk menghindari getComputedStyle pada setiap scroll
    let cardTops = Array.from(stepCards).map((card) => {
        return (parseInt(window.getComputedStyle(card).top, 10) || 104) + 2;
    });

    window.addEventListener('resize', () => {
        cardTops = Array.from(stepCards).map((card) => {
            return (parseInt(window.getComputedStyle(card).top, 10) || 104) + 2;
        });
    }, { passive: true });

    let ticking = false;
    const updateStuckStates = () => {
        stepCards.forEach((card, idx) => {
            const rect = card.getBoundingClientRect();
            if (rect.top <= cardTops[idx]) {
                card.classList.add('is-stuck');
            } else {
                card.classList.remove('is-stuck');
            }
        });
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateStuckStates();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    updateStuckStates();
}
