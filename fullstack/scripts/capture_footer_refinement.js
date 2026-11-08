// Skrip Puppeteer verifikasi Final Footer Refinement across viewports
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

    // Helper to dismiss cookie banner
    const dismissBanner = async () => {
        await page.evaluate(() => {
            localStorage.setItem('spot_cookie_consent_v1', JSON.stringify({ essential: true, analytics: true, marketing: true }));
            const b = document.getElementById('spot-cookie-banner');
            if (b) b.remove();
        });
    };

    // 1. Desktop 1440x900 Light & Dark
    console.log('1. Mengambil Desktop 1440x900...');
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    
    let footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-1440-light.png') });
        console.log('✓ Disimpan: footer-refinement-1440-light.png');
    }

    // Switch to dark
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 400));
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-1440-dark.png') });
        console.log('✓ Disimpan: footer-refinement-1440-dark.png');
    }

    // 2. Desktop 1920x1080 Light & Dark
    console.log('2. Mengambil Desktop 1920x1080...');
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
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-1920-light.png') });
        console.log('✓ Disimpan: footer-refinement-1920-light.png');
    }

    // 3. Desktop 1280x800 Light
    console.log('3. Mengambil Desktop 1280x800...');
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
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-1280-light.png') });
        console.log('✓ Disimpan: footer-refinement-1280-light.png');
    }

    // 4. Tablet 768px Light
    console.log('4. Mengambil Tablet 768px...');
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
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-tablet-768-light.png') });
        console.log('✓ Disimpan: footer-refinement-tablet-768-light.png');
    }

    // 5. Mobile 390px Light & Dark
    console.log('5. Mengambil Mobile 390px...');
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
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-mobile-390-light.png') });
        console.log('✓ Disimpan: footer-refinement-mobile-390-light.png');
    }

    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 400));
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-mobile-390-dark.png') });
        console.log('✓ Disimpan: footer-refinement-mobile-390-dark.png');
    }

    // 6. Mobile 320px Light
    console.log('6. Mengambil Mobile 320px...');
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
        await footerEl.screenshot({ path: path.join(artifactDir, 'footer-refinement-mobile-320-light.png') });
        console.log('✓ Disimpan: footer-refinement-mobile-320-light.png');
    }

    await browser.close();
    console.log('Semua tangkapan layar verifikasi berhasil disimpan!');
}

run().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});

