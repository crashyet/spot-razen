// Pengelolaan field dinamis tipe produk dan FAQ pada formulir produk
const initProductForm = () => {
    const containers = document.querySelectorAll('.dynamic-product-fields, #dynamic-product-fields');
    if (!containers.length) {
        return;
    }

    containers.forEach((container) => {
        const form = container.closest('form') || document;
        const typeSelect = form.querySelector('select[name="product_type_id"]') || document.getElementById('product_type_id');
        const noTypeAlert = form.querySelector('.no-type-alert') || document.getElementById('no-type-alert');

        if (!typeSelect) return;

        let productTypesData = [];
        let savedCustomValues = {};

        try {
            const rawTypes = container.getAttribute('data-product-types');
            if (rawTypes) {
                productTypesData = JSON.parse(rawTypes);
            }
        } catch (e) {
            productTypesData = [];
        }

        try {
            const rawSaved = container.getAttribute('data-saved-values');
            if (rawSaved) {
                savedCustomValues = JSON.parse(rawSaved);
            }
        } catch (e) {
            savedCustomValues = {};
        }

        const renderDynamicFields = (typeId) => {
            container.innerHTML = '';
            if (!typeId) {
                if (noTypeAlert) {
                    container.appendChild(noTypeAlert.cloneNode(true));
                }
                return;
            }

            const selectedType = productTypesData.find((t) => String(t.id) === String(typeId));
            if (!selectedType || !selectedType.fields || selectedType.fields.length === 0) {
                const emptyMsg = document.createElement('p');
                emptyMsg.className = 'text-xs text-[#64748B] py-2';
                emptyMsg.textContent = 'Tipe produk ini tidak memiliki definisi atribut khusus.';
                container.appendChild(emptyMsg);
                return;
            }

            const grid = document.createElement('div');
            grid.className = 'grid grid-cols-1 sm:grid-cols-2 gap-4';

            selectedType.fields.forEach((field) => {
                const col = document.createElement('div');
                const val = savedCustomValues[field.field_key] !== undefined ? savedCustomValues[field.field_key] : '';
                const reqStar = field.is_required ? '<span class="text-red-500">*</span>' : '';
                const reqText = field.is_required ? '(Wajib jika aktif)' : '(Opsional)';

                let inputHtml = '';
                if (field.input_type === 'select') {
                    const opts = (field.options || []).map((o) => `<option value="${o}" ${String(val) === String(o) ? 'selected' : ''}>${o}</option>`).join('');
                    inputHtml = `<select name="custom_fields[${field.field_key}]" class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]">${opts}</select>`;
                } else if (field.input_type === 'textarea') {
                    inputHtml = `<textarea name="custom_fields[${field.field_key}]" rows="2" class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="Masukkan ${field.name}">${val}</textarea>`;
                } else if (field.input_type === 'file') {
                    inputHtml = `<input type="file" name="custom_fields[${field.field_key}]" class="w-full text-xs text-[#64748B] file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EAF0FF] file:text-[#1D2F8C]">`;
                } else {
                    inputHtml = `<input type="${field.input_type}" name="custom_fields[${field.field_key}]" value="${val}" class="w-full px-3 py-2 text-xs sm:text-sm rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="Masukkan ${field.name}">`;
                }

                col.innerHTML = `
                    <label class="block text-xs font-semibold text-[#0F172A] mb-1">
                        ${field.name} ${reqStar} <span class="text-[10px] text-[#64748B] font-normal">${reqText}</span>
                    </label>
                    ${inputHtml}
                `;
                grid.appendChild(col);
            });

            container.appendChild(grid);
        };

        typeSelect.addEventListener('change', function () {
            renderDynamicFields(this.value);
        });

        if (typeSelect.value) {
            renderDynamicFields(typeSelect.value);
        }
    });

    // Inisialisasi builder FAQ pada formulir produk
    const faqContainers = document.querySelectorAll('.faq-container, #faq-container');
    faqContainers.forEach((faqContainer) => {
        const form = faqContainer.closest('form') || document;
        const addFaqBtn = form.querySelector('.add-faq-btn') || document.getElementById('add-faq-btn');
        if (!addFaqBtn) return;

        let faqCounter = parseInt(faqContainer.getAttribute('data-faq-count') || '0', 10);

        addFaqBtn.addEventListener('click', () => {
            const idx = faqCounter++;
            const row = document.createElement('div');
            row.className = 'faq-row p-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-2 relative';
            row.innerHTML = `
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#1D2F8C]">Tanya Jawab #${idx + 1}</span>
                    <button type="button" class="remove-faq-btn text-xs text-red-600 hover:text-red-700 font-medium cursor-pointer">Hapus</button>
                </div>
                <div>
                    <input type="text" name="faqs[${idx}][question]" placeholder="Pertanyaan umum pelanggan..." required class="w-full px-3 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]">
                </div>
                <div>
                    <textarea name="faqs[${idx}][answer]" rows="2" placeholder="Jawaban penjelasan..." required class="w-full px-3 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]"></textarea>
                </div>
            `;
            faqContainer.appendChild(row);
        });

        faqContainer.addEventListener('click', (e) => {
            const target = e.target;
            if (target && target.classList.contains('remove-faq-btn')) {
                const row = target.closest('.faq-row');
                if (row) row.remove();
            }
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProductForm);
} else {
    initProductForm();
}

export default initProductForm;
