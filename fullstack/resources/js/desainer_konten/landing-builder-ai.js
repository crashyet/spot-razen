/**
 * Logika Antarmuka Pembuat Draf Landing Page AI (LP-01).
 * Mengatur penyelarasan produk dengan merek, preset tipe produk, dan status proses pengiriman.
 */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-ai-landing-builder');
    if (!form) return;

    const brandInput = form.querySelector('input[name="merek_id"]');
    const productSelect = document.getElementById('ai-select-produk');
    const presetSelect = document.getElementById('ai-select-preset');
    const submitBtn = document.getElementById('btn-submit-ai-generator');

    // 1. Filter opsi produk saat merek berubah
    const filterProductsByBrand = (selectedBrandId) => {
        if (!productSelect) return;
        const options = productSelect.querySelectorAll('option');

        let hasVisibleSelected = false;
        options.forEach((opt, idx) => {
            if (idx === 0) return; // opsi placeholder "-- Pilih Produk --"
            const brandId = opt.getAttribute('data-merek');
            if (!selectedBrandId || brandId === String(selectedBrandId)) {
                opt.style.display = '';
                if (opt.selected) hasVisibleSelected = true;
            } else {
                opt.style.display = 'none';
                if (opt.selected) opt.selected = false;
            }
        });

        if (!hasVisibleSelected && productSelect.value !== '') {
            productSelect.value = '';
        }
    };

    if (brandInput) {
        brandInput.addEventListener('change', (e) => {
            filterProductsByBrand(e.target.value);
        });
        if (brandInput.value) {
            filterProductsByBrand(brandInput.value);
        }
    }

    // 2. Pilih preset otomatis saat produk dipilih
    if (productSelect && presetSelect) {
        productSelect.addEventListener('change', () => {
            const selectedOpt = productSelect.options[productSelect.selectedIndex];
            if (!selectedOpt) return;
            const typeSlug = selectedOpt.getAttribute('data-tipe-slug');

            if (typeSlug) {
                const matchOpt = presetSelect.querySelector(`option[data-match-slug="${typeSlug}"]`);
                if (matchOpt) {
                    presetSelect.value = matchOpt.value;
                }
            }
        });
    }

    // 3. Tangani pengiriman form dan cegah klik ganda
    form.addEventListener('submit', () => {
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>Menyusun Draf Landing Page...</span>
            `;
        }
    });
});

