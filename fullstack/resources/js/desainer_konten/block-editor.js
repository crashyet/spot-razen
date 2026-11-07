import initBlockDragDrop from './block-drag-drop.js';

// Pengendali manipulasi kartu susunan blok dalam modal template
export const initBlockEditor = () => {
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

    // Sinkronisasi nomor urut dan indeks nama atribut formulir
    const updateBlockCardsUI = (container) => {
        if (!container) return;
        const cards = container.querySelectorAll('.blok-item-card');
        cards.forEach((card, idx) => {
            const inputType = card.querySelector('input[name*="[tipe]"]');
            const typeVal = inputType ? inputType.value : 'hero';
            const typeLabel = tipeBlokMap[typeVal] || 'Bagian Konten';

            const labelEl = card.querySelector('.blok-item-label');
            if (labelEl) {
                labelEl.textContent = `Bagian ${idx + 1}: ${typeLabel}`;
            }

            // Perbarui seluruh indeks name input agar berurutan sesuai posisi DOM
            card.querySelectorAll('input, textarea, select').forEach((field) => {
                const name = field.getAttribute('name');
                if (name && name.includes('susunan_blok[')) {
                    field.setAttribute('name', name.replace(/susunan_blok\[\d+\]/, `susunan_blok[${idx}]`));
                }
            });

            // Sinkronkan panel input khusus tipe aktif
            const fieldsContainer = card.querySelector('.block-type-fields');
            if (fieldsContainer) {
                fieldsContainer.querySelectorAll('[class*="fields-"]').forEach((panel) => {
                    if (panel.classList.contains(`fields-${typeVal}`)) {
                        panel.classList.remove('hidden');
                    } else {
                        panel.classList.add('hidden');
                    }
                });
            }
        });
    };

    // 1. Inisialisasi Seret dan Lepas (Drag-and-Drop)
    initBlockDragDrop((container) => {
        updateBlockCardsUI(container);
    });

    // 2. Tambah Blok Baru
    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('[data-action="tambah-blok"]');
        if (!addBtn) return;

        const container = addBtn.closest('.susunan-blok-container')?.querySelector('.blok-items-list');
        if (!container) return;

        const cards = container.querySelectorAll('.blok-item-card');
        const newIndex = cards.length;
        const newBlockId = `blok_${newIndex}_${Date.now().toString(36)}`;

        // Ambil elemen kartu pertama sebagai cetak biru kloning
        const blueprint = cards[0];
        if (!blueprint) return;

        const clone = blueprint.cloneNode(true);
        clone.dataset.blockId = newBlockId;

        // Reset nilai input pada kartu baru
        const idInput = clone.querySelector('.block-id-input');
        if (idInput) idInput.value = newBlockId;

        const titleInput = clone.querySelector('input[name*="[judul]"]');
        if (titleInput) titleInput.value = '';

        const descInput = clone.querySelector('input[name*="[konten]"]');
        if (descInput) descInput.value = '';

        const textareas = clone.querySelectorAll('textarea');
        textareas.forEach((ta) => { ta.value = ''; });

        container.appendChild(clone);
        updateBlockCardsUI(container);
    });

    // 3. Duplikat Blok Tertentu
    document.addEventListener('click', (e) => {
        const dupBtn = e.target.closest('[data-action="duplikat-blok"]');
        if (!dupBtn) return;

        const card = dupBtn.closest('.blok-item-card');
        const container = card?.closest('.blok-items-list');
        if (!card || !container) return;

        const clone = card.cloneNode(true);
        const newBlockId = `blok_${Date.now().toString(36)}`;
        clone.dataset.blockId = newBlockId;

        const idInput = clone.querySelector('.block-id-input');
        if (idInput) idInput.value = newBlockId;

        card.after(clone);
        updateBlockCardsUI(container);
    });

    // 4. Hapus Blok
    document.addEventListener('click', (e) => {
        const delBtn = e.target.closest('[data-action="hapus-blok"]');
        if (!delBtn) return;

        const card = delBtn.closest('.blok-item-card');
        const container = card?.closest('.blok-items-list');
        if (!card || !container) return;

        if (container.querySelectorAll('.blok-item-card').length <= 1) {
            alert('Minimal satu bagian konten harus dipertahankan dalam susunan template.');
            return;
        }

        card.remove();
        updateBlockCardsUI(container);
    });

    // 5. Pindah Posisi ke Atas (Aksesibilitas Alternatif)
    document.addEventListener('click', (e) => {
        const upBtn = e.target.closest('[data-action="pindah-blok-atas"]');
        if (!upBtn) return;

        const card = upBtn.closest('.blok-item-card');
        const container = card?.closest('.blok-items-list');
        const prev = card?.previousElementSibling;
        if (card && prev && container) {
            container.insertBefore(card, prev);
            updateBlockCardsUI(container);
        }
    });

    // 6. Pindah Posisi ke Bawah (Aksesibilitas Alternatif)
    document.addEventListener('click', (e) => {
        const downBtn = e.target.closest('[data-action="pindah-blok-bawah"]');
        if (!downBtn) return;

        const card = downBtn.closest('.blok-item-card');
        const container = card?.closest('.blok-items-list');
        const next = card?.nextElementSibling;
        if (card && next && container) {
            container.insertBefore(next, card);
            updateBlockCardsUI(container);
        }
    });

    // 7. Pengendali Perubahan Pilihan Tipe Blok
    document.addEventListener('change', (e) => {
        if (e.target.matches('input[name*="[tipe]"]')) {
            const container = e.target.closest('.blok-items-list');
            if (container) {
                updateBlockCardsUI(container);
            }
        }
    });
};

export default initBlockEditor;

