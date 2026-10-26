// Pengendali sidebar navigasi untuk mode desktop collapse dan drawer mobile
export const initSidebar = () => {
    const sidebar = document.getElementById('dashboard-sidebar');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    const mobileOpenBtn = document.getElementById('mobile-sidebar-open');
    const sidebarCloseBtn = document.getElementById('sidebar-close-btn');
    const sidebarLogoOpenBtn = document.getElementById('sidebar-logo-open-btn');

    if (!sidebar) return;

    let isMobileDrawerOpen = false;

    // Buka sidebar pada mode desktop
    const expandDesktopSidebar = () => {
        sidebar.classList.remove('is-collapsed');
        localStorage.setItem('smart_service_sidebar_collapsed', 'false');
        if (sidebarCloseBtn) {
            sidebarCloseBtn.setAttribute('aria-expanded', 'true');
        }
    };

    // Kecilkan sidebar pada mode desktop
    const collapseDesktopSidebar = () => {
        sidebar.classList.add('is-collapsed');
        localStorage.setItem('smart_service_sidebar_collapsed', 'true');
        if (sidebarLogoOpenBtn) {
            sidebarLogoOpenBtn.setAttribute('aria-expanded', 'false');
        }
    };

    // Inisialisasi preferensi sidebar desktop dari localStorage
    const initDesktopSidebar = () => {
        if (window.innerWidth >= 1024) {
            const isSavedCollapsed = localStorage.getItem('smart_service_sidebar_collapsed') === 'true';
            if (isSavedCollapsed) {
                collapseDesktopSidebar();
            } else {
                expandDesktopSidebar();
            }
        }
    };

    // Buka drawer sidebar pada mobile
    const openMobileDrawer = () => {
        if (!backdrop) return;
        isMobileDrawerOpen = true;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        void backdrop.offsetWidth; // Reflow untuk memicu transisi opacity
        backdrop.classList.remove('opacity-0');

        if (mobileOpenBtn) mobileOpenBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');

        if (sidebarCloseBtn) {
            sidebarCloseBtn.focus();
        }
    };

    // Tutup drawer sidebar pada mobile
    const closeMobileDrawer = () => {
        if (!isMobileDrawerOpen || !backdrop) return;
        isMobileDrawerOpen = false;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('opacity-0');

        setTimeout(() => {
            if (!isMobileDrawerOpen) {
                backdrop.classList.add('hidden');
            }
        }, 200);

        if (mobileOpenBtn) {
            mobileOpenBtn.setAttribute('aria-expanded', 'false');
            mobileOpenBtn.focus();
        }
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    // Handler tombol penutup: kecilkan sidebar desktop atau tutup drawer mobile
    if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (window.innerWidth >= 1024) {
                collapseDesktopSidebar();
                if (sidebarLogoOpenBtn) {
                    sidebarLogoOpenBtn.focus();
                }
            } else {
                closeMobileDrawer();
            }
        });
    }

    // Handler tombol logo: buka kembali sidebar pada desktop
    if (sidebarLogoOpenBtn) {
        sidebarLogoOpenBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (window.innerWidth >= 1024) {
                expandDesktopSidebar();
                if (sidebarCloseBtn) {
                    sidebarCloseBtn.focus();
                }
            }
        });
    }

    // Handler tombol pembuka drawer mobile di header konten
    if (mobileOpenBtn) {
        mobileOpenBtn.addEventListener('click', () => {
            if (isMobileDrawerOpen) {
                closeMobileDrawer();
            } else {
                openMobileDrawer();
            }
        });
    }

    // Tutup drawer saat klik backdrop
    if (backdrop) {
        backdrop.addEventListener('click', closeMobileDrawer);
    }

    // Jalankan inisialisasi awal desktop
    initDesktopSidebar();

    // Tangani perubahan ukuran layar (responsive resize)
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            if (isMobileDrawerOpen) {
                closeMobileDrawer();
            }
            initDesktopSidebar();
        } else {
            sidebar.classList.remove('is-collapsed');
        }
    });

    // Tangani tombol Escape untuk menutup drawer pada mobile
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isMobileDrawerOpen) {
            closeMobileDrawer();
        }
    });
};
