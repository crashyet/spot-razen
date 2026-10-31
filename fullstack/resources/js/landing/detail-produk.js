/**
 * Interaktivitas Halaman Detail Produk Bergaya Marketplace
 * Menangani pemilihan thumbnail galeri dan sinkronisasi varian harga ke modal checkout.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Interaksi Galeri Thumbnail
    const thumbBtns = document.querySelectorAll('.thumb-btn');
    const mainImg = document.getElementById('detail-gambar-utama');

    if (thumbBtns.length > 0 && mainImg) {
        thumbBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const newSrc = btn.getAttribute('data-img-src');
                if (newSrc) {
                    mainImg.src = newSrc;
                }

                // Perbarui border aktif
                thumbBtns.forEach((b) => {
                    b.classList.remove('border-2', 'border-[#1D2F8C]');
                    b.classList.add('border', 'border-slate-200');
                });
                btn.classList.remove('border', 'border-slate-200');
                btn.classList.add('border-2', 'border-[#1D2F8C]');
            });
        });
    }

    // 2. Interaksi Pemilihan Varian / Paket Layanan
    const varianChips = document.querySelectorAll('.varian-chip');
    const displayHarga = document.getElementById('display-harga-produk');
    const selectVarianModal = document.getElementById('varian_produk_id');

    if (varianChips.length > 0) {
        varianChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                const varianId = chip.getAttribute('data-varian-id');
                const hargaFormat = chip.getAttribute('data-varian-harga-format');

                if (displayHarga && hargaFormat) {
                    displayHarga.textContent = hargaFormat;
                }

                // Sinkronkan ke select di dalam modal checkout jika ada
                if (selectVarianModal && varianId) {
                    selectVarianModal.value = varianId;
                }

                // Update styling active chip
                varianChips.forEach((c) => {
                    c.classList.remove('border-[#1D2F8C]', 'bg-blue-50/70', 'text-[#1D2F8C]', 'shadow-2xs');
                    c.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
                });

                chip.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
                chip.classList.add('border-[#1D2F8C]', 'bg-blue-50/70', 'text-[#1D2F8C]', 'shadow-2xs');
            });
        });

        // Pemulihan varian terpilih dari form pemesanan setelah validasi gagal (R09)
        if (selectVarianModal && selectVarianModal.value) {
            const activeChip = document.querySelector(`.varian-chip[data-varian-id="${selectVarianModal.value}"]`);
            if (activeChip) {
                varianChips.forEach((c) => {
                    c.classList.remove('border-[#1D2F8C]', 'bg-blue-50/70', 'text-[#1D2F8C]', 'shadow-2xs');
                    c.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
                });
                activeChip.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
                activeChip.classList.add('border-[#1D2F8C]', 'bg-blue-50/70', 'text-[#1D2F8C]', 'shadow-2xs');
                const hargaFormat = activeChip.getAttribute('data-varian-harga-format');
                if (displayHarga && hargaFormat) {
                    displayHarga.textContent = hargaFormat;
                }
            }
        }
    }
});
