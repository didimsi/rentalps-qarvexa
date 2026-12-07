/**
 * ==========================================================================
 * QARVEXA Arena Hub — Admin Login
 * --------------------------------------------------------------------------
 * Semua interaksi ringan pada halaman login admin:
 *   1. Tampilkan / sembunyikan password
 *   2. Isi form dengan akun seed demo
 *   3. Status loading pada tombol submit
 *
 * Form tetap dikirim normal (POST ke route admin.login), script ini hanya
 * prepping tampilan — tidak menahan submit.
 * ==========================================================================
 */

const el = (selector) => document.querySelector(selector);

const els = {
    form: el('#adminLoginForm'),
    email: el('#operatorId'),
    password: el('#accessKey'),
    togglePassword: el('#togglePasswordBtn'),
    passwordIcon: el('#eyeIcon'),
    submitButton: el('#submitAuthBtn'),
    submitLabel: el('#submitAuthLabel'),
    presetButtons: [...document.querySelectorAll('[data-preset]')],
};

/* --------------------------------------------------------------------------
 * Password
 * -------------------------------------------------------------------------- */
function togglePasswordVisibility() {
    if (!els.password || !els.passwordIcon) {
        return;
    }

    const isHidden = els.password.type === 'password';

    els.password.type = isHidden ? 'text' : 'password';
    els.passwordIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
    els.password.focus();
}

/* --------------------------------------------------------------------------
 * Akun demo
 * -------------------------------------------------------------------------- */
function showPassword() {
    if (els.password) {
        els.password.type = 'text';
    }

    if (els.passwordIcon) {
        els.passwordIcon.textContent = 'visibility_off';
    }
}

function fillPreset(button) {
    const { presetEmail, presetPassword } = button.dataset;

    if (els.email && presetEmail) {
        els.email.value = presetEmail;
    }

    if (els.password && presetPassword) {
        els.password.value = presetPassword;
    }

    showPassword();
    els.email?.focus();
}

/* --------------------------------------------------------------------------
 * Submit
 * -------------------------------------------------------------------------- */
function handleSubmit() {
    if (!els.submitButton) {
        return;
    }

    els.submitButton.disabled = true;

    if (els.submitLabel) {
        els.submitLabel.textContent = els.form?.dataset.verifyingLabel
            || 'Memverifikasi akses ke Node Arena...';
    }
}

/* --------------------------------------------------------------------------
 * Init
 * -------------------------------------------------------------------------- */
function init() {
    els.togglePassword?.addEventListener('click', togglePasswordVisibility);

    els.presetButtons.forEach((button) => {
        button.addEventListener('click', () => fillPreset(button));
    });

    els.form?.addEventListener('submit', handleSubmit);
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}