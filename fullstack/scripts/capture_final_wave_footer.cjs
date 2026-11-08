const puppeteer = require('puppeteer');
const path = require('path');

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

    // 1. Desktop 1440x900 - Light Mode Hero & Wave
    console.log('1. Mengambil Desktop 1440x900 Light Mode Hero & Wave...');
    await page.setViewport({ width: 1440, height: 1100, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 600));

    // Screenshot of Hero extending down into Produk heading (Light Mode)
    await page.screenshot({
        path: path.join(artifactDir, 'final-hero-wave-light-1440.png'),
        clip: { x: 0, y: 0, width: 1440, height: 1100 }
    });
    console.log('✓ Disimpan: final-hero-wave-light-1440.png');

    // 2. Desktop 1440x900 - Dark Mode Hero & Wave (Verifikasi TIDAK ADA CLIPPING)
    console.log('2. Mengambil Desktop 1440x900 Dark Mode Hero & Wave...');
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        document.documentElement.classList.add('dark');
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark: true } }));
    });
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(artifactDir, 'final-hero-wave-dark-1440.png'),
        clip: { x: 0, y: 0, width: 1440, height: 1100 }
    });
    console.log('✓ Disimpan: final-hero-wave-dark-1440.png');

    // 3. Footer Desktop 1440x900 - Dark Mode & Light Mode
    console.log('3. Mengambil Footer Desktop 1440x900...');
    let footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'final-restored-footer-dark-1440.png') });
        console.log('✓ Disimpan: final-restored-footer-dark-1440.png');
    }

    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark: false } }));
    });
    await new Promise(r => setTimeout(r, 400));
    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'final-restored-footer-light-1440.png') });
        console.log('✓ Disimpan: final-restored-footer-light-1440.png');
    }

    // 4. Mobile 390px - Hero & Footer
    console.log('4. Mengambil Mobile 390px...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 3 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        document.documentElement.classList.add('dark');
    });
    await new Promise(r => setTimeout(r, 400));
    
    await page.screenshot({
        path: path.join(artifactDir, 'final-hero-wave-mobile-dark-390.png'),
        clip: { x: 0, y: 0, width: 390, height: 844 }
    });
    console.log('✓ Disimpan: final-hero-wave-mobile-dark-390.png');

    footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'final-restored-footer-mobile-dark-390.png') });
        console.log('✓ Disimpan: final-restored-footer-mobile-dark-390.png');
    }

    // 5. Full Viewports Check (1920, 1280, 768, 320)
    console.log('5. Viewport Checks (1920, 1280, 768, 320)...');
    for (const vp of [{ w: 1920, h: 1080 }, { w: 1280, h: 800 }, { w: 768, h: 1024 }, { w: 320, h: 640 }]) {
        await page.setViewport({ width: vp.w, height: vp.h, deviceScaleFactor: 2 });
        await page.evaluate(() => {
            localStorage.setItem('theme', 'dark');
            document.documentElement.classList.add('dark');
        });
        await new Promise(r => setTimeout(r, 300));
        footerEl = await page.$('#footer');
        if (footerEl) {
            await footerEl.screenshot({ path: path.join(artifactDir, `final-footer-dark-${vp.w}.png`) });
            console.log(`✓ Disimpan: final-footer-dark-${vp.w}.png`);
        }
    }

    await browser.close();
    console.log('Semua verifikasi tangkapan layar selesai!');
}

run().catch(console.error);

