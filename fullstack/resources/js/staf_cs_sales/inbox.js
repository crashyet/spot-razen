// Modul Interaktivitas Live Chat CS Inbox (Dua Card Terpisah & Floating Info Kontak Widget)
document.addEventListener('DOMContentLoaded', function () {
    // 1. Auto-scroll percakapan ke posisi paling bawah pada pembukaan thread chat
    const chatContainer = document.getElementById('chat-messages-container');
    if (chatContainer) {
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    // 2. Kirim pesan dengan tombol Enter (Shift+Enter untuk baris baru)
    const msgInput = document.getElementById('chat-message-input');
    const replyForm = document.getElementById('chat-reply-form');
    if (msgInput && replyForm) {
        msgInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if (this.value.trim().length > 0) {
                    replyForm.submit();
                }
            }
        });
    }

    // 3. Pengendali Floating Pop-up Card Info Kontak (Chatbot Widget Style)
    function getCard() {
        return document.getElementById('contact-floating-card');
    }

    function getToggleBtn() {
        return document.getElementById('btn-toggle-contact-card') || document.querySelector('[data-action="toggle-contact-card"]');
    }

    function openContactCard() {
        const card = getCard();
        if (!card) return;
        card.classList.remove('hidden');
        // Force reflow untuk memicu transisi CSS halus
        void card.offsetWidth;
        card.classList.remove('opacity-0', 'scale-95');
        card.classList.add('flex', 'opacity-100', 'scale-100');
        const btn = getToggleBtn();
        if (btn) {
            btn.setAttribute('aria-expanded', 'true');
            btn.classList.add('bg-slate-100', 'border-[#CBD5E1]');
        }
    }

    function closeContactCard() {
        const card = getCard();
        if (!card || card.classList.contains('hidden')) return;
        card.classList.remove('opacity-100', 'scale-100');
        card.classList.add('opacity-0', 'scale-95');
        const btn = getToggleBtn();
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.classList.remove('bg-slate-100', 'border-[#CBD5E1]');
        }
        setTimeout(() => {
            card.classList.remove('flex');
            card.classList.add('hidden');
        }, 150);
    }

    function toggleContactCard() {
        const card = getCard();
        if (!card) return;
        if (card.classList.contains('hidden')) {
            openContactCard();
        } else {
            closeContactCard();
        }
    }

    // Tutup floating card jika tombol Escape ditekan
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeContactCard();
        }
    });

    // Tutup floating card jika klik di luar card dan di luar tombol pemicu
    document.addEventListener('click', function (e) {
        const card = getCard();
        if (card && !card.classList.contains('hidden')) {
            const isClickInsideCard = card.contains(e.target);
            const isClickOnToggle = e.target.closest('[data-action="toggle-contact-card"], [data-action="toggle-contact-drawer"], #btn-toggle-contact-card');
            if (!isClickInsideCard && !isClickOnToggle) {
                closeContactCard();
            }
        }
    });

    // 4. Delegasi event klik untuk seluruh aksi interaktif
    document.addEventListener('click', function (e) {
        // Aksi: Tutup notifikasi alert
        const dismissAlertBtn = e.target.closest('[data-action="dismiss-alert"]');
        if (dismissAlertBtn) {
            const alertBox = dismissAlertBtn.closest('.alert-box');
            if (alertBox) {
                alertBox.remove();
            } else if (dismissAlertBtn.parentElement) {
                dismissAlertBtn.parentElement.remove();
            }
            return;
        }

        // Aksi: Sisipkan teks balasan cepat ke textarea
        const quickReplyBtn = e.target.closest('[data-action="insert-quick-reply"]');
        if (quickReplyBtn) {
            const content = quickReplyBtn.getAttribute('data-content');
            if (content && msgInput) {
                msgInput.value = content;
                msgInput.focus();
            }
            return;
        }

        // Aksi: Toggle Floating Card Info Kontak
        const toggleCardBtn = e.target.closest('[data-action="toggle-contact-card"], [data-action="toggle-contact-drawer"]');
        if (toggleCardBtn) {
            toggleContactCard();
            return;
        }

        // Aksi: Tutup Floating Card Info Kontak
        const closeCardBtn = e.target.closest('[data-action="close-contact-card"], [data-action="close-contact-drawer"]');
        if (closeCardBtn) {
            closeContactCard();
            return;
        }

        // Aksi: Permintaan draf balasan AI
        const aiDraftBtn = e.target.closest('[data-action="ai-draft"]');
        if (aiDraftBtn) {
            const url = aiDraftBtn.getAttribute('data-url');
            if (url) {
                handleAiDraft(aiDraftBtn, url);
            }
            return;
        }

        // Aksi: Dialog koreksi bot AI ke Knowledge Base RAG
        const correctAiBtn = e.target.closest('[data-action="correct-ai"]');
        if (correctAiBtn) {
            const url = correctAiBtn.getAttribute('data-url');
            if (url) {
                handleCorrectAi(url);
            }
            return;
        }
    });

    // Helper: Ambil CSRF token
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            return metaTag.getAttribute('content');
        }
        const tokenInput = document.querySelector('input[name="_token"]');
        return tokenInput ? tokenInput.value : '';
    }

    // Helper: Eksekusi AJAX untuk draf balasan AI
    async function handleAiDraft(btn, url) {
        if (!msgInput) return;

        const originalContent = btn.innerHTML;
        btn.innerHTML = '<span class="animate-pulse">Menyusun...</span>';
        btn.disabled = true;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();
            if (data.success && data.draft_reply) {
                msgInput.value = data.draft_reply;
                msgInput.focus();
            } else {
                alert('Gagal menyusun draf: ' + (data.error || 'Terjadi kesalahan sistem'));
            }
        } catch (err) {
            alert('Koneksi ke AI Service gagal.');
        } finally {
            btn.innerHTML = originalContent;
            btn.disabled = false;
        }
    }

    // Helper: Eksekusi koreksi bot AI
    async function handleCorrectAi(url) {
        const question = prompt('Masukkan pertanyaan atau topik yang dijawab keliru oleh bot:');
        if (!question) return;

        const answer = prompt('Masukkan jawaban resmi/koreksi yang benar:');
        if (!answer) return;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    pertanyaan: question,
                    jawaban_benar: answer
                })
            });
            const data = await response.json();
            if (data.success) {
                alert('Koreksi berhasil disimpan ke basis pengetahuan RAG!');
            } else {
                alert('Gagal menyimpan koreksi: ' + (data.message || 'Terjadi kesalahan'));
            }
        } catch (err) {
            alert('Gagal menghubungi server.');
        }
    }
});
