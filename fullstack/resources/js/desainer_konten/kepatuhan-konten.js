// Modul interaksi formulir keputusan peninjauan dan modal loading audit kepatuhan konten (MP-08)
const initKepatuhanKonten = () => {
    // 1. Logika Tampilan Field Dispensasi
    const radioTindakan = document.querySelectorAll('input[name="tindakan"]');
    const kolomDispensasi = document.getElementById('kolom-dispensasi');

    if (radioTindakan.length && kolomDispensasi) {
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

        perbaruiTampilanDispensasi();
    }

    // 2. Modal Loading Audit Kepatuhan Konten
    const modalLoading = document.getElementById('modal-loading-audit');
    const btnTutup = document.getElementById('btn-tutup-loading-audit');
    const stepEl = document.getElementById('modal-loading-step');
    let timerStep = null;

    if (!modalLoading) {
        return;
    }

    const tampilkanModal = (pesanStep = 'Menjalankan pemindaian aturan kebijakan...') => {
        if (stepEl) {
            stepEl.textContent = pesanStep;
        }
        modalLoading.classList.remove('hidden');
        modalLoading.classList.add('flex');

        if (timerStep) {
            clearInterval(timerStep);
        }
        let detik = 0;
        const tahapan = [
            'Menjalankan pemindaian aturan kebijakan...',
            'Menganalisis teks materi & klaim merek...',
            'Menghitung skor risiko kepatuhan...',
            'Memfinalisasi laporan peninjauan...',
        ];
        timerStep = setInterval(() => {
            detik++;
            if (stepEl && tahapan[detik % tahapan.length]) {
                stepEl.textContent = tahapan[detik % tahapan.length];
            }
        }, 1200);
    };

    const sembunyikanModal = () => {
        if (timerStep) {
            clearInterval(timerStep);
        }
        modalLoading.classList.add('hidden');
        modalLoading.classList.remove('flex');
    };

    if (btnTutup) {
        btnTutup.addEventListener('click', sembunyikanModal);
    }

    // Tangani klik tombol "Tinjau Kepatuhan" di halaman daftar
    document.querySelectorAll('[data-audit-action="open-with-audit"]').forEach((link) => {
        link.addEventListener('click', () => {
            const hasAudit = link.getAttribute('data-has-audit');
            if (hasAudit !== '1') {
                tampilkanModal('Menyiapkan pemindaian kepatuhan konten baru...');
            }
        });
    });

    // Tangani submit formulir "Pindai Ulang Kepatuhan" di halaman detail
    document.querySelectorAll('form[data-audit-action="rescan"]').forEach((form) => {
        form.addEventListener('submit', () => {
            tampilkanModal('Memindai ulang kepatuhan materi pemasaran...');
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKepatuhanKonten);
} else {
    initKepatuhanKonten();
}

export default initKepatuhanKonten;
