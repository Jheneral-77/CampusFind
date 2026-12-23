document.querySelectorAll('button[aria-controls]').forEach(button => {
    const field = document.getElementById(button.getAttribute('aria-controls'));
    const label = button.getAttribute('aria-label').slice(5);
    button.hidden = false;
    button.addEventListener('click', () => {
        field.type = field.type === 'password' ? 'text' : 'password';
        const action = field.type === 'password' ? 'Show' : 'Hide';
        button.setAttribute('aria-label', action + ' ' + label);
    });
});

const policy = document.getElementById('policy');
if (policy) {
    const password = document.getElementById('password');
    password.addEventListener('input', () => {
        const count = [...password.value].length;
        const valid = count >= 15 && count <= 256 && password.value.trim().length > 0;
        policy.classList.toggle('valid', valid);
        policy.textContent = valid ? '✓ Password meets requirements' :
            count > 256 ? 'Maximum 256 characters.' :
            count && !password.value.trim() ? 'Include a non-space character.' :
            'Use 15–256 characters. ' + count + ' entered.';
    });
}
