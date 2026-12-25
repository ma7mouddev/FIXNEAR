document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const toggle = event.target.closest('[data-password-toggle]');

    if (!toggle) {
        return;
    }

    const inputId = toggle.getAttribute('aria-controls');
    const input = inputId ? document.getElementById(inputId) : null;

    if (!(input instanceof HTMLInputElement)) {
        return;
    }

    const shouldReveal = input.type === 'password';
    input.type = shouldReveal ? 'text' : 'password';

    const label = shouldReveal ? 'Hide password' : 'Show password';
    toggle.setAttribute('aria-pressed', String(shouldReveal));
    toggle.setAttribute('aria-label', label);
    toggle.setAttribute('title', label);
});
