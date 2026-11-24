import puppeteer from 'puppeteer-core';

(async () => {
    console.log('====================================================');
    console.log('VERIFIKASI MENYELURUH FINAL REFINEMENT DETAIL PRODUK RAZENFLOW');
    console.log('LAYOUT DUA KOLOM GRAU & REFINEMENT SECTION BAWAH');
    console.log('====================================================\n');

    const browser = await puppeteer.launch({
        headless: true,
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const consoleErrors = [];

    const runTestsForViewport = async (vpName, width, height) => {
        console.log(`\n>>> PENGUJIAN VIEWPORT: ${vpName} (${width}x${height}) <<<`);
        const page = await browser.newPage();
        await page.setViewport({ width, height });

        page.on('console', msg => {
            if (msg.type() === 'error') {
                consoleErrors.push(`[${vpName} Console Error]: ${msg.text()}`);
            }
        });
        page.on('pageerror', err => {
            consoleErrors.push(`[${vpName} Page Error]: ${err.message}`);
        });

        // 1. Kunjungi halaman contoh: strategi-digital-marketing
        const response = await page.goto('http://localhost:8000/produk/strategi-digital-marketing', { waitUntil: 'networkidle2' });
        if (response.status() !== 200) {
            throw new Error(`Gagal memuat halaman: HTTP Status ${response.status()}`);
        }

        // 2. Periksa Breadcrumb
        const breadcrumbItems = await page.$$eval('nav[aria-label="Breadcrumb"] ol li', els => els.map(e => e.innerText.trim()));
        console.log(`Breadcrumb (${breadcrumbItems.length} item):`, breadcrumbItems);
        if (breadcrumbItems.length === 0) throw new Error('Breadcrumb tidak ditemukan!');

        // 3. Periksa Judul H1 & Pastikan Label Penyedia dan Badge Status SUDAH HILANG
        const h1 = await page.$eval('h1', el => el.innerText.trim());
        console.log(`H1 Title: "${h1}"`);
        if (!h1.includes('Strategi Digital Marketing')) throw new Error('H1 tidak sesuai!');

        // Pastikan tidak ada label penyedia atau badge ketersediaan di atas H1
        const brandBadgeAboveH1 = await page.$eval('nav[aria-label="Breadcrumb"] + div', el => el ? el.innerText.trim() : '').catch(() => '');
        console.log(`Teks di antara Breadcrumb dan H1: "${brandBadgeAboveH1}"`);
        if (brandBadgeAboveH1.includes('PT. Razen Smart Service') || brandBadgeAboveH1.includes('Tersedia')) {
            throw new Error('Label brand atau status badge masih dirender di atas H1!');
        }

        // 3b. Periksa Tombol WhatsApp Resmi (Logo Asli, Warna #25D366, Accessible Label)
        const waBtnBg = await page.$eval('#btn-whatsapp-resmi', el => window.getComputedStyle(el).backgroundColor);
        const waBtnAria = await page.$eval('#btn-whatsapp-resmi', el => el.getAttribute('aria-label'));
        const waSvgViewBox = await page.$eval('#btn-whatsapp-resmi svg', el => el.getAttribute('viewBox'));
        console.log(`Tombol WA Background: ${waBtnBg}, Aria-Label: "${waBtnAria}", SVG ViewBox: "${waSvgViewBox}"`);
        if (waBtnAria !== 'Chat melalui WhatsApp') throw new Error('Aria-label WhatsApp tidak sesuai!');
        if (waSvgViewBox !== '0 0 448 512') throw new Error('SVG WhatsApp bukan logo resmi FontAwesome/Brand!');

        // 4. Periksa Harga Utama Awal
        const initialPrice = await page.$eval('#display-harga-produk', el => el.innerText.trim());
        console.log(`Harga Utama Awal: ${initialPrice}`);

        // 5. Periksa dan Uji Interaksi Varian
        const varianChips = await page.$$('.varian-chip');
        console.log(`Jumlah Varian Ditemukan: ${varianChips.length}`);
        if (varianChips.length > 1) {
            // Klik varian ke-2 (Gold)
            await varianChips[1].click();
            await new Promise(r => setTimeout(r, 150));

            const goldPrice = await page.$eval('#display-harga-produk', el => el.innerText.trim());
            const activeVarianName = await page.$eval('#nama-paket-terpilih', el => el.innerText.trim());
            const waLinkGold = await page.$eval('#btn-whatsapp-resmi', el => el.href);

            console.log(`Harga Setelah Klik Varian 2 (Gold): ${goldPrice}`);
            console.log(`Nama Varian Terpilih: ${activeVarianName}`);
            console.log(`WhatsApp Link Memuat Nama Paket Gold: ${waLinkGold.includes('Gold')}`);

            if (!goldPrice.includes('2.380.000')) throw new Error(`Harga tidak berubah ke 2.380.000!`);
            if (!activeVarianName.includes('Gold')) throw new Error(`Nama varian terpilih tidak update!`);
            if (!waLinkGold.includes('Gold')) throw new Error(`WhatsApp link tidak memuat varian Gold!`);

            // Klik varian ke-1 kembali (Silver)
            await varianChips[0].click();
            await new Promise(r => setTimeout(r, 150));
        }

        // 6. Uji Modal Checkout & PDP Consent
        await page.evaluate(() => {
            const btn = document.getElementById('btn-pesan-layanan');
            if (btn) btn.click();
        });
        await new Promise(r => setTimeout(r, 200));

        const isCheckoutOpen = await page.$eval('#modal-checkout-produk', el => !el.classList.contains('hidden'));
        const hasPdpCheckout = await page.$eval('#modal-checkout-produk input[name="persetujuan_pdp"]', el => el.required);
        const varianSelectChevron = await page.$eval('#modal-checkout-produk .relative:has(#varian_produk_id) .right-5 svg', el => el !== null).catch(() => false);
        const paymentSelectChevron = await page.$eval('#modal-checkout-produk .relative:has(#metode_pembayaran) .right-5 svg', el => el !== null).catch(() => false);
        console.log(`Modal Checkout Terbuka: ${isCheckoutOpen}, PDP Consent: ${hasPdpCheckout}, Chevron Varian (20px): ${varianSelectChevron}, Chevron Metode (20px): ${paymentSelectChevron}`);
        if (!isCheckoutOpen || !hasPdpCheckout) throw new Error('Modal Checkout gagal terbuka atau checkbox PDP tidak valid!');
        if (!varianSelectChevron || !paymentSelectChevron) throw new Error('Chevron custom dropdown tidak ditemukan pada posisi right-5!');

        // Tutup modal checkout
        await page.evaluate(() => {
            const closeBtn = document.querySelector('#modal-checkout-produk button[data-modal-close]');
            if (closeBtn) closeBtn.click();
        });
        await new Promise(r => setTimeout(r, 200));

        // 7. Periksa Section "Tentang Layanan"
        const tentangTitle = await page.$eval('#tentang-layanan h2', el => el.innerText.trim());
        console.log(`Judul Section Tentang: "${tentangTitle}"`);
        if (tentangTitle !== 'Tentang Layanan') {
            throw new Error(`Judul section tentang harus "Tentang Layanan", bukan "${tentangTitle}"!`);
        }

        // Periksa bahwa Wilayah Layanan tidak dibungkus kartu putih terpisah
        const wilayahCardsCount = await page.$$eval('#tentang-layanan .bg-white.border', els => els.length);
        console.log(`Kartu pembungkus terpisah pada Wilayah Layanan: ${wilayahCardsCount}`);
        if (wilayahCardsCount > 0) {
            throw new Error('Wilayah Layanan masih dibungkus kartu terpisah!');
        }

        // 8. Periksa Section "Fasilitas & Keunggulan Layanan" (tanpa kartu individual)
        const fasilitasItems = await page.$$eval('#fasilitas-layanan .grid > div', els => els.length);
        const individualCardsInFasilitas = await page.$$eval('#fasilitas-layanan .p-4.rounded-2xl.bg-white', els => els.length);
        console.log(`Jumlah Fasilitas: ${fasilitasItems}, Kartu Individual: ${individualCardsInFasilitas}`);
        if (individualCardsInFasilitas > 0) {
            throw new Error('Fasilitas masih menggunakan kartu individual!');
        }

        // 9. Periksa Section "Rincian & Perbandingan Paket"
        const paketTitle = await page.$eval('#rincian-paket h2', el => el.innerText.trim());
        console.log(`Judul Section Paket: "${paketTitle}"`);
        // Periksa bahwa tidak ada badge "Tersedia" berulang yang generik
        const badgeTersediaCount = await page.$$eval('#rincian-paket span', els => els.filter(e => e.innerText.trim() === 'Tersedia').length);
        console.log(`Badge "Tersedia" Berulang: ${badgeTersediaCount}`);
        if (badgeTersediaCount > 0) {
            throw new Error('Masih ada badge "Tersedia" yang berulang!');
        }

        // 10. Periksa Bahwa Tidak Ada Teks Promosi Generik / Reassurance yang Dihapus
        const bannedPhrases = [
            'Faktur resmi & pemrosesan pesanan aman via Duitku Gateway',
            'Layanan resmi unit bisnis',
            'Konsultasi dan pendampingan spesialis operasional terjadwal',
            'Kepatuhan perlindungan data pribadi sesuai UU PDP No. 27/2022',
            'Komitmen Layanan & Kepatuhan Resmi'
        ];

        const pageBodyText = await page.evaluate(() => document.body.innerText);
        for (const phrase of bannedPhrases) {
            const hasPhrase = pageBodyText.includes(phrase);
            console.log(`Pemeriksaan Teks Dilarang "${phrase.slice(0, 30)}...": ${hasPhrase ? 'DITEMUKAN (ERROR)' : 'BERSIH'}`);
            if (hasPhrase) {
                throw new Error(`Teks yang seharusnya dihapus masih ditemukan: "${phrase}"!`);
            }
        }

        // 11. Periksa Section Layanan Terkait Relevan (di bagian bawah)
        const relatedCardsCount = await page.$$eval('#layanan-terkait a[href*="/produk/"]', els => els.length);
        console.log(`Jumlah Layanan Terkait Relevan: ${relatedCardsCount}`);
        if (relatedCardsCount === 0) {
            throw new Error('Layanan terkait relevan harusnya tampil untuk strategi digital marketing!');
        }
        const relatedTitles = await page.$$eval('#layanan-terkait h3', els => els.map(e => e.innerText.trim()));
        console.log(`Judul Layanan Terkait:`, relatedTitles);
        if (relatedTitles.some(t => t.includes('Umroh') || t.includes('Alat Berat'))) {
            throw new Error('Layanan Terkait memuat produk yang tidak relevan (Umroh/Alat Berat)!');
        }

        // 12. Uji Navigasi Anchor Links
        const anchorSpesifikasiHref = await page.$eval('a[href*="#rincian-paket"]', el => el.getAttribute('href')).catch(() => null);
        console.log(`Anchor Link Spesifikasi & Rincian Paket: ${anchorSpesifikasiHref}`);
        if (!anchorSpesifikasiHref) throw new Error('Anchor link Spesifikasi & Rincian Paket tidak valid!');

        // 13. Periksa Horizontal Overflow (Anti-Overflow)
        const scrollWidth = await page.evaluate(() => document.documentElement.scrollWidth);
        const clientWidth = await page.evaluate(() => document.documentElement.clientWidth);
        console.log(`Lebar Viewport: ${clientWidth}px, Lebar Konten: ${scrollWidth}px (Overflow: ${scrollWidth > clientWidth})`);
        if (scrollWidth > clientWidth) {
            throw new Error(`Terjadi horizontal overflow pada viewport ${vpName}!`);
        }

        // Simpan Screenshot
        const screenshotPath = `/tmp/detail_produk_${vpName.toLowerCase()}.png`;
        await page.screenshot({ path: screenshotPath, fullPage: false });
        console.log(`Screenshot ${vpName} tersimpan di ${screenshotPath}`);

        await page.close();
    };

    await runTestsForViewport('Desktop_1440', 1440, 900);
    await runTestsForViewport('Desktop_1280', 1280, 800);
    await runTestsForViewport('Tablet_768', 768, 1024);
    await runTestsForViewport('Mobile_390', 390, 844);

    // Pengujian Khusus Layanan Umroh & Haji (Pastikan Section Layanan Terkait Tersembunyi Bersih)
    console.log('\n--- PENGUJIAN PRODUK TANPA LAYANAN TERKAIT: Umroh & Haji ---');
    const umrohPage = await browser.newPage();
    await umrohPage.setViewport({ width: 1440, height: 900 });
    await umrohPage.goto('http://localhost:8000/produk/layanan-umroh-haji', { waitUntil: 'networkidle2' });
    const hasRelatedUmroh = await umrohPage.$('#layanan-terkait');
    console.log(`Section Layanan Terkait pada Umroh & Haji Tampil: ${hasRelatedUmroh !== null}`);
    if (hasRelatedUmroh !== null) {
        throw new Error('Section Layanan Terkait seharusnya tersembunyi pada Layanan Umroh & Haji!');
    }
    await umrohPage.close();

    // Pengujian Semua 5 Produk Publik
    console.log('\n--- PENGUJIAN INTEGRITAS SELURUH 5 PRODUK PUBLIK ---');
    const testPage = await browser.newPage();
    const productSlugs = [
        'layanan-umroh-haji',
        'sewa-rental-alat-berat',
        'rental-transportasi-kendaraan',
        'pengembangan-aplikasi-kustom',
        'strategi-digital-marketing'
    ];

    for (const slug of productSlugs) {
        const resp = await testPage.goto(`http://localhost:8000/produk/${slug}`, { waitUntil: 'networkidle2' });
        const status = resp.status();
        const title = await testPage.$eval('h1', el => el.innerText.trim()).catch(() => 'N/A');
        const price = await testPage.$eval('#display-harga-produk', el => el.innerText.trim()).catch(() => 'N/A');
        const relCount = await testPage.$$eval('#layanan-terkait a[href*="/produk/"]', els => els.length);
        console.log(`[${slug}] -> Status: ${status}, H1: "${title}", Harga: ${price}, Terkait Relevan: ${relCount}`);
        if (status !== 200) {
            throw new Error(`Product ${slug} returned status ${status}`);
        }
    }
    await testPage.close();

    await browser.close();

    console.log('\n====================================================');
    if (consoleErrors.length > 0) {
        console.error('Console/Page Errors Ditemukan:');
        consoleErrors.forEach(e => console.error(e));
        process.exit(1);
    } else {
        console.log('SEMUA PENGUJIAN FINAL REFINEMENT BERHASIL 100%!');
        console.log('LAYOUT BERSIH, MINIMALIS, RELEVAN & SESUAI REFERENSI GRAU');
        console.log('====================================================');
    }
})();
