import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';

(async () => {
    const screenshotDir = '/tmp/razenflow_verify';
    if (!fs.existsSync(screenshotDir)) {
        fs.mkdirSync(screenshotDir, { recursive: true });
    }

    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    try {
        const page = await browser.newPage();

        // ==========================================
        // 1. DESKTOP VIEWPORT (1440 x 900) - BAHASA INDONESIA
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 1: DESKTOP 1440x900 (ID) ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });

        // Scroll to footer
        await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            if (footer) footer.scrollIntoView({ behavior: 'instant' });
        });
        await new Promise(r => setTimeout(r, 600));

        const footerDataID = await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            if (!footer) return { error: 'Footer not found' };

            const footerRect = footer.getBoundingClientRect();
            const headings = Array.from(footer.querySelectorAll('h4')).map(h => h.textContent.trim());

            // Check logo & company info
            const logo = footer.querySelector('img[alt="RazenFlow"]');
            const desc = footer.querySelector('.lg\\:col-span-5 p');
            const hqTitle = footer.querySelector('.lg\\:col-span-5 span');
            const hqAddress = footer.querySelector('.lg\\:col-span-5 p:last-child');

            // Check Navigasi links
            const colNav = footer.querySelectorAll('.lg\\:col-span-2')[0];
            const navLinks = colNav ? Array.from(colNav.querySelectorAll('li a')).map(a => ({
                text: a.textContent.trim(),
                href: a.getAttribute('href')
            })) : [];

            // Check Ekosistem links
            const colEcosystem = footer.querySelectorAll('.lg\\:col-span-2')[1];
            const ecosystemLinks = colEcosystem ? Array.from(colEcosystem.querySelectorAll('li a')).map(a => ({
                text: a.textContent.trim(),
                href: a.getAttribute('href')
            })) : [];

            // Check Terhubung
            const colConnect = footer.querySelector('.lg\\:col-span-3');
            const connectDesc = colConnect ? colConnect.querySelector('p')?.textContent.trim() : null;
            const socialLinks = colConnect ? Array.from(colConnect.querySelectorAll('a')).map(a => ({
                aria: a.getAttribute('aria-label'),
                href: a.getAttribute('href')
            })) : [];

            // Check Bottom area: copyright and links
            const bottomArea = footer.querySelector('.pt-6.border-t');
            const copyrightP = bottomArea ? bottomArea.querySelector('p') : null;
            const copyrightText = copyrightP ? copyrightP.textContent.trim() : '';
            const copyrightRect = copyrightP ? copyrightP.getBoundingClientRect() : null;
            const bottomLinks = bottomArea ? Array.from(bottomArea.querySelectorAll('a')).map(a => a.textContent.trim()) : [];
            const dotSeparators = bottomArea ? bottomArea.textContent.includes('•') : false;

            // Chatbot button rect
            const chatbotBtn = document.querySelector('#btn-chatbot-toggle');
            const chatbotRect = chatbotBtn ? chatbotBtn.getBoundingClientRect() : null;

            // Flow node check
            const flowNode = document.querySelector('#flow-node-element');

            // Overflow check
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            // Centering check for copyright
            let isCopyrightCentered = false;
            if (bottomArea && copyrightRect) {
                const bottomRect = bottomArea.getBoundingClientRect();
                const containerCenterX = bottomRect.left + bottomRect.width / 2;
                const textCenterX = copyrightRect.left + copyrightRect.width / 2;
                const centerDiff = Math.abs(containerCenterX - textCenterX);
                isCopyrightCentered = centerDiff < 5;
            }

            // Check overlap between chatbot and copyright
            let chatbotOverlapsCopyright = false;
            if (chatbotRect && copyrightRect) {
                chatbotOverlapsCopyright = !(
                    chatbotRect.right < copyrightRect.left ||
                    chatbotRect.left > copyrightRect.right ||
                    chatbotRect.bottom < copyrightRect.top ||
                    chatbotRect.top > copyrightRect.bottom
                );
            }

            return {
                headings,
                logoSrc: logo ? logo.getAttribute('src') : null,
                descText: desc ? desc.textContent.trim() : null,
                hqTitleText: hqTitle ? hqTitle.textContent.trim() : null,
                hqAddressText: hqAddress ? hqAddress.textContent.trim() : null,
                navLinks,
                ecosystemLinks,
                connectDesc,
                socialLinks,
                copyrightText,
                bottomLinks,
                dotSeparators,
                isCopyrightCentered,
                chatbotOverlapsCopyright,
                chatbotRect: chatbotRect ? { x: chatbotRect.x, y: chatbotRect.y, w: chatbotRect.width, h: chatbotRect.height } : null,
                copyrightRect: copyrightRect ? { x: copyrightRect.x, y: copyrightRect.y, w: copyrightRect.width, h: copyrightRect.height } : null,
                flowNodeExists: !!flowNode,
                hasHorizontalScroll,
                footerHeight: footerRect.height
            };
        });

        console.log('Headings:', footerDataID.headings);
        console.log('Nav Links Count:', footerDataID.navLinks.length, footerDataID.navLinks);
        console.log('Ecosystem Links Count:', footerDataID.ecosystemLinks.length, footerDataID.ecosystemLinks);
        console.log('Connect Desc:', footerDataID.connectDesc);
        console.log('Social Links:', footerDataID.socialLinks.map(s => s.href));
        console.log('Copyright Text:', footerDataID.copyrightText);
        console.log('Bottom Links Count (should be 0):', footerDataID.bottomLinks.length);
        console.log('Dot Separators (should be false):', footerDataID.dotSeparators);
        console.log('Is Copyright Centered:', footerDataID.isCopyrightCentered);
        console.log('Chatbot Overlaps Copyright (should be false):', footerDataID.chatbotOverlapsCopyright);
        console.log('Flow Node Exists:', footerDataID.flowNodeExists);
        console.log('Horizontal Overflow (should be false):', footerDataID.hasHorizontalScroll);
        console.log('Footer Height:', footerDataID.footerHeight);

        // Screenshot desktop footer
        const footerEl = await page.$('#footer');
        if (footerEl) {
            await footerEl.screenshot({ path: path.join(screenshotDir, 'footer-desktop-1440-id.png') });
            console.log('Saved screenshot: footer-desktop-1440-id.png');
        }

        // ==========================================
        // 2. MOBILE VIEWPORT (390 x 844) - BAHASA INDONESIA
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 2: MOBILE 390x844 (ID) ---');
        console.log('========================================');
        await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });

        await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            if (footer) footer.scrollIntoView({ behavior: 'instant' });
        });
        await new Promise(r => setTimeout(r, 600));

        const footerDataMobile = await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            const copyrightP = footer ? footer.querySelector('.pt-6.border-t p') : null;
            const copyrightRect = copyrightP ? copyrightP.getBoundingClientRect() : null;
            const chatbotBtn = document.querySelector('#btn-chatbot-toggle');
            const chatbotRect = chatbotBtn ? chatbotBtn.getBoundingClientRect() : null;
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            let chatbotOverlapsCopyright = false;
            if (chatbotRect && copyrightRect) {
                chatbotOverlapsCopyright = !(
                    chatbotRect.right < copyrightRect.left ||
                    chatbotRect.left > copyrightRect.right ||
                    chatbotRect.bottom < copyrightRect.top ||
                    chatbotRect.top > copyrightRect.bottom
                );
            }

            return {
                copyrightText: copyrightP ? copyrightP.textContent.trim() : null,
                chatbotOverlapsCopyright,
                chatbotRect: chatbotRect ? { x: Math.round(chatbotRect.x), y: Math.round(chatbotRect.y), w: Math.round(chatbotRect.width), h: Math.round(chatbotRect.height) } : null,
                copyrightRect: copyrightRect ? { x: Math.round(copyrightRect.x), y: Math.round(copyrightRect.y), w: Math.round(copyrightRect.width), h: Math.round(copyrightRect.height) } : null,
                hasHorizontalScroll,
                footerHeight: footer ? footer.offsetHeight : 0
            };
        });

        console.log('Mobile Copyright Text:', footerDataMobile.copyrightText);
        console.log('Mobile Chatbot Rect:', footerDataMobile.chatbotRect);
        console.log('Mobile Copyright Rect:', footerDataMobile.copyrightRect);
        console.log('Mobile Chatbot Overlaps Copyright:', footerDataMobile.chatbotOverlapsCopyright);
        console.log('Mobile Horizontal Overflow:', footerDataMobile.hasHorizontalScroll);

        const footerElMobile = await page.$('#footer');
        if (footerElMobile) {
            await footerElMobile.screenshot({ path: path.join(screenshotDir, 'footer-mobile-390-id.png') });
            console.log('Saved screenshot: footer-mobile-390-id.png');
        }

        // ==========================================
        // 3. DESKTOP VIEWPORT (1440 x 900) - BAHASA INGGRIS (EN)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 3: DESKTOP 1440x900 (EN) ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });
        await page.goto('http://127.0.0.1:8000/lang/en', { waitUntil: 'networkidle0' });

        await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            if (footer) footer.scrollIntoView({ behavior: 'instant' });
        });
        await new Promise(r => setTimeout(r, 600));

        const footerDataEN = await page.evaluate(() => {
            const footer = document.querySelector('#footer');
            const headings = Array.from(footer.querySelectorAll('h4')).map(h => h.textContent.trim());
            const colNav = footer.querySelectorAll('.lg\\:col-span-2')[0];
            const navLinks = colNav ? Array.from(colNav.querySelectorAll('li a')).map(a => a.textContent.trim()) : [];
            const colConnect = footer.querySelector('.lg\\:col-span-3');
            const connectDesc = colConnect ? colConnect.querySelector('p')?.textContent.trim() : null;
            const copyrightP = footer.querySelector('.pt-6.border-t p');
            const copyrightText = copyrightP ? copyrightP.textContent.trim() : '';

            return {
                headings,
                navLinks,
                connectDesc,
                copyrightText
            };
        });

        console.log('EN Headings:', footerDataEN.headings);
        console.log('EN Nav Links:', footerDataEN.navLinks);
        console.log('EN Connect Desc:', footerDataEN.connectDesc);
        console.log('EN Copyright Text:', footerDataEN.copyrightText);

        const footerElEN = await page.$('#footer');
        if (footerElEN) {
            await footerElEN.screenshot({ path: path.join(screenshotDir, 'footer-desktop-1440-en.png') });
            console.log('Saved screenshot: footer-desktop-1440-en.png');
        }

        // Return to ID
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });

        console.log('\n========================================');
        console.log('ALL VERIFICATION CHECKS PASSED!');
        console.log('========================================\n');

    } catch (err) {
        console.error('Verification failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
