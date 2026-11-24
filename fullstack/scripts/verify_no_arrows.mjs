import puppeteer from 'puppeteer';

(async () => {
    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    try {
        const page = await browser.newPage();
        await page.setViewport({ width: 1440, height: 900 });

        // ==========================================
        // 1. LANDING PAGE VERIFICATION
        // ==========================================
        console.log('\n--- 1. CEK TOMBOL DI LANDING PAGE (/) ---');
        await page.goto('http://127.0.0.1:8000/', { waitUntil: 'networkidle0' });

        const landingButtons = await page.evaluate(() => {
            // Hero buttons
            const heroExplore = document.querySelector('a[href="http://127.0.0.1:8000/produk"]');
            const heroConsult = document.querySelector('a[href="#hubungi-kami"]');

            // Product card button
            const productDetail = document.querySelector('.sticky-step-card a[href*="/produk/"]');

            // Section 5 catalog button
            const allProductsBtn = document.querySelector('section#produk a[href="http://127.0.0.1:8000/produk"]');

            // CTA send message button
            const ctaSendBtn = document.querySelector('section#hubungi-kami button[type="submit"]');

            const checkBtn = (el, name) => {
                if (!el) return { name, exists: false };
                const svgCount = el.querySelectorAll('svg').length;
                const text = el.textContent.trim();
                const style = window.getComputedStyle(el);
                return {
                    name,
                    exists: true,
                    text,
                    hasSvg: svgCount > 0,
                    textAlign: style.textAlign,
                    justifyContent: style.justifyContent
                };
            };

            return [
                checkBtn(heroExplore, 'Hero: Jelajahi Produk'),
                checkBtn(heroConsult, 'Hero: Konsultasi Kebutuhan'),
                checkBtn(productDetail, 'Produk: Lihat Detail'),
                checkBtn(allProductsBtn, 'Produk: Jelajahi Semua Produk'),
                checkBtn(ctaSendBtn, 'CTA: Kirim Pesan')
            ];
        });

        console.log('Landing Buttons:', landingButtons);
        for (const b of landingButtons) {
            if (b.exists && b.hasSvg) {
                throw new Error(`Button ${b.name} still contains an SVG icon!`);
            }
        }

        // ==========================================
        // 2. KATALOG PRODUK VERIFICATION
        // ==========================================
        console.log('\n--- 2. CEK TOMBOL & IKON FUNGSIONAL DI KATALOG (/produk) ---');
        await page.goto('http://127.0.0.1:8000/produk', { waitUntil: 'networkidle0' });

        const catalogData = await page.evaluate(() => {
            const detailBtns = Array.from(document.querySelectorAll('a[href*="/produk/"]'))
                .filter(a => a.textContent.includes('Lihat Detail'));
            const anyDetailHasSvg = detailBtns.some(btn => btn.querySelectorAll('svg').length > 0);

            // Functional icons
            const searchIcon = document.querySelector('#katalog-search-input')?.parentElement?.querySelector('svg');
            const dropdownChevron = document.querySelector('#katalog-category-select')?.parentElement?.querySelector('svg');

            return {
                detailButtonsCount: detailBtns.length,
                anyDetailHasSvg,
                hasSearchIcon: !!searchIcon,
                hasDropdownChevron: !!dropdownChevron
            };
        });

        console.log('Catalog Data:', catalogData);
        if (catalogData.anyDetailHasSvg) {
            throw new Error('Catalog detail buttons still have SVG icons!');
        }
        if (!catalogData.hasSearchIcon || !catalogData.hasDropdownChevron) {
            throw new Error('Functional search or dropdown icons were erroneously removed!');
        }

        // ==========================================
        // 3. DETAIL PRODUK VERIFICATION
        // ==========================================
        console.log('\n--- 3. CEK DETAIL PRODUK (/produk/...) ---');
        const firstProductLink = await page.$eval('a[href*="/produk/"]', el => el.getAttribute('href'));
        await page.goto(firstProductLink, { waitUntil: 'networkidle0' });

        const detailPageData = await page.evaluate(() => {
            const backLink = document.querySelector('a[href="http://127.0.0.1:8000/produk"]');
            const backSvg = backLink ? backLink.querySelectorAll('svg').length : 0;

            const orderBtn = document.querySelector('button[data-modal-open="modal-checkout-produk"]');
            const orderBtnSvg = orderBtn ? orderBtn.querySelectorAll('svg').length : 0;

            const waBtn = document.querySelector('a[href*="wa.me"]');
            const waBtnSvg = waBtn ? waBtn.querySelectorAll('svg').length : 0;

            return {
                backHasSvg: backSvg > 0,
                orderBtnHasSvg: orderBtnSvg > 0,
                waBtnHasFunctionalIcon: waBtnSvg > 0
            };
        });

        console.log('Detail Page Data:', detailPageData);
        if (detailPageData.backHasSvg) {
            throw new Error('Back to catalog link still has an arrow SVG!');
        }
        if (detailPageData.orderBtnHasSvg) {
            throw new Error('Order button has unwanted SVG!');
        }
        if (!detailPageData.waBtnHasFunctionalIcon) {
            throw new Error('WhatsApp channel icon was erroneously removed!');
        }

        // ==========================================
        // 4. LOGIN PAGE VERIFICATION
        // ==========================================
        console.log('\n--- 4. CEK TOMBOL DI LOGIN (/login) ---');
        await page.goto('http://127.0.0.1:8000/login', { waitUntil: 'networkidle0' });

        const loginData = await page.evaluate(() => {
            const submitBtn = document.querySelector('#login-submit-btn');
            // submitBtn should only have spinner svg (hidden) but no arrow svg
            const arrowSvg = submitBtn?.querySelector('svg:not(.animate-spin)');
            const backHome = document.querySelector('a[href="http://127.0.0.1:8000"]');
            const backSvg = backHome ? backHome.querySelectorAll('svg').length : 0;
            const togglePasswordBtn = document.querySelector('#toggle-password-btn');

            return {
                submitHasArrowSvg: !!arrowSvg,
                backHasSvg: backSvg > 0,
                hasPasswordToggle: !!togglePasswordBtn
            };
        });

        console.log('Login Data:', loginData);
        if (loginData.submitHasArrowSvg) {
            throw new Error('Login submit button still has an arrow SVG!');
        }
        if (loginData.backHasSvg) {
            throw new Error('Back to home link still has an arrow SVG!');
        }
        if (!loginData.hasPasswordToggle) {
            throw new Error('Functional password toggle icon was removed!');
        }

        // ==========================================
        // 5. FORGOT PASSWORD VERIFICATION
        // ==========================================
        console.log('\n--- 5. CEK TOMBOL DI LUPA KATA SANDI (/forgot-password) ---');
        await page.goto('http://127.0.0.1:8000/forgot-password', { waitUntil: 'networkidle0' });

        const forgotData = await page.evaluate(() => {
            const sendBtn = document.querySelector('#send-reset-btn');
            const arrowSvg = sendBtn?.querySelector('svg');
            const backLogin = document.querySelector('a[href="http://127.0.0.1:8000/login"]');
            const backSvg = backLogin ? backLogin.querySelectorAll('svg').length : 0;

            return {
                sendBtnHasSvg: !!arrowSvg,
                backHasSvg: backSvg > 0
            };
        });

        console.log('Forgot Password Data:', forgotData);
        if (forgotData.sendBtnHasSvg) {
            throw new Error('Forgot password submit button still has an arrow SVG!');
        }
        if (forgotData.backHasSvg) {
            throw new Error('Back to login link still has an arrow SVG!');
        }

        // ==========================================
        // 6. RESET PASSWORD VERIFICATION
        // ==========================================
        console.log('\n--- 6. CEK TOMBOL DI RESET KATA SANDI (/reset-password/test) ---');
        await page.goto('http://127.0.0.1:8000/reset-password/sample-test-token', { waitUntil: 'networkidle0' });

        const resetData = await page.evaluate(() => {
            const resetBtn = document.querySelector('#reset-password-btn');
            const arrowSvg = resetBtn?.querySelector('svg');
            const backLogin = document.querySelector('a[href="http://127.0.0.1:8000/login"]');
            const backSvg = backLogin ? backLogin.querySelectorAll('svg').length : 0;
            const toggleNewBtn = document.querySelector('#toggle-new-password-btn');

            return {
                resetBtnHasSvg: !!arrowSvg,
                backHasSvg: backSvg > 0,
                hasPasswordToggle: !!toggleNewBtn
            };
        });

        console.log('Reset Password Data:', resetData);
        if (resetData.resetBtnHasSvg) {
            throw new Error('Reset password submit button still has an arrow SVG!');
        }
        if (resetData.backHasSvg) {
            throw new Error('Back to login link still has an arrow SVG!');
        }
        if (!resetData.hasPasswordToggle) {
            throw new Error('Functional password toggle icon was removed!');
        }

        console.log('\n=============================================================');
        console.log('ALL DECORATIVE ARROW ICONS SUCCESSFULLY REMOVED & VERIFIED!');
        console.log('FUNCTIONAL ICONS PRESERVED 100%!');
        console.log('=============================================================\n');

    } catch (err) {
        console.error('Test failed:', err);
        process.exit(1);
    } finally {
        await browser.close();
    }
})();
