// Skrip Puppeteer verifikasi penyesuaian Hero Soft Blue Ambient Glow, Kecepatan Gelombang, Tombol Lihat Detail, dan Footer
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
    await page.setViewport({ width: 1440, height: 900, deviceScaleFactor: 2 });

    console.log('1. Membuka Beranda Light Mode...');
    await page.goto('http://127.0.0.1:8000/?lang=id', { waitUntil: 'networkidle2' });
    await page.evaluate(() => {
        localStorage.setItem('theme', 'light');
        localStorage.setItem('spot_cookie_consent_v1', JSON.stringify({ essential: true, analytics: true, marketing: true }));
        document.documentElement.classList.remove('dark');
        const banner = document.getElementById('spot-cookie-banner');
        if (banner) banner.remove();
    });
    await new Promise(r => setTimeout(r, 600));

    // Screenshot 1: Hero Light Mode dengan Soft Blue Ambient Glow
    const heroEl = await page.$('#hero');
    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'final-hero-light-desktop.png') });
        console.log('✓ Disimpan: final-hero-light-desktop.png');
    }

    // Screenshot 2: Section Produk & Layanan (Lihat Detail & Tanpa Label Kategori)
    const produkEl = await page.$('#produk');
    if (produkEl) {
        await produkEl.screenshot({ path: path.join(artifactDir, 'final-produk-section-light.png') });
        console.log('✓ Disimpan: final-produk-section-light.png');
    }

    // Screenshot 3: Footer Light Mode
    const footerEl = await page.$('#footer');
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'final-footer-light.png') });
        console.log('✓ Disimpan: final-footer-light.png');
    }

    // Screenshot 4: Beralih ke Dark Mode
    console.log('2. Beralih ke Dark Mode...');
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 600));

    // Screenshot Hero Dark Mode (Navy #071126 Asli, Tanpa Glow, Logo Putih)
    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'final-hero-dark-desktop.png') });
        console.log('✓ Disimpan: final-hero-dark-desktop.png');
    }

    // Screenshot Footer Dark Mode
    if (footerEl) {
        await footerEl.screenshot({ path: path.join(artifactDir, 'final-footer-dark.png') });
        console.log('✓ Disimpan: final-footer-dark.png');
    }

    // Screenshot Section Produk Dark Mode
    if (produkEl) {
        await produkEl.screenshot({ path: path.join(artifactDir, 'final-produk-section-dark.png') });
        console.log('✓ Disimpan: final-produk-section-dark.png');
    }

    // Screenshot 5: Animasi Gelombang Lebih Dinamis (~5.9s cycle)
    console.log('3. Mengambil frame gelombang...');
    await page.evaluate(() => window.scrollTo(0, 0));
    await new Promise(r => setTimeout(r, 400));
    const waveEl = await page.$('#hero-wave-container');
    if (waveEl) {
        await waveEl.screenshot({ path: path.join(artifactDir, 'final-wave-frame-0s.png') });
        await new Promise(r => setTimeout(r, 1000));
        await waveEl.screenshot({ path: path.join(artifactDir, 'final-wave-frame-1s.png') });
        await new Promise(r => setTimeout(r, 1000));
        await waveEl.screenshot({ path: path.join(artifactDir, 'final-wave-frame-2s.png') });
        console.log('✓ Disimpan: final-wave-frame 0s, 1s, 2s');
    }

    // Screenshot 6: Mobile Viewport 390x844
    console.log('4. Memeriksa Mobile Viewport 390x844...');
    await page.setViewport({ width: 390, height: 844, deviceScaleFactor: 2 });
    await page.evaluate(() => window.scrollTo(0, 0));
    await new Promise(r => setTimeout(r, 400));

    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'final-hero-mobile-dark.png') });
        console.log('✓ Disimpan: final-hero-mobile-dark.png');
    }

    // Kembali ke Light Mode untuk cek Mobile Hero Light
    await page.click('#btn-theme-toggle');
    await new Promise(r => setTimeout(r, 600));

    if (heroEl) {
        await heroEl.screenshot({ path: path.join(artifactDir, 'final-hero-mobile-light.png') });
        console.log('✓ Disimpan: final-hero-mobile-light.png');
    }

    await browser.close();
    console.log('Semua verifikasi visual selesai!');
}

run().catch(err => {
    console.error('Error:', err);
    process.exit(1);
});
