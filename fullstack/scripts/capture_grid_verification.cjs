const puppeteer = require('puppeteer');
const path = require('path');
const fs = require('fs');

const ARTIFACT_DIR = '/Users/ahmad/.gemini/antigravity/brain/e1a60be1-637d-405a-b2c5-61daeaa23f9b';
if (!fs.existsSync(ARTIFACT_DIR)) fs.mkdirSync(ARTIFACT_DIR, { recursive: true });

const VIEWPORTS = [
    { name: 'desktop-1920x1080', width: 1920, height: 1080 },
    { name: 'desktop-1440x900', width: 1440, height: 900 },
    { name: 'laptop-1280x800', width: 1280, height: 800 },
    { name: 'tablet-768px', width: 768, height: 1024 },
    { name: 'mobile-390px', width: 390, height: 844 },
    { name: 'mobile-320px', width: 320, height: 640 },
];

async function run() {
    console.log('Memulai verifikasi Chrome Puppeteer...');
    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    const consoleErrors = [];
    page.on('console', msg => {
        if (msg.type() === 'error') consoleErrors.push(msg.text());
    });
    page.on('pageerror', err => consoleErrors.push(err.message));

    async function setMode(mode) {
        await page.evaluate((m) => {
            localStorage.setItem('theme', m);
            localStorage.setItem('spot_cookie_consent_v1', JSON.stringify({ essential: true, analytics: true, marketing: true }));
            if (m === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            const banner = document.getElementById('spot-cookie-banner');
            if (banner) banner.remove();
        }, mode);
        await new Promise(r => setTimeout(r, 400));
    }

    // 1. Verifikasi Desktop 1440x900 Light & Dark Mode
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle2' });

    // Mode Terang 1440x900
    await setMode('light');
    let hero = await page.$('#hero');
    await hero.screenshot({ path: path.join(ARTIFACT_DIR, 'hero-light-1440x900.png') });
    console.log('✓ Screenshot hero-light-1440x900.png');

    // Zoom-in area transisi grid menuju gelombang (Mode Terang)
    const clipTransition = { x: 200, y: 300, width: 1040, height: 480 };
    await page.screenshot({ path: path.join(ARTIFACT_DIR, 'hero-grid-transition-light.png'), clip: clipTransition });
    console.log('✓ Screenshot hero-grid-transition-light.png');

    // Mode Gelap 1440x900
    await setMode('dark');
    hero = await page.$('#hero');
    await hero.screenshot({ path: path.join(ARTIFACT_DIR, 'hero-dark-1440x900.png') });
    console.log('✓ Screenshot hero-dark-1440x900.png');

    // Zoom-in area transisi grid menuju gelombang (Mode Gelap)
    await page.screenshot({ path: path.join(ARTIFACT_DIR, 'hero-grid-transition-dark.png'), clip: clipTransition });
    console.log('✓ Screenshot hero-grid-transition-dark.png');

    // 2. Loop Semua Resolusi Spesifikasi (1920x1080, 1440x900, 1280x800, 768px, 390px, 320px)
    for (const vp of VIEWPORTS) {
        await page.setViewport({ width: vp.width, height: vp.height, deviceScaleFactor: 2 });
        await new Promise(r => setTimeout(r, 200));

        // Light mode
        await setMode('light');
        hero = await page.$('#hero');
        await hero.screenshot({ path: path.join(ARTIFACT_DIR, `hero-light-${vp.name}.png`) });

        // Dark mode
        await setMode('dark');
        hero = await page.$('#hero');
        await hero.screenshot({ path: path.join(ARTIFACT_DIR, `hero-dark-${vp.name}.png`) });

        // Check horizontal overflow
        const hasOverflow = await page.evaluate(() => {
            return document.documentElement.scrollWidth > window.innerWidth || document.body.scrollWidth > window.innerWidth;
        });
        console.log(`Viewport ${vp.name} (${vp.width}x${vp.height}): Overflow = ${hasOverflow}`);
    }

    // Full section hero + produk awal untuk memeriksa tidak ada garis batas mendadak
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 1.5 });
    await setMode('light');
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'hero-to-product-seamless-light.png'),
        clip: { x: 0, y: 500, width: 1440, height: 800 }
    });
    await setMode('dark');
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'hero-to-product-seamless-dark.png'),
        clip: { x: 0, y: 500, width: 1440, height: 800 }
    });
    console.log('✓ Screenshot hero-to-product-seamless light & dark');

    console.log('Console errors count:', consoleErrors.length);
    if (consoleErrors.length > 0) {
        console.log('Errors:', consoleErrors);
    }

    await browser.close();
    console.log('Semua pengujian dan screenshot selesai disimpan ke:', ARTIFACT_DIR);
}

run().catch(err => {
    console.error('Error saat verifikasi:', err);
    process.exit(1);
});

