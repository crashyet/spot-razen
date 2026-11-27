// RazenFlow Connected Flow Node — Motion Path Zigzag & Scroll-Synced Engine
export function initFlowNode() {
    const mainContainer = document.getElementById('landing-main'), heroSection = document.getElementById('hero');
    const trackContainer = document.getElementById('flow-node-track-container'), path = document.getElementById('flow-node-path');
    const activePath = document.getElementById('flow-node-active-path'), activeMask = document.getElementById('flow-node-active-mask');
    const nodeElement = document.getElementById('flow-node-element'), propeller = document.getElementById('flow-node-propeller');
    const dotsGroup = document.getElementById('flow-node-dots-group'), markersGroup = document.getElementById('flow-node-turn-markers');

    if (!mainContainer || !heroSection || !trackContainer || !path || !nodeElement) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        nodeElement.style.display = 'none';
        if (dotsGroup) dotsGroup.style.display = 'none';
        if (markersGroup) markersGroup.style.display = 'none';
        return;
    }

    const dotSpacing = 170;
    let pathLength = 0, trackTop = 0, trackEndY = 5000, yStart = 30;
    let turnMarkers = [], dots = [], pathSamples = [], scrollIntervals = [], activeTransitions = [];
    let flowOffset = 0, flowVelocity = 40, baseFlowVelocity = 40, baseDegreesPerSecond = 300;
    let currentAngle = 0, currentSpeedMultiplier = 1.0, lastTime = null;
    let lastScrollY = window.pageYOffset || document.documentElement.scrollTop, currentS = 0;
    let cachedHeroHeight = 600, cachedMainWidth = 1200, cachedDocScroll = 5000;
    let cachedFooterHeight = 380, cachedFooterCenterY = 5200, cachedFooterTransStart = 4800;

    function setupDots(count) {
        if (!dotsGroup) return;
        dotsGroup.innerHTML = '';
        dots = [];
        for (let i = 0; i < count; i++) {
            const dot = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            dot.setAttribute('r', '2.5');
            dot.setAttribute('fill', '#006dff');
            dot.style.opacity = '0';
            dotsGroup.appendChild(dot);
            dots.push(dot);
        }
    }

    function buildLookupTable() {
        pathSamples = []; scrollIntervals = [];
        if (!path || pathLength <= 0) return;
        const numSamples = Math.min(1500, Math.max(600, Math.round(pathLength / 8)));
        for (let i = 0; i <= numSamples; i++) {
            const s = (i / numSamples) * pathLength, pt = path.getPointAtLength(s);
            pathSamples.push({ s, x: pt.x, y: pt.y });
        }
        if (activeTransitions.length === 0) {
            scrollIntervals.push({ scrollStart: yStart, scrollEnd: trackEndY, sStart: 0, sEnd: pathLength });
            return;
        }
        activeTransitions.forEach(tr => {
            let bestS = 1e9, bestE = 1e9;
            pathSamples.forEach(sp => {
                const d1 = Math.hypot(sp.x - tr.fromX, sp.y - tr.startY), d2 = Math.hypot(sp.x - tr.toX, sp.y - tr.endY);
                if (d1 < bestS) { bestS = d1; tr.sStart = sp.s; }
                if (d2 < bestE) { bestE = d2; tr.sEnd = sp.s; }
            });
        });
        let prevScroll = yStart, prevS = 0;
        activeTransitions.forEach(tr => {
            if (tr.startY > prevScroll) scrollIntervals.push({ scrollStart: prevScroll, scrollEnd: tr.startY, sStart: prevS, sEnd: tr.sStart });
            const scrollEnd = tr.startY + tr.scrollSpan;
            scrollIntervals.push({ scrollStart: tr.startY, scrollEnd, sStart: tr.sStart, sEnd: tr.sEnd });
            prevScroll = scrollEnd; prevS = tr.sEnd;
        });
        scrollIntervals.push({ scrollStart: prevScroll, scrollEnd: trackEndY, sStart: prevS, sEnd: prevS + Math.max(0, trackEndY - activeTransitions[activeTransitions.length - 1].endY) });
    }

    function getLengthAtY(targetY) {
        if (!scrollIntervals || scrollIntervals.length === 0) return 0;
        if (targetY <= scrollIntervals[0].scrollStart) return scrollIntervals[0].sStart;
        const last = scrollIntervals[scrollIntervals.length - 1];
        if (targetY >= last.scrollEnd) return last.sEnd;
        for (let i = 0; i < scrollIntervals.length; i++) {
            const inv = scrollIntervals[i];
            if (targetY >= inv.scrollStart && targetY <= inv.scrollEnd) {
                const u = (targetY - inv.scrollStart) / (inv.scrollEnd - inv.scrollStart || 1);
                return inv.sStart + u * (inv.sEnd - inv.sStart);
            }
        }
        return last.sEnd;
    }

    function setupMarkers(points) {
        if (!markersGroup) return;
        markersGroup.innerHTML = ''; turnMarkers = [];
        points.forEach((pt, idx) => {
            const isEnd = idx === points.length - 1, circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', pt.x.toFixed(1)); circle.setAttribute('cy', pt.y.toFixed(1));
            circle.setAttribute('r', isEnd ? '4' : '3'); circle.setAttribute('fill', '#cbd5e1');
            circle.setAttribute('stroke', '#ffffff'); circle.setAttribute('stroke-width', isEnd ? '1.5' : '1');
            circle.setAttribute('class', 'transition-colors duration-200');
            markersGroup.appendChild(circle); turnMarkers.push({ el: circle, dist: getLengthAtY(pt.y), isEnd });
        });
    }

    function updatePathDimensions() {
        const trackWidth = trackContainer.offsetWidth, trackHeight = trackContainer.offsetHeight;
        if (trackWidth === 0 || trackHeight === 0) return;
        trackTop = trackContainer.getBoundingClientRect().top + window.scrollY;
        const markerPoints = []; let d = '';

        if (trackWidth < 810) {
            activeTransitions = []; const edgeX = trackWidth - 14; yStart = 30;
            const ctaEl = document.getElementById('hubungi-kami') || document.getElementById('konsultasi');
            const ctaBottom = ctaEl ? Math.round(ctaEl.getBoundingClientRect().bottom + window.scrollY - trackTop) : (trackHeight - 350);
            trackEndY = Math.max(yStart + 300, ctaBottom - 35);
            markerPoints.push({ x: edgeX, y: yStart });
            ['tentang', 'produk', 'mitra', 'faq', 'hubungi-kami'].forEach((id) => {
                const el = document.getElementById(id) || document.getElementById(id === 'mitra' ? 'klien-mitra' : 'konsultasi');
                if (el) {
                    const secTop = Math.round(el.getBoundingClientRect().top + window.scrollY - trackTop + 20);
                    if (secTop > yStart && secTop < trackEndY - 30) markerPoints.push({ x: edgeX, y: secTop });
                }
            });
            markerPoints.push({ x: edgeX, y: trackEndY });
            d = `M ${edgeX} ${yStart} L ${edgeX} ${trackEndY}`;
        } else {
            const containerMargin = Math.max(0, (trackWidth - 1320) / 2);
            const leftX = containerMargin > 40 ? Math.max(28, Math.round(containerMargin * 0.45)) : 14, rightX = trackWidth - leftX;

            let tentangCardsBottom = 0, produkContentBottom = 0, faqContentBottom = 0;
            document.querySelectorAll('#tentang .skyshi-card').forEach(c => { tentangCardsBottom = Math.max(tentangCardsBottom, c.getBoundingClientRect().bottom + window.scrollY - trackTop); });
            const produkH = document.querySelector('#produk > div:first-child'), produkHeaderTop = produkH ? Math.round(produkH.getBoundingClientRect().top + window.scrollY - trackTop) : 730;
            document.querySelectorAll('#produk .sticky-step-card').forEach(c => { produkContentBottom = Math.max(produkContentBottom, c.getBoundingClientRect().bottom + window.scrollY - trackTop); });
            const produkBtn = document.querySelector('#produk a[href*="semua-produk"]') || document.querySelector('#produk .justify-center a');
            if (produkBtn) produkContentBottom = Math.max(produkContentBottom, produkBtn.getBoundingClientRect().bottom + window.scrollY - trackTop);

            const mitraSec = document.getElementById('mitra') || document.getElementById('klien-mitra');
            const mitraH = mitraSec ? (mitraSec.querySelector('h2, .landing-section-title') || mitraSec.children[1]) : null;
            const mitraHeadingTop = mitraH ? Math.round(mitraH.getBoundingClientRect().top + window.scrollY - trackTop) : 3617;
            let mitraContentBottom = 0;
            if (mitraSec) {
                mitraSec.querySelectorAll('img, .rounded-xl, .rounded-2xl').forEach(el => { mitraContentBottom = Math.max(mitraContentBottom, el.getBoundingClientRect().bottom + window.scrollY - trackTop); });
                if (!mitraContentBottom) mitraContentBottom = mitraSec.getBoundingClientRect().bottom + window.scrollY - trackTop;
            }

            const faqSec = document.getElementById('faq'), faqH = faqSec ? faqSec.querySelector('div:first-child') : null;
            const faqHeaderTop = faqH ? Math.round(faqH.getBoundingClientRect().top + window.scrollY - trackTop) : 4500;
            document.querySelectorAll('#faq details').forEach(d => { faqContentBottom = Math.max(faqContentBottom, d.getBoundingClientRect().bottom + window.scrollY - trackTop); });

            const ctaSec = document.getElementById('hubungi-kami') || document.getElementById('konsultasi'), ctaCard = ctaSec ? (ctaSec.querySelector('.rounded-2xl, .rounded-3xl') || ctaSec) : null;
            const ctaTop = ctaCard ? Math.round(ctaCard.getBoundingClientRect().top + window.scrollY - trackTop) : 5301;
            const sec0 = document.getElementById('tentang'), yStart = sec0 ? Math.max(30, Math.round((sec0.getBoundingClientRect().top + window.scrollY - trackTop) + 30)) : 40;

            activeTransitions = [
                { fromX: leftX, toX: rightX, startY: Math.round(tentangCardsBottom > 0 ? tentangCardsBottom + 36 : 625), endY: Math.round(produkHeaderTop - 36), scrollSpan: 180 },
                { fromX: rightX, toX: leftX, startY: Math.round(produkContentBottom > 0 ? produkContentBottom + 14 : 3487), endY: Math.round(mitraHeadingTop - 28), scrollSpan: 240 },
                { fromX: leftX, toX: rightX, startY: Math.round(mitraContentBottom > 0 ? mitraContentBottom + 36 : 4410), endY: Math.round(faqHeaderTop - 36), scrollSpan: 180 },
                { fromX: rightX, toX: leftX, startY: Math.round(faqContentBottom > 0 ? faqContentBottom + 10 : 5167), endY: Math.round(ctaTop - 75), scrollSpan: 220 }
            ];
            d = `M ${leftX} ${yStart} `; markerPoints.push({ x: leftX, y: yStart });
            activeTransitions.forEach(tr => {
                const dy = tr.endY - tr.startY, cp1Y = Math.round(tr.startY + dy * 0.35), cp2Y = Math.round(tr.endY - dy * 0.35);
                d += `L ${tr.fromX} ${tr.startY} C ${tr.fromX} ${cp1Y}, ${tr.toX} ${cp2Y}, ${tr.toX} ${tr.endY} `;
                markerPoints.push({ x: tr.fromX, y: tr.startY }, { x: tr.toX, y: tr.endY });
            });

            const ctaBottom = ctaSec ? Math.round(ctaSec.getBoundingClientRect().bottom + window.scrollY - trackTop) : (trackHeight - 350);
            trackEndY = Math.max(yStart + 400, ctaBottom - 50);
            d += `L ${leftX} ${trackEndY}`; markerPoints.push({ x: leftX, y: trackEndY });
        }

        path.setAttribute('d', d);
        if (activePath) activePath.setAttribute('d', d);
        pathLength = path.getTotalLength();
        if (activeMask) {
            activeMask.setAttribute('d', d);
            activeMask.style.strokeDasharray = `${pathLength} ${pathLength}`;
            activeMask.style.strokeDashoffset = `${pathLength}`;
        }
        buildLookupTable();
        setupDots(Math.max(16, Math.ceil(pathLength / dotSpacing) + 2));
        setupMarkers(markerPoints);

        // Cache layout dimensions untuk renderFrame agar terbebas dari forced synchronous reflow
        cachedHeroHeight = heroSection.offsetHeight || 600;
        cachedMainWidth = mainContainer.offsetWidth || window.innerWidth;
        cachedDocScroll = Math.max(1, (document.documentElement.scrollHeight || document.body.scrollHeight) - (window.innerHeight || 800));
        const footerEl = document.getElementById('footer');
        if (footerEl) {
            cachedFooterHeight = footerEl.offsetHeight || 380;
            cachedFooterCenterY = trackTop + footerEl.offsetTop + Math.min(cachedFooterHeight * 0.45, 170);
            cachedFooterTransStart = cachedDocScroll - Math.min(cachedFooterHeight * 0.75, 260);
        }
    }

    function renderFrame(now) {
        if (lastTime === null) lastTime = now;
        const dt = Math.min((now - lastTime) * 0.001, 0.1);
        lastTime = now;

        const scrollY = window.pageYOffset || document.documentElement.scrollTop;
        const scrollDirection = scrollY - lastScrollY, scrollDelta = Math.abs(scrollDirection);
        lastScrollY = scrollY;

        currentSpeedMultiplier += (1.0 + Math.min(2.5, scrollDelta * 0.12) - currentSpeedMultiplier) * 0.20;
        let targetFlowVelocity = baseFlowVelocity;
        if (scrollDelta > 0.5) {
            targetFlowVelocity = (scrollDirection > 0 ? baseFlowVelocity : -baseFlowVelocity) + scrollDirection * 15.0;
            targetFlowVelocity = Math.max(-750, Math.min(850, targetFlowVelocity));
        }
        flowVelocity += (targetFlowVelocity - flowVelocity) * 0.20;

        currentAngle = (currentAngle + baseDegreesPerSecond * currentSpeedMultiplier * dt) % 360;
        if (propeller) propeller.setAttribute('transform', `rotate(${currentAngle.toFixed(2)} 18 18)`);

        const heroHeight = cachedHeroHeight, mainWidth = cachedMainWidth;
        const viewportHeight = window.innerHeight, maxDocScroll = cachedDocScroll;
        const isMobile = mainWidth < 810, t = now * 0.001;

        const heroCenterX = mainWidth * 0.5, heroCenterY = heroHeight * 0.48;
        const rxH = isMobile ? mainWidth * 0.36 : Math.min(mainWidth * 0.38, 520), ryH = isMobile ? heroHeight * 0.22 : Math.min(heroHeight * 0.26, 170);
        const heroFlightX = heroCenterX + Math.sin(t * 0.55) * rxH + Math.sin(t * 1.35) * (rxH * 0.16);
        const heroFlightY = heroCenterY + Math.cos(t * 0.45) * ryH + Math.cos(t * 1.15) * (ryH * 0.20);

        let targetX = heroFlightX, targetY = heroFlightY, heroBlend = 0, footerBlend = 0;

        if (pathLength > 0) {
            const targetDocY = scrollY + (viewportHeight * 0.55), targetSVG_Y = targetDocY - trackTop;
            const targetS = getLengthAtY(targetSVG_Y);

            currentS += (targetS - currentS) * 0.38;
            if (Math.abs(targetS - currentS) < 0.1) currentS = targetS;
            if (currentS > 0) {
                flowOffset = (flowOffset + flowVelocity * dt) % dotSpacing;
                if (flowOffset < 0) flowOffset += dotSpacing;
            }

            const pt = path.getPointAtLength(currentS);
            const pathWorldX = trackContainer.offsetLeft + pt.x, pathWorldY = trackTop + pt.y;

            const heroTransStart = 40, heroTransEnd = Math.max(heroHeight * 0.55, 320);
            const rawHeroBlend = Math.max(0, Math.min(1, (scrollY - heroTransStart) / (heroTransEnd - heroTransStart)));
            heroBlend = rawHeroBlend * rawHeroBlend * (3 - 2 * rawHeroBlend);

            const pathOrHeroX = (1 - heroBlend) * heroFlightX + heroBlend * pathWorldX;
            const pathOrHeroY = (1 - heroBlend) * heroFlightY + heroBlend * pathWorldY;

            if (cachedFooterCenterY) {
                const rxF = isMobile ? mainWidth * 0.32 : Math.min(mainWidth * 0.38, 480), ryF = Math.min(cachedFooterHeight * 0.20, 55);
                const footerFlightX = heroCenterX + Math.sin(t * 0.55) * rxF + Math.sin(t * 1.35) * (rxF * 0.16);
                const footerFlightY = cachedFooterCenterY + Math.cos(t * 0.45) * ryF + Math.cos(t * 1.15) * (ryF * 0.20);
                const rawFooterBlend = Math.max(0, Math.min(1, (scrollY - cachedFooterTransStart) / (maxDocScroll - cachedFooterTransStart)));
                footerBlend = rawFooterBlend * rawFooterBlend * (3 - 2 * rawFooterBlend);
                targetX = (1 - footerBlend) * pathOrHeroX + footerBlend * footerFlightX;
                targetY = (1 - footerBlend) * pathOrHeroY + footerBlend * footerFlightY;
            } else {
                targetX = pathOrHeroX; targetY = pathOrHeroY;
            }

            if (activeMask) activeMask.style.strokeDashoffset = `${Math.max(0, pathLength - ((footerBlend > 0.01) ? pathLength : (heroBlend > 0.05 ? currentS : 0)))}`;
            if (activePath) activePath.style.opacity = (heroBlend > 0.05 && currentS > 2) ? '1' : '0';

            turnMarkers.forEach((marker) => {
                const isPassed = (heroBlend > 0.05 && currentS >= marker.dist - 5) || (footerBlend > 0.01);
                marker.el.setAttribute('fill', isPassed ? '#006dff' : '#cbd5e1');
                marker.el.classList.toggle('turn-marker-blinking', isPassed && Math.abs(currentS - marker.dist) < 70);
            });

            if (dots.length > 0) {
                const dotsCount = dots.length;
                if (heroBlend > 0.05 && currentS > 25) {
                    for (let i = 0; i < dotsCount; i++) {
                        const d = flowOffset + i * dotSpacing;
                        if (d >= 0 && d <= currentS) {
                            const p = path.getPointAtLength(d);
                            dots[i].setAttribute('cx', p.x.toFixed(1));
                            dots[i].setAttribute('cy', p.y.toFixed(1));
                            let op = 0.90;
                            if (d < 25) op = (d / 25) * 0.90;
                            if (currentS - d < 30) op = Math.max(0, (currentS - d) / 30) * 0.90;
                            dots[i].style.opacity = op.toFixed(2);
                        } else {
                            dots[i].style.opacity = '0';
                        }
                    }
                } else {
                    for (let i = 0; i < dotsCount; i++) dots[i].style.opacity = '0';
                }
            }
        }

        nodeElement.style.opacity = '1';
        nodeElement.style.transform = `translate3d(${targetX.toFixed(2)}px, ${targetY.toFixed(2)}px, 0)`;
        window.requestAnimationFrame(renderFrame);
    }

    updatePathDimensions();
    window.requestAnimationFrame(renderFrame);
    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => updatePathDimensions());
        ro.observe(trackContainer);
    }
    window.addEventListener('resize', () => updatePathDimensions(), { passive: true });
    window.addEventListener('load', () => updatePathDimensions(), { passive: true });
}
