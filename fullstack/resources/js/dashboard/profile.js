// Pengendali popover profil dan dropdown notifikasi pada header dashboard
export const initProfilePopover = () => {
    const profileBtn = document.getElementById('header-profile-btn');
    const profilePopover = document.getElementById('header-profile-popover');
    const profileContainer = document.getElementById('header-profile-container');

    const notifBtn = document.getElementById('header-notification-btn');
    const notifDropdown = document.getElementById('header-notification-dropdown');
    const notifContainer = document.getElementById('header-notification-container');

    const closeProfile = () => {
        if (profilePopover && !profilePopover.classList.contains('hidden')) {
            profilePopover.classList.add('hidden');
            profileBtn?.setAttribute('aria-expanded', 'false');
        }
    };

    const closeNotif = () => {
        if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
            notifDropdown.classList.add('hidden');
            notifBtn?.setAttribute('aria-expanded', 'false');
        }
    };

    const toggleProfile = () => {
        if (!profilePopover || !profileBtn) return;
        const isOpen = !profilePopover.classList.contains('hidden');
        if (isOpen) {
            closeProfile();
        } else {
            closeNotif();
            profilePopover.classList.remove('hidden');
            profileBtn.setAttribute('aria-expanded', 'true');
        }
    };

    const toggleNotif = () => {
        if (!notifDropdown || !notifBtn) return;
        const isOpen = !notifDropdown.classList.contains('hidden');
        if (isOpen) {
            closeNotif();
        } else {
            closeProfile();
            notifDropdown.classList.remove('hidden');
            notifBtn.setAttribute('aria-expanded', 'true');
        }
    };

    profileBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleProfile();
    });

    notifBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleNotif();
    });

    // Tutup jika klik di luar area popover profil maupun dropdown notifikasi
    document.addEventListener('click', (e) => {
        if (profileContainer && !profileContainer.contains(e.target)) {
            closeProfile();
        }
        if (notifContainer && !notifContainer.contains(e.target)) {
            closeNotif();
        }
    });

    // Tutup via tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (profilePopover && !profilePopover.classList.contains('hidden')) {
                closeProfile();
                profileBtn?.focus();
            }
            if (notifDropdown && !notifDropdown.classList.contains('hidden')) {
                closeNotif();
                notifBtn?.focus();
            }
        }
    });
};
