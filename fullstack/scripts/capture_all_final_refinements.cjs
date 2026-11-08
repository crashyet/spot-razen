const puppeteer = require('puppeteer');
const path = require('path');

const ARTIFACT_DIR = '/Users/ahmad/.gemini/antigravity/brain/0772d0be-729e-4e89-b52b-26c79cebd8e4';
const BASE_URL = 'http://127.0.0.1:8000';

async function run() {
    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    const jsErrors = [];
    page.on('pageerror', err => jsErrors.push(err.message));
    page.on('console', msg => {
        if (msg.type() === 'error') jsErrors.push(msg.text());
    });

    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });

    // Helper to dismiss cookies and set theme
    async function setupPageTheme(theme) {
        await page.evaluate((th) => {
            localStorage.setItem('theme', th);
            localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true, analytics: true }));
            if (th === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            document.cookie = `theme=${th}; path=/; max-age=31536000`;
            const banner = document.querySelector('#spot-cookie-banner');
            if (banner) banner.style.display = 'none';
        }, theme);
    }

    console.log('1. Homepage Light Mode (Extended wave reaching behind Produk & Layanan heading)...');
    await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 700));

    // Capture transition viewport
    const lightWaveClip = await page.evaluate(() => {
        const wave = document.querySelector('#hero-wave-container');
        const waveRect = wave.getBoundingClientRect();
        const startY = waveRect.top + window.scrollY + waveRect.height * 0.35;
        return {
            x: 0,
            y: Math.max(0, Math.round(startY)),
            width: 1440,
            height: 850
        };
    });

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-homepage-light-wave-extended.png'),
        clip: lightWaveClip
    });

    console.log('2. Homepage Dark Mode comparison...');
    await setupPageTheme('dark');
    await new Promise(r => setTimeout(r, 700));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-homepage-dark-comparison.png'),
        clip: lightWaveClip
    });

    console.log('3. Tentang Kami Light Mode Full Page...');
    await page.goto(`${BASE_URL}/tentang-kami`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-tentang-kami-light-full.png'),
        fullPage: true
    });

    console.log('4. Tentang Kami Dark Mode Full Page...');
    await setupPageTheme('dark');
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-tentang-kami-dark-full.png'),
        fullPage: true
    });

    console.log('5. Produk Light Mode Full Page...');
    await page.goto(`${BASE_URL}/produk`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-produk-light-full.png'),
        fullPage: true
    });

    console.log('6. Produk Dark Mode Full Page...');
    await setupPageTheme('dark');
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-produk-dark-full.png'),
        fullPage: true
    });

    console.log('7. Mobile Views (390px)...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });

    // Mobile Tentang Kami Light
    await page.goto(`${BASE_URL}/tentang-kami`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-tentang-kami-mobile-light.png'),
        fullPage: false
    });

    // Mobile Tentang Kami Dark
    await setupPageTheme('dark');
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-tentang-kami-mobile-dark.png'),
        fullPage: false
    });

    // Mobile Produk Light
    await page.goto(`${BASE_URL}/produk`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-produk-mobile-light.png'),
        fullPage: false
    });

    // Mobile Produk Dark
    await setupPageTheme('dark');
    await new Promise(r => setTimeout(r, 500));
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-produk-mobile-dark.png'),
        fullPage: false
    });

    // Mobile Homepage Wave Light
    await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle2' });
    await setupPageTheme('light');
    await new Promise(r => setTimeout(r, 500));
    const mobileWaveClip = await page.evaluate(() => {
        const wave = document.querySelector('#hero-wave-container');
        const waveRect = wave.getBoundingClientRect();
        const startY = waveRect.top + window.scrollY + waveRect.height * 0.35;
        return {
            x: 0,
            y: Math.max(0, Math.round(startY)),
            width: 390,
            height: 700
        };
    });
    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-homepage-mobile-light-wave.png'),
        clip: mobileWaveClip
    });

    await browser.close();

    console.log('JS Errors recorded:', jsErrors);
    console.log('All screenshots captured successfully!');
}

run().catch(err => {
    console.error(err);
    process.exit(1);
});

