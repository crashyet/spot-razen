/**
 * Widget Chatbot Interaktif RazenFlow
 * Menangani floating panel percakapan pojok kanan bawah sesuai standar tanpa reload atau modal tengah.
 */
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('btn-chatbot-toggle');
    const closeBtn = document.getElementById('btn-chatbot-close');
    const panel = document.getElementById('panel-chatbot');
    const ikonBuka = document.getElementById('ikon-chat-buka');
    const ikonTutup = document.getElementById('ikon-chat-tutup');
    const form = document.getElementById('form-chatbot');
    const input = document.getElementById('input-pesan-chatbot');
    const areaPesan = document.getElementById('area-pesan-chatbot');

    if (!toggleBtn || !panel) {
        return;
    }

    let isPanelOpen = false;

    const bukaPanel = () => {
        panel.classList.remove('hidden');
        if (ikonBuka) ikonBuka.classList.add('hidden');
        if (ikonTutup) ikonTutup.classList.remove('hidden');
        toggleBtn.setAttribute('aria-expanded', 'true');
        isPanelOpen = true;

        if (input) {
            setTimeout(() => input.focus(), 150);
        }
    };

    const tutupPanel = () => {
        panel.classList.add('hidden');
        if (ikonBuka) ikonBuka.classList.remove('hidden');
        if (ikonTutup) ikonTutup.classList.add('hidden');
        toggleBtn.setAttribute('aria-expanded', 'false');
        isPanelOpen = false;
        toggleBtn.focus();
    };

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (isPanelOpen) {
            tutupPanel();
        } else {
            bukaPanel();
        }
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            tutupPanel();
        });
    }

    // Tutup panel dengan tombol Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isPanelOpen) {
            tutupPanel();
        }
    });

    // Menangani pengiriman pesan di form chatbot secara jujur tanpa AI fiktif
    if (form && input && areaPesan) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const teks = input.value.trim();
            if (!teks) return;

            // Render pesan pengunjung
            const userMsg = document.createElement('div');
            userMsg.className = 'flex items-start justify-end gap-2 text-right';
            userMsg.innerHTML = `
                <div class="bg-[#1D2F8C] text-white rounded-2xl rounded-tr-none p-3 shadow-2xs max-w-[85%] text-xs leading-relaxed">
                    <p class="user-msg-text"></p>
                </div>
            `;
            const textEl = userMsg.querySelector('.user-msg-text');
            if (textEl) {
                textEl.textContent = teks;
            }
            areaPesan.appendChild(userMsg);

            input.value = '';
            areaPesan.scrollTop = areaPesan.scrollHeight;

            // Respon jujur dari asisten
            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'flex items-start gap-2.5';
                botMsg.innerHTML = `
                    <div class="w-7 h-7 rounded-full bg-[#1D2F8C]/10 flex items-center justify-center shrink-0 text-[#1D2F8C] font-bold text-xs mt-0.5">
                        RF
                    </div>
                    <div class="bg-white border border-slate-200 rounded-2xl rounded-tl-none p-3.5 shadow-2xs max-w-[85%] space-y-2 text-xs">
                        <p class="text-slate-800 leading-relaxed">
                            Terima kasih telah menghubungi kami. Pesan Anda telah kami catat:
                        </p>
                        <p class="text-slate-600 bg-slate-50 p-2 rounded border border-slate-100 font-mono text-[11px] quote-msg"></p>
                        <p class="text-slate-600 text-[11px] leading-relaxed">
                            Integrasi bot AI otomatis sedang dalam proses. Agar pertanyaan ini segera direspons oleh konsultan kami, silakan lanjutkan melalui:
                        </p>
                        <a href="https://wa.me/6281225888805?text=${encodeURIComponent('Halo PT. Razen Smart Service, saya ingin menanyakan: ' + teks)}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center px-3.5 py-2 rounded-lg bg-emerald-600 text-white font-semibold text-xs hover:bg-emerald-700 transition-colors">
                            Lanjut via WhatsApp
                        </a>
                    </div>
                `;
                const quoteEl = botMsg.querySelector('.quote-msg');
                if (quoteEl) {
                    quoteEl.textContent = `"${teks}"`;
                }
                areaPesan.appendChild(botMsg);
                areaPesan.scrollTop = areaPesan.scrollHeight;
            }, 500);
        });
    }
});
