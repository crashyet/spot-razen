// Format tanggal realtime berbasis locale dokumen (id-ID / en-US) dan zona waktu WIB
export const initRealtimeDate = () => {
    const dateElement = document.getElementById('realtime-header-date');
    if (!dateElement) return;

    const formatLocalizedDate = () => {
        try {
            const docLang = document.documentElement.lang || 'id';
            const localeStr = docLang.startsWith('en') ? 'en-US' : 'id-ID';
            const now = new Date();
            const formatter = new Intl.DateTimeFormat(localeStr, {
                timeZone: 'Asia/Jakarta',
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            return formatter.format(now);
        } catch (err) {
            return dateElement.textContent;
        }
    };

    const updateDate = () => {
        const formatted = formatLocalizedDate();
        if (formatted && dateElement.textContent !== formatted) {
            dateElement.textContent = formatted;
        }
    };

    // Perbarui setiap 60 detik untuk mendeteksi pergantian hari secara otomatis
    setInterval(updateDate, 60000);
    updateDate();
};
