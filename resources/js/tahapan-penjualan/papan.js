// Pengendali interaktivitas navigasi tab dan pemindahan tahapan penjualan (CS-04)
export const initKanbanBoard = () => {
    const boardWrapper = document.querySelector('.kanban-board-wrapper');
    if (!boardWrapper) return;

    const moveUrlTemplate = boardWrapper.getAttribute('data-move-url');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const modalAlasanKalah = document.getElementById('modal-alasan-kalah');
    const formAlasanKalah = document.getElementById('form-alasan-kalah');
    const inputTahapId = document.getElementById('modal-alasan-kalah-tahap-id');
    const inputItemId = document.getElementById('modal-alasan-kalah-item-id');
    const labelProspekNama = document.getElementById('modal-alasan-kalah-prospek-nama');
    const errorAlasanKalah = document.getElementById('error-alasan-kalah');

    let draggedCard = null;
    let sourceStageId = null;

    // Helper membuka modal
    const openModal = (modalEl) => {
        if (!modalEl) return;
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    // Helper menutup modal
    const closeModal = (modalEl) => {
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    // Perbarui counter prospek pada tab button dan ringkasan panel
    const updateStageCounters = () => {
        document.querySelectorAll('.stage-tab-panel').forEach((panel) => {
            const stageId = panel.getAttribute('data-stage-id');
            const dropzone = panel.querySelector('.kanban-dropzone');
            const countEl = panel.querySelector('.stage-panel-count');
            const tabBtn = document.querySelector(`.stage-tab-btn[data-stage-id="${stageId}"]`);
            const tabCounter = tabBtn?.querySelector('.stage-counter');

            if (dropzone) {
                const count = dropzone.querySelectorAll('.kanban-card').length;
                if (countEl) countEl.textContent = count;
                if (tabCounter) tabCounter.textContent = count;

                const placeholder = dropzone.querySelector('.kanban-empty-placeholder');
                if (count === 0 && !placeholder) {
                    const name = panel.getAttribute('data-stage-name') || '';
                    dropzone.insertAdjacentHTML('beforeend', `<div class="kanban-empty-placeholder md:col-span-2 xl:col-span-3 py-10 px-4 bg-white border border-dashed border-slate-200 rounded-2xl text-center"><p class="text-xs font-semibold text-slate-700">Belum ada prospek pada tahap ${name}</p></div>`);
                } else if (count > 0 && placeholder) {
                    placeholder.remove();
                }
            }
        });
    };

    // Buka modal alasan kalah
    const triggerLossReasonModal = (itemId, targetStageId, prospectName) => {
        if (inputItemId) inputItemId.value = itemId;
        if (inputTahapId) inputTahapId.value = targetStageId;
        if (labelProspekNama) labelProspekNama.textContent = prospectName;
        if (errorAlasanKalah) errorAlasanKalah.classList.add('hidden');
        openModal(modalAlasanKalah);
    };

    // Eksekusi pemindahan prospek via fetch AJAX
    const executeMove = async (itemId, targetStageId, extraData = {}) => {
        const url = moveUrlTemplate.replace(':itemId', itemId);
        const cardEl = document.querySelector(`.kanban-card[data-item-id="${itemId}"]`);
        const originalDropzone = cardEl?.closest('.kanban-dropzone');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ tahapan_id: targetStageId, ...extraData }),
            });

            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Gagal memindahkan.');

            const targetDropzone = document.querySelector(`.kanban-dropzone[data-stage-id="${targetStageId}"]`);
            if (cardEl && targetDropzone) {
                cardEl.setAttribute('data-current-stage-id', targetStageId);
                targetDropzone.appendChild(cardEl);
                updateStageCounters();
            }

            if (extraData.kategori_alasan_kalah) window.location.reload();
        } catch (err) {
            alert('Perpindahan gagal: ' + err.message);
            if (cardEl && originalDropzone) {
                originalDropzone.appendChild(cardEl);
                updateStageCounters();
            }
        }
    };

    // Berpindah tab yang aktif
    const activateTab = (stageId) => {
        document.querySelectorAll('.stage-tab-btn').forEach((btn) => {
            const active = btn.getAttribute('data-stage-id') === stageId;
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            btn.className = `stage-tab-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all shrink-0 cursor-pointer select-none ${active ? 'bg-[#1D2F8C] text-white shadow-2xs is-active' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'}`;
            const dot = btn.querySelector('.tab-indicator-dot');
            if (dot) dot.className = `tab-indicator-dot w-2 h-2 rounded-full ${active ? 'bg-white' : 'bg-[#1D2F8C]'} shrink-0`;
            const cnt = btn.querySelector('.stage-counter');
            if (cnt) cnt.className = `stage-counter inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full text-[11px] font-bold ${active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'}`;
        });

        document.querySelectorAll('.stage-tab-panel').forEach((panel) => {
            const isTarget = panel.getAttribute('data-stage-id') === stageId;
            panel.classList.toggle('block', isTarget);
            panel.classList.toggle('hidden', !isTarget);
        });
    };

    // Pasang listener pada tombol tab
    document.querySelectorAll('.stage-tab-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const stageId = btn.getAttribute('data-stage-id');
            activateTab(stageId);
        });

        // Tab sebagai target pelepasan drag and drop
        btn.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            btn.classList.add('ring-2', 'ring-blue-400');
        });

        btn.addEventListener('dragleave', () => {
            btn.classList.remove('ring-2', 'ring-blue-400');
        });

        btn.addEventListener('drop', (e) => {
            e.preventDefault();
            btn.classList.remove('ring-2', 'ring-blue-400');
            if (!draggedCard) return;

            const itemId = draggedCard.getAttribute('data-item-id');
            const itemName = draggedCard.getAttribute('data-item-name');
            const targetStageId = btn.getAttribute('data-stage-id');
            const requiresLoss = btn.getAttribute('data-requires-loss') === '1';

            if (targetStageId === sourceStageId) return;

            if (requiresLoss) {
                triggerLossReasonModal(itemId, targetStageId, itemName);
                return;
            }

            executeMove(itemId, targetStageId);
        });
    });

    // Inisialisasi kartu yang dapat ditarik
    document.querySelectorAll('.kanban-card').forEach((card) => {
        card.addEventListener('dragstart', (e) => {
            draggedCard = card;
            sourceStageId = card.getAttribute('data-current-stage-id');
            card.classList.add('opacity-50', 'scale-95', 'ring-2', 'ring-[#1D2F8C]');
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', card.getAttribute('data-item-id'));
        });

        card.addEventListener('dragend', () => {
            card.classList.remove('opacity-50', 'scale-95', 'ring-2', 'ring-[#1D2F8C]');
            draggedCard = null;
            sourceStageId = null;
        });
    });

    // Tombol alternatif pemindahan tahap untuk aksesibilitas
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-move-stage-accessible');
        if (!btn) return;

        const itemId = btn.getAttribute('data-item-id');
        const itemName = btn.getAttribute('data-item-name');
        const targetStageId = btn.getAttribute('data-target-stage-id');
        const requiresLoss = btn.getAttribute('data-requires-loss') === '1';

        const details = btn.closest('details');
        if (details) details.removeAttribute('open');

        if (requiresLoss) {
            triggerLossReasonModal(itemId, targetStageId, itemName);
            return;
        }

        executeMove(itemId, targetStageId);
    });

    // Submit handler modal alasan kalah
    if (formAlasanKalah) {
        formAlasanKalah.addEventListener('submit', (e) => {
            e.preventDefault();
            const itemId = inputItemId ? inputItemId.value : '';
            const targetStageId = inputTahapId ? inputTahapId.value : '';
            const selectAlasan = formAlasanKalah.querySelector('input[name="kategori_alasan_kalah"]');
            const catatanEl = document.getElementById('modal-catatan-alasan-kalah');
            const kategori = selectAlasan ? selectAlasan.value.trim() : '';
            const catatan = catatanEl ? catatanEl.value.trim() : '';

            if (!kategori) {
                if (errorAlasanKalah) errorAlasanKalah.classList.remove('hidden');
                return;
            }

            closeModal(modalAlasanKalah);
            executeMove(itemId, targetStageId, {
                kategori_alasan_kalah: kategori,
                catatan_alasan_kalah: catatan,
            });
        });
    }

    // Filter merek & produk: auto-submit saat brand berubah
    const filterBrandInput = document.getElementById('filter-brand-id');
    const filterForm = document.getElementById('form-filter-pipeline');
    if (filterBrandInput && filterForm) {
        filterBrandInput.addEventListener('change', () => {
            const productInput = document.getElementById('filter-product-id');
            if (productInput) productInput.value = '';
            filterForm.submit();
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKanbanBoard);
} else {
    initKanbanBoard();
}
