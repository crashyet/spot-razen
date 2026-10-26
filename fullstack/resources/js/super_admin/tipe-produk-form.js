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
        }

        const idx = fieldCounter++;
        const row = document.createElement('div');
        row.className = 'field-row p-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] space-y-3 relative';
        row.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#1D2F8C] flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-[#EAF0FF] flex items-center justify-center text-[11px] font-bold">+</span>
                    Field Khusus Baru
                </span>
                <button type="button" class="remove-field-btn text-xs text-red-600 hover:text-red-700 font-medium cursor-pointer">Hapus</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Nama / Label Field *</label>
                    <input type="text" name="fields[${idx}][name]" required class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="Misal: Durasi Layanan">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Kunci Teknis (Slug Key) *</label>
                    <input type="text" name="fields[${idx}][field_key]" required class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="durasi_layanan">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#0F172A] mb-1">Tipe Input *</label>
                    <select name="fields[${idx}][input_type]" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]">
                        <option value="text">Teks Singkat</option>
                        <option value="number">Angka</option>
                        <option value="date">Tanggal</option>
                        <option value="select">Pilihan (Select)</option>
                        <option value="textarea">Teks Panjang</option>
                        <option value="file">Unggah Berkas</option>
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="fields[${idx}][is_required]" value="1" class="rounded border-[#CBD5E1] text-[#1D2F8C] focus:ring-[#1D2F8C]">
                        <span class="text-xs font-semibold text-[#0F172A]">Wajib Diisi</span>
                    </label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 border-t border-[#E2E8F0]/60">
                <div>
                    <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Opsi Pilihan (Jika Tipe Pilihan, pisahkan koma)</label>
                    <input type="text" name="fields[${idx}][options]" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-[#CBD5E1] bg-white focus:outline-none focus:ring-1 focus:ring-[#1D2F8C]" placeholder="Opsi A, Opsi B, Opsi C">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Tujuan Penggunaan Data</label>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A]">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="profil_produk" checked class="rounded text-[#1D2F8C]">
                            Profil Produk
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A]">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="landing_page" class="rounded text-[#1D2F8C]">
                            Landing Page
                        </label>
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-[#0F172A]">
                            <input type="checkbox" name="fields[${idx}][usage_purposes][]" value="proposal" class="rounded text-[#1D2F8C]">
                            Proposal
                        </label>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(row);
    });

    container.addEventListener('click', (e) => {
        const target = e.target;
        if (target && target.classList.contains('remove-field-btn')) {
            const row = target.closest('.field-row');
            if (row) {
                row.remove();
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
