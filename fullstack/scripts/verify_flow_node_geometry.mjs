import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

const outputDir = '/tmp/razenflow_verify';
if (!fs.existsSync(outputDir)) {
    fs.mkdirSync(outputDir, { recursive: true });
}

async function verifyFlowNodeGeometry() {
    console.log('Launching Chrome to verify Flow Node geometry fix...');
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

    // 1. Desktop 1440px - Focus on Tentang -> Produk transition
    console.log('--- 1. Testing Desktop 1440px Geometry ---');
    await page.setViewport({ width: 1440, height: 900 });
    await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle2' });
    await new Promise(r => setTimeout(r, 400));

    // Scroll to transition area
    await page.evaluate(() => window.scrollTo(0, 1100));
    await new Promise(r => setTimeout(r, 600));

    // Capture the exact same clip area as before: y=400, height=900
    await page.screenshot({
        path: '/tmp/after_fix_produk_heading.png',
        clip: { x: 0, y: 400, width: 1440, height: 900 }
    });
    console.log('Saved /tmp/after_fix_produk_heading.png for direct before/after comparison');

    // 2. Measure DOM elements vs Path geometry
    const collisionAudit = await page.evaluate(() => {
        const track = document.getElementById('flow-node-track-container');
        const trackTop = track.getBoundingClientRect().top + window.scrollY;
        const pathEl = document.getElementById('flow-node-path');
        const totalLen = pathEl.getTotalLength();

        const samples = [];
        for (let s = 0; s <= totalLen; s += 6) {
            const pt = pathEl.getPointAtLength(s);
            samples.push({ s, x: pt.x, y: pt.y });
        }

        const elements = [];
        document.querySelectorAll('#flow-node-track-container *').forEach(el => {
            if (el.closest('svg')) return;
            const tag = el.tagName.toLowerCase();
            if (!['h1', 'h2', 'h3', 'h4', 'p', 'a', 'button', 'span', 'article', 'details', 'form'].includes(tag) &&
                !el.classList.contains('skyshi-card') && !el.classList.contains('sticky-step-card')) return;

            const r = el.getBoundingClientRect();
            if (r.width === 0 || r.height === 0) return;
            elements.push({
                tag,
                text: el.innerText ? el.innerText.slice(0, 35).replace(/\n/g, ' ') : '',
                top: Math.round(r.top + window.scrollY - trackTop),
                bottom: Math.round(r.bottom + window.scrollY - trackTop),
                left: Math.round(r.left),
                right: Math.round(r.right)
            });
        });

        const collisions = [];
        elements.forEach(el => {
            const pts = samples.filter(p => p.y >= el.top && p.y <= el.bottom);
            for (const p of pts) {
                if (p.x >= el.left && p.x <= el.right) {
                    collisions.push({
                        tag: el.tag,
                        text: el.text,
                        point: { x: Math.round(p.x), y: Math.round(p.y) },
                        bounds: { top: el.top, bottom: el.bottom, left: el.left, right: el.right }
                    });
                    break;
                }
            }
        });

        // Specifically check Produk Header elements clearance
        const produkBadge = document.querySelector('#produk > div:first-child span');
        const produkTitle = document.querySelector('#produk h2');
        const produkDesc = document.querySelector('#produk p');
        const rBadge = produkBadge?.getBoundingClientRect();
        const rTitle = produkTitle?.getBoundingClientRect();
        const rDesc = produkDesc?.getBoundingClientRect();

        return {
            pathD: pathEl.getAttribute('d'),
            totalLen: Math.round(totalLen),
            collisionsCount: collisions.length,
            collisions,
            produkHeadingY: {
                badgeTop: rBadge ? Math.round(rBadge.top + window.scrollY - trackTop) : null,
                titleTop: rTitle ? Math.round(rTitle.top + window.scrollY - trackTop) : null,
                titleBottom: rTitle ? Math.round(rTitle.bottom + window.scrollY - trackTop) : null,
                descBottom: rDesc ? Math.round(rDesc.bottom + window.scrollY - trackTop) : null
            }
        };
    });

    console.log('Collision Audit 1440px:', {
        collisionsCount: collisionAudit.collisionsCount,
        collisions: collisionAudit.collisions,
        produkHeadingY: collisionAudit.produkHeadingY
    });

    // 3. Test Scroll Synchronization and Reverse Scroll
    console.log('--- 2. Testing Scroll Synchronization & Active Path State ---');
    // Scroll down in steps
    const scrollPoints = [400, 900, 1400, 2200, 3200, 4200, 5000];
    for (const sp of scrollPoints) {
        await page.evaluate(y => window.scrollTo({ top: y, behavior: 'instant' }), sp);
        await new Promise(r => setTimeout(r, 100));

        const state = await page.evaluate(() => {
            const node = document.getElementById('flow-node-element');
            const activeMask = document.getElementById('flow-node-active-mask');
            const activePath = document.getElementById('flow-node-active-path');
            const activeDots = Array.from(document.querySelectorAll('#flow-node-dots-group circle')).filter(c => parseFloat(c.style.opacity) > 0.05).length;
            const blueMarkers = Array.from(document.querySelectorAll('#flow-node-turn-markers circle')).filter(c => c.getAttribute('fill') === '#006dff').length;

            return {
                transform: node?.style.transform,
                opacity: node?.style.opacity,
                maskOffset: activeMask?.style.strokeDashoffset,
                activePathOpacity: activePath?.style.opacity,
                activeDots,
                blueMarkers
            };
        });
        console.log(`Scroll at ${sp}px:`, state);
    }

    // Test reverse scroll back to top
    console.log('Testing reverse scroll back to top...');
    await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'instant' }));
    await new Promise(r => setTimeout(r, 200));
    const topState = await page.evaluate(() => {
        const node = document.getElementById('flow-node-element');
        const activePath = document.getElementById('flow-node-active-path');
        const blueMarkers = Array.from(document.querySelectorAll('#flow-node-turn-markers circle')).filter(c => c.getAttribute('fill') === '#006dff').length;
        return {
            transform: node?.style.transform,
            activePathOpacity: activePath?.style.opacity,
            blueMarkers
        };
    });
    console.log('State after scrolling back to 0:', topState);

    // 4. Test Sticky Stacking Cards
    console.log('--- 3. Verifying Sticky Stacking Cards ---');
    const stickyCheck = await page.evaluate(() => {
        const cards = document.querySelectorAll('#produk .sticky-step-card');
        const details = [];
        cards.forEach((c, idx) => {
            const cs = window.getComputedStyle(c);
            details.push({
                index: idx + 1,
                position: cs.position,
                top: cs.top,
                zIndex: cs.zIndex,
                title: c.querySelector('h3')?.innerText.trim()
            });
        });
        return { count: cards.length, cards: details };
    });
    console.log('Sticky Cards Audit:', stickyCheck);

    // 5. Test Responsiveness across all viewports
    console.log('--- 4. Multi-Viewport Collision & Responsiveness Check ---');
    const viewports = [1920, 1440, 1280, 1024, 810, 768, 390, 320];
    for (const w of viewports) {
        await page.setViewport({ width: w, height: 900 });
        await page.evaluate(() => window.scrollTo(0, 0));
        await new Promise(r => setTimeout(r, 200));

        const vpResult = await page.evaluate((width) => {
            const track = document.getElementById('flow-node-track-container');
            const trackTop = track.getBoundingClientRect().top + window.scrollY;
            const pathEl = document.getElementById('flow-node-path');
            const totalLen = pathEl.getTotalLength();

            const samples = [];
            for (let s = 0; s <= totalLen; s += 10) {
                const pt = pathEl.getPointAtLength(s);
                samples.push({ s, x: pt.x, y: pt.y });
            }

            const collisions = [];
            document.querySelectorAll('#flow-node-track-container h1, #flow-node-track-container h2, #flow-node-track-container h3, #flow-node-track-container p, #flow-node-track-container a, #flow-node-track-container button').forEach(el => {
                const r = el.getBoundingClientRect();
                if (r.width === 0 || r.height === 0) return;
                const top = r.top + window.scrollY - trackTop;
                const bottom = r.bottom + window.scrollY - trackTop;
                const left = r.left;
                const right = r.right;

                const pts = samples.filter(p => p.y >= top && p.y <= bottom);
                for (const p of pts) {
                    if (p.x >= left && p.x <= right) {
                        collisions.push({
                            tag: el.tagName,
                            text: el.innerText ? el.innerText.slice(0, 25).replace(/\n/g, ' ') : ''
                        });
                        break;
                    }
                }
            });

            return {
                width,
                totalLen: Math.round(totalLen),
                hasHorizontalScroll: document.documentElement.scrollWidth > window.innerWidth,
                collisionsCount: collisions.length,
                collisions
            };
        }, w);

        console.log(`Viewport ${w}px: collisions = ${vpResult.collisionsCount}, h-scroll = ${vpResult.hasHorizontalScroll}`);
        await page.screenshot({ path: path.join(outputDir, `razenflow-flow-fixed-${w}.png`), fullPage: false });
    }

    console.log('\n--- VERIFICATION SUMMARY ---');
    console.log('Total browser errors:', errors.length);
    if (errors.length) console.log('Errors:', errors);

    await browser.close();
}

verifyFlowNodeGeometry().catch(err => {
    console.error('Verification failed:', err);
    process.exit(1);
});
