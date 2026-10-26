// Modul interaksi formulir keputusan peninjauan kepatuhan konten (MP-08)
const initKepatuhanKonten = () => {
    const radioTindakan = document.querySelectorAll('input[name="tindakan"]');
    const kolomDispensasi = document.getElementById('kolom-dispensasi');

    if (!radioTindakan.length || !kolomDispensasi) {
        return;
    }

    const perbaruiTampilanDispensasi = () => {
        const terpilih = document.querySelector('input[name="tindakan"]:checked');
        if (terpilih && terpilih.value === 'grant_exception') {
            kolomDispensasi.classList.remove('hidden');
        } else {
            kolomDispensasi.classList.add('hidden');
        }
    };

    radioTindakan.forEach((radio) => {
        radio.addEventListener('change', perbaruiTampilanDispensasi);
    });

    // Inisialisasi status awal saat halaman dimuat
    perbaruiTampilanDispensasi();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKepatuhanKonten);
} else {
    initKepatuhanKonten();
}

export default initKepatuhanKonten;
