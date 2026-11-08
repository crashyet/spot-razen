// Skrip verifikasi visual Hero Light Glow & Footer Refinement
import puppeteer from 'puppeteer';
import path from 'path';

const artifactDir = '/Users/ahmad/.gemini/antigravity/brain/0772d0be-729e-4e89-b52b-26c79cebd8e4';

async function run() {
    console.log('Meluncurkan headless Chrome...');
    const browser = await puppeteer.launch({
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    const dismissBanner = async () => {
        await page.evaluate(() => {
            localStorage.setItem('spot_cookie_consent_v1', JSON.stringify({ essential: true, analytics: true, marketing: true }));
            const b = document.getElementById('spot-cookie-banner');
            if (b) b.remove();
        });
    };

    // 1. Desktop 1440x900 - Hero Light Mode (Glow Diperkuat)
    console.log('1. Mengambil Hero Light Mode (1440x900)...');
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));

    const heroEl = await page.$('#hero');
    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'refined-hero-light-glow-desktop.png') });
        console.log('✓ Disimpan: refined-hero-light-glow-desktop.png');
    }

    // 2. Desktop 1440x900 - Footer Light Mode
    console.log('2. Mengambil Footer Light Mode (1440x900)...');
    let footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-light-desktop.png') });
        console.log('✓ Disimpan: refined-footer-light-desktop.png');
    }

    // 3. Desktop 1440x900 - Dark Mode (Hero & Footer)
    console.log('3. Beralih ke Dark Mode...');
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 400));

    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'refined-hero-dark-desktop.png') });
        console.log('✓ Disimpan: refined-hero-dark-desktop.png');
    }

    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-dark-desktop.png') });
        console.log('✓ Disimpan: refined-footer-dark-desktop.png');
    }

    // 4. Viewport 1920x1080 Footer Light
    console.log('4. Mengambil Footer 1920x1080...');
    await page.setViewport({ width: 1920, height: 1080, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-1920-light.png') });
        console.log('✓ Disimpan: refined-footer-1920-light.png');
    }

    // 5. Viewport 1280x800 Footer Light
    console.log('5. Mengambil Footer 1280x800...');
    await page.setViewport({ width: 1280, height: 800, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-1280-light.png') });
        console.log('✓ Disimpan: refined-footer-1280-light.png');
    }

    // 6. Viewport 768px Tablet Footer Light
    console.log('6. Mengambil Footer Tablet 768px...');
    await page.setViewport({ width: 768, height: 1024, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-tablet-768-light.png') });
        console.log('✓ Disimpan: refined-footer-tablet-768-light.png');
    }

    // 7. Viewport 390px Mobile Footer Light & Dark
    console.log('7. Mengambil Footer Mobile 390px...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-mobile-390-light.png') });
        console.log('✓ Disimpan: refined-footer-mobile-390-light.png');
    }

    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 400));
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-mobile-390-dark.png') });
        console.log('✓ Disimpan: refined-footer-mobile-390-dark.png');
    }

    // 8. Viewport 320px Mobile Footer Light
    console.log('8. Mengambil Footer Mobile 320px...');
    await page.setViewport({ width: 320, height: 568, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'refined-footer-mobile-320-light.png') });
        console.log('✓ Disimpan: refined-footer-mobile-320-light.png');
    }

    await browser.close();
    console.log('Semua gambar verifikasi berhasil ditangkap!');
}

run().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});

