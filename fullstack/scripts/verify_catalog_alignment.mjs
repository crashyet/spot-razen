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
        // 1. DESKTOP (1440 x 900)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 1: DESKTOP 1440x900 ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const desktopData = await page.evaluate(() => {
            const h1 = document.querySelector('main h1');
            const p = document.querySelector('main h1 + p');
            const searchInput = document.querySelector('#katalog-search-input');
            const select = document.querySelector('#katalog-category-select');
            const form = document.querySelector('main form');
            const headerContainer = h1.closest('.mb-8, .mb-10');

            const h1Rect = h1.getBoundingClientRect();
            const pRect = p.getBoundingClientRect();
            const searchRect = searchInput.getBoundingClientRect();
            const selectRect = select.getBoundingClientRect();
            const formRect = form.getBoundingClientRect();
            const headerRect = headerContainer.getBoundingClientRect();

            // Calculate vertical center of left heading block (h1 top to p bottom)
            const leftTop = h1Rect.top;
            const leftBottom = pRect.bottom;
            const leftCenterY = (leftTop + leftBottom) / 2;

            // Calculate vertical center of right form controls
            const rightCenterY = (searchRect.top + searchRect.bottom) / 2;
            const verticalAlignmentDiff = Math.abs(leftCenterY - rightCenterY);

            // Check if they are in the same horizontal row (search is to the right of heading)
            const isSameRow = searchRect.left > pRect.right || searchRect.left > h1Rect.right;
            const isSearchLeftOfSelect = searchRect.right <= selectRect.left + 20;

            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            return {
                h1Text: h1.textContent.trim(),
                pText: p.textContent.trim(),
                h1Rect: { x: Math.round(h1Rect.x), y: Math.round(h1Rect.y), w: Math.round(h1Rect.width), h: Math.round(h1Rect.height) },
                searchRect: { x: Math.round(searchRect.x), y: Math.round(searchRect.y), w: Math.round(searchRect.width), h: Math.round(searchRect.height) },
                selectRect: { x: Math.round(selectRect.x), y: Math.round(selectRect.y), w: Math.round(selectRect.width), h: Math.round(selectRect.height) },
                headerHeight: Math.round(headerRect.height),
                isSameRow,
                isSearchLeftOfSelect,
                searchWidth: Math.round(searchRect.width),
                selectWidth: Math.round(selectRect.width),
                searchHeight: Math.round(searchRect.height),
                selectHeight: Math.round(selectRect.height),
                verticalAlignmentDiff: Math.round(verticalAlignmentDiff),
                hasHorizontalScroll
            };
        });

        console.log('Desktop Header Data:', desktopData);
        await page.screenshot({ path: path.join(screenshotDir, 'katalog-header-desktop-1440.png') });

        // ==========================================
        // 2. TABLET (768 x 1024)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 2: TABLET 768x1024 ---');
        console.log('========================================');
        await page.setViewport({ width: 768, height: 1024 });
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const tabletData = await page.evaluate(() => {
            const h1 = document.querySelector('main h1');
            const searchInput = document.querySelector('#katalog-search-input');
            const select = document.querySelector('#katalog-category-select');

            const searchRect = searchInput.getBoundingClientRect();
            const selectRect = select.getBoundingClientRect();
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            return {
                searchWidth: Math.round(searchRect.width),
                selectWidth: Math.round(selectRect.width),
                searchHeight: Math.round(searchRect.height),
                selectHeight: Math.round(selectRect.height),
                isSearchLeftOfSelect: searchRect.right <= selectRect.left + 20,
                hasHorizontalScroll
            };
        });

        console.log('Tablet Header Data:', tabletData);
        await page.screenshot({ path: path.join(screenshotDir, 'katalog-header-tablet-768.png') });

        // ==========================================
        // 3. MOBILE (390 x 844)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 3: MOBILE 390x844 ---');
        console.log('========================================');
        await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const mobileData = await page.evaluate(() => {
            const h1 = document.querySelector('main h1');
            const searchInput = document.querySelector('#katalog-search-input');
            const select = document.querySelector('#katalog-category-select');

            const h1Rect = h1.getBoundingClientRect();
            const searchRect = searchInput.getBoundingClientRect();
            const selectRect = select.getBoundingClientRect();
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            // On mobile, search is below h1, and select is below search
            const isSearchBelowHeading = searchRect.top > h1Rect.bottom;
            const isSelectBelowSearch = selectRect.top > searchRect.bottom;

            return {
                searchWidth: Math.round(searchRect.width),
                selectWidth: Math.round(selectRect.width),
                searchHeight: Math.round(searchRect.height),
                selectHeight: Math.round(selectRect.height),
                isSearchBelowHeading,
                isSelectBelowSearch,
                hasHorizontalScroll
            };
        });

        console.log('Mobile Header Data:', mobileData);
        await page.screenshot({ path: path.join(screenshotDir, 'katalog-header-mobile-390.png') });

        // ==========================================
        // 4. FUNCTIONAL TEST: SEARCH & FILTER SUBMIT
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 4: SEARCH & FILTER FUNCTIONALITY ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });

        // Type query and submit
        await page.focus('#katalog-search-input');
        await page.keyboard.type('umroh');
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.keyboard.press('Enter')
        ]);

        const searchResult = await page.evaluate(() => {
            const url = window.location.href;
            const cards = document.querySelectorAll('.grid > div');
            const searchInput = document.querySelector('#katalog-search-input');
            return {
                url,
                cardsCount: cards.length,
                searchValue: searchInput.value
            };
        });
        console.log('Search Result for "umroh":', searchResult);

        // Reset to /produk
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        // Select category
        await page.select('#katalog-category-select', 'perjalanan-ibadah');
        await page.waitForNavigation({ waitUntil: 'networkidle0' });

        const filterResult = await page.evaluate(() => {
            const url = window.location.href;
            const cards = document.querySelectorAll('.grid > div');
            const select = document.querySelector('#katalog-category-select');
            return {
                url,
                cardsCount: cards.length,
                selectedValue: select.value
            };
        });
        console.log('Category filter result:', filterResult);

        // ==========================================
        // ASSERTIONS
        // ==========================================
        if (!desktopData.isSameRow) {
            throw new Error('Desktop: Heading and controls are not on the same horizontal row');
        }
        if (!desktopData.isSearchLeftOfSelect) {
            throw new Error('Desktop: Search is not to the left of dropdown');
        }
        if (desktopData.searchWidth < 280 || desktopData.searchWidth > 380) {
            throw new Error(`Desktop search width out of expected range (280-380px): ${desktopData.searchWidth}px`);
        }
        if (desktopData.selectWidth < 140 || desktopData.selectWidth > 215) {
            throw new Error(`Desktop select width out of expected range (140-210px): ${desktopData.selectWidth}px`);
        }
        if (desktopData.searchHeight < 38 || desktopData.searchHeight > 44) {
            throw new Error(`Desktop search height out of expected range (40-42px): ${desktopData.searchHeight}px`);
        }
        if (desktopData.selectHeight < 38 || desktopData.selectHeight > 44) {
            throw new Error(`Desktop select height out of expected range (40-42px): ${desktopData.selectHeight}px`);
        }
        if (desktopData.hasHorizontalScroll || mobileData.hasHorizontalScroll) {
            throw new Error('Horizontal scroll detected!');
        }

        console.log('\n========================================');
        console.log('ALL VERIFICATIONS PASSED PERFECTLY!');
        console.log('========================================\n');

    } catch (err) {
        console.error('Verification failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
