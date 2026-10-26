// Pengendali popover profil pengguna pada header dashboard
export const initProfilePopover = () => {
    const profileBtn = document.getElementById('header-profile-btn');
    const profilePopover = document.getElementById('header-profile-popover');
    const profileContainer = document.getElementById('header-profile-container');

    if (!profileBtn || !profilePopover) return;

    const toggleProfilePopover = (forceState) => {
        const isHidden = profilePopover.classList.contains('hidden');
        const shouldOpen = typeof forceState === 'boolean' ? forceState : isHidden;

        if (shouldOpen) {
            profilePopover.classList.remove('hidden');
            profileBtn.setAttribute('aria-expanded', 'true');
        } else {
            profilePopover.classList.add('hidden');
            profileBtn.setAttribute('aria-expanded', 'false');
        }
    };

    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleProfilePopover();
    });

    // Tutup jika klik di luar area popover profil
    document.addEventListener('click', (e) => {
        if (profileContainer && !profileContainer.contains(e.target)) {
            toggleProfilePopover(false);
        }
    });

    // Tutup popover profil via tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !profilePopover.classList.contains('hidden')) {
            toggleProfilePopover(false);
            profileBtn.focus();
        }
    });
};
