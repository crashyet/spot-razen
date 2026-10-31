// Pengendali interaksi modal template pemasaran, tab navigasi, dan builder susunan blok interaktif
export const initTemplatePemasaran = () => {
    // Tipe blok dengan nama Bahasa Indonesia natural tanpa kode teknis
    const tipeBlokMap = {
        'hero': 'Sorotan Utama',
        'manfaat': 'Manfaat Produk',
        'galeri': 'Galeri',
        'testimoni': 'Testimoni',
        'harga': 'Daftar Harga',
        'faq': 'Tanya Jawab',
        'hitung_mundur': 'Hitung Mundur',
        'cta': 'Tombol Ajakan'
    };

    // 1. Pengendali Tab dalam Modal Form Template
    document.addEventListener('click', (e) => {
        const tabBtn = e.target.closest('[data-template-tab]');
        if (!tabBtn) return;

        const targetTab = tabBtn.dataset.templateTab;
        const formContainer = tabBtn.closest('.template-modal-form');
        if (!formContainer) return;

        // Perbarui gaya tombol tab
        formContainer.querySelectorAll('[data-template-tab]').forEach((btn) => {
            btn.classList.remove('border-[#1D2F8C]', 'text-[#1D2F8C]', 'bg-[#EAF0FF]', 'font-bold');
            btn.classList.add('border-transparent', 'text-[#64748B]', 'hover:text-[#0F172A]');
        });

        tabBtn.classList.remove('border-transparent', 'text-[#64748B]', 'hover:text-[#0F172A]');
        tabBtn.classList.add('border-[#1D2F8C]', 'text-[#1D2F8C]', 'bg-[#EAF0FF]', 'font-bold');

        // Buka panel tab yang bersesuaian
        formContainer.querySelectorAll('.template-tab-panel').forEach((panel) => {
            panel.classList.add('hidden');
        });

        const activePanel = formContainer.querySelector(`.template-tab-panel[data-tab-name="${targetTab}"]`);
        if (activePanel) {
            activePanel.classList.remove('hidden');
        }
    });

    // Perbarui judul kartu blok sesuai urutan dan jenis tanpa simbol #
    const updateBlockCardsUI = (container) => {
        const cards = container.querySelectorAll('.blok-item-card');
        cards.forEach((card, idx) => {
            const inputType = card.querySelector('input[name*="[tipe]"]');
            const typeVal = inputType ? inputType.value : 'hero';
            const typeLabel = tipeBlokMap[typeVal] || 'Bagian Konten';
            const labelEl = card.querySelector('.blok-item-label');
            if (labelEl) {
                labelEl.textContent = `Bagian ${idx + 1}: ${typeLabel}`;
            }

            // Perbarui index name atribut form agar berurutan
            card.querySelectorAll('input, textarea, select').forEach((field) => {
                const name = field.getAttribute('name');
                if (name && name.includes('susunan_blok[')) {
                    field.setAttribute('name', name.replace(/susunan_blok\[\d+\]/, `susunan_blok[${idx}]`));
                }
            });
        });
    };

    // 2. Tambah Blok Baru
    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('[data-action="tambah-blok"]');
        if (!addBtn) return;

        const container = addBtn.closest('.susunan-blok-container').querySelector('.blok-items-list');
        if (!container) return;

        const newIndex = container.querySelectorAll('.blok-item-card').length;
        const newCardHtml = `
            <div class="blok-item-card bg-white p-3.5 rounded-xl border border-[#E2E8F0] shadow-xs space-y-2.5 transition-all">
                <div class="flex items-center justify-between border-b border-[#F1F5F9] pb-2">
                    <span class="blok-item-label text-xs font-bold text-[#1D2F8C]">
                        Bagian ${newIndex + 1}: Sorotan Utama
                    </span>
                    <div class="flex items-center gap-1">
                        <button type="button" data-action="pindah-blok-atas" class="p-1 rounded text-[#64748B] hover:text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors" title="Pindah ke Atas">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                        </button>
                        <button type="button" data-action="pindah-blok-bawah" class="p-1 rounded text-[#64748B] hover:text-[#1D2F8C] hover:bg-[#EAF0FF] transition-colors" title="Pindah ke Bawah">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <button type="button" data-action="hapus-blok" class="p-1 rounded text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors ml-1" title="Hapus Bagian Ini">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Jenis Bagian</label>
                        <div class="custom-select-container relative w-full" id="cs-new-${newIndex}">
                            <input type="hidden" name="susunan_blok[${newIndex}][tipe]" value="hero" class="custom-select-input blok-type-input">
                            <button type="button" class="custom-select-trigger w-full flex items-center justify-between gap-2 px-3 py-1.5 text-xs bg-white border border-[#E2E8F0] rounded-lg text-[#0F172A] hover:border-[#1D2F8C] focus:outline-none focus:ring-2 focus:ring-[#1D2F8C] transition-all text-left cursor-pointer" aria-haspopup="listbox" aria-expanded="false">
                                <span class="custom-select-display-text truncate text-[#0F172A] font-medium">Sorotan Utama</span>
                                <svg class="custom-select-chevron w-3.5 h-3.5 text-[#64748B] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="custom-select-dropdown hidden absolute left-0 right-0 z-50 mt-1 bg-white border border-[#E2E8F0] rounded-xl shadow-lg max-h-48 overflow-y-auto p-1 space-y-0.5 focus:outline-none" role="listbox">
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] bg-[#EAF0FF] text-[#1D2F8C] font-semibold flex items-center justify-between" role="option" data-value="hero" aria-selected="true"><span>Sorotan Utama</span><svg class="w-3.5 h-3.5 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="manfaat" aria-selected="false"><span>Manfaat Produk</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="galeri" aria-selected="false"><span>Galeri</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="testimoni" aria-selected="false"><span>Testimoni</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="harga" aria-selected="false"><span>Daftar Harga</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="faq" aria-selected="false"><span>Tanya Jawab</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="hitung_mundur" aria-selected="false"><span>Hitung Mundur</span></div>
                                <div class="custom-select-item px-2.5 py-1.5 rounded-lg text-xs cursor-pointer hover:bg-[#EAF0FF] hover:text-[#1D2F8C] text-[#0F172A] flex items-center justify-between" role="option" data-value="cta" aria-selected="false"><span>Tombol Ajakan</span></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Judul Bagian</label>
                        <input type="text" name="susunan_blok[${newIndex}][judul]" placeholder="Judul bagian..." class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Deskripsi Singkat</label>
                        <input type="text" name="susunan_blok[${newIndex}][konten]" placeholder="Ringkasan isi bagian..." class="w-full text-xs rounded-lg border border-[#E2E8F0] px-2.5 py-1.5 text-[#0F172A] focus:border-[#1D2F8C] focus:outline-none">
                    </div>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', newCardHtml);
        updateBlockCardsUI(container);
    });

    // 3. Hapus Blok
    document.addEventListener('click', (e) => {
        const delBtn = e.target.closest('[data-action="hapus-blok"]');
        if (!delBtn) return;

        const card = delBtn.closest('.blok-item-card');
        const container = card.closest('.blok-items-list');
        if (card && container) {
            // Minimal satu blok harus dipertahankan
            if (container.querySelectorAll('.blok-item-card').length <= 1) {
                alert('Minimal satu bagian konten harus dipertahankan dalam susunan template.');
                return;
            }
            card.remove();
            updateBlockCardsUI(container);
        }
    });

    // 4. Pindah Blok ke Atas
    document.addEventListener('click', (e) => {
        const upBtn = e.target.closest('[data-action="pindah-blok-atas"]');
        if (!upBtn) return;

        const card = upBtn.closest('.blok-item-card');
        const container = card.closest('.blok-items-list');
        const prev = card.previousElementSibling;
        if (card && prev && container) {
            container.insertBefore(card, prev);
            updateBlockCardsUI(container);
        }
    });

    // 5. Pindah Blok ke Bawah
    document.addEventListener('click', (e) => {
        const downBtn = e.target.closest('[data-action="pindah-blok-bawah"]');
        if (!downBtn) return;

        const card = downBtn.closest('.blok-item-card');
        const container = card.closest('.blok-items-list');
        const next = card.nextElementSibling;
        if (card && next && container) {
            container.insertBefore(next, card);
            updateBlockCardsUI(container);
        }
    });

    // 6. Tangani perubahan jenis blok pada input tersembunyi
    document.addEventListener('change', (e) => {
        if (e.target.matches('input[name*="[tipe]"]')) {
            const container = e.target.closest('.blok-items-list');
            if (container) {
                updateBlockCardsUI(container);
            }
        }
    });

    // 7. Pengendali Pratinjau Desktop / Ponsel Responsif (U11)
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
