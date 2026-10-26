// Modul interaksi frontend untuk formulir aset merek (MP-07)
const initAsetMerekForm = () => {
    const colorPicker = document.getElementById('picker-warna');
    const colorHexInput = document.getElementById('kode_warna_hex');

    if (colorPicker && colorHexInput) {
        colorPicker.addEventListener('input', (e) => {
            colorHexInput.value = e.target.value.toUpperCase();
        });

        colorHexInput.addEventListener('input', (e) => {
            const val = e.target.value.trim();
            if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(val)) {
                colorPicker.value = val;
            }
        });
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAsetMerekForm);
} else {
    initAsetMerekForm();
}

export default initAsetMerekForm;
