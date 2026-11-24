import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

const outputDir = '/tmp/razenflow_verify';
if (!fs.existsSync(outputDir)) {
    fs.mkdirSync(outputDir, { recursive: true });
}

async function verify() {
    console.log('Launching browser to test full RazenFlow redesign with all Skyshi features...');
    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    const errors = [];
    page.on('pageerror', err => errors.push(err.toString()));
    page.on('console', msg => {
        if (msg.type() === 'error') errors.push(msg.text());
    });

    // 1. Desktop 1440px
    console.log('Testing Desktop 1440px...');
    await page.setViewport({ width: 1440, height: 900 });
    await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle2' });

    await new Promise(r => setTimeout(r, 600));

    // Full page screenshot
    await page.screenshot({ path: path.join(outputDir, 'razenflow-full-1440.png'), fullPage: true });

    // Hero screenshot
    const heroEl = await page.$('#hero');
    if (heroEl) {
        await heroEl.screenshot({ path: path.join(outputDir, 'razenflow-hero-1440.png') });
    }

    // Ekosistem Marquee screenshot
    const ekoEl = await page.$('#ekosistem');
    if (ekoEl) {
        await ekoEl.screenshot({ path: path.join(outputDir, 'razenflow-marquee-1440.png') });
    }

    // Scroll to Tentang & Produk
    console.log('Testing Connected Flow Node on scroll...');
    await page.evaluate(() => window.scrollTo({ top: 1100, behavior: 'smooth' }));
    await new Promise(r => setTimeout(r, 600));

    // Test Flow Node element existence and transform
    const nodeTransform = await page.evaluate(() => {
        const el = document.getElementById('flow-node-element');
        return el ? { opacity: el.style.opacity, transform: el.style.transform } : null;
    });
    console.log('Flow Node state at scroll 1100:', nodeTransform);

    // Test Category Tabs
    console.log('Testing Category Tabs...');
    const tab2 = await page.$('[data-product-tab="1"]');
    if (tab2) {
        await tab2.click();
        await new Promise(r => setTimeout(r, 300));
    }
    const tabAll = await page.$('[data-product-tab="all"]');
    if (tabAll) {
        await tabAll.click();
        await new Promise(r => setTimeout(r, 300));
    }

    // Test Carousel Next button
    console.log('Testing Carousel navigation...');
    const carouselNext = await page.$('#carousel-next-btn');
    if (carouselNext) {
        await carouselNext.click();
        await new Promise(r => setTimeout(r, 400));
    }

    const produkSec = await page.$('#produk');
    if (produkSec) {
        await produkSec.screenshot({ path: path.join(outputDir, 'razenflow-products-1440.png') });
    }

    // Scroll to Cara Kerja (Sticky panels)
    console.log('Testing Cara Kerja Sticky panels...');
    await page.evaluate(() => {
        const sec = document.getElementById('cara-kerja');
        if (sec) sec.scrollIntoView();
    });
    await new Promise(r => setTimeout(r, 600));

    const procEl = await page.$('#cara-kerja');
    if (procEl) {
        await procEl.screenshot({ path: path.join(outputDir, 'razenflow-process-1440.png') });
    }

    // Test FAQ Multi-Open
    console.log('Testing FAQ Multi-Open Accordion...');
    await page.evaluate(() => {
        const faqSec = document.getElementById('faq');
        if (faqSec) faqSec.scrollIntoView();
    });
    await new Promise(r => setTimeout(r, 500));

    const faqSummaries = await page.$$('#faq details summary');
    if (faqSummaries[0]) await faqSummaries[0].click();
    await new Promise(r => setTimeout(r, 200));
    if (faqSummaries[1]) await faqSummaries[1].click();
    await new Promise(r => setTimeout(r, 300));

    // Verify both are open
    const openFaqCount = await page.evaluate(() => {
        return document.querySelectorAll('#faq details[open]').length;
    });
    console.log('Open FAQ items count (expected >= 2):', openFaqCount);

    const faqEl = await page.$('#faq');
    if (faqEl) {
        await faqEl.screenshot({ path: path.join(outputDir, 'razenflow-faq-1440.png') });
    }

    // Scroll back to top to verify reverse motion
    console.log('Testing reverse scroll back to top...');
    await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'smooth' }));
    await new Promise(r => setTimeout(r, 600));

    // Responsive captures
    const viewports = [
        { name: '1920', width: 1920, height: 1080 },
        { name: '768', width: 768, height: 1024 },
        { name: '390', width: 390, height: 844 },
        { name: '320', width: 320, height: 568 }
    ];

    for (const vp of viewports) {
        console.log(`Capturing viewport ${vp.name}...`);
        await page.setViewport({ width: vp.width, height: vp.height });
        await new Promise(r => setTimeout(r, 400));
        await page.screenshot({ path: path.join(outputDir, `razenflow-${vp.name}.png`), fullPage: false });
    }

    console.log('All verifications completed! Total browser errors:', errors.length);
    if (errors.length) {
        console.log('Errors:', errors);
    }

    await browser.close();
}

verify().catch(err => {
    console.error('Error verifying redesign:', err);
    process.exit(1);
});
