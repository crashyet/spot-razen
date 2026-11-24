document.addEventListener('DOMContentLoaded', () => {
    // 1. Toggle Kata Sandi Baru
    setupTogglePassword('toggle-new-password-btn', 'password', 'eye-icon-open-new', 'eye-icon-closed-new');

    // 2. Toggle Konfirmasi Kata Sandi
    setupTogglePassword('toggle-confirm-password-btn', 'password_confirmation', 'eye-icon-open-confirm', 'eye-icon-closed-confirm');

    function setupTogglePassword(btnId, inputId, openIconId, closedIconId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        const openIcon = document.getElementById(openIconId);
        const closedIcon = document.getElementById(closedIconId);

        if (btn && input) {
            btn.addEventListener('click', () => {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');

                if (openIcon && closedIcon) {
                    openIcon.classList.toggle('hidden', isPassword);
                    closedIcon.classList.toggle('hidden', !isPassword);
                }
            });
        }
    }
});
