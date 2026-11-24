/**
 * Scroll Reveal Engine — Skyshi Stagger Replica
 * Observes [data-reveal-item] and injects --reveal-delay with cubic-bezier easing.
 */

export function initScrollReveal() {
    const revealItems = document.querySelectorAll('[data-reveal-item]');
    if (!revealItems.length) return;

    // Fallback untuk browser tanpa IntersectionObserver
    if (!('IntersectionObserver' in window)) {
        revealItems.forEach((item) => {
            item.setAttribute('data-revealed', 'true');
        });
        return;
    }

    let staggerCounter = 0;
    let timerReset = null;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const delay = Math.min(staggerCounter++, 4) * 70;
                element.style.setProperty('--reveal-delay', `${delay}ms`);
                element.setAttribute('data-revealed', 'true');
                observer.unobserve(element);

                // Reset stagger counter ketika jeda animasi selesai
                clearTimeout(timerReset);
                timerReset = setTimeout(() => {
                    staggerCounter = 0;
                }, 200);
            }
        });
    }, {
        threshold: 0.08,
        rootMargin: '0px 0px -6% 0px'
    });

    revealItems.forEach((item) => {
        observer.observe(item);
    });
}
