// Skrip pengambilan full-page & section-transition screenshots untuk verifikasi spacing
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

    // 1. Desktop 1440x900 Light Mode Full Page
    console.log('1. Mengambil Desktop 1440x900 Full Page Light Mode...');
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await dismissBanner();
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        document.documentElement.classList.remove('dark');
    });
    await new Promise(r => setTimeout(r, 400));

    await page.screenshot({
        path: path.join(artifactDir, 'landing-spacing-desktop-light-full.png'),
        fullPage: true
    });
    console.log('✓ Disimpan: landing-spacing-desktop-light-full.png');

    // 2. Desktop 1440x900 Dark Mode Full Page
    console.log('2. Mengambil Desktop 1440x900 Full Page Dark Mode...');
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 400));

    await page.screenshot({
        path: path.join(artifactDir, 'landing-spacing-desktop-dark-full.png'),
        fullPage: true
    });
    console.log('✓ Disimpan: landing-spacing-desktop-dark-full.png');

    // 3. Mobile 390x844 Light Mode Full Page
    console.log('3. Mengambil Mobile 390x844 Full Page Light Mode...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.click('#btn-theme-toggle'); // Switch back to light
    await new Promise(r => setTimeout(r, 400));

    await page.screenshot({
        path: path.join(artifactDir, 'landing-spacing-mobile-light-full.png'),
        fullPage: true
    });
    console.log('✓ Disimpan: landing-spacing-mobile-light-full.png');

    // 4. Mobile 390x844 Dark Mode Full Page
    console.log('4. Mengambil Mobile 390x844 Full Page Dark Mode...');
    await page.click('#btn-theme-toggle'); // Switch to dark
    await new Promise(r => setTimeout(r, 400));

    await page.screenshot({
        path: path.join(artifactDir, 'landing-spacing-mobile-dark-full.png'),
        fullPage: true
    });
    console.log('✓ Disimpan: landing-spacing-mobile-dark-full.png');

    await browser.close();
    console.log('Semua screenshot full-page verifikasi spacing selesai!');
}

run().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});

