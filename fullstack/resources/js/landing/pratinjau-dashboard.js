// Pengalih interaktif mode tampilan pratinjau dashboard
function initPratinjauDashboard() {
    const mockup = document.getElementById('mockup-container');
    const buttons = document.querySelectorAll('button[data-mode]');
    if (!mockup || !buttons.length) return;

    const activeClasses = ['bg-[#1D2F8C]', 'text-white', 'shadow-sm'];
    const inactiveClasses = ['bg-white/80', 'hover:bg-white', 'text-slate-700', 'border', 'border-slate-300'];

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const mode = button.getAttribute('data-mode');
            if (!mode) return;

            // Perbarui kelas ukuran mockup
            mockup.classList.remove('mode-desktop', 'mode-tablet', 'mode-mobile');
            mockup.classList.add(`mode-${mode}`);

            // Perbarui status aktif seluruh tombol
            buttons.forEach((btn) => {
                btn.classList.remove(...activeClasses);
                btn.classList.add(...inactiveClasses);
                btn.setAttribute('aria-pressed', 'false');
            });

            button.classList.remove(...inactiveClasses);
            button.classList.add(...activeClasses);
            button.setAttribute('aria-pressed', 'true');
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPratinjauDashboard);
} else {
    initPratinjauDashboard();
}
