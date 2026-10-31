import { TwoFactorModal } from './two-factor-modal.js';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Inisialisasi Modal 2FA
    const twoFactorModal = new TwoFactorModal();

    // 2. Tombol Toggle Visibilitas Kata Sandi
    const togglePasswordBtn = document.getElementById('toggle-password-btn');
    const passwordInput = document.getElementById('password');
    const eyeIconOpen = document.getElementById('eye-icon-open');
    const eyeIconClosed = document.getElementById('eye-icon-closed');

    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            if (eyeIconOpen && eyeIconClosed) {
                eyeIconOpen.classList.toggle('hidden', isPassword);
                eyeIconClosed.classList.toggle('hidden', !isPassword);
            }
        });
    }

    // 3. Penanganan Pengiriman Formulir Login (AJAX Terpadu)
    const loginForm = document.getElementById('login-form');
    const loginSubmitBtn = document.getElementById('login-submit-btn');
    const loginSpinner = document.getElementById('login-spinner');
    const loginBtnText = document.getElementById('login-btn-text');
    const loginAjaxError = document.getElementById('login-ajax-error');
    const loginAjaxErrorMsg = document.getElementById('login-ajax-error-message');

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Sembunyikan error sebelumnya
            if (loginAjaxError) loginAjaxError.classList.add('hidden');

            const emailInput = document.getElementById('email');
            const rememberInput = document.getElementById('remember');

            const email = emailInput?.value.trim();
            const password = passwordInput?.value;
            const remember = rememberInput ? rememberInput.checked : false;

            if (!email || !password) return;

            // Loading state
            setLoginLoading(true);

            const csrfToken = document.querySelector('input[name="_token"]')?.value
                || document.querySelector('meta[name="csrf-token"]')?.content;

            try {
                const res = await fetch(loginForm.action || '/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ email, password, remember }),
                });

                const data = await res.json();

                if (res.ok) {
                    if (data.status === 'two_factor_challenge') {
                        setLoginLoading(false);
                        twoFactorModal.openChallenge();
                    } else if (data.status === 'two_factor_setup') {
                        setLoginLoading(false);
                        twoFactorModal.openSetup(data);
                    } else if (data.status === 'success' && data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    setLoginLoading(false);
                    const msg = data.errors?.email?.[0] || data.errors?.password?.[0] || data.message || 'Email atau kata sandi tidak sesuai.';
                    showLoginError(msg);
                }
            } catch (err) {
                setLoginLoading(false);
                showLoginError('Terjadi kendala jaringan saat menghubungi server.');
            }
        });
    }

    function showLoginError(msg) {
        if (loginAjaxError && loginAjaxErrorMsg) {
            loginAjaxErrorMsg.textContent = msg;
            loginAjaxError.classList.remove('hidden');
        }
    }

    function setLoginLoading(loading) {
        if (loginSubmitBtn) loginSubmitBtn.disabled = loading;
        loginSpinner?.classList.toggle('hidden', !loading);
        if (loginBtnText) loginBtnText.textContent = loading ? 'Memverifikasi...' : 'Masuk';
    }
});
