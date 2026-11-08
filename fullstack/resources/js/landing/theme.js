// Modul pengalih tema (Light / Dark Mode) persisten dengan localStorage & cookie
export function initThemeToggle() {
    const themeBtn = document.getElementById('btn-theme-toggle');
    if (!themeBtn) return;

    const labelDark = themeBtn.getAttribute('data-label-dark') || 'Beralih ke Mode Gelap';
    const labelLight = themeBtn.getAttribute('data-label-light') || 'Beralih ke Mode Terang';

    const updateThemeState = (isDark) => {
        if (isDark) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
            document.cookie = 'theme=dark;path=/;max-age=31536000;SameSite=Lax';
            themeBtn.setAttribute('aria-label', labelLight);
            themeBtn.setAttribute('title', labelLight);
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
            document.cookie = 'theme=light;path=/;max-age=31536000;SameSite=Lax';
            themeBtn.setAttribute('aria-label', labelDark);
            themeBtn.setAttribute('title', labelDark);
        }

        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
    };

    // Sinkronisasi status tombol saat pertama kali dimuat
    const currentIsDark = document.documentElement.classList.contains('dark');
    themeBtn.setAttribute('aria-label', currentIsDark ? labelLight : labelDark);
    themeBtn.setAttribute('title', currentIsDark ? labelLight : labelDark);

    // Event listener toggle saat tombol diklik
    themeBtn.addEventListener('click', (e) => {
        e.preventDefault();
        const willBeDark = !document.documentElement.classList.contains('dark');
        updateThemeState(willBeDark);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initThemeToggle);
} else {
    initThemeToggle();
}

