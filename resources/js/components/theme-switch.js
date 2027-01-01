// With JavaScript the theme changes instantly and is saved in the background; without it, the switch is a normal form.
// Guests (data-theme-local) only keep the choice on this device.
const forms = document.querySelectorAll('[data-theme-switch]');
const root = document.documentElement;

const apply = (theme) => {
    root.dataset.theme = theme;

    forms.forEach((form) => form.querySelectorAll('button[name="theme"]').forEach((button) => {
        const active = button.value === theme;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    }));

    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Storage unavailable: the account setting is still saved below.
    }
};

const save = (form, theme, previous) => fetch(form.action, {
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

forms.forEach((form) => {
    const local = form.hasAttribute('data-theme-local');

    const choose = (theme) => {
        const previous = root.dataset.theme;

        if (! theme || theme === previous) {
            return;
        }

        apply(theme);

        if (! local) {
            save(form, theme, previous);
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        choose(event.submitter?.value);
    });

    if (local) {
        form.querySelectorAll('button[name="theme"]').forEach((button) => button.addEventListener('click', () => choose(button.value)));
    }
});

// A guest's saved choice was applied in <head>; show it on the switch too.
if (forms.length && root.dataset.theme) {
    forms.forEach((form) => form.querySelectorAll('button[name="theme"]').forEach((button) => {
        const active = button.value === root.dataset.theme;
        button.classList.toggle('active', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    }));
}
