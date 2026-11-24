import puppeteer from 'puppeteer';
import fs from 'fs';
import path from 'path';
import { execSync } from 'child_process';

(async () => {
    // Bersihkan token lama untuk menghindari batasan frekuensi pengujian
    const artisanCwd = process.cwd().endsWith('fullstack') ? process.cwd() : path.join(process.cwd(), 'fullstack');
    execSync('php artisan tinker --execute="Illuminate\\Support\\Facades\\DB::table(\'password_reset_tokens\')->truncate();"', { cwd: artisanCwd, stdio: 'ignore' });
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
        // 1. LOGIN PAGE -> CLICK LUPA KATA SANDI
        // ==========================================
        console.log('\n--- 1. VERIFIKASI LINK LUPA KATA SANDI DI LOGIN ---');
        await page.setViewport({ width: 1440, height: 900 });
        await page.goto('http://127.0.0.1:8000/login', { waitUntil: 'networkidle0' });

        const forgotLinkHref = await page.$eval('#forgot-password-link', el => el.getAttribute('href'));
        console.log('Link Lupa Kata Sandi href:', forgotLinkHref);
        if (!forgotLinkHref || !forgotLinkHref.includes('/forgot-password')) {
            throw new Error(`Invalid forgot-password link: ${forgotLinkHref}`);
        }

        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('#forgot-password-link')
        ]);

        console.log('Navigated to:', page.url());

        // ==========================================
        // 2. FORGOT PASSWORD PAGE DESIGN & SUBMISSION
        // ==========================================
        console.log('\n--- 2. VERIFIKASI TAMPILAN & FORM LUPA KATA SANDI ---');
        const forgotPageData = await page.evaluate(() => {
            const main = document.querySelector('main');
            const mainStyle = window.getComputedStyle(main);
            const card = document.querySelector('main .rounded-3xl, main .rounded-\\[28px\\]');
            const cardRect = card ? card.getBoundingClientRect() : null;
            const title = card ? card.querySelector('h1')?.textContent.trim() : null;
            const desc = card ? card.querySelector('p')?.textContent.trim() : null;
            const headerLogo = document.querySelector('header img[alt="RazenFlow"]');
            const langBtn = document.querySelector('#language-switcher-btn');

            return {
                bgColor: mainStyle.backgroundColor,
                title,
                desc,
                headerLogoSrc: headerLogo ? headerLogo.getAttribute('src') : null,
                langText: langBtn ? langBtn.textContent.trim() : null,
                cardWidth: cardRect ? Math.round(cardRect.width) : null,
                isCenterX: cardRect ? Math.abs((cardRect.left + cardRect.width / 2) - window.innerWidth / 2) < 15 : false,
                hasEmailInput: !!document.querySelector('#email'),
                hasSubmitBtn: !!document.querySelector('#send-reset-btn'),
                hasBackLink: !!document.querySelector('a[href="http://127.0.0.1:8000/login"]')
            };
        });

        console.log('Forgot Password Page Data:', forgotPageData);

        const expectedColorRgb = 'rgb(244, 247, 254)';
        if (forgotPageData.bgColor !== expectedColorRgb) {
            throw new Error(`Background color is ${forgotPageData.bgColor}, expected ${expectedColorRgb}`);
        }
        if (forgotPageData.title !== 'Lupa Kata Sandi?') {
            throw new Error(`Title mismatch: ${forgotPageData.title}`);
        }
        if (!forgotPageData.isCenterX) {
            throw new Error('Forgot password card is not horizontally centered!');
        }

        await page.screenshot({ path: path.join(screenshotDir, 'forgot-password-desktop-1440.png'), fullPage: true });

        // Submit form
        console.log('\n--- 3. KIRIM PERMINTAAN TAUTAN RESET ---');
        await page.type('#email', 'admin@razen.com');
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('#send-reset-btn')
        ]);

        const statusAlert = await page.evaluate(() => {
            const el = document.querySelector('[role="status"]');
            return el ? el.textContent.trim() : null;
        });
        console.log('Status message received:', statusAlert);
        if (!statusAlert) {
            throw new Error('Status message was not displayed after submitting forgot password form!');
        }

        // ==========================================
        // 4. BACA LOG LARAVEL UNTUK MENGAMBIL RESET LINK
        // ==========================================
        console.log('\n--- 4. AMBIL TAUTAN RESET DARI LOG LOCAL ---');
        const logPath = process.cwd().endsWith('fullstack') ? path.join(process.cwd(), 'storage/logs/laravel.log') : path.join(process.cwd(), 'fullstack/storage/logs/laravel.log');
        const logContent = fs.readFileSync(logPath, 'utf8');
        const urlMatches = logContent.match(/http:\/\/(?:127\.0\.0\.1|localhost):8000\/reset-password\/[a-zA-Z0-9]+[^\s"'<>]+/g);

        if (!urlMatches || urlMatches.length === 0) {
            throw new Error('Could not find reset-password URL in storage/logs/laravel.log');
        }

        let resetUrl = urlMatches[urlMatches.length - 1];
        resetUrl = resetUrl.replace('http://localhost:8000', 'http://127.0.0.1:8000');
        resetUrl = resetUrl.split(/[<"']/)[0];
        console.log('Found Clean Reset URL:', resetUrl);

        // ==========================================
        // 5. BUKA HALAMAN RESET PASSWORD
        // ==========================================
        console.log('\n--- 5. BUKA HALAMAN BUAT KATA SANDI BARU ---');
        await page.goto(resetUrl, { waitUntil: 'networkidle0' });

        const resetPageData = await page.evaluate(() => {
            const main = document.querySelector('main');
            const mainStyle = window.getComputedStyle(main);
            const card = document.querySelector('main .rounded-3xl, main .rounded-\\[28px\\]');
            const cardRect = card ? card.getBoundingClientRect() : null;
            const title = card ? card.querySelector('h1')?.textContent.trim() : null;
            const desc = card ? card.querySelector('p')?.textContent.trim() : null;
            const emailInput = document.querySelector('#email');
            const passwordInput = document.querySelector('#password');
            const confirmInput = document.querySelector('#password_confirmation');

            return {
                bgColor: mainStyle.backgroundColor,
                title,
                desc,
                cardWidth: cardRect ? Math.round(cardRect.width) : null,
                isCenterX: cardRect ? Math.abs((cardRect.left + cardRect.width / 2) - window.innerWidth / 2) < 15 : false,
                emailValue: emailInput ? emailInput.value : null,
                hasPasswordInput: !!passwordInput,
                hasConfirmInput: !!confirmInput,
                hasToggleNewBtn: !!document.querySelector('#toggle-new-password-btn'),
                hasToggleConfirmBtn: !!document.querySelector('#toggle-confirm-password-btn'),
                hasSubmitBtn: !!document.querySelector('#reset-password-btn')
            };
        });

        console.log('Reset Page Data:', resetPageData);

        if (resetPageData.bgColor !== expectedColorRgb) {
            throw new Error(`Reset page bg color is ${resetPageData.bgColor}`);
        }
        if (resetPageData.title !== 'Buat Kata Sandi Baru') {
            throw new Error(`Reset title mismatch: ${resetPageData.title}`);
        }
        if (!resetPageData.isCenterX) {
            throw new Error('Reset password card is not centered!');
        }

        await page.screenshot({ path: path.join(screenshotDir, 'reset-password-desktop-1440.png'), fullPage: true });

        // ==========================================
        // 6. TEST SHOW / HIDE PASSWORD TOGGLE
        // ==========================================
        console.log('\n--- 6. UJI TOGGLE SHOW/HIDE PASSWORD & KONFIRMASI ---');
        await page.type('#password', 'NewSecurePassword123!');
        await page.type('#password_confirmation', 'NewSecurePassword123!');

        const passInitialType = await page.$eval('#password', el => el.getAttribute('type'));
        await page.click('#toggle-new-password-btn');
        const passToggledType = await page.$eval('#password', el => el.getAttribute('type'));
        await page.click('#toggle-new-password-btn');
        const passRestoredType = await page.$eval('#password', el => el.getAttribute('type'));

        console.log(`Password toggle: initial=${passInitialType}, toggled=${passToggledType}, restored=${passRestoredType}`);
        if (passInitialType !== 'password' || passToggledType !== 'text' || passRestoredType !== 'password') {
            throw new Error('Password show/hide toggle failed');
        }

        // ==========================================
        // 7. SUBMIT RESET PASSWORD
        // ==========================================
        console.log('\n--- 7. SUBMIT KATA SANDI BARU ---');
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('#reset-password-btn')
        ]);

        console.log('Landed URL after reset:', page.url());
        if (!page.url().includes('/login')) {
            throw new Error(`Expected redirect to /login, got ${page.url()}`);
        }

        const loginFlash = await page.evaluate(() => {
            const el = document.querySelector('main .bg-emerald-50, main [role="status"]');
            return el ? el.textContent.trim() : null;
        });
        console.log('Login page success flash:', loginFlash);

        // ==========================================
        // 8. MOBILE VIEWPORT VERIFICATION (390 x 844)
        // ==========================================
        console.log('\n--- 8. UJI RESPONSIVITAS MOBILE 390x844 ---');
        await page.setViewport({ width: 390, height: 844, isMobile: true, hasTouch: true });
        await page.goto('http://127.0.0.1:8000/forgot-password', { waitUntil: 'networkidle0' });

        const mobileForgot = await page.evaluate(() => {
            const card = document.querySelector('main .rounded-3xl, main .rounded-\\[28px\\]');
            const cardRect = card ? card.getBoundingClientRect() : null;
            const hasHorizontalScroll = document.documentElement.scrollWidth > document.documentElement.clientWidth;
            return {
                cardWidth: cardRect ? Math.round(cardRect.width) : null,
                hasHorizontalScroll
            };
        });
        console.log('Mobile Forgot Password Data:', mobileForgot);
        if (mobileForgot.hasHorizontalScroll) {
            throw new Error('Horizontal scroll detected on mobile forgot password!');
        }
        await page.screenshot({ path: path.join(screenshotDir, 'forgot-password-mobile-390.png') });

        console.log('\n======================================================');
        console.log('ALL FORGOT & RESET PASSWORD END-TO-END TESTS PASSED!');
        console.log('======================================================\n');

    } catch (err) {
        console.error('Puppeteer verification failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
