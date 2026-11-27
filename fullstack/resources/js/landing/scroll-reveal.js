/**
 * Scroll Reveal Engine — Direction-Aware Replay Architecture
 * Animasi kemunculan dari bawah hanya dipicu saat scroll ke bawah.
 * Saat scroll ke atas, elemen yang memasuki viewport langsung tampil normal tanpa animasi.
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

    // Aksesibilitas: matikan animasi jika pengguna memilih reduced-motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        revealItems.forEach((item) => {
            item.setAttribute('data-revealed', 'true');
        });
        return;
    }

    // Pelacakan arah scroll: 'down' (turun) atau 'up' (naik)
    let lastScrollY = window.scrollY || window.pageYOffset;
    let scrollDirection = 'down';
    let wasNearTop = lastScrollY <= 20;
    let ticking = false;

    const handleScrollUpdate = () => {
        const currentScrollY = window.scrollY || window.pageYOffset;
        const delta = currentScrollY - lastScrollY;
        const isNearTop = currentScrollY <= 20;

        // Reset elemen hanya satu kali saat transisi kembali ke puncak halaman
        if (isNearTop) {
            scrollDirection = 'down';
            if (!wasNearTop) {
                wasNearTop = true;
                const windowHeight = window.innerHeight || document.documentElement.clientHeight;
                revealItems.forEach((item) => {
                    const r = item.getBoundingClientRect();
                    if (r.top >= windowHeight) {
                        item.removeAttribute('data-revealed');
                        item.removeAttribute('data-instant');
                        item.style.removeProperty('--reveal-delay');
                    }
                });
            }
            lastScrollY = currentScrollY;
            return;
        }

        wasNearTop = false;

        // Toleransi 2px untuk menghindari jitter subpixel
        if (Math.abs(delta) >= 2) {
            scrollDirection = delta > 0 ? 'down' : 'up';
            lastScrollY = currentScrollY;
        }
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                handleScrollUpdate();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    let staggerCounter = 0;
    let timerReset = null;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            const element = entry.target;
            const rect = entry.boundingClientRect;
            const windowHeight = window.innerHeight || document.documentElement.clientHeight;

            if (entry.isIntersecting && entry.intersectionRatio >= 0.08) {
                // Elemen memasuki viewport
                if (element.getAttribute('data-revealed') !== 'true') {
                    if (scrollDirection === 'down') {
                        // Scroll ke bawah: picu animasi slide-up dengan stagger delay
                        element.removeAttribute('data-instant');
                        const delay = Math.min(staggerCounter++, 4) * 70;
                        element.style.setProperty('--reveal-delay', `${delay}ms`);
                        element.setAttribute('data-revealed', 'true');

                        clearTimeout(timerReset);
                        timerReset = setTimeout(() => {
                            staggerCounter = 0;
                        }, 200);
                    } else {
                        // Scroll ke atas: tampilkan langsung normal tanpa animasi/transition
                        element.setAttribute('data-instant', 'true');
                        element.style.removeProperty('--reveal-delay');
                        element.setAttribute('data-revealed', 'true');
                    }
                }
            } else if (!entry.isIntersecting || entry.intersectionRatio === 0) {
                // Reset animasi hanya saat elemen benar-benar telah keluar dari bagian bawah viewport
                // (100% off-screen di bawah layar, aman disiapkan untuk animasi berikutnya)
                if (rect.top >= windowHeight) {
                    element.removeAttribute('data-revealed');
                    element.removeAttribute('data-instant');
                    element.style.removeProperty('--reveal-delay');
                }
            }
        });
    }, {
        threshold: [0, 0.08],
        rootMargin: '0px'
    });

    revealItems.forEach((item) => {
        observer.observe(item);
    });
}
