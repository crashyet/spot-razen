document.addEventListener('DOMContentLoaded', () => {
    // Tombol Toggle Visibilitas Kata Sandi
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
});
