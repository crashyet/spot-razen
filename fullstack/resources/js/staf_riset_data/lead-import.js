/**
 * Logika Dropzone dan Unggah Berkas Impor Prospek (RazenFlow)
 */
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('lead_import_input');
    const dropzone = document.getElementById('lead_import_dropzone');
    const emptyState = document.getElementById('dropzone_empty_state');
    const fileState = document.getElementById('dropzone_file_state');
    const fileNameEl = document.getElementById('selected_file_name');
    const fileSizeEl = document.getElementById('selected_file_size');
    const fileBadgeEl = document.getElementById('selected_file_badge');
    const cancelBtn = document.getElementById('btn_cancel_file');
    const form = document.getElementById('lead_import_form');
    const brandSelect = document.getElementById('import_brand_id');
    const hiddenMerekId = document.getElementById('hidden_merek_id');

    if (!fileInput || !dropzone) return;

    if (brandSelect) {
        const updateBrandSelectColor = () => {
            if (brandSelect.value) {
                brandSelect.classList.remove('text-[#94A3B8]');
                brandSelect.classList.add('text-[#0F172A]');
            } else {
                brandSelect.classList.add('text-[#94A3B8]');
                brandSelect.classList.remove('text-[#0F172A]');
            }
            if (hiddenMerekId) {
                hiddenMerekId.value = brandSelect.value;
            }
        };
        updateBrandSelectColor();
        brandSelect.addEventListener('change', updateBrandSelectColor);
    }

    const formatFileSize = (bytes) => {
        if (!bytes || bytes === 0) return '0 B';
        const k = 1024;
        const sizes = ['B', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    };

    const displayFile = (file) => {
        if (!file) return;
        if (fileNameEl) fileNameEl.textContent = file.name;
        if (fileSizeEl) fileSizeEl.textContent = formatFileSize(file.size);
        if (fileBadgeEl) {
            const ext = file.name.split('.').pop().toUpperCase();
            fileBadgeEl.textContent = ext || 'FILE';
        }
        if (emptyState) emptyState.classList.add('hidden');
        if (fileState) {
            fileState.classList.remove('hidden');
            fileState.classList.add('flex');
        }
    };

    const resetFile = () => {
        fileInput.value = '';
        if (emptyState) emptyState.classList.remove('hidden');
        if (fileState) {
            fileState.classList.add('hidden');
            fileState.classList.remove('flex');
        }
    };

    dropzone.addEventListener('click', (e) => {
        if (e.target.closest('#btn_cancel_file')) {
            e.stopPropagation();
            resetFile();
            return;
        }
        fileInput.click();
    });

    fileInput.addEventListener('change', () => {
        if (fileInput.files && fileInput.files[0]) {
            displayFile(fileInput.files[0]);
        } else {
            resetFile();
        }
    });

    ['dragenter', 'dragover'].forEach((eventName) => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-[#1D2F8C]', 'bg-[#EAF0FF]/30');
        });
    });

    ['dragleave', 'drop'].forEach((eventName) => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-[#1D2F8C]', 'bg-[#EAF0FF]/30');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length > 0) {
            fileInput.files = dt.files;
            displayFile(dt.files[0]);
        }
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetFile();
        });
    }

    if (form) {
        form.addEventListener('submit', () => {
            const submitBtn = document.getElementById('btn_submit_import');
            const submitText = document.getElementById('submit_text');
            const submitIcon = document.getElementById('submit_icon');
            const submitSpinner = document.getElementById('submit_spinner');

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            }
            if (submitText) {
                submitText.textContent = submitText.getAttribute('data-loading-text') || 'Memproses...';
            }
            if (submitIcon) submitIcon.classList.add('hidden');
            if (submitSpinner) submitSpinner.classList.remove('hidden');
        });
    }

    // Checkbox Pilih Semua pada Antrean Calon Lead Pencarian
    const selectAllCandidates = document.getElementById('selectAllCandidates');
    const candidateCheckboxes = document.querySelectorAll('.candidate-checkbox');
    if (selectAllCandidates) {
        selectAllCandidates.addEventListener('change', () => {
            candidateCheckboxes.forEach((cb) => {
                cb.checked = selectAllCandidates.checked;
            });
        });
    }
});
