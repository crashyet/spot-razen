import puppeteer from 'puppeteer';

(async () => {
    console.log('====================================================');
    console.log('VERIFIKASI SCROLL REVEAL BERDASARKAN ARAH SCROLL');
    console.log('Scroll turun: animasi muncul');
    console.log('Scroll naik: konten tampil langsung tanpa animasi');
    console.log('====================================================\n');

    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const errors = [];

    const testViewport = async (vpName, width, height) => {
        console.log(`\n>>> UJI PADA VIEWPORT: ${vpName} (${width}x${height}) <<<`);
        const page = await browser.newPage();
        await page.setViewport({ width, height });

        page.on('pageerror', err => errors.push(`[${vpName}] ${err.toString()}`));
        page.on('console', msg => {
            if (msg.type() === 'error') errors.push(`[${vpName}] Console Error: ${msg.text()}`);
        });

        // 1. Refresh halaman di Hero
        console.log('1. Membuka halaman di Hero...');
        await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle0' });

        // Siklus pengujian 1 s/d 3
        for (let cycle = 1; cycle <= 3; cycle++) {
            console.log(`\n--- SIKLUS ${cycle} ---`);

            // 2. Scroll turun -> animasi muncul
            console.log('2. Scroll turun ke #tentang...');
            await page.evaluate(() => {
                const el = document.getElementById('tentang');
                if (el) el.scrollIntoView({ behavior: 'instant' });
            });
            await new Promise(r => setTimeout(r, 250));

            const tentangDown = await page.evaluate(() => {
                const wh = window.innerHeight;
                const items = Array.from(document.querySelectorAll('#tentang [data-reveal-item]'));
                const inView = items.filter(el => {
                    const r = el.getBoundingClientRect();
                    return r.top < wh && r.bottom > 0;
                });
                const revealed = inView.filter(el => el.getAttribute('data-revealed') === 'true').length;
                const instantCount = inView.filter(el => el.getAttribute('data-instant') === 'true').length;
                return { revealed, instantCount, inViewCount: inView.length, total: items.length };
            });
            console.log(`   Scroll turun ke #tentang: ${tentangDown.revealed}/${tentangDown.inViewCount} in-viewport teranimasi (instant=${tentangDown.instantCount}).`);
            if (tentangDown.revealed === 0 || tentangDown.instantCount > 0) {
                throw new Error(`Siklus ${cycle}: Scroll turun harus menjalankan animasi kemunculan (bukan instant)!`);
            }

            // Scroll turun lebih jauh ke #faq
            console.log('   Scroll turun ke #faq...');
            await page.evaluate(() => {
                const el = document.getElementById('faq');
                if (el) el.scrollIntoView({ behavior: 'instant' });
            });
            await new Promise(r => setTimeout(r, 250));

            // 3. Scroll naik -> konten tampil langsung tanpa animasi
            console.log('3. Scroll naik kembali ke #tentang...');
            await page.evaluate(() => {
                const el = document.getElementById('tentang');
                if (el) el.scrollIntoView({ behavior: 'instant' });
            });
            await new Promise(r => setTimeout(r, 250));

            const tentangUp = await page.evaluate(() => {
                const wh = window.innerHeight;
                const items = Array.from(document.querySelectorAll('#tentang [data-reveal-item]'));
                const inView = items.filter(el => {
                    const r = el.getBoundingClientRect();
                    return r.top < wh && r.bottom > 0;
                });
                const opacities = inView.map(el => parseFloat(window.getComputedStyle(el).opacity));
                return {
                    count: inView.length,
                    allVisible: inView.length > 0 && opacities.every(op => op >= 0.95)
                };
            });
            console.log(`   Scroll naik ke #tentang: Semua ${tentangUp.count} konten in-viewport langsung terlihat (opacity >= 0.95)? ${tentangUp.allVisible ? 'YA (PASSED)' : 'TIDAK (FAILED)'}`);
            if (!tentangUp.allVisible) {
                throw new Error(`Siklus ${cycle}: Konten tidak terlihat langsung saat scroll naik!`);
            }

            // 4. Kembali ke Hero
            console.log('4. Kembali ke Hero...');
            await page.evaluate(() => {
                window.scrollTo({ top: 0, behavior: 'instant' });
            });
            await new Promise(r => setTimeout(r, 300));

            // 5. Scroll turun lagi -> animasi muncul kembali
            console.log('5. Scroll turun lagi ke #tentang...');
            await page.evaluate(() => {
                const el = document.getElementById('tentang');
                if (el) el.scrollIntoView({ behavior: 'instant' });
            });
            await new Promise(r => setTimeout(r, 250));

            const replayTentang = await page.evaluate(() => {
                const wh = window.innerHeight;
                const items = Array.from(document.querySelectorAll('#tentang [data-reveal-item]'));
                const inView = items.filter(el => {
                    const r = el.getBoundingClientRect();
                    return r.top < wh && r.bottom > 0;
                });
                const revealed = inView.filter(el => el.getAttribute('data-revealed') === 'true').length;
                const instantCount = inView.filter(el => el.getAttribute('data-instant') === 'true').length;
                return { revealed, instantCount, inViewCount: inView.length };
            });
            console.log(`   Replay scroll turun: ${replayTentang.revealed}/${replayTentang.inViewCount} teranimasi (instant=${replayTentang.instantCount}).`);
            if (replayTentang.revealed === 0) {
                throw new Error(`Siklus ${cycle}: Animasi tidak muncul kembali saat scroll turun!`);
            }
        }

        // 7. Uji scroll naik-turun pendek (anti-flicker)
        console.log('\n--- UJI SCROLL PENDEK NAIK-TURUN (ANTI-FLICKER) ---');
        await page.evaluate(() => {
            const el = document.getElementById('tentang');
            if (el) el.scrollIntoView({ behavior: 'instant' });
        });
        await new Promise(r => setTimeout(r, 200));

        const baseCount = await page.evaluate(() => document.querySelectorAll('#tentang [data-reveal-item][data-revealed="true"]').length);
        let flickerFailed = false;

        for (let i = 0; i < 8; i++) {
            const dy = (i % 2 === 0) ? -12 : 12;
            await page.evaluate(delta => window.scrollBy(0, delta), dy);
            await new Promise(r => setTimeout(r, 25));
            const currentCount = await page.evaluate(() => document.querySelectorAll('#tentang [data-reveal-item][data-revealed="true"]').length);
            if (currentCount < baseCount) {
                flickerFailed = true;
                break;
            }
        }
        console.log(`   Hasil Anti-Flicker: ${flickerFailed ? 'FLICKER DETECTED (FAILED)' : 'STABIL & TIDAK BERKEDIP (PASSED)'}`);
        if (flickerFailed) {
            throw new Error('Terjadi flicker pada scroll naik-turun pendek!');
        }

        // 9. Pastikan semua konten tetap terlihat dan tidak ada elemen yang tertahan pada opacity 0 saat di viewport
        console.log('\n--- UJI KETERBACAAN KONTEN (TIDAK ADA OPACITY 0 DI VIEWPORT) ---');
        const zeroOpacityInView = await page.evaluate(() => {
            const wh = window.innerHeight;
            const items = Array.from(document.querySelectorAll('[data-reveal-item]'));
            return items.filter(el => {
                const r = el.getBoundingClientRect();
                const inView = r.top < wh && r.bottom > 0;
                const op = parseFloat(window.getComputedStyle(el).opacity);
                return inView && op === 0;
            }).length;
        });
        console.log(`   Elemen tertahan di opacity 0 dalam viewport: ${zeroOpacityInView} (harus 0)`);
        if (zeroOpacityInView > 0) {
            throw new Error('Ditemukan elemen di dalam viewport yang tertahan pada opacity 0!');
        }

        // Uji Integrasi Fitur Lain
        console.log('\n--- UJI INTEGRASI FITUR LAIN ---');
        const integrations = await page.evaluate(() => {
            const flowSvg = document.getElementById('flow-node-svg');
            const flowElement = document.getElementById('flow-node-element');
            const stickyCards = document.querySelectorAll('.sticky-step-card');
            return {
                flowSvg: !!flowSvg,
                flowElement: !!flowElement,
                stickyCardsCount: stickyCards.length
            };
        });
        console.log('   Integritas Flow Node & Sticky Stacking:', integrations);
        if (!integrations.flowSvg || !integrations.flowElement || integrations.stickyCardsCount !== 5) {
            throw new Error('Fitur lain terganggu!');
        }

        await page.close();
    };

    // 8. Periksa Desktop dan Mobile
    await testViewport('Desktop', 1440, 900);
    await testViewport('Mobile', 390, 844);

    await browser.close();

    console.log('\n====================================================');
    if (errors.length > 0) {
        console.error('PENGUJIAN GAGAL DENGAN ERROR:');
        errors.forEach(e => console.error(e));
        process.exit(1);
    } else {
        console.log('SEMUA PENGUJIAN ARAH SCROLL BERHASIL 100%!');
        console.log('SCROLL TURUN = ANIMASI MUNCUL DARI BAWAH');
        console.log('SCROLL NAIK = KONTEN LANGSUNG TAMPIL TANPA ANIMASI');
        console.log('SCROLL TURUN LAGI = ANIMASI MUNCUL KEMBALI');
        console.log('====================================================');
    }
})();
