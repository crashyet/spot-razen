/**
 * Interaktivitas Halaman Detail Produk RazenFlow (MP-03, LP-03, LP-05)
 * Mendukung galeri carousel minimalis GRAU, pemilihan varian baris compact,
 * pembaruan dinamis harga, sinkronisasi pesan WhatsApp, dan modal checkout.
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Interaksi Galeri Carousel & Dot Minimalis (Referensi GRAU)
    const galleryDots = document.querySelectorAll('.gallery-dot');
    const mainImg = document.getElementById('detail-gambar-utama');
    const btnNext = document.getElementById('btn-gallery-next');
    let currentSlideIndex = 0;

    const setSlide = (index) => {
        if (!mainImg || galleryDots.length === 0) return;
        currentSlideIndex = (index + galleryDots.length) % galleryDots.length;
        const targetDot = galleryDots[currentSlideIndex];
        const newSrc = targetDot.getAttribute('data-img-src');

        if (newSrc) {
            mainImg.src = newSrc;
        }

        galleryDots.forEach((dot, idx) => {
            if (idx === currentSlideIndex) {
                dot.classList.remove('bg-slate-400/60', 'w-2');
                dot.classList.add('bg-slate-800', 'w-3');
            } else {
                dot.classList.remove('bg-slate-800', 'w-3');
                dot.classList.add('bg-slate-400/60', 'w-2');
            }
        });
    };

    if (galleryDots.length > 0) {
        galleryDots.forEach((dot, idx) => {
            dot.addEventListener('click', () => setSlide(idx));
        });
    }

    if (btnNext && galleryDots.length > 1) {
        btnNext.addEventListener('click', () => {
            setSlide(currentSlideIndex + 1);
        });
    }

    // 2. Interaksi Pemilihan Varian / Paket Layanan Compact (MP-03, LP-05)
    const varianChips = document.querySelectorAll('.varian-chip');
    const displayHarga = document.getElementById('display-harga-produk');
    const panelVarianTerpilih = document.getElementById('panel-varian-terpilih');
    const teksSyaratVarian = document.getElementById('teks-syarat-varian');
    const selectVarianModal = document.getElementById('varian_produk_id');
    const btnPesanLayanan = document.getElementById('btn-pesan-layanan');
    const btnWhatsapp = document.getElementById('btn-whatsapp-resmi');

    const updateVarianUI = (activeChip) => {
        if (!activeChip) return;

        const varianId = activeChip.getAttribute('data-varian-id');
        const varianNama = activeChip.getAttribute('data-varian-nama');
        const hargaFormat = activeChip.getAttribute('data-varian-harga-format');
        const syarat = activeChip.getAttribute('data-varian-syarat');
        const isAvailable = activeChip.getAttribute('data-varian-available') === 'true';

        // 1. Perbarui harga utama di layar
        if (displayHarga && hargaFormat) {
            displayHarga.textContent = hargaFormat;
        }

        // 2. Perbarui rincian syarat paket terpilih
        if (panelVarianTerpilih && teksSyaratVarian) {
            const elNamaPaket = document.getElementById('nama-paket-terpilih');
            if (elNamaPaket && varianNama) {
                elNamaPaket.textContent = varianNama;
            }
            if (syarat && syarat.trim() !== '') {
                teksSyaratVarian.textContent = syarat;
                panelVarianTerpilih.classList.remove('hidden');
                panelVarianTerpilih.classList.add('block');
            } else {
                panelVarianTerpilih.classList.remove('block');
                panelVarianTerpilih.classList.add('hidden');
            }
        }

        // 3. Sinkronkan ke dropdown modal checkout
        if (selectVarianModal && varianId) {
            selectVarianModal.value = varianId;
        }

        // 4. Perbarui URL WhatsApp resmi dengan nama paket varian (LP-05)
        if (btnWhatsapp) {
            const waBase = btnWhatsapp.getAttribute('data-wa-base');
            const prodName = btnWhatsapp.getAttribute('data-product-name');
            const brandName = btnWhatsapp.getAttribute('data-brand-name');
            if (waBase && prodName) {
                const varianSuffix = varianNama ? ` (Paket: ${varianNama})` : '';
                const kode = btnWhatsapp.getAttribute('data-campaign-code');
                const kodeSuffix = kode ? ` [Kode: ${kode}]` : '';
                const msg = `Halo ${brandName || 'PT. Razen Smart Service'}, saya tertarik dengan layanan: ${prodName}${varianSuffix}${kodeSuffix}`;
                btnWhatsapp.href = `${waBase}?text=${encodeURIComponent(msg)}`;
            }
        }

        // 5. Tangani status ketersediaan tombol pemesanan (MP-06)
        if (btnPesanLayanan) {
            if (!isAvailable) {
                btnPesanLayanan.disabled = true;
                btnPesanLayanan.textContent = 'Varian Tidak Tersedia';
                btnPesanLayanan.classList.add('opacity-50', 'cursor-not-allowed', 'bg-slate-400');
                btnPesanLayanan.classList.remove('bg-[#1D2F8C]', 'hover:bg-[#17266F]', 'cursor-pointer');
            } else {
                btnPesanLayanan.disabled = false;
                btnPesanLayanan.textContent = 'Pesan Layanan Sekarang';
                btnPesanLayanan.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-slate-400');
                btnPesanLayanan.classList.add('bg-[#1D2F8C]', 'hover:bg-[#17266F]', 'cursor-pointer');
            }
        }

        // 6. Perbarui gaya visual varian aktif (Compact Row Card)
        varianChips.forEach((chip) => {
            const isSelected = chip === activeChip;
            const priceLabel = chip.querySelector('.varian-price-label');

            if (isSelected) {
                chip.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');
                chip.classList.add('border-[#1D2F8C]', 'bg-blue-50/40', 'text-slate-900', 'shadow-2xs');
                if (priceLabel) {
                    priceLabel.classList.remove('text-slate-800');
                    priceLabel.classList.add('text-[#1D2F8C]');
                }
            } else {
                chip.classList.remove('border-[#1D2F8C]', 'bg-blue-50/40', 'shadow-2xs');
                if (chip.getAttribute('data-varian-available') === 'true') {
                    chip.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
                }
                if (priceLabel) {
                    priceLabel.classList.remove('text-[#1D2F8C]');
                    priceLabel.classList.add('text-slate-800');
                }
            }
        });
    };

    if (varianChips.length > 0) {
        varianChips.forEach((chip) => {
            chip.addEventListener('click', () => {
                if (chip.getAttribute('data-varian-available') === 'true') {
                    updateVarianUI(chip);
                }
            });
        });

        // Pemulihan varian terpilih setelah validasi form gagal (R09)
        if (selectVarianModal && selectVarianModal.value) {
            const selectedChip = document.querySelector(`.varian-chip[data-varian-id="${selectVarianModal.value}"]`);
            if (selectedChip) {
                updateVarianUI(selectedChip);
            }
        }
    }

    // 3. Pencegahan Klik Ganda Formulir Checkout (LP-03)
    const formCheckout = document.getElementById('form-checkout-produk');
    if (formCheckout) {
        formCheckout.addEventListener('submit', () => {
            const btnSubmit = document.getElementById('btn-submit-checkout');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Memproses Pesanan...';
            }
        });
    }
});
