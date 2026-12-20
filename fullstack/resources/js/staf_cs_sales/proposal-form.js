// Modul Pengelola Interaktivitas Formulir Proposal Penawaran Solusi (PR-03: Multi-modal, Varian, Harga Otomatis, & Pajak)
document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('.proposal-form-root, #proposal-form');

    function formatRupiah(amount) {
        const val = Math.max(0, Math.round(amount || 0));
        return 'Rp ' + val.toLocaleString('id-ID');
    }

    forms.forEach(function (form) {
        const itemsContainer = form.querySelector('.proposal-items-container') || form.querySelector('#proposal-items-container');
        const templateElement = form.querySelector('.proposal-item-template') || document.getElementById('proposal-item-template');
        const addBtn = form.querySelector('[data-action="add-proposal-item"]');
        const globalDiscountInput = form.querySelector('.global-discount-input') || form.querySelector('#discount_amount');
        const taxPercentageInput = form.querySelector('.tax-percentage-input');
        const taxAmountDisplay = form.querySelector('.tax-amount-display');
        const grandItemsTotalLabel = form.querySelector('.grand-items-total') || form.querySelector('#grand-items-total');
        const finalOfferValueLabel = form.querySelector('.final-offer-value') || form.querySelector('#final-offer-value');
        const researchSelector = form.querySelector('#research-selector');

        let itemCounter = form.querySelectorAll('.proposal-item-row').length + 10;

        function recalculateAll() {
            let grandTotal = 0;
            const rows = form.querySelectorAll('.proposal-item-row');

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
            const afterDiscount = Math.max(0, grandTotal - globalDiscount);
            const taxPct = Math.min(100, Math.max(0, parseFloat(taxPercentageInput?.value || 0)));
            const taxAmount = Math.round((afterDiscount * taxPct) / 100);
            const finalValue = Math.max(0, afterDiscount + taxAmount);

            if (taxAmountDisplay) {
                taxAmountDisplay.textContent = '+ ' + formatRupiah(taxAmount);
            }

            if (finalOfferValueLabel) {
                finalOfferValueLabel.textContent = formatRupiah(finalValue);
            }
        }

        function updateRowNumbers() {
            const rows = form.querySelectorAll('.proposal-item-row');
            rows.forEach(function (row, idx) {
                const numLabel = row.querySelector('.item-sequence-label');
                if (numLabel) {
                    numLabel.textContent = 'Item #' + (idx + 1);
                }
            });
        }

        function handleProductChange(row, productSelect) {
            const selectedOption = productSelect.selectedOptions[0];
            const variantSelect = row.querySelector('.variant-select');
            const priceInput = row.querySelector('.price-input');

            if (!variantSelect) return;

            variantSelect.innerHTML = '<option value="">-- Produk Standar / Tanpa Varian --</option>';

            if (selectedOption && selectedOption.value) {
                const variantsData = selectedOption.getAttribute('data-variants');
                const basePrice = parseFloat(selectedOption.getAttribute('data-base-price') || 0);
                let resolvedPrice = basePrice > 0 ? basePrice : 0;

                if (variantsData) {
                    try {
                        const variants = JSON.parse(variantsData);
                        variants.forEach(function (v) {
                            const opt = document.createElement('option');
                            const variantName = v.name || v.nama || ('Varian #' + v.id);
                            const variantPrice = parseFloat(v.price ?? v.harga ?? 0);

                            opt.value = v.id;
                            opt.setAttribute('data-price', isNaN(variantPrice) ? 0 : variantPrice);

                            let label = variantName;
                            if (!isNaN(variantPrice) && variantPrice > 0) {
                                label += ' (Rp ' + Math.round(variantPrice).toLocaleString('id-ID') + ')';
                            }
                            opt.textContent = label;
                            variantSelect.appendChild(opt);
                        });

                        if (variants.length > 0) {
                            const firstPrice = parseFloat(variants[0].price ?? variants[0].harga ?? 0);
                            if (!isNaN(firstPrice) && firstPrice > 0) {
                                resolvedPrice = firstPrice;
                            }
                        }
                    } catch (e) {
                        // Abaikan kesalahan parse JSON varian
                    }
                }

                if (priceInput && resolvedPrice > 0) {
                    priceInput.value = resolvedPrice;
                }
            }

            recalculateAll();
        }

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
                        if (!isNaN(varPrice) && varPrice > 0 && priceInput) {
                            priceInput.value = varPrice;
                            recalculateAll();
                        }
                    }
                }
            });

            itemsContainer.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('[data-action="remove-proposal-item"]');
                if (removeBtn) {
                    const rows = form.querySelectorAll('.proposal-item-row');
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

        if (globalDiscountInput) {
            globalDiscountInput.addEventListener('input', recalculateAll);
        }

        if (taxPercentageInput) {
            taxPercentageInput.addEventListener('input', recalculateAll);
        }

        if (researchSelector) {
            researchSelector.addEventListener('change', function () {
                const selectedVal = this.value;
                const baseUrl = this.getAttribute('data-base-url');
                if (selectedVal && baseUrl) {
                    window.location.href = baseUrl + '?research=' + encodeURIComponent(selectedVal);
                }
            });
        }

        recalculateAll();
    });
});
