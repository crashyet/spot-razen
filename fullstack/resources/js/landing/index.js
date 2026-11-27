/**
 * Landing Page Core Controller — Skyshi Interactive Precision Replica
 * Integrates Scroll Reveal, Flow Node, Product Tabs, Benefit Tabs, Process Sticky Engine & Header Scroll.
 */

import { initScrollReveal } from './scroll-reveal.js';
import { initFlowNode } from './flow-node.js';
import { initCaraKerja } from './cara-kerja.js';
import { initFaqAccordion } from './faq.js';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Inisialisasi Sistem Animasi dan Interaktivitas
    initScrollReveal();
    initFlowNode();
    initCaraKerja();
    initFaqAccordion();

    // 2. Kontrol Header Scroll Transparan ke Blur Solid
    const siteHeader = document.getElementById('site-header');
    let isHeaderScrolled = false;
    const updateHeaderScroll = () => {
        if (!siteHeader) return;
        const scrolled = (window.scrollY || window.pageYOffset) > 20;
        if (scrolled !== isHeaderScrolled) {
            isHeaderScrolled = scrolled;
            siteHeader.classList.toggle('is-scrolled', scrolled);
        }
    };

    // 3. Navigasi Menu Mobile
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

    // 4. Penanganan Gulir Halus Tautan Jangkar (Anchor Smooth Scroll)
    const internalAnchors = document.querySelectorAll('a[href^="#"]');
    internalAnchors.forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (targetId && targetId !== '#') {
                if (targetId === '#hero') {
                    event.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    return;
                }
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

    // 5. Active Section Nav Spy untuk Landing Page
    const landingMain = document.getElementById('landing-main');
    if (landingMain) {
        const setActiveNav = (targetKey) => {
            document.querySelectorAll('.nav-link[data-nav-target]').forEach((link) => {
                const isCurrent = link.getAttribute('data-nav-target') === targetKey;
                const dot = link.querySelector('.nav-active-dot');
                if (isCurrent) {
                    link.classList.remove('text-[#4e5f76]', 'font-medium');
                    link.classList.add('text-[#006BFF]', 'font-semibold');
                    link.setAttribute('aria-current', 'page');
                    if (dot) dot.classList.remove('hidden');
                } else {
                    link.classList.remove('text-[#006BFF]', 'font-semibold');
                    link.classList.add('text-[#4e5f76]', 'font-medium');
                    link.removeAttribute('aria-current');
                    if (dot) dot.classList.add('hidden');
                }
            });

            document.querySelectorAll('.mobile-nav-link[data-nav-target]').forEach((link) => {
                const isCurrent = link.getAttribute('data-nav-target') === targetKey;
                const dot = link.querySelector('.mobile-nav-active-dot');
                if (isCurrent) {
                    link.classList.remove('text-[#0e4197]');
                    link.classList.add('text-[#006BFF]', 'pl-4');
                    link.setAttribute('aria-current', 'page');
                    if (dot) dot.classList.remove('hidden');
                } else {
                    link.classList.remove('text-[#006BFF]', 'pl-4');
                    link.classList.add('text-[#0e4197]');
                    link.removeAttribute('aria-current');
                    if (dot) dot.classList.add('hidden');
                }
            });
        };

        const navSections = [
            { id: 'hero', key: 'hero' },
            { id: 'tentang', key: 'tentang' },
            { id: 'mitra', key: 'mitra', fallbackId: 'klien-mitra' },
            { id: 'faq', key: 'faq' },
            { id: 'hubungi-kami', key: 'hubungi-kami' },
        ];

        let currentActiveKey = 'hero';

        const updateNavActiveSection = () => {
            const scrollPos = window.scrollY + 140;
            const isBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 60);

            if (isBottom) {
                if (currentActiveKey !== 'hubungi-kami') {
                    currentActiveKey = 'hubungi-kami';
                    setActiveNav('hubungi-kami');
                }
                return;
            }

            let candidate = 'hero';
            for (const sec of navSections) {
                const el = document.getElementById(sec.id) || (sec.fallbackId ? document.getElementById(sec.fallbackId) : null);
                if (el) {
                    const top = el.getBoundingClientRect().top + window.scrollY;
                    if (scrollPos >= top) {
                        candidate = sec.key;
                    }
                }
            }

            if (candidate !== currentActiveKey) {
                currentActiveKey = candidate;
                setActiveNav(candidate);
            }
        };

        let navTicking = false;
        const onLandingScroll = () => {
            if (!navTicking) {
                window.requestAnimationFrame(() => {
                    updateHeaderScroll();
                    updateNavActiveSection();
                    navTicking = false;
                });
                navTicking = true;
            }
        };

        window.addEventListener('scroll', onLandingScroll, { passive: true });
        updateHeaderScroll();
        updateNavActiveSection();
    } else if (siteHeader) {
        window.addEventListener('scroll', () => {
            window.requestAnimationFrame(updateHeaderScroll);
        }, { passive: true });
        updateHeaderScroll();
    }

    // 6. Katalog Filter Kategori: Auto-Submit & Penyesuaian Lebar Ringkas
    const categorySelect = document.getElementById('katalog-category-select');
    if (categorySelect) {
        const adjustSelectWidth = () => {
            if (window.innerWidth < 640) {
                categorySelect.style.width = '100%';
                return;
            }
            const selectedText = categorySelect.options[categorySelect.selectedIndex]?.text.trim() || '';
            const canvas = adjustSelectWidth.canvas || (adjustSelectWidth.canvas = document.createElement('canvas'));
            const context = canvas.getContext('2d');
            context.font = '500 14px "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif';
            const textWidth = context.measureText(selectedText).width;
            // Ruang teks + padding kiri 16px + chevron 16px + jarak 12px + margin kanan 14px ≈ 66-70px
            const targetWidth = Math.min(215, Math.max(168, Math.ceil(textWidth + 68)));
            categorySelect.style.width = `${targetWidth}px`;
        };

        adjustSelectWidth();
        window.addEventListener('resize', adjustSelectWidth);

        categorySelect.addEventListener('change', () => {
            adjustSelectWidth();
            categorySelect.form?.submit();
        });
    }
});
