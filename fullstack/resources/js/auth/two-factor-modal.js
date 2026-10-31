/**
 * Manajemen Interaksi Modal Autentikasi 2FA RazenFlow (S17)
 */
export class TwoFactorModal {
    constructor() {
        this.modal = document.getElementById('two-factor-modal');
        if (!this.modal) return;

        this.csrf = this.modal.dataset.csrf || document.querySelector('meta[name="csrf-token"]')?.content;
        this.verifyUrl = this.modal.dataset.verifyUrl;
        this.setupConfirmUrl = this.modal.dataset.setupConfirmUrl;
        this.cancelUrl = this.modal.dataset.cancelUrl;

        this.cView = document.getElementById('modal-challenge-view');
        this.sView = document.getElementById('modal-setup-view');
        this.rView = document.getElementById('modal-recovery-view');

        this.totpBox = document.getElementById('challenge-totp-container');
        this.recBox = document.getElementById('challenge-recovery-container');
        this.totpIn = document.getElementById('modal-totp-code');
        this.recIn = document.getElementById('modal-recovery-code');
        this.cBtn = document.getElementById('challenge-submit-btn');
        this.cText = document.getElementById('challenge-btn-text');
        this.cSpin = document.getElementById('challenge-btn-spinner');
        this.tRecBtn = document.getElementById('toggle-recovery-btn');
        this.cErrBox = document.getElementById('challenge-error-container');
        this.cErrText = document.getElementById('challenge-error-text');

        this.sCodeIn = document.getElementById('modal-setup-code');
        this.sBtn = document.getElementById('setup-submit-btn');
        this.sText = document.getElementById('setup-btn-text');
        this.sSpin = document.getElementById('setup-btn-spinner');
        this.sErrBox = document.getElementById('setup-error-container');
        this.sErrText = document.getElementById('setup-error-text');
        this.sQrWrap = document.getElementById('setup-qr-wrapper');
        this.sKey = document.getElementById('modal-setup-key');

        this.rList = document.getElementById('modal-recovery-list');
        this.copyBtn = document.getElementById('copy-recovery-codes-btn');
        this.finishBtn = document.getElementById('finish-setup-btn');

        this.usingRecovery = false;
        this.redirectTarget = null;
        this.plainCodes = [];

        this.init();
    }

    init() {
        this.tRecBtn?.addEventListener('click', () => this.toggleRecovery());
        document.getElementById('cancel-challenge-btn')?.addEventListener('click', () => this.cancelAuth());
        document.getElementById('cancel-setup-btn')?.addEventListener('click', () => this.cancelAuth());

        this.setupInput(this.totpIn, () => this.submitChallenge());
        this.setupInput(this.sCodeIn, () => this.submitSetup());

        document.getElementById('challenge-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitChallenge();
        });
        document.getElementById('setup-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitSetup();
        });

        this.copyBtn?.addEventListener('click', () => this.copyRecoveryCodes());
        this.finishBtn?.addEventListener('click', () => {
            if (this.redirectTarget) window.location.href = this.redirectTarget;
        });

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !this.modal.classList.contains('hidden')) this.cancelAuth();
        });

        const active = this.modal.dataset.activeModal;
        if (active === 'challenge') this.openChallenge();
        else if (active === 'setup') this.openSetup();
    }

    setupInput(input, onComplete) {
        if (!input) return;
        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');
            if (input.value.length === 6) onComplete();
        });
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            const digits = text.replace(/[^0-9]/g, '').slice(0, 6);
            if (digits) {
                input.value = digits;
                if (digits.length === 6) onComplete();
            }
        });
    }

    openChallenge() {
        this.showModal();
        this.cView?.classList.remove('hidden');
        this.sView?.classList.add('hidden');
        this.rView?.classList.add('hidden');
        this.clearErrors();
        setTimeout(() => this.totpIn?.focus(), 100);
    }

    openSetup(data = {}) {
        this.showModal();
        this.cView?.classList.add('hidden');
        this.sView?.classList.remove('hidden');
        this.rView?.classList.add('hidden');
        this.clearErrors();

        if (data.qr_code_svg && this.sQrWrap) this.sQrWrap.innerHTML = data.qr_code_svg;
        if (data.manual_key && this.sKey) this.sKey.textContent = data.manual_key;
        setTimeout(() => this.sCodeIn?.focus(), 100);
    }

    showModal() {
        this.modal.classList.remove('hidden');
        this.modal.classList.add('flex');
    }

    closeModal() {
        this.modal.classList.add('hidden');
        this.modal.classList.remove('flex');
        this.clearErrors();
        document.getElementById('email')?.focus();
    }

    toggleRecovery() {
        this.usingRecovery = !this.usingRecovery;
        this.clearErrors();
        this.totpBox?.classList.toggle('hidden', this.usingRecovery);
        this.recBox?.classList.toggle('hidden', !this.usingRecovery);
        if (this.tRecBtn) {
            this.tRecBtn.textContent = this.usingRecovery ? 'Gunakan Kode Aplikasi Autentikator' : 'Gunakan Kode Pemulihan';
        }
        if (this.usingRecovery) {
            if (this.totpIn) this.totpIn.value = '';
            this.recIn?.focus();
        } else {
            if (this.recIn) this.recIn.value = '';
            this.totpIn?.focus();
        }
    }

    async submitChallenge() {
        if (this.isSubmitting) return;
        this.clearErrors();
        const code = this.totpIn?.value.trim();
        const recCode = this.recIn?.value.trim();

        if (!this.usingRecovery && (!code || code.length !== 6)) {
            this.showError(this.cErrBox, this.cErrText, 'Masukkan kode 6-digit yang valid.');
            return this.totpIn?.focus();
        }
        if (this.usingRecovery && !recCode) {
            this.showError(this.cErrBox, this.cErrText, 'Masukkan kode pemulihan.');
            return this.recIn?.focus();
        }

        this.isSubmitting = true;
        this.setLoading(this.cBtn, this.cSpin, this.cText, true, 'Memverifikasi...');
        try {
            const body = this.usingRecovery ? { recovery_code: recCode } : { code };
            const res = await this.postJson(this.verifyUrl, body);
            const data = await res.json();

            if (res.ok && data.status === 'success') {
                window.location.href = data.redirect;
            } else {
                const msg = data.errors?.code?.[0] || data.errors?.recovery_code?.[0] || data.message || 'Verifikasi gagal.';
                this.showError(this.cErrBox, this.cErrText, msg);
                if (this.usingRecovery) this.recIn?.focus();
                else { if (this.totpIn) this.totpIn.value = ''; this.totpIn?.focus(); }
            }
        } catch (_) {
            this.showError(this.cErrBox, this.cErrText, 'Terjadi kesalahan jaringan.');
        } finally {
            this.isSubmitting = false;
            this.setLoading(this.cBtn, this.cSpin, this.cText, false, 'Verifikasi & Masuk');
        }
    }

    async submitSetup() {
        if (this.isSubmitting) return;
        this.clearErrors();
        const code = this.sCodeIn?.value.trim();
        if (!code || code.length !== 6) {
            this.showError(this.sErrBox, this.sErrText, 'Masukkan 6 digit angka dari aplikasi autentikator.');
            return this.sCodeIn?.focus();
        }

        this.isSubmitting = true;
        this.setLoading(this.sBtn, this.sSpin, this.sText, true, 'Mengaktifkan...');
        try {
            const res = await this.postJson(this.setupConfirmUrl, { code });
            const data = await res.json();

            if (res.ok && data.status === 'success') {
                this.plainCodes = data.recovery_codes || [];
                this.redirectTarget = data.redirect;
                this.showRecoveryView();
            } else {
                const msg = data.errors?.code?.[0] || data.message || 'Kode aktivasi salah.';
                this.showError(this.sErrBox, this.sErrText, msg);
                if (this.sCodeIn) this.sCodeIn.value = '';
                this.sCodeIn?.focus();
            }
        } catch (_) {
            this.showError(this.sErrBox, this.sErrText, 'Terjadi kesalahan koneksi.');
        } finally {
            this.isSubmitting = false;
            this.setLoading(this.sBtn, this.sSpin, this.sText, false, 'Konfirmasi & Aktifkan');
        }
    }

    showRecoveryView() {
        this.sView?.classList.add('hidden');
        this.rView?.classList.remove('hidden');
        if (this.rList) {
            this.rList.innerHTML = this.plainCodes.map(c => `<div class="p-2 bg-white rounded-lg border border-amber-200 shadow-2xs">${c}</div>`).join('');
        }
    }

    async copyRecoveryCodes() {
        if (!this.plainCodes.length) return;
        try {
            await navigator.clipboard.writeText(this.plainCodes.join('\n'));
            if (this.copyBtn) {
                const prev = this.copyBtn.textContent;
                this.copyBtn.textContent = 'Kode Berhasil Disalin!';
                setTimeout(() => (this.copyBtn.textContent = prev), 2500);
            }
        } catch (_) {}
    }

    async cancelAuth() {
        try { await this.postJson(this.cancelUrl, {}); } catch (_) {}
        this.closeModal();
    }

    postJson(url, data) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.csrf,
            },
            body: JSON.stringify(data),
        });
    }

    showError(box, textEl, msg) {
        if (box && textEl) {
            textEl.textContent = msg;
            box.classList.remove('hidden');
        }
    }

    clearErrors() {
        this.cErrBox?.classList.add('hidden');
        this.sErrBox?.classList.add('hidden');
    }

    setLoading(btn, spin, textEl, loading, label) {
        if (btn) btn.disabled = loading;
        spin?.classList.toggle('hidden', !loading);
        if (textEl) textEl.textContent = label;
    }
}
