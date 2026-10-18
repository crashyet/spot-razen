// Filter dropdown produk berdasarkan brand pada formulir kampanye
const initCampaignForm = () => {
    const forms = document.querySelectorAll('form');

    forms.forEach((form) => {
        const brandSelect = form.querySelector('select[name="brand_id"]') || form.querySelector('#campaign_brand_id');
        const productSelect = form.querySelector('select[name="product_id"]') || form.querySelector('#campaign_product_id');

        if (!brandSelect || !productSelect) {
            return;
        }

        const allProductOptions = Array.from(productSelect.querySelectorAll('option[data-brand-id]'));

        const filterProductsByBrand = (brandId) => {
            const currentSelected = productSelect.value;
            let currentStillValid = false;

            allProductOptions.forEach((opt) => {
                if (!brandId || opt.getAttribute('data-brand-id') === String(brandId)) {
                    opt.style.display = '';
                    if (opt.value === currentSelected) {
                        currentStillValid = true;
                    }
                } else {
                    opt.style.display = 'none';
                }
            });

            if (!currentStillValid && currentSelected !== '') {
                productSelect.value = '';
            }
        };

        brandSelect.addEventListener('change', function () {
            filterProductsByBrand(this.value);
        });

        if (brandSelect.value) {
            filterProductsByBrand(brandSelect.value);
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCampaignForm);
} else {
    initCampaignForm();
}

export default initCampaignForm;
