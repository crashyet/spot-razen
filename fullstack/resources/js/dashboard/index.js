import { initSidebar } from './sidebar.js';
import { initSidebarAccordion } from './accordion.js';
import { initProfilePopover } from './profile.js';
import { initRealtimeDate } from './realtime-date.js';
import { initModalController } from './modal.js';
import { initFloatingTooltip } from './tooltip.js';

// Inisialisasi seluruh interaktivitas dashboard secara modular
const initDashboard = () => {
    initSidebar();
    initSidebarAccordion();
    initProfilePopover();
    initRealtimeDate();
    initModalController();
    initFloatingTooltip();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDashboard);
} else {
    initDashboard();
}
