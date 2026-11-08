// Modul Animasi Gelombang Titik Digital 3D (Ambient Particle Wave)
// Menggunakan formula tunggal berkesinambungan (single continuous ribbon) untuk Light & Dark Mode
// Skala visual ditingkatkan ~18-20% dengan perluasan horizontal dan vertikal yang seimbang

export function initParticleWave() {
    const canvas = document.getElementById('hero-particle-wave-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const VIRTUAL_WIDTH = 1440;
    const VIRTUAL_HEIGHT = 640;
    const ROWS = 64;
    const COLS = 104;

    let animationFrameId = null;
    let isVisible = true;
    let particles = [];

    // Elevasi matematis permukaan 3D ditingkatkan skalanya secara proporsional (~20%)
    function getElevation(u, v) {
        // 1. Bukit kiri (peaking at u=0.14)
        const hLeft = 82.0 * Math.exp(-((u - 0.14) ** 2 / 0.010 + (v - 0.35) ** 2 / 0.09));
        // 2. Lembah kiri (dip at u=0.24)
        const hDip1 = -30.0 * Math.exp(-((u - 0.24) ** 2 / 0.008));
        // 3. Puncak utama tengah-kiri (peaking at u=0.36)
        const hMid = 110.0 * Math.exp(-((u - 0.36) ** 2 / 0.016 + (v - 0.38) ** 2 / 0.08));
        // 4. Lembah tengah (dip at u=0.50)
        const hDip2 = -38.0 * Math.exp(-((u - 0.50) ** 2 / 0.012));
        // 5. Puncak lebar kanan (peaking at u=0.69)
        const hRight = 100.0 * Math.exp(-((u - 0.69) ** 2 / 0.020 + (v - 0.42) ** 2 / 0.09));
        // 6. Puncak tepi kanan (peaking at u=0.91)
        const hFar = 62.0 * Math.exp(-((u - 0.91) ** 2 / 0.014 + (v - 0.55) ** 2 / 0.10));

        // Gelombang pembawa organik
        const wave1 = Math.sin(u * Math.PI * 3.4 - 0.4) * 45.0;
        const wave2 = Math.cos(u * Math.PI * 5.2 + 0.8) * 22.0;
        const wave3 = Math.sin((u * 4.2 + v * 3.0) * Math.PI) * 17.0;

        const total = hLeft + hDip1 + hMid + hDip2 + hRight + hFar + wave1 + wave2 + wave3;
        const edgeEnvelope = Math.sin(u * Math.PI) ** 0.55;
        return total * edgeEnvelope;
    }

    // Bangun koordinat titik-titik perspektif dalam SATU loop kontinu tanpa lapisan ganda
    function buildParticles() {
        particles = [];

        for (let r = 0; r < ROWS; r++) {
            const v = r / (ROWS - 1);
            const persp = 0.40 + 0.60 * v;
            const yBase = 120 + v * 430; // Membentang halus dari atas Hero hingga area belakang heading Produk

            for (let c = 0; c < COLS; c++) {
                const u = c / (COLS - 1);
                const h = getElevation(u, v);

                // Perluasan horizontal permukaan 3D (~18% lebih lebar, natural melandai di tepi)
                const xProj = (VIRTUAL_WIDTH / 2) + (u - 0.5) * (VIRTUAL_WIDTH * 1.36) * persp;
                const yProj = yBase - h * persp;

                const baseR = 0.80 + 2.05 * (v ** 1.35);
                const radius = Math.round(baseR * (1.0 + Math.max(0.0, h) / 190.0) * 100) / 100;

                const edgeFade = Math.sin(u * Math.PI) ** 0.85;
                // Fadeout halus terpadu: melandai tuntas ke 0 sebelum kartu produk
                const bottomFade = v > 0.62 ? Math.max(0.0, 1.0 - ((v - 0.62) / 0.38) ** 1.3) : 1.0;
                const topFade = Math.min(1.0, 0.2 + v * 2.2);
                const alpha = Math.round(edgeFade * bottomFade * topFade * 1000) / 1000;

                if (alpha < 0.02 || xProj < -40 || xProj > VIRTUAL_WIDTH + 40 || yProj > VIRTUAL_HEIGHT + 20) {
                    continue;
                }

                // Palet Warna Dark Mode (Sesuai SVG hero-dot-waves-dark)
                let darkR, darkG, darkB, darkA;
                if (h > 45) {
                    darkR = 96; darkG = 165; darkB = 250; darkA = Math.min(0.95, alpha * 1.1); // #60A5FA
                } else if (v > 0.60) {
                    darkR = 59; darkG = 130; darkB = 246; darkA = Math.round(alpha * 0.90 * 1000) / 1000; // #3B82F6
                } else {
                    darkR = 147; darkG = 197; darkB = 253; darkA = Math.round(alpha * 0.85 * 1000) / 1000; // #93C5FD
                }

                // Palet Warna Light Mode (Biru lembut transparan di heading agar teks tetap 100% kontras dan tajam)
                let lightR, lightG, lightB, lightA;
                if (h > 45) {
                    lightR = 37; lightG = 99; lightB = 235; lightA = Math.min(0.85, alpha * 0.95);
                } else if (v > 0.60) {
                    lightR = 29; lightG = 78; lightB = 216; lightA = Math.round(alpha * 0.58 * 1000) / 1000;
                } else {
                    lightR = 96; lightG = 165; lightB = 250; lightA = Math.round(alpha * 0.75 * 1000) / 1000;
                }

                particles.push({
                    u,
                    v,
                    x: Math.round(xProj * 10) / 10,
                    baseY: Math.round(yProj * 10) / 10,
                    persp,
                    radius,
                    darkColor: `rgba(${darkR}, ${darkG}, ${darkB}, ${darkA})`,
                    lightColor: `rgba(${lightR}, ${lightG}, ${lightB}, ${lightA})`,
                    phase: u * 3.8 + v * 2.6
                });
            }
        }

        // Urutkan titik dari belakang ke depan (depth sorting)
        particles.sort((a, b) => a.v - b.v || a.baseY - b.baseY);
    }

    // Resolusi dan penyesuaian Retina Display
    function resizeCanvas() {
        const container = canvas.parentElement;
        const displayWidth = container ? container.clientWidth : window.innerWidth;
        const displayHeight = Math.round(displayWidth * (VIRTUAL_HEIGHT / VIRTUAL_WIDTH));

        const dpr = Math.min(window.devicePixelRatio || 1, 2.5);
        canvas.width = Math.round(displayWidth * dpr);
        canvas.height = Math.round(displayHeight * dpr);
        canvas.style.width = `${displayWidth}px`;
        canvas.style.height = `${displayHeight}px`;

        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.scale(dpr * (displayWidth / VIRTUAL_WIDTH), dpr * (displayHeight / VIRTUAL_HEIGHT));
    }

    // Gambar satu frame gelombang
    function drawFrame(timestamp) {
        ctx.clearRect(0, 0, VIRTUAL_WIDTH, VIRTUAL_HEIGHT);

        // Kecepatan bernapas ~5.9 detik, undulasi lembut stabil
        const time = timestamp * 0.00106;
        const isDark = document.documentElement.classList.contains('dark');

        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            const waveA = Math.sin(time + p.phase) * 5.8;
            const waveB = Math.cos(time * 0.8 + p.u * 2.5) * 3.0;
            const dy = (waveA + waveB) * p.persp;
            const y = p.baseY + dy;

            ctx.beginPath();
            ctx.arc(p.x, y, p.radius, 0, Math.PI * 2);
            ctx.fillStyle = isDark ? p.darkColor : p.lightColor;
            ctx.fill();
        }
    }

    // Loop animasi requestAnimationFrame
    function animate(timestamp) {
        if (!isVisible) return;
        drawFrame(timestamp);
        animationFrameId = requestAnimationFrame(animate);
    }

    // Inisialisasi awal
    buildParticles();
    resizeCanvas();

    // Periksa preferensi reduced motion (aksesibilitas)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        drawFrame(0);
    } else {
        animationFrameId = requestAnimationFrame(animate);
    }

    // IntersectionObserver: Jeda animasi saat pengguna scroll ke seksi lain
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                isVisible = entry.isIntersecting;
                if (isVisible) {
                    if (!animationFrameId && !prefersReducedMotion) {
                        animationFrameId = requestAnimationFrame(animate);
                    }
                } else {
                    if (animationFrameId) {
                        cancelAnimationFrame(animationFrameId);
                        animationFrameId = null;
                    }
                }
            });
        }, { threshold: 0.05 });

        observer.observe(canvas);
    }

    // Responsif saat window di-resize
    let resizeTimeout = null;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            resizeCanvas();
            if (prefersReducedMotion) drawFrame(0);
        }, 80);
    });

    // Sinkronisasi saat tema berganti (Light <-> Dark)
    function onThemeToggle() {
        resizeCanvas();
        if (prefersReducedMotion) {
            drawFrame(0);
        }
    }

    window.addEventListener('theme-changed', onThemeToggle);

    if ('MutationObserver' in window) {
        const themeObserver = new MutationObserver((mutations) => {
            for (const m of mutations) {
                if (m.attributeName === 'class') {
                    onThemeToggle();
                    break;
                }
            }
        });
        themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initParticleWave);
} else {
    initParticleWave();
}
