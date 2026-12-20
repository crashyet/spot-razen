// Builder baris atribut kustom tipe produk dinamis
const initTipeProdukForm = () => {
    const wrappers = document.querySelectorAll('.dynamic-fields-wrapper, #dynamic-fields-wrapper');
    if (!wrappers.length) {
        const legacyContainer = document.getElementById('dynamic-fields-container');
        const legacyBtn = document.getElementById('add-field-btn');
        if (legacyContainer && legacyBtn) {
            setupWrapper(document.body, legacyContainer, legacyBtn);
        }
        return;
    }

    wrappers.forEach((wrapper) => {
        const container = wrapper.querySelector('.dynamic-fields-container') || wrapper.querySelector('#dynamic-fields-container');
        const addBtn = wrapper.querySelector('.add-field-btn') || wrapper.querySelector('#add-field-btn');
        if (container && addBtn) {
            setupWrapper(wrapper, container, addBtn);
        }
    });
};

// Pasang pengendali tambah dan hapus field dinamis pada pembungkus formulir
const setupWrapper = (wrapper, container, addBtn) => {
    const emptyAlert = wrapper.querySelector('.empty-fields-alert') || wrapper.querySelector('#empty-fields-alert');
    let fieldCounter = parseInt(container.getAttribute('data-field-count') || '0', 10);

    addBtn.addEventListener('click', () => {
        if (emptyAlert) {
            emptyAlert.style.display = 'none';
            emptyAlert.classList.add('hidden');
        }

        const isEn = document.documentElement.lang.startsWith('en');
        const idx = fieldCounter++;
        const row = document.createElement('div');
        row.className = 'field-row p-3.5 sm:p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3 relative';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#1D2F8C] flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[11px] font-bold">+</span>
                    <span>${isEn ? 'New Custom Field' : 'Field Khusus Baru'}</span>
                </span>
                <button type="button" class="remove-field-btn inline-flex items-center gap-1 text-xs text-rose-600 hover:text-rose-700 font-semibold cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>${isEn ? 'Delete' : 'Hapus'}</span>
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">${isEn ? 'Field Name / Label *' : 'Nama / Label Field *'}</label>
                    <input type="text" name="fields[${idx}][name]" required class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="${isEn ? 'e.g. Service Duration' : 'Misal: Durasi Layanan'}">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">${isEn ? 'Technical Key (Slug) *' : 'Kunci Teknis (Slug Key) *'}</label>
                    <input type="text" name="fields[${idx}][field_key]" required class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="durasi_layanan">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">${isEn ? 'Input Type *' : 'Tipe Input *'}</label>
                    <select name="fields[${idx}][input_type]" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]">
                        <option value="text">${isEn ? 'Short Text' : 'Teks Singkat'}</option>
                        <option value="number">${isEn ? 'Number' : 'Angka'}</option>
                        <option value="date">${isEn ? 'Date' : 'Tanggal'}</option>
                        <option value="select">${isEn ? 'Select Option' : 'Pilihan (Select)'}</option>
                        <option value="textarea">${isEn ? 'Long Text' : 'Teks Panjang'}</option>
                        <option value="file">${isEn ? 'File Upload' : 'Unggah Berkas'}</option>
                    </select>
                </div>
                <div class="flex items-center pt-2 sm:pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="fields[${idx}][is_required]" value="1" class="rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="text-xs font-semibold text-[#0F172A]">${isEn ? 'Required' : 'Wajib Diisi'}</span>
                    </label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#E2E8F0]/80">
                <div>
                    <label class="block text-[11px] font-semibold text-[#64748B] mb-1">${isEn ? 'Select Options (comma-separated if select type)' : 'Opsi Pilihan (Jika Tipe Pilihan, pisahkan koma)'}</label>
                    <input type="text" name="fields[${idx}][options]" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="Opsi A, Opsi B, Opsi C">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#64748B] mb-1">${isEn ? 'Data Usage Purpose' : 'Tujuan Penggunaan Data'}</label>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="profil_produk" checked class="rounded text-[#1D2F8C]">
                            ${isEn ? 'Product Profile' : 'Profil Produk'}
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="landing_page" class="rounded text-[#1D2F8C]">
                            Landing Page
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="proposal" class="rounded text-[#1D2F8C]">
                            Proposal
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A] cursor-pointer">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="kualifikasi_chatbot" class="rounded text-[#1D2F8C]">
                            ${isEn ? 'Chatbot Qualification' : 'Kualifikasi Chatbot'}
                        </label>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(row);
    });

    container.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.remove-field-btn');
        if (removeBtn) {
            const row = removeBtn.closest('.field-row');
            if (row) {
                row.remove();
                if (emptyAlert && container.querySelectorAll('.field-row').length === 0) {
                    emptyAlert.style.display = 'block';
                    emptyAlert.classList.remove('hidden');
                }
            }
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initTipeProdukForm);
} else {
    initTipeProdukForm();
}

export default initTipeProdukForm;
