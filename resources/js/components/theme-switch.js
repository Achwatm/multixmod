// With JavaScript the theme changes instantly and is saved in the background; without it, the switch is a normal form.
const form = document.querySelector('[data-theme-switch]');
const root = document.documentElement;

const apply = (theme) => {
    root.dataset.theme = theme;

    form.querySelectorAll('button[name="theme"]').forEach((button) => {
        const active = button.value === theme;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Storage unavailable: the account setting is still saved below.
    }
};

form?.addEventListener('submit', (event) => {
    const theme = event.submitter?.value;
    const previous = root.dataset.theme;

    event.preventDefault();

    if (! theme || theme === previous) {
        return;
    }

    apply(theme);

    fetch(form.action, {
        method: 'PUT',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
        },
        body: JSON.stringify({ theme }),
    }).then((response) => {
        if (! response.ok) {
            throw new Error(`Saving the theme failed with status ${response.status}`);
        }
    }).catch((error) => {
        apply(previous);
        console.error(error);
    });
});
