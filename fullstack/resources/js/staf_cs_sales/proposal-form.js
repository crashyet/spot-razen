// Modul Pengelola Interaktivitas Formulir Proposal Penawaran Solusi
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('proposal-form');
    if (!form) return;

    const itemsContainer = document.getElementById('proposal-items-container');
    const templateElement = document.getElementById('proposal-item-template');
    const addBtn = document.querySelector('[data-action="add-proposal-item"]');
    const globalDiscountInput = document.getElementById('discount_amount');
    const grandItemsTotalLabel = document.getElementById('grand-items-total');
    const finalOfferValueLabel = document.getElementById('final-offer-value');
    const researchSelector = document.getElementById('research-selector');

    let itemCounter = document.querySelectorAll('.proposal-item-row').length + 10;

    // Format nilai angka ke mata uang Rupiah
    function formatRupiah(amount) {
        const val = Math.max(0, Math.round(amount || 0));
        return 'Rp ' + val.toLocaleString('id-ID');
    }

    // Hitung seluruh subtotal item dan nilai akhir penawaran
    function recalculateAll() {
        let grandTotal = 0;
        const rows = document.querySelectorAll('.proposal-item-row');

        rows.forEach(function (row) {
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const discInput = row.querySelector('.disc-input');
            const subtotalLabel = row.querySelector('.subtotal-label');

            const qty = Math.max(1, parseInt(qtyInput?.value || 1, 10));
            const price = Math.max(0, parseFloat(priceInput?.value || 0));
            const disc = Math.min(100, Math.max(0, parseFloat(discInput?.value || 0)));

            const subtotal = Math.max(0, qty * price * (1 - (disc / 100)));
            if (subtotalLabel) {
                subtotalLabel.textContent = formatRupiah(subtotal);
            }

            grandTotal += subtotal;
        });

        if (grandItemsTotalLabel) {
            grandItemsTotalLabel.textContent = formatRupiah(grandTotal);
        }

        const globalDiscount = Math.max(0, parseFloat(globalDiscountInput?.value || 0));
        const finalValue = Math.max(0, grandTotal - globalDiscount);

        if (finalOfferValueLabel) {
            finalOfferValueLabel.textContent = formatRupiah(finalValue);
        }
    }

    // Perbarui label nomor urut visual baris item
    function updateRowNumbers() {
        const rows = document.querySelectorAll('.proposal-item-row');
        rows.forEach(function (row, idx) {
            const numLabel = row.querySelector('.item-sequence-label');
            if (numLabel) {
                numLabel.textContent = 'Item #' + (idx + 1);
            }
        });
    }

    // Perbarui dropdown varian ketika produk dipilih
    function handleProductChange(row, productSelect) {
        const selectedOption = productSelect.selectedOptions[0];
        const variantSelect = row.querySelector('.variant-select');
        const priceInput = row.querySelector('.price-input');

        if (!variantSelect) return;

        variantSelect.innerHTML = '<option value="">-- Produk Standar / Tanpa Varian --</option>';

        if (selectedOption && selectedOption.value) {
            const variantsData = selectedOption.getAttribute('data-variants');

            if (variantsData) {
                try {
                    const variants = JSON.parse(variantsData);
                    variants.forEach(function (v) {
                        const opt = document.createElement('option');
                        opt.value = v.id;
                        opt.setAttribute('data-price', v.price || 0);
                        let label = v.name;
                        if (v.price && parseFloat(v.price) > 0) {
                            label += ' (Rp ' + Math.round(v.price).toLocaleString('id-ID') + ')';
                        }
                        opt.textContent = label;
                        variantSelect.appendChild(opt);
                    });

                    // Set harga awal dari varian pertama jika harga masih 0
                    if (variants.length > 0 && priceInput && (parseFloat(priceInput.value) === 0 || !priceInput.value)) {
                        if (variants[0].price && parseFloat(variants[0].price) > 0) {
                            priceInput.value = parseFloat(variants[0].price);
                        }
                    }
                } catch (e) {
                    // Abaikan kesalahan parse JSON varian
                }
            }
        }

        recalculateAll();
    }

    // Event delegation untuk kontainer item proposal
    if (itemsContainer) {
        itemsContainer.addEventListener('input', function (e) {
            if (
                e.target.classList.contains('qty-input') ||
                e.target.classList.contains('price-input') ||
                e.target.classList.contains('disc-input')
            ) {
                recalculateAll();
            }
        });

        itemsContainer.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                const row = e.target.closest('.proposal-item-row');
                if (row) handleProductChange(row, e.target);
            } else if (e.target.classList.contains('variant-select')) {
                const row = e.target.closest('.proposal-item-row');
                const selectedOpt = e.target.selectedOptions[0];
                const priceInput = row?.querySelector('.price-input');
                if (selectedOpt && selectedOpt.getAttribute('data-price')) {
                    const varPrice = parseFloat(selectedOpt.getAttribute('data-price'));
                    if (varPrice > 0 && priceInput) {
                        priceInput.value = varPrice;
                        recalculateAll();
                    }
                }
            }
        });

        itemsContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('[data-action="remove-proposal-item"]');
            if (removeBtn) {
                const rows = document.querySelectorAll('.proposal-item-row');
                if (rows.length <= 1) {
                    alert('Proposal wajib memiliki minimal satu baris item produk.');
                    return;
                }
                const row = removeBtn.closest('.proposal-item-row');
                if (row) {
                    row.remove();
                    updateRowNumbers();
                    recalculateAll();
                }
            }
        });
    }

    // Tambah baris item baru dengan kondisi awal yang bersih
    if (addBtn && itemsContainer && templateElement) {
        addBtn.addEventListener('click', function () {
            itemCounter++;
            const newIndex = 'new_' + itemCounter + '_' + Date.now();
            let templateHtml = templateElement.innerHTML;
            templateHtml = templateHtml.replace(/__INDEX__/g, newIndex);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = templateHtml.trim();
            const newRow = tempDiv.firstElementChild;

            itemsContainer.appendChild(newRow);
            updateRowNumbers();
            recalculateAll();
        });
    }

    // Input diskon global
    if (globalDiscountInput) {
        globalDiscountInput.addEventListener('input', recalculateAll);
    }

    // Navigasi pemilihan riset tanpa inline handler
    if (researchSelector) {
        researchSelector.addEventListener('change', function () {
            const selectedVal = this.value;
            const baseUrl = this.getAttribute('data-base-url');
            if (selectedVal && baseUrl) {
                window.location.href = baseUrl + '?research=' + encodeURIComponent(selectedVal);
            }
        });
    }

    // Jalankan kalkulasi awal saat dokumen siap
    recalculateAll();
});
