const puppeteer = require('puppeteer');
const path = require('path');
const fs = require('fs');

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

    console.log('1. Capturing Homepage Hero & Transition (Dark Mode)...');
    await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle2' });
    // Ensure dark mode and accept cookies
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true, analytics: true, marketing: true }));
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        const banner = document.querySelector('#spot-cookie-banner');
        if (banner) banner.style.display = 'none';
    });
    await page.waitForTimeout ? page.waitForTimeout(1000) : new Promise(r => setTimeout(r, 1000));

    // Capture Hero to Produk transition area
    const transitionBox = await page.evaluate(() => {
        const heroWave = document.querySelector('#hero-wave-container');
        const produk = document.querySelector('#produk');
        const waveRect = heroWave ? heroWave.getBoundingClientRect() : null;
        const produkRect = produk ? produk.getBoundingClientRect() : null;
        return {
            x: 0,
            y: Math.max(0, (waveRect ? waveRect.top + window.scrollY - 50 : 600)),
            width: window.innerWidth,
            height: 800
        };
    });

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-hero-to-produk-transition-dark.png'),
        clip: transitionBox
    });

    console.log('2. Capturing Footer Dark Mode Desktop...');
    // Scroll to footer
    await page.evaluate(() => {
        const footer = document.querySelector('#footer');
        if (footer) footer.scrollIntoView();
    });
    await new Promise(r => setTimeout(r, 600));

    const footerElement = await page.$('#footer');
    if (footerElement) {
        await footerElement.screenshot({
            path: path.join(ARTIFACT_DIR, 'final-footer-dark-desktop.png')
        });
    }

    console.log('3. Capturing Footer Light Mode Desktop...');
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        document.cookie = 'theme=light; path=/; max-age=31536000';
    });
    await new Promise(r => setTimeout(r, 500));
    if (footerElement) {
        await footerElement.screenshot({
            path: path.join(ARTIFACT_DIR, 'final-footer-light-desktop.png')
        });
    }

    console.log('4. Capturing Footer Mobile (390px)...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        const footer = document.querySelector('#footer');
        if (footer) footer.scrollIntoView();
    });
    await new Promise(r => setTimeout(r, 500));
    const mobileFooter = await page.$('#footer');
    if (mobileFooter) {
        await mobileFooter.screenshot({
            path: path.join(ARTIFACT_DIR, 'final-footer-dark-mobile.png')
        });
    }

    // Reset viewport to desktop
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });

    console.log('5. Capturing Halaman Semua Produk (/produk) in Dark Mode...');
    await page.goto(`${BASE_URL}/produk`, { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true, analytics: true, marketing: true }));
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        const banner = document.querySelector('#spot-cookie-banner');
        if (banner) banner.style.display = 'none';
    });
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-produk-page-dark.png'),
        fullPage: false
    });

    console.log('6. Capturing Halaman Hubungi Kami (/hubungi-kami) in Dark Mode...');
    await page.goto(`${BASE_URL}/hubungi-kami`, { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true, analytics: true, marketing: true }));
        document.documentElement.classList.add('dark');
        document.cookie = 'theme=dark; path=/; max-age=31536000';
        const banner = document.querySelector('#spot-cookie-banner');
        if (banner) banner.style.display = 'none';
    });
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({
        path: path.join(ARTIFACT_DIR, 'final-hubungi-kami-dark.png'),
        fullPage: false
    });

    console.log('7. Capturing Detail Produk in Dark Mode...');
    // Find first product slug
    const firstSlug = await page.evaluate(async (baseUrl) => {
        const res = await fetch(`${baseUrl}/produk`);
        const text = await res.text();
        const match = text.match(/\/produk\/([a-zA-Z0-9_-]+)/);
        return match ? match[1] : null;
    }, BASE_URL);

    if (firstSlug) {
        console.log(`Found product slug: ${firstSlug}`);
        await page.goto(`${BASE_URL}/produk/${firstSlug}`, { waitUntil: 'networkidle2' });
        await page.evaluate(() => {
            localStorage.setItem('theme', 'dark');
            localStorage.setItem('razen_cookie_consent', JSON.stringify({ functional: true, analytics: true, marketing: true }));
            document.documentElement.classList.add('dark');
            const banner = document.querySelector('#spot-cookie-banner');
            if (banner) banner.style.display = 'none';
        });
        await new Promise(r => setTimeout(r, 600));

        await page.screenshot({
            path: path.join(ARTIFACT_DIR, 'final-detail-produk-dark.png'),
            fullPage: false
        });
    }

    console.log('8. Testing Theme Persistence Across Navigation...');
    // Set theme to dark on homepage, navigate to /produk and verify html.dark
    await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'dark');
        document.documentElement.classList.add('dark');
    });
    await page.goto(`${BASE_URL}/produk`, { waitUntil: 'networkidle2' });
    const isDarkOnProduk = await page.evaluate(() => document.documentElement.classList.contains('dark'));
    
    await page.goto(`${BASE_URL}/hubungi-kami`, { waitUntil: 'networkidle2' });
    const isDarkOnKontak = await page.evaluate(() => document.documentElement.classList.contains('dark'));

    console.log('Theme persistence test:', { isDarkOnProduk, isDarkOnKontak });

    await browser.close();
    console.log('All screenshots captured successfully!');
}

run().catch(err => {
    console.error('Error during capture:', err);
    process.exit(1);
});
