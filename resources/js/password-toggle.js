const initPasswordToggle = (button) => {
    const field = button.closest('[data-password-field]');

    if (!field || button.dataset.passwordToggleBound === 'true') {
        return;
    }

    const input = field.querySelector('input');

    if (!input) {
        return;
    }

    button.dataset.passwordToggleBound = 'true';

    const labelShow = field.dataset.passwordLabelShow ?? '';
    const labelHide = field.dataset.passwordLabelHide ?? '';

    const setVisible = (visible) => {
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', visible ? 'true' : 'false');
        button.setAttribute('aria-label', visible ? labelHide : labelShow);
    };

    button.addEventListener('click', () => {
        setVisible(input.type === 'password');
    });
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach(initPasswordToggle);
});
