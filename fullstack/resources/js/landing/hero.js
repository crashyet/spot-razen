// Modul animasi ketik otomatis pada headline hero landing page
let isInitialized = false;

/** Inisialisasi efek animasi pengetikan berulang. */
function initHeroTyping() {
    if (isInitialized) return;
    const targetEl = document.getElementById('teks-ketik');
    if (!targetEl) return;
    isInitialized = true;

    const frasaList = [
        'Bisnis Lebih Terarah.',
        'Operasional Lebih Rapi.',
        'Prospek Terpantau.',
    ];

    const typingSpeed = 90;
    const deletingSpeed = 45;
    const pauseAfterTyping = 2200;
    const pauseAfterDeleting = 500;

    let frasaIndex = 0;
    let charIndex = 0;
    let isDeleting = false;

    // Hormati preferensi gerakan pengguna
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (prefersReducedMotion.matches) {
        targetEl.textContent = frasaList[0];
        return;
    }

    function typeLoop() {
        const currentFrasa = frasaList[frasaIndex];

        if (!isDeleting) {
            // Proses pengetikan per karakter
            charIndex++;
            targetEl.textContent = currentFrasa.slice(0, charIndex);

            if (charIndex === currentFrasa.length) {
                // Jeda saat teks selesai diketik
                isDeleting = true;
                setTimeout(typeLoop, pauseAfterTyping);
                return;
            }

            setTimeout(typeLoop, typingSpeed);
        } else {
            // Proses penghapusan per karakter
            charIndex--;
            targetEl.textContent = currentFrasa.slice(0, charIndex);

            if (charIndex === 0) {
                // Berpindah ke frasa berikutnya setelah teks terhapus
                isDeleting = false;
                frasaIndex = (frasaIndex + 1) % frasaList.length;
                setTimeout(typeLoop, pauseAfterDeleting);
                return;
            }

            setTimeout(typeLoop, deletingSpeed);
        }
    }

    // Mulai pengetikan awal
    setTimeout(typeLoop, 400);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeroTyping);
} else {
    initHeroTyping();
}
