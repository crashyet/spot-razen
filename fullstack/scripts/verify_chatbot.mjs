import puppeteer from 'puppeteer';

(async () => {
    const browser = await puppeteer.launch({
        headless: 'new',
        executablePath: '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });
    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900 });
    await page.goto('http://127.0.0.1:8000', { waitUntil: 'networkidle0' });

    // Inspect chatbot dot
    const dotInfo = await page.evaluate(() => {
        const dot = document.querySelector('.chatbot-status-dot');
        const btn = document.querySelector('#btn-chatbot-toggle');
        const panel = document.querySelector('#panel-chatbot');
        if (!dot || !btn || !panel) return { error: 'Element not found' };

        const style = window.getComputedStyle(dot);
        return {
            width: style.width,
            height: style.height,
            backgroundColor: style.backgroundColor,
            borderRadius: style.borderRadius,
            animationName: style.animationName,
            animationDuration: style.animationDuration,
            animationTimingFunction: style.animationTimingFunction,
            animationIterationCount: style.animationIterationCount,
            position: style.position,
            top: style.top,
            right: style.right,
            isPanelHiddenInitially: panel.classList.contains('hidden')
        };
    });
    console.log('Chatbot Dot Info:', JSON.stringify(dotInfo, null, 2));

    // Test clicking chatbot button
    await page.click('#btn-chatbot-toggle');
    const panelOpened = await page.evaluate(() => !document.querySelector('#panel-chatbot').classList.contains('hidden'));
    console.log('Chatbot Panel Opened after click:', panelOpened);

    // Test clicking close button
    await page.click('#btn-chatbot-close');
    const panelClosed = await page.evaluate(() => document.querySelector('#panel-chatbot').classList.contains('hidden'));
    console.log('Chatbot Panel Closed after close button click:', panelClosed);

    // Take screenshot of chatbot button
    const btnHandle = await page.$('#container-widget-chatbot');
    if (btnHandle) {
        await btnHandle.screenshot({ path: '/tmp/razenflow_verify/chatbot-widget.png' });
        console.log('Screenshot saved to /tmp/razenflow_verify/chatbot-widget.png');
    }

    await browser.close();
})();
