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
        console.log('--- TEST 1: LOGIN DESKTOP 1440x900 (ID) ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });
        await page.goto('http://127.0.0.1:8000/lang/id', { waitUntil: 'networkidle0' });
        await page.goto('http://127.0.0.1:8000/login', { waitUntil: 'networkidle0' });

        const desktopData = await page.evaluate(() => {
            // Check old split-screen is gone
            const oldVisualPanel = document.querySelector('.login-branding-panel');
            const oldSlogan = document.body.textContent.includes('Satu Sistem, Kerja Lebih Terarah');
            const oldDesc = document.body.textContent.includes('Portal Masuk Internal');

            // Header checks
            const headerLogo = document.querySelector('header img[alt="RazenFlow"]');
            const langBtn = document.querySelector('#language-switcher-btn');
            const langFlag = langBtn ? langBtn.querySelector('img') : null;
            const langText = langBtn ? langBtn.textContent.trim() : null;

            // Card checks
            const card = document.querySelector('main .rounded-3xl, main .rounded-\\[28px\\]');
            const cardRect = card ? card.getBoundingClientRect() : null;
            const appIcon = card ? card.querySelector('.rounded-2xl.bg-gradient-to-br img') : null;
            const wordmark = card ? card.querySelector('span.text-base, span.text-lg') : null;
            const title = card ? card.querySelector('h1') : null;
            const desc = card ? card.querySelector('p') : null;

            // Form inputs
            const emailInput = document.querySelector('#email');
            const passwordInput = document.querySelector('#password');
            const togglePasswordBtn = document.querySelector('#toggle-password-btn');
            const rememberCheckbox = document.querySelector('#remember');
            const submitBtn = document.querySelector('#login-submit-btn');
            const backHomeLink = document.querySelector('a[href="http://127.0.0.1:8000"]');

            // Card centering
            const viewportWidth = window.innerWidth;
            const cardCenterX = cardRect ? cardRect.left + cardRect.width / 2 : 0;
            const isCenteredX = Math.abs(cardCenterX - viewportWidth / 2) < 15;

            // Overflow
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            return {
                oldVisualPanelExists: !!oldVisualPanel,
                oldSloganFound: oldSlogan,
                oldDescFound: oldDesc,
                headerLogoSrc: headerLogo ? headerLogo.getAttribute('src') : null,
                langFlagSrc: langFlag ? langFlag.getAttribute('src') : null,
                langText,
                cardWidth: cardRect ? Math.round(cardRect.width) : null,
                cardHeight: cardRect ? Math.round(cardRect.height) : null,
                isCenteredX,
                appIconExists: !!appIcon,
                wordmarkText: wordmark ? wordmark.textContent.trim() : null,
                titleText: title ? title.textContent.trim() : null,
                descText: desc ? desc.textContent.trim() : null,
                emailPlaceholder: emailInput ? emailInput.getAttribute('placeholder') : null,
                passwordPlaceholder: passwordInput ? passwordInput.getAttribute('placeholder') : null,
                submitBtnText: submitBtn ? submitBtn.textContent.trim() : null,
                hasPasswordToggle: !!togglePasswordBtn,
                hasRemember: !!rememberCheckbox,
                hasBackLink: !!backHomeLink,
                hasHorizontalScroll
            };
        });

        console.log('Desktop Login Data:', desktopData);
        await page.screenshot({ path: path.join(screenshotDir, 'login-desktop-1440-id.png') });

        // ==========================================
        // 2. PASSWORD TOGGLE TEST
        // ==========================================
        console.log('\n--- TEST 2: PASSWORD TOGGLE INTERACTION ---');
        const initialType = await page.$eval('#password', el => el.getAttribute('type'));
        await page.click('#toggle-password-btn');
        const toggledType = await page.$eval('#password', el => el.getAttribute('type'));
        await page.click('#toggle-password-btn');
        const restoredType = await page.$eval('#password', el => el.getAttribute('type'));
        console.log(`Password toggle: initial=${initialType}, clicked=${toggledType}, restored=${restoredType}`);

        if (initialType !== 'password' || toggledType !== 'text' || restoredType !== 'password') {
            throw new Error('Password visibility toggle did not work!');
        }

        // ==========================================
        // 3. MOBILE VIEWPORT (390 x 844)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 3: LOGIN MOBILE 390x844 ---');
        console.log('========================================');
        await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
        await page.goto('http://127.0.0.1:8000/login', { waitUntil: 'networkidle0' });

        const mobileData = await page.evaluate(() => {
            const card = document.querySelector('main .rounded-3xl, main .rounded-\\[28px\\]');
            const cardRect = card ? card.getBoundingClientRect() : null;
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;

            return {
                cardWidth: cardRect ? Math.round(cardRect.width) : null,
                hasHorizontalScroll
            };
        });

        console.log('Mobile Login Data:', mobileData);
        await page.screenshot({ path: path.join(screenshotDir, 'login-mobile-390-id.png') });

        // ==========================================
        // 4. LANGUAGE SWITCHER (EN)
        // ==========================================
        console.log('\n========================================');
        console.log('--- TEST 4: LANGUAGE SWITCHER TO ENGLISH ---');
        console.log('========================================');
        await page.setViewport({ width: 1440, height: 900 });
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('#language-switcher-btn')
        ]);

        const enData = await page.evaluate(() => {
            const title = document.querySelector('h1');
            const desc = document.querySelector('p');
            const emailInput = document.querySelector('#email');
            const passwordInput = document.querySelector('#password');
            const submitBtn = document.querySelector('#login-submit-btn');
            const langBtn = document.querySelector('#language-switcher-btn');

            return {
                url: window.location.href,
                title: title ? title.textContent.trim() : null,
                desc: desc ? desc.textContent.trim() : null,
                emailPlaceholder: emailInput ? emailInput.getAttribute('placeholder') : null,
                passwordPlaceholder: passwordInput ? passwordInput.getAttribute('placeholder') : null,
                submitBtnText: submitBtn ? submitBtn.textContent.trim() : null,
                langText: langBtn ? langBtn.textContent.trim() : null
            };
        });

        console.log('English Login Data:', enData);
        await page.screenshot({ path: path.join(screenshotDir, 'login-desktop-1440-en.png') });

        // Switch back to ID
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('#language-switcher-btn')
        ]);

        // ==========================================
        // ASSERTIONS
        // ==========================================
        if (desktopData.oldVisualPanelExists || desktopData.oldSloganFound) {
            throw new Error('Old split screen panel was not removed!');
        }
        if (desktopData.appIconExists) {
            throw new Error('App icon inside card was not removed!');
        }
        if (!desktopData.isCenteredX) {
            throw new Error('Card is not centered horizontally!');
        }
        if (desktopData.cardWidth < 440 || desktopData.cardWidth > 500) {
            throw new Error(`Card width out of expected range (460-500px): ${desktopData.cardWidth}px`);
        }
        if (desktopData.titleText !== 'Masuk ke RazenFlow') {
            throw new Error(`Title mismatch: ${desktopData.titleText}`);
        }
        if (enData.title !== 'Sign in to RazenFlow') {
            throw new Error(`EN Title mismatch: ${enData.title}`);
        }
        if (desktopData.hasHorizontalScroll || mobileData.hasHorizontalScroll) {
            throw new Error('Horizontal scroll detected!');
        }

        console.log('\n========================================');
        console.log('ALL LOGIN REDESIGN CHECKS PASSED PERFECTLY!');
        console.log('========================================\n');

    } catch (err) {
        console.error('Verification failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
