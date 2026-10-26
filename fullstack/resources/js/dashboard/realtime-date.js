// Format tanggal bahasa Indonesia realtime berbasis zona waktu WIB
export const initRealtimeDate = () => {
    const dateElement = document.getElementById('realtime-header-date');
    if (!dateElement) return;

    const formatIndonesianDate = () => {
        try {
            const now = new Date();
            const formatter = new Intl.DateTimeFormat('id-ID', {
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
        const formatted = formatIndonesianDate();
        if (formatted && dateElement.textContent !== formatted) {
            dateElement.textContent = formatted;
        }
    };

    // Perbarui setiap 60 detik untuk mendeteksi pergantian hari secara otomatis
    setInterval(updateDate, 60000);
    updateDate();
};
