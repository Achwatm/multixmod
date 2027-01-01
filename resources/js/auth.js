import './components/theme-switch';

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', show);
        button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        input.focus();
    });
});

// A rough guide only: the server decides (at least 8 characters).
const score = (value) => {
    if (value.length < 8) return 0;
    const kinds = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/].filter((re) => re.test(value)).length;
    return Math.min(4, 1 + (value.length >= 12) + (kinds >= 3) + (kinds === 4 && value.length >= 14));
};
const labels = ['At least 8 characters', 'Weak', 'Good', 'Strong', 'Very strong'];

document.querySelectorAll('[data-strength]').forEach((meter) => {
    const input = document.getElementById(meter.dataset.strength);
    const label = meter.querySelector('[data-strength-label]');
    meter.hidden = false;
    const update = () => {
        const level = input.value === '' ? 0 : score(input.value);
        meter.dataset.level = input.value === '' ? '' : level;
        label.textContent = labels[level];
    };
    input.addEventListener('input', update);
    update();
});

document.querySelectorAll('[data-matches]').forEach((note) => {
    const input = document.getElementById(note.dataset.input);
    const other = document.getElementById(note.dataset.matches);
    const update = () => {
        note.hidden = input.value === '';
        const same = input.value === other.value;
        note.classList.toggle('is-match', same);
        note.textContent = same ? 'Passwords match' : 'Passwords do not match yet';
    };
    [input, other].forEach((el) => el.addEventListener('input', update));
    update();
});
