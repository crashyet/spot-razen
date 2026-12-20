// Filter dropdown produk berdasarkan brand pada formulir kampanye (MP-05: manipulasi DOM penuh lintas browser)
const initCampaignForm = () => {
    const forms = document.querySelectorAll('form');

    forms.forEach((form) => {
        const brandSelect = form.querySelector('select[name="brand_id"]') || form.querySelector('#campaign_brand_id');
        const productSelect = form.querySelector('select[name="product_id"]') || form.querySelector('#campaign_product_id');

        if (!brandSelect || !productSelect) {
            return;
        }

        const placeholderOption = productSelect.querySelector('option[value=""]')
            ? productSelect.querySelector('option[value=""]').cloneNode(true)
            : null;

        const allProductOptions = Array.from(productSelect.querySelectorAll('option[data-brand-id]')).map((opt) => ({
            value: opt.value,
            text: opt.textContent,
            brandId: String(opt.getAttribute('data-brand-id') || ''),
            selected: opt.selected,
        }));

        if (allProductOptions.length === 0) {
            return;
        }

        const filterProductsByBrand = (brandId, preserveValue) => {
            const targetBrandId = String(brandId || '');
            const currentSelected = preserveValue !== undefined ? String(preserveValue) : String(productSelect.value || '');

            productSelect.innerHTML = '';

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = targetBrandId
                ? (placeholderOption ? placeholderOption.textContent : '-- Pilih Produk --')
                : '-- Pilih Brand terlebih dahulu --';
            productSelect.appendChild(defaultOpt);

            if (!targetBrandId) {
                productSelect.value = '';
                return;
            }

            let matchedCurrent = false;
            allProductOptions.forEach((item) => {
                if (item.brandId === targetBrandId) {
                    const opt = document.createElement('option');
                    opt.value = item.value;
                    opt.textContent = item.text;
                    opt.setAttribute('data-brand-id', item.brandId);
                    if (item.value === currentSelected) {
                        opt.selected = true;
                        matchedCurrent = true;
                    }
                    productSelect.appendChild(opt);
                }
            });

            if (!matchedCurrent) {
                productSelect.value = '';
            }
        };

        const initialProductValue = productSelect.value;
        brandSelect.addEventListener('change', function () {
            filterProductsByBrand(this.value, '');
        });

        // Selalu jalankan filter pada inisialisasi agar produk tidak bocor lintas brand sebelum brand dipilih
        filterProductsByBrand(brandSelect.value, initialProductValue);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCampaignForm);
} else {
    initCampaignForm();
}

export default initCampaignForm;
