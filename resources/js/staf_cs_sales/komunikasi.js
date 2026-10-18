// Modul Penanganan Interaktivitas Komunikasi Manual Prospek
document.addEventListener('DOMContentLoaded', function () {
    // Penanganan pembukaan modal via data-action
    document.addEventListener('click', function (e) {
        const openTrigger = e.target.closest('[data-action="open-modal"]');
        if (openTrigger) {
            const targetId = openTrigger.getAttribute('data-target');
            if (targetId) {
                const modal = document.getElementById(targetId);
                if (modal) {
                    modal.classList.remove('hidden');
                }
            }
        }

        const closeTrigger = e.target.closest('[data-action="close-modal"]');
        if (closeTrigger) {
            const targetId = closeTrigger.getAttribute('data-target');
            if (targetId) {
                const modal = document.getElementById(targetId);
                if (modal) {
                    modal.classList.add('hidden');
                }
            }
        }
    });

    // Penanganan pemilihan template balasan cepat ke textarea ringkasan
    const selectBalasanCepat = document.getElementById('pilih-balasan-cepat');
    if (selectBalasanCepat) {
        selectBalasanCepat.addEventListener('change', function () {
            const selectedOption = selectBalasanCepat.options[selectBalasanCepat.selectedIndex];
            const isi = selectedOption ? selectedOption.getAttribute('data-isi') : '';
            const textareaSummary = document.getElementById('summary');
            if (textareaSummary && isi) {
                if (textareaSummary.value.trim() !== '') {
                    textareaSummary.value += '\n\n' + isi;
                } else {
                    textareaSummary.value = isi;
                }
                textareaSummary.focus();
            }
        });
    }

    // Tutup modal jika tombol Escape ditekan
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('#modal-catat-komunikasi:not(.hidden)');
            openModals.forEach(function (m) {
                m.classList.add('hidden');
            });
        }
    });
});
