// Skrip verifikasi visual dan pengambilan screenshot otomatis revisi final menggunakan Puppeteer
import puppeteer from 'puppeteer';
import path from 'path';
import fs from 'fs';

const artifactDir = '/Users/ahmad/.gemini/antigravity/brain/0772d0be-729e-4e89-b52b-26c79cebd8e4';
if (!fs.existsSync(artifactDir)) {
    fs.mkdirSync(artifactDir, { recursive: true });
}

async function runVerification() {
    console.log('Memulai browser headless Chromium...');
    const browser = await puppeteer.launch({
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });

    console.log('1. Membuka Homepage Bahasa Indonesia (Mode Terang)...');
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        localStorage.setItem('spot_cookie_consent_v1', JSON.stringify({ essential: true, analytics: true, marketing: true }));
        document.documentElement.classList.remove('dark');
        const banner = document.getElementById('spot-cookie-banner');
        if (banner) banner.remove();
    });
    await new Promise(r => setTimeout(r, 600));

    // Screenshot Navbar Desktop ID
    const headerEl = await page.$('#site-header');
    await headerEl.screenshot({ path: path.join(artifactDir, 'navbar-desktop-id.png') });
    console.log('✓ Disimpan: navbar-desktop-id.png');

    // Screenshot Hero Badge & Explore Button Light
    const heroEl = await page.$('#hero');
    await heroEl.screenshot({ path: path.join(artifactDir, 'hero-explore-badge-light.png') });
    console.log('✓ Disimpan: hero-explore-badge-light.png');

    // Screenshot Floating Controls Bottom-Left Light
    const floatEl = await page.$('#container-widget-chatbot');
    await floatEl.screenshot({ path: path.join(artifactDir, 'floating-controls-bottom-left.png') });
    console.log('✓ Disimpan: floating-controls-bottom-left.png');

    // Screenshot Footer Light Mode (White background)
    const footerEl = await page.$('#footer');
    await footerEl.screenshot({ path: path.join(artifactDir, 'footer-light-white.png') });
    console.log('✓ Disimpan: footer-light-white.png');

    // Screenshot Full Homepage Light Mode
    await page.screenshot({ path: path.join(artifactDir, 'homepage-light-id-full.png'), fullPage: true });
    console.log('✓ Disimpan: homepage-light-id-full.png');

    // 2. Beralih ke Mode Gelap
    console.log('2. Beralih ke Mode Gelap...');
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 600));

    // Screenshot Hero Dark Mode ID
    await heroEl.screenshot({ path: path.join(artifactDir, 'hero-explore-badge-dark.png') });
    console.log('✓ Disimpan: hero-explore-badge-dark.png');

    // Screenshot Floating Controls Bottom-Left Dark
    await floatEl.screenshot({ path: path.join(artifactDir, 'floating-controls-bottom-left-dark.png') });
    console.log('✓ Disimpan: floating-controls-bottom-left-dark.png');

    // Screenshot Footer Dark Mode Navy
    await footerEl.screenshot({ path: path.join(artifactDir, 'footer-dark-navy.png') });
    console.log('✓ Disimpan: footer-dark-navy.png');

    // Screenshot Full Homepage Dark Mode
    await page.screenshot({ path: path.join(artifactDir, 'homepage-dark-id-full.png'), fullPage: true });
    console.log('✓ Disimpan: homepage-dark-id-full.png');

    // 3. Tampilan Bahasa Inggris (Light Mode)
    console.log('3. Beralih ke Bahasa Inggris (Mode Terang)...');
    await page.goto('http://127.0.0.1:8000/?lang=en', { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        const banner = document.getElementById('spot-cookie-banner');
        if (banner) banner.remove();
    });
    await new Promise(r => setTimeout(r, 600));

    const headerEn = await page.$('#site-header');
    await headerEn.screenshot({ path: path.join(artifactDir, 'navbar-desktop-en.png') });
    console.log('✓ Disimpan: navbar-desktop-en.png');

    const heroEn = await page.$('#hero');
    await heroEn.screenshot({ path: path.join(artifactDir, 'hero-en-light.png') });
    console.log('✓ Disimpan: hero-en-light.png');

    // 4. Halaman Tentang Kami
    console.log('4. Membuka Halaman Tentang Kami (Mode Terang)...');
    await page.goto('http://127.0.0.1:8000/tentang-kami?lang=id', { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        const banner = document.getElementById('spot-cookie-banner');
        if (banner) banner.remove();
    });
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({ path: path.join(artifactDir, 'tentang-kami-page-light.png'), fullPage: true });
    console.log('✓ Disimpan: tentang-kami-page-light.png');

    console.log('5. Beralih ke Mode Gelap pada Tentang Kami...');
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 600));

    await page.screenshot({ path: path.join(artifactDir, 'tentang-kami-page-dark.png'), fullPage: true });
    console.log('✓ Disimpan: tentang-kami-page-dark.png');

    // 5. Mobile Viewport (390 x 844)
    console.log('6. Menguji Mobile Viewport...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
        const banner = document.getElementById('spot-cookie-banner');
        if (banner) banner.remove();
    });
    await new Promise(r => setTimeout(r, 600));

    // Screenshot Mobile Hero
    await page.screenshot({ path: path.join(artifactDir, 'mobile-view-hero.png') });
    console.log('✓ Disimpan: mobile-view-hero.png');

    // Buka Mobile Menu Drawer
    console.log('7. Membuka Menu Mobile...');
    await page.click('#mobile-menu-button');
    await new Promise(r => setTimeout(r, 400));
    await page.screenshot({ path: path.join(artifactDir, 'mobile-view-drawer.png') });
    console.log('✓ Disimpan: mobile-view-drawer.png');

    console.log('Semua screenshot verifikasi berhasil diambil!');
    await browser.close();
}

runVerification().catch(err => {
    console.error('Error saat capture screenshot:', err);
    process.exit(1);
});
