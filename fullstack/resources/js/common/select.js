// Pengendali universal dropdown kustom Smart Service dengan aksesibilitas keyboard lengkap
export const initCustomSelect = () => {
    let activeDropdown = null;

    const closeDropdown = (container) => {
        if (!container) return;
        const trigger = container.querySelector('.custom-select-trigger');
        const dropdown = container.querySelector('.custom-select-dropdown');
        const chevron = container.querySelector('.custom-select-chevron');

        if (dropdown) dropdown.classList.add('hidden');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
        if (chevron) chevron.classList.remove('rotate-180');
        if (activeDropdown === container) activeDropdown = null;
    };

    const openDropdown = (container) => {
        if (container.dataset.disabled === 'true') return;
        if (activeDropdown && activeDropdown !== container) {
            closeDropdown(activeDropdown);
        }

        const trigger = container.querySelector('.custom-select-trigger');
        const dropdown = container.querySelector('.custom-select-dropdown');
        const chevron = container.querySelector('.custom-select-chevron');

        if (!dropdown || !trigger) return;

        // Deteksi posisi viewport untuk mencegah overflow bawah
        const rect = trigger.getBoundingClientRect();
        const spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 240 && rect.top > 240) {
            dropdown.classList.remove('top-full', 'mt-1');
            dropdown.classList.add('bottom-full', 'mb-1');
        } else {
            dropdown.classList.remove('bottom-full', 'mb-1');
            dropdown.classList.add('top-full', 'mt-1');
        }

        dropdown.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');
        if (chevron) chevron.classList.add('rotate-180');
        activeDropdown = container;

        // Fokuskan item yang sedang terpilih atau item pertama
        const selectedItem = dropdown.querySelector('.custom-select-item[aria-selected="true"]') || dropdown.querySelector('.custom-select-item');
        if (selectedItem) {
            selectedItem.focus();
        }
    };

    const selectItem = (container, item) => {
        const value = item.dataset.value;
        const text = item.querySelector('span') ? item.querySelector('span').textContent.trim() : item.textContent.trim();
        const input = container.querySelector('.custom-select-input');
        const displayText = container.querySelector('.custom-select-display-text');
        const trigger = container.querySelector('.custom-select-trigger');

        if (input) {
            const oldValue = input.value;
            input.value = value;
            if (oldValue !== value) {
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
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

        // Perbarui atribut aria-selected dan indikator centang
        container.querySelectorAll('.custom-select-item').forEach((el) => {
            el.setAttribute('aria-selected', 'false');
            el.classList.remove('bg-[#EAF0FF]', 'text-[#1D2F8C]', 'font-semibold');
            const svg = el.querySelector('svg');
            if (svg) svg.remove();
        });

        item.setAttribute('aria-selected', 'true');
        item.classList.add('bg-[#EAF0FF]', 'text-[#1D2F8C]', 'font-semibold');
        item.insertAdjacentHTML('beforeend', '<svg class="w-4 h-4 text-[#1D2F8C] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>');

        closeDropdown(container);
        if (trigger) trigger.focus();
    };

    // Event delegation untuk pemicu dan opsi dropdown
    document.addEventListener('click', (e) => {
        const trigger = e.target?.closest ? e.target.closest('.custom-select-trigger') : null;
        if (trigger) {
            const container = trigger.closest('.custom-select-container');
            if (container) {
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                if (isOpen) {
                    closeDropdown(container);
                } else {
                    openDropdown(container);
                }
            }
            return;
        }

        const item = e.target?.closest ? e.target.closest('.custom-select-item') : null;
        if (item) {
            const container = item.closest('.custom-select-container');
            if (container) {
                selectItem(container, item);
            }
            return;
        }

        // Klik di luar menutup dropdown aktif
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

        // Prioritaskan elemen yang sedang benar-benar fokus di DOM sebelum atribut selected
        let currentActiveIndex = items.indexOf(document.activeElement);
        if (currentActiveIndex === -1) {
            currentActiveIndex = items.findIndex((it) => it.getAttribute('aria-selected') === 'true');
        }
        if (currentActiveIndex === -1) {
            currentActiveIndex = 0;
        }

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
