document.addEventListener('DOMContentLoaded', () => {
    // 1. Perilaku Scroll Header Bergaya iOS
    const siteHeader = document.getElementById('site-header');
    const updateHeaderOnScroll = () => {
        if (!siteHeader) return;
        const scrollThreshold = 60;
        if (window.scrollY > scrollThreshold) {
            siteHeader.classList.add('is-scrolled');
        } else {
            siteHeader.classList.remove('is-scrolled');
        }
    };

    window.addEventListener('scroll', updateHeaderOnScroll, { passive: true });
    updateHeaderOnScroll();

    // 2. Navigasi Menu Mobile
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileBackdrop = document.getElementById('mobile-menu-backdrop');
    const menuIconOpen = document.getElementById('menu-icon-open');
    const menuIconClose = document.getElementById('menu-icon-close');
    const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

    const closeMobileMenu = () => {
        if (mobileMenu) mobileMenu.classList.add('hidden');
        if (mobileBackdrop) mobileBackdrop.classList.add('hidden');
        if (mobileMenuButton) mobileMenuButton.setAttribute('aria-expanded', 'false');
        if (menuIconOpen && menuIconClose) {
            menuIconOpen.classList.remove('hidden');
            menuIconClose.classList.add('hidden');
        }
    };

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', String(!isExpanded));
            mobileMenu.classList.toggle('hidden');
            if (mobileBackdrop) mobileBackdrop.classList.toggle('hidden');

            if (menuIconOpen && menuIconClose) {
                menuIconOpen.classList.toggle('hidden');
                menuIconClose.classList.toggle('hidden');
            }
        });

        if (mobileBackdrop) {
            mobileBackdrop.addEventListener('click', closeMobileMenu);
        }

        mobileNavLinks.forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    // 3. Penanganan Gulir Halus Tautan Jangkar
    const internalAnchors = document.querySelectorAll('a[href^="#"]');
    internalAnchors.forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (targetId && targetId !== '#') {
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    event.preventDefault();
                    const headerOffset = 90;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // 4. Mencegah Pengiriman Formulir Kontak & Buletin UI Tanpa Backend
    const contactForm = document.getElementById('landing-contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', (event) => {
            event.preventDefault();
        });
    }

    const newsletterForm = document.getElementById('footer-newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const input = newsletterForm.querySelector('input[type="email"]');
            if (input && input.value) {
                input.value = '';
                const btn = newsletterForm.querySelector('button');
                if (btn) {
                    const originalText = btn.textContent;
                    btn.textContent = 'Terdaftar!';
                    btn.classList.add('bg-emerald-600');
                    setTimeout(() => {
                        btn.textContent = originalText;
                        btn.classList.remove('bg-emerald-600');
                    }, 2500);
                }
            }
        });
    }
});
