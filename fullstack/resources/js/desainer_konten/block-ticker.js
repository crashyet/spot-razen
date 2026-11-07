// Pengendali jam hitung mundur langsung pada pratinjau dan landing page publik
export const initCountdownTickers = () => {
    const containers = document.querySelectorAll('[data-countdown-container]');
    if (!containers.length) return;

    const updateTimer = (container) => {
        const targetStr = container.dataset.target;
        if (!targetStr) return;

        const targetDate = new Date(targetStr.replace(/-/g, '/')).getTime();
        const now = new Date().getTime();
        const diff = targetDate - now;

        const boxes = container.querySelector('[data-countdown-boxes]');
        const expiredEl = container.querySelector('[data-countdown-expired]');

        if (diff <= 0) {
            if (boxes) boxes.classList.add('hidden');
            if (expiredEl) expiredEl.classList.remove('hidden');
            return;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        const pad = (n) => String(n).padStart(2, '0');

        const elDays = container.querySelector('[data-countdown-unit="days"]');
        const elHours = container.querySelector('[data-countdown-unit="hours"]');
        const elMinutes = container.querySelector('[data-countdown-unit="minutes"]');
        const elSeconds = container.querySelector('[data-countdown-unit="seconds"]');

        if (elDays) elDays.textContent = pad(days);
        if (elHours) elHours.textContent = pad(hours);
        if (elMinutes) elMinutes.textContent = pad(minutes);
        if (elSeconds) elSeconds.textContent = pad(seconds);
    };

    containers.forEach((c) => {
        updateTimer(c);
    });

    setInterval(() => {
        containers.forEach((c) => {
            updateTimer(c);
        });
    }, 1000);
};

export default initCountdownTickers;

