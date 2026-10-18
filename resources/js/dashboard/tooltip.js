// Tooltip dinamis mengambang bebas overflow untuk mode sidebar collapsed
export const initFloatingTooltip = () => {
    const sidebar = document.getElementById('dashboard-sidebar');
    if (!sidebar) return;

    let tooltipEl = document.getElementById('smart-service-floating-tooltip');
    if (!tooltipEl) {
        tooltipEl = document.createElement('div');
        tooltipEl.id = 'smart-service-floating-tooltip';
        tooltipEl.setAttribute('role', 'tooltip');
        tooltipEl.setAttribute('aria-hidden', 'true');
        document.body.appendChild(tooltipEl);
    }

    const showTooltip = (target) => {
        if (!sidebar || !sidebar.classList.contains('is-collapsed')) return;
        const text = target.getAttribute('data-tooltip') || target.getAttribute('title');
        if (!text) return;

        // Amankan title asli agar tooltip browser bawaan tidak bertumpuk
        if (target.hasAttribute('title')) {
            target.dataset.originalTitle = target.getAttribute('title');
            target.removeAttribute('title');
        }

        tooltipEl.textContent = text;
        const rect = target.getBoundingClientRect();
        const top = rect.top + (rect.height / 2);
        const left = rect.right + 10;

        tooltipEl.style.top = `${top}px`;
        tooltipEl.style.left = `${left}px`;
        tooltipEl.classList.add('is-visible');
    };

    const hideTooltip = (target) => {
        if (target && target.dataset && target.dataset.originalTitle) {
            target.setAttribute('title', target.dataset.originalTitle);
            delete target.dataset.originalTitle;
        }
        if (tooltipEl) {
            tooltipEl.classList.remove('is-visible');
        }
    };

    sidebar.addEventListener('mouseover', (e) => {
        const item = e.target.closest('.has-tooltip, [data-tooltip]');
        if (item && sidebar.contains(item)) {
            showTooltip(item);
        }
    });

    sidebar.addEventListener('mouseout', (e) => {
        const item = e.target.closest('.has-tooltip, [data-tooltip]');
        if (item) {
            hideTooltip(item);
        }
    });

    // Sembunyikan tooltip seketika saat navigasi sidebar digulir vertikal
    sidebar.addEventListener('scroll', () => hideTooltip(), { passive: true, capture: true });
};
