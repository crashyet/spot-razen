// Pengendali universal dropdown kustom Smart Service dengan penyesuaian lebar otomatis & aksesibilitas keyboard
export const initCustomSelect = () => {
    let activeDropdown = null;

    const closeDropdown = (container) => {
        if (!container) return;
        const trigger = container.querySelector('.custom-select-trigger');
        const dropdown = container.querySelector('.custom-select-dropdown');
        const chevron = container.querySelector('.custom-select-chevron');

        if (dropdown) {
            dropdown.classList.add('hidden');
            dropdown.classList.remove('right-0', 'left-auto');
            dropdown.classList.add('left-0');
            dropdown.style.left = '';
            dropdown.style.right = '';
            dropdown.style.maxWidth = '';
        }
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
        if (activeDropdown === container) activeDropdown = null;
    };

    const openDropdown = (container) => {
        if (container.dataset.disabled === 'true') return;
        if (activeDropdown && activeDropdown !== container) closeDropdown(activeDropdown);

        const trigger = container.querySelector('.custom-select-trigger');
        const dropdown = container.querySelector('.custom-select-dropdown');
        const chevron = container.querySelector('.custom-select-chevron');
        if (!dropdown || !trigger) return;

        // Reset class dan style penyesuaian posisi horizontal & vertikal sebelumnya
        dropdown.classList.remove('right-0', 'left-auto', 'top-full', 'bottom-full', 'mt-1', 'mb-1');
        dropdown.classList.add('left-0');
        dropdown.style.left = '';
        dropdown.style.right = '';
        dropdown.style.maxWidth = '';

        // Deteksi posisi vertikal viewport untuk mencegah overflow bawah
        const rect = trigger.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 240 && rect.top > 240) {
            dropdown.classList.add('bottom-full', 'mb-1');
        } else {
            dropdown.classList.add('top-full', 'mt-1');
        }

        dropdown.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');
        if (chevron) chevron.classList.add('rotate-180');
        activeDropdown = container;

        // Deteksi tabrakan horizontal dengan tepi kanan viewport (smart auto-placement)
        const dropdownRect = dropdown.getBoundingClientRect();
        const viewportWidth = window.innerWidth;

        if (dropdownRect.right > viewportWidth - 16) {
            // Sejajarkan ke tepi kanan pemicu jika melebihi batas kanan layar
            dropdown.classList.remove('left-0');
            dropdown.classList.add('right-0', 'left-auto');

            const adjustedRect = dropdown.getBoundingClientRect();
            // Jika setelah sejajar kanan justru menembus tepi kiri layar
            if (adjustedRect.left < 16) {
                dropdown.classList.remove('right-0', 'left-auto');
                const offsetLeft = rect.left;
                dropdown.style.left = `${Math.max(16 - offsetLeft, -offsetLeft + 16)}px`;
                dropdown.style.maxWidth = `${viewportWidth - 32}px`;
            }
        }

        // Fokuskan item yang sedang terpilih atau item pertama
        const selectedItem = dropdown.querySelector('.custom-select-item[aria-selected="true"]') || dropdown.querySelector('.custom-select-item');
        if (selectedItem) selectedItem.focus();
    };

    const selectItem = (container, item) => {
        const value = item.dataset.value;
        const textSpan = item.querySelector('.custom-select-item-text');
        const text = textSpan ? textSpan.textContent.trim() : (item.querySelector('span:not(.custom-select-check-slot)') ? item.querySelector('span:not(.custom-select-check-slot)').textContent.trim() : item.textContent.trim());
        const input = container.querySelector('.custom-select-input');
        const displayText = container.querySelector('.custom-select-display-text');
        const trigger = container.querySelector('.custom-select-trigger');

        if (input) {
            const oldValue = input.value;
            input.value = value;
            if (oldValue !== value) input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (displayText) {
            displayText.textContent = text;
            if (value === '') {
                displayText.classList.remove('text-[#0F172A]', 'font-medium');
                displayText.classList.add('text-[#94A3B8]');
            } else {
                displayText.classList.add('text-[#0F172A]', 'font-medium');
                displayText.classList.remove('text-[#94A3B8]');
            }
        }

        if (trigger) {
            trigger.setAttribute('title', text);
            trigger.setAttribute('aria-label', text);
        }

        // Perbarui atribut aria-selected dan indikator centang di slot kiri
        container.querySelectorAll('.custom-select-item').forEach((el) => {
            el.setAttribute('aria-selected', 'false');
            el.classList.remove('bg-[#EAF0FF]', 'bg-slate-100', 'text-[#1D2F8C]', 'font-semibold');
            el.classList.add(el.dataset.value === '' ? 'text-[#94A3B8]' : 'text-[#0F172A]');
            const checkSlot = el.querySelector('.custom-select-check-slot');
            if (checkSlot) checkSlot.innerHTML = '';
        });

        item.setAttribute('aria-selected', 'true');
        if (value === '') {
            item.classList.remove('text-[#0F172A]');
            item.classList.add('bg-slate-100', 'text-[#94A3B8]', 'font-medium');
            const activeCheckSlot = item.querySelector('.custom-select-check-slot');
            if (activeCheckSlot) {
                activeCheckSlot.innerHTML = '<svg class="w-4 h-4 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            }
        } else {
            item.classList.remove('text-[#0F172A]', 'text-[#94A3B8]');
            item.classList.add('bg-[#EAF0FF]', 'text-[#1D2F8C]', 'font-semibold');
            const activeCheckSlot = item.querySelector('.custom-select-check-slot');
            if (activeCheckSlot) {
                activeCheckSlot.innerHTML = '<svg class="w-4 h-4 text-[#1D2F8C]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            }
        }

        closeDropdown(container);
        if (trigger) trigger.focus();
    };

    // Sinkronisasi status visual seluruh custom select di halaman
    const syncAllCustomSelects = () => {
        document.querySelectorAll('.custom-select-container').forEach((container) => {
            const input = container.querySelector('.custom-select-input');
            const displayText = container.querySelector('.custom-select-display-text');
            const trigger = container.querySelector('.custom-select-trigger');
            if (!input || !displayText) return;

            const val = input.value;
            const text = displayText.textContent.trim();
            if (val === '') {
                displayText.classList.remove('text-[#0F172A]', 'font-medium');
                displayText.classList.add('text-[#94A3B8]');
            } else {
                displayText.classList.add('text-[#0F172A]', 'font-medium');
                displayText.classList.remove('text-[#94A3B8]');
            }
            if (trigger && text) trigger.setAttribute('title', text);
        });
    };

    // Sinkronisasi warna teks untuk seluruh native select di dashboard
    const syncAllNativeSelects = () => {
        document.querySelectorAll('select').forEach((sel) => {
            const updateNative = () => {
                sel.style.color = (sel.value === '' || sel.value === null) ? '#94A3B8' : '#0F172A';
            };
            updateNative();
            if (!sel.dataset.colorBound) {
                sel.dataset.colorBound = 'true';
                sel.addEventListener('change', updateNative);
            }
        });
    };

    syncAllCustomSelects();
    syncAllNativeSelects();

    // Dukung form reset agar visual dropdown kembali ke placeholder
    document.addEventListener('reset', () => {
        setTimeout(() => {
            syncAllCustomSelects();
            syncAllNativeSelects();
        }, 20);
    });

    // Tutup dropdown jika terjadi resize layar
    window.addEventListener('resize', () => {
        if (activeDropdown) closeDropdown(activeDropdown);
    }, { passive: true });

    // Event delegation untuk pemicu dan opsi dropdown
    document.addEventListener('click', (e) => {
        const trigger = e.target?.closest ? e.target.closest('.custom-select-trigger') : null;
        if (trigger) {
            const container = trigger.closest('.custom-select-container');
            if (container) {
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                if (isOpen) closeDropdown(container);
                else openDropdown(container);
            }
            return;
        }

        const item = e.target?.closest ? e.target.closest('.custom-select-item') : null;
        if (item) {
            const container = item.closest('.custom-select-container');
            if (container) selectItem(container, item);
            return;
        }

        if (activeDropdown && (!e.target?.closest || !e.target.closest('.custom-select-container'))) {
            closeDropdown(activeDropdown);
        }
    });

    // Navigasi keyboard aksesibel dengan roving tabindex dan prioritas fokus aktif
    document.addEventListener('keydown', (e) => {
        if (!activeDropdown) {
            const trigger = (e.target?.closest ? e.target.closest('.custom-select-trigger') : null) || (document.activeElement?.closest ? document.activeElement.closest('.custom-select-trigger') : null);
            if (trigger && (e.key === 'ArrowDown' || e.key === 'ArrowUp' || e.key === 'Enter' || e.key === ' ')) {
                e.preventDefault();
                const container = trigger.closest('.custom-select-container');
                if (container) openDropdown(container);
            }
            return;
        }

        const items = Array.from(activeDropdown.querySelectorAll('.custom-select-item'));
        if (items.length === 0) return;

        let currentActiveIndex = items.indexOf(document.activeElement);
        if (currentActiveIndex === -1) {
            currentActiveIndex = items.findIndex((it) => it.getAttribute('aria-selected') === 'true');
        }
        if (currentActiveIndex === -1) currentActiveIndex = 0;

        if (e.key === 'Escape') {
            e.preventDefault();
            const trigger = activeDropdown.querySelector('.custom-select-trigger');
            closeDropdown(activeDropdown);
            if (trigger) trigger.focus();
            return;
        }

        if (e.key === 'Tab') {
            closeDropdown(activeDropdown);
            return;
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            const nextIdx = (currentActiveIndex + 1) % items.length;
            items[nextIdx].focus();
            items[nextIdx].scrollIntoView({ block: 'nearest' });
            return;
        }

        if (e.key === 'ArrowUp') {
            e.preventDefault();
            const prevIdx = (currentActiveIndex - 1 + items.length) % items.length;
            items[prevIdx].focus();
            items[prevIdx].scrollIntoView({ block: 'nearest' });
            return;
        }

        if (e.key === 'Enter' || e.key === ' ') {
            const focusedItem = document.activeElement?.closest('.custom-select-item');
            if (focusedItem) {
                e.preventDefault();
                selectItem(activeDropdown, focusedItem);
            }
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCustomSelect);
} else {
    initCustomSelect();
}

export default initCustomSelect;
