// Pengendali single-open accordion bertingkat dan flyout collapsed pada sidebar
export const initSidebarAccordion = () => {
    const sidebar = document.getElementById('dashboard-sidebar');
    if (!sidebar) return;

    const accordionButtons = sidebar.querySelectorAll('.sidebar-accordion-btn');

    // Menutup grup accordion tertentu
    const closeAccordion = (btn) => {
        btn.setAttribute('aria-expanded', 'false');
        btn.classList.remove('bg-[#EAF0FF]/60', 'text-[#1D2F8C]');
        btn.classList.add('text-[#64748B]');
        const chevron = btn.querySelector('.sidebar-accordion-chevron');
        if (chevron) {
            chevron.classList.remove('rotate-180', 'text-[#1D2F8C]');
            chevron.classList.add('text-[#94A3B8]');
        }
        const targetId = btn.getAttribute('aria-controls');
        const submenu = document.getElementById(targetId);
        if (submenu) {
            submenu.classList.add('hidden');
        }
    };

    // Membuka grup accordion tertentu
    const openAccordion = (btn) => {
        btn.setAttribute('aria-expanded', 'true');
        btn.classList.add('bg-[#EAF0FF]/60', 'text-[#1D2F8C]');
        btn.classList.remove('text-[#64748B]');
        const chevron = btn.querySelector('.sidebar-accordion-chevron');
        if (chevron) {
            chevron.classList.add('rotate-180', 'text-[#1D2F8C]');
            chevron.classList.remove('text-[#94A3B8]');
        }
        const targetId = btn.getAttribute('aria-controls');
        const submenu = document.getElementById(targetId);
        if (submenu) {
            submenu.classList.remove('hidden');
        }
    };

    // Flyout mengambang untuk mode sidebar collapsed
    let flyoutEl = document.getElementById('sidebar-collapsed-flyout');
    if (!flyoutEl) {
        flyoutEl = document.createElement('div');
        flyoutEl.id = 'sidebar-collapsed-flyout';
        document.body.appendChild(flyoutEl);
    }

    let hideFlyoutTimeout = null;

    // Menampilkan menu popover submenu saat sidebar dalam keadaan collapsed
    const showFlyout = (btn) => {
        if (!sidebar.classList.contains('is-collapsed')) return;
        const targetId = btn.getAttribute('aria-controls');
        const submenu = document.getElementById(targetId);
        if (!submenu) return;

        clearTimeout(hideFlyoutTimeout);
        const titleText = btn.getAttribute('data-tooltip') || btn.querySelector('.sidebar-text')?.textContent?.trim() || '';

        // Bangun isi flyout popover
        let html = `<div class="px-3.5 py-2.5 border-b border-[#E2E8F0] font-semibold text-[13px] sm:text-[14px] text-[#0F172A]">${titleText}</div>`;
        html += `<div class="py-1 space-y-0.5">`;
        const links = submenu.querySelectorAll('.sidebar-subnav-item');
        links.forEach((link) => {
            const isActive = link.classList.contains('font-semibold') || link.getAttribute('data-active') === 'true';
            const activeClass = isActive ? 'bg-[#EAF0FF] text-[#1D2F8C] font-semibold' : 'text-[#64748B] hover:bg-slate-50 hover:text-[#0F172A] font-medium';
            html += `<a href="${link.getAttribute('href')}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] sm:text-[14px] transition-colors ${activeClass}">
                <span class="h-1.5 w-1.5 rounded-full shrink-0 ${isActive ? 'bg-[#1D2F8C]' : 'bg-[#CBD5E1]'}"></span>
                <span>${link.textContent.trim()}</span>
            </a>`;
        });
        html += `</div>`;
        flyoutEl.innerHTML = html;

        const rect = btn.getBoundingClientRect();
        flyoutEl.style.top = `${Math.max(10, rect.top)}px`;
        flyoutEl.style.left = `${rect.right + 10}px`;
        flyoutEl.classList.add('is-visible');
    };

    // Menyembunyikan menu flyout popover
    const hideFlyout = () => {
        hideFlyoutTimeout = setTimeout(() => {
            if (flyoutEl) {
                flyoutEl.classList.remove('is-visible');
            }
        }, 120);
    };

    flyoutEl.addEventListener('mouseenter', () => clearTimeout(hideFlyoutTimeout));
    flyoutEl.addEventListener('mouseleave', hideFlyout);

    // Event listener untuk tombol accordion
    accordionButtons.forEach((btn) => {
        // Klik: mekanisme Single Open Accordion
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();

            if (sidebar.classList.contains('is-collapsed')) {
                sidebar.classList.remove('is-collapsed');
                localStorage.setItem('smart_service_sidebar_collapsed', 'false');
            }

            const isCurrentlyOpen = btn.getAttribute('aria-expanded') === 'true';

            // Tutup semua grup submenu lain untuk menjamin aturan Single Open
            accordionButtons.forEach((otherBtn) => {
                if (otherBtn !== btn) {
                    closeAccordion(otherBtn);
                }
            });

            // Toggle grup submenu aktif
            if (isCurrentlyOpen) {
                closeAccordion(btn);
            } else {
                openAccordion(btn);
            }
        });

        // Hover untuk mode collapsed
        btn.addEventListener('mouseenter', () => showFlyout(btn));
        btn.addEventListener('mouseleave', hideFlyout);
    });

    // Buka otomatis grup accordion yang memiliki submenu halaman aktif saat inisialisasi
    accordionButtons.forEach((btn) => {
        const targetId = btn.getAttribute('aria-controls');
        const submenu = document.getElementById(targetId);
        if (submenu) {
            const hasActiveChild = submenu.querySelector('.sidebar-subnav-item[data-active="true"], .sidebar-subnav-item.font-semibold');
            if (hasActiveChild) {
                openAccordion(btn);
            }
        }
    });

    // Sembunyikan flyout saat sidebar di-scroll
    sidebar.addEventListener('scroll', () => {
        if (flyoutEl) flyoutEl.classList.remove('is-visible');
    }, { passive: true, capture: true });
};

