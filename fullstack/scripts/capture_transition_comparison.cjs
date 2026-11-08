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
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });

    console.log('Capturing Desktop Dark Mode Transition Viewport...');
    await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true }));
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        const banner = document.querySelector('#spot-cookie-banner');
        if (banner) banner.style.display = 'none';
    });
    await new Promise(r => setTimeout(r, 600));

    // Calculate clip that covers: bottom of wave, transition, Produk heading, and top of cards
    const clipArea = await page.evaluate(() => {
        const wave = document.querySelector('#hero-wave-container');
        const produk = document.querySelector('#produk');
        const waveRect = wave.getBoundingClientRect();
        const produkRect = produk.getBoundingClientRect();
        const startY = waveRect.top + window.scrollY + waveRect.height * 0.45;
        return {
            x: 0,
            y: Math.max(0, Math.round(startY)),
            width: 1440,
            height: 900
        };
    });

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'seamless-transition-desktop-dark.png'),
        clip: clipArea
    });

    console.log('Capturing Desktop Light Mode Transition Viewport...');
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        document.cookie = 'theme=light; path=/; max-age=31536000';
    });
    await new Promise(r => setTimeout(r, 500));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'seamless-transition-desktop-light.png'),
        clip: clipArea
    });

    console.log('Capturing Mobile (390px) Dark Mode Transition Viewport...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
    });
    await new Promise(r => setTimeout(r, 500));

    const mobileClip = await page.evaluate(() => {
        const wave = document.querySelector('#hero-wave-container');
        const waveRect = wave.getBoundingClientRect();
        const startY = waveRect.top + window.scrollY + waveRect.height * 0.45;
        return {
            x: 0,
            y: Math.max(0, Math.round(startY)),
            width: 390,
            height: 750
        };
    });

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'seamless-transition-mobile-dark.png'),
        clip: mobileClip
    });

    console.log('Capturing Mobile (390px) Light Mode Transition Viewport...');
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        document.cookie = 'theme=light; path=/; max-age=31536000';
    });
    await new Promise(r => setTimeout(r, 500));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'seamless-transition-mobile-light.png'),
        clip: mobileClip
    });

    await browser.close();
    console.log('Comparison screenshots captured!');
}

run().catch(err => {
    console.error(err);
    process.exit(1);
});

