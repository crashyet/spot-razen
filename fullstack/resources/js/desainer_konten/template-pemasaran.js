import initBlockEditor from './block-editor.js';
import initCountdownTickers from './block-ticker.js';

// Pengendali interaksi modul template pemasaran, tab modal, dan pratinjau responsif
export const initTemplatePemasaran = () => {
    // 1. Pengendali Navigasi Tab dalam Modal Form Template
    document.addEventListener('click', (e) => {
        const tabBtn = e.target.closest('[data-template-tab]');
        if (!tabBtn) return;

        const targetTab = tabBtn.dataset.templateTab;
        const formContainer = tabBtn.closest('.template-modal-form');
        if (!formContainer) return;

        formContainer.querySelectorAll('[data-template-tab]').forEach((btn) => {
            btn.classList.remove('border-[#1D2F8C]', 'text-[#1D2F8C]', 'bg-[#EAF0FF]', 'font-bold');
            btn.classList.add('border-transparent', 'text-[#64748B]', 'hover:text-[#0F172A]');
        });

        tabBtn.classList.remove('border-transparent', 'text-[#64748B]', 'hover:text-[#0F172A]');
        tabBtn.classList.add('border-[#1D2F8C]', 'text-[#1D2F8C]', 'bg-[#EAF0FF]', 'font-bold');

        formContainer.querySelectorAll('.template-tab-panel').forEach((panel) => {
            panel.classList.add('hidden');
        });

        const activePanel = formContainer.querySelector(`.template-tab-panel[data-tab-name="${targetTab}"]`);
        if (activePanel) {
            activePanel.classList.remove('hidden');
        }
    });

    // 2. Inisialisasi Editor Visual Blok
    initBlockEditor();

    // 3. Inisialisasi Ticker Jam Hitung Mundur
    initCountdownTickers();

    // 4. Pengendali Pratinjau Desktop / Ponsel Responsif
    const btnDesktop = document.getElementById('btn-preview-desktop');
    const btnMobile = document.getElementById('btn-preview-mobile');
    const frame = document.getElementById('preview-frame');

    if (btnDesktop && btnMobile && frame) {
        btnDesktop.addEventListener('click', () => {
            frame.classList.remove('w-[375px]', 'shadow-2xl', 'rounded-3xl', 'border-8', 'border-slate-800');
            frame.classList.add('w-full', 'max-w-4xl');

            btnDesktop.className = 'px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer bg-white text-[#1D2F8C] shadow-xs font-bold';
            btnMobile.className = 'px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer text-[#64748B] hover:text-[#0F172A] font-medium';
        });

        btnMobile.addEventListener('click', () => {
            frame.classList.remove('w-full', 'max-w-4xl');
            frame.classList.add('w-[375px]', 'shadow-2xl', 'rounded-3xl', 'border-8', 'border-slate-800');

            btnMobile.className = 'px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer bg-white text-[#1D2F8C] shadow-xs font-bold';
            btnDesktop.className = 'px-3 py-1.5 rounded-md text-xs transition-colors cursor-pointer text-[#64748B] hover:text-[#0F172A] font-medium';
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTemplatePemasaran);
} else {
    initTemplatePemasaran();
}

export default initTemplatePemasaran;
