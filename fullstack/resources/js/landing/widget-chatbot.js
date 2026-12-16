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
        if (ikonBuka) ikonBuka.classList.remove('hidden');
        if (ikonTutup) ikonTutup.classList.add('hidden');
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

    // Menambahkan gelembung pesan ke area percakapan dengan textContent agar aman dari XSS
    const tambahGelembung = (teks, dariPengunjung) => {
        const baris = document.createElement('div');
        baris.className = dariPengunjung ? 'flex items-start justify-end gap-2 text-right' : 'flex items-start gap-2.5';
        if (!dariPengunjung) {
            const avatar = document.createElement('div');
            avatar.className = 'w-7 h-7 rounded-full bg-[#1D2F8C]/10 flex items-center justify-center shrink-0 text-[#1D2F8C] font-bold text-xs mt-0.5';
            avatar.textContent = 'RF';
            baris.appendChild(avatar);
        }
        const isi = document.createElement('div');
        isi.className = dariPengunjung
            ? 'bg-[#1D2F8C] text-white rounded-2xl rounded-tr-none p-3 shadow-2xs max-w-[85%] text-xs leading-relaxed whitespace-pre-wrap text-left'
            : 'bg-white border border-slate-200 rounded-2xl rounded-tl-none p-3.5 shadow-2xs max-w-[85%] text-xs text-slate-800 leading-relaxed whitespace-pre-wrap';
        isi.textContent = teks;
        baris.appendChild(isi);
        areaPesan.appendChild(baris);
        areaPesan.scrollTop = areaPesan.scrollHeight;
    };

    // Mengirim pesan ke server agar tercatat di inbox CS dan dijawab bot AI (CB-01)
    if (form && input && areaPesan) {
        const identitas = document.getElementById('identitas-chatbot');
        const inputNama = document.getElementById('input-nama-chatbot');
        const inputTelepon = document.getElementById('input-telepon-chatbot');
        const inputPdp = document.getElementById('input-pdp-chatbot');
        const galat = document.getElementById('galat-chatbot');
        const tombol = document.getElementById('btn-kirim-chatbot');

        const tampilkanGalat = (pesan) => {
            if (!galat) return;
            galat.textContent = pesan;
            galat.classList.toggle('hidden', !pesan);
        };

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const teks = input.value.trim();
            if (!teks) return;

            const payload = new FormData();
            payload.append('_token', form.querySelector('input[name="_token"]')?.value || '');
            payload.append('nama', inputNama?.value.trim() || '');
            payload.append('telepon', inputTelepon?.value.trim() || '');
            payload.append('pesan', teks);
            payload.append('produk', form.dataset.produk || '');
            payload.append('halaman', window.location.href);
            if (inputPdp?.checked) payload.append('persetujuan_pdp', '1');

            tampilkanGalat('');
            if (tombol) tombol.disabled = true;

            try {
                const res = await fetch(form.dataset.endpoint, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: payload,
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const pesanGalat = data.errors ? Object.values(data.errors).flat()[0] : null;
                    tampilkanGalat(pesanGalat || form.dataset.galat);
                    return;
                }

                tambahGelembung(teks, true);
                input.value = '';
                if (identitas) identitas.classList.add('hidden');
                tambahGelembung(data.balasan || '', false);
            } catch (err) {
                tampilkanGalat(form.dataset.galat);
            } finally {
                if (tombol) tombol.disabled = false;
            }
        });
    }
});
