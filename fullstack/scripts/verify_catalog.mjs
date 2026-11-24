import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

(async () => {
    const screenshotDir = '/tmp/razenflow_verify';
    if (!fs.existsSync(screenshotDir)) {
        fs.mkdirSync(screenshotDir, { recursive: true });
    }

    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    try {
        const page = await browser.newPage();
        await page.setViewport({ width: 1440, height: 900 });

        // 1. Check ID
        console.log('--- TEST KATALOG (ID) ---');
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const dataID = await page.evaluate(() => {
            const h1 = document.querySelector('main h1');
            const p = document.querySelector('main h1 + p');
            const searchInput = document.querySelector('#katalog-search-input');
            const select = document.querySelector('#katalog-category-select') || document.querySelector('select[name="type"]') || document.querySelector('form select');
            const cards = document.querySelectorAll('.grid > div');

            return {
                title: h1 ? h1.textContent.trim() : null,
                desc: p ? p.textContent.trim() : null,
                searchPlaceholder: searchInput ? searchInput.getAttribute('placeholder') : null,
                hasFilter: !!select,
                cardsCount: cards.length
            };
        });

        console.log('ID Data:', dataID);
        await page.screenshot({ path: path.join(screenshotDir, 'katalog-desktop-id.png'), fullPage: false });

        // 2. Check EN
        console.log('\n--- TEST KATALOG (EN) ---');
        await page.goto('http://127.0.0.1:8000/lang/en', { waitUntil: 'networkidle0' });
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const dataEN = await page.evaluate(() => {
            const h1 = document.querySelector('main h1');
            const p = document.querySelector('main h1 + p');

            return {
                title: h1 ? h1.textContent.trim() : null,
                desc: p ? p.textContent.trim() : null
            };
        });

        console.log('EN Data:', dataEN);
        await page.screenshot({ path: path.join(screenshotDir, 'katalog-desktop-en.png'), fullPage: false });

        // Switch back to ID
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });

        // Assertions
        if (dataID.title !== 'Katalog Produk & Layanan') {
            throw new Error(`ID title mismatch: ${dataID.title}`);
        }
        if (dataID.desc !== 'Jelajahi beragam produk dan layanan RazenFlow.') {
            throw new Error(`ID desc mismatch: ${dataID.desc}`);
        }
        if (dataEN.title !== 'Products & Services Catalog') {
            throw new Error(`EN title mismatch: ${dataEN.title}`);
        }
        if (dataEN.desc !== 'Explore RazenFlow products and services.') {
            throw new Error(`EN desc mismatch: ${dataEN.desc}`);
        }

        console.log('\nALL KATALOG VERIFICATIONS PASSED SUCCESSFULLY!');

    } catch (err) {
        console.error('Katalog verification failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
