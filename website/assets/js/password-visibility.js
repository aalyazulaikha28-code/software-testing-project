document.querySelectorAll('[data-password-target]').forEach(button => {
    const field = document.getElementById(button.dataset.passwordTarget);
    if (!field) return;
    button.addEventListener('click', () => {
        const visible = field.type === 'password';
        field.type = visible ? 'text' : 'password';
        button.textContent = visible ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(visible));
        const label = field.id === 'new-password' ? 'new password' : 'confirmation password';
        button.setAttribute('aria-label', (visible ? 'Hide ' : 'Show ') + label);
    });
});
