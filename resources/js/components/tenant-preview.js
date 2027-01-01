const form = document.querySelector('[data-tenant-form]');
const preview = document.querySelector('[data-preview]');

if (form && preview) {
    const themes = JSON.parse(preview.dataset.themes);
    const layouts = JSON.parse(preview.dataset.layouts);
    let mode = document.documentElement.dataset.theme === 'light' ? 'light' : 'dark';

    const render = () => {
        const theme = themes[form.querySelector('input[name="theme_id"]:checked')?.value ?? ''] ?? themes[''];
        const layoutId = form.querySelector('input[name="layout_id"]:checked')?.value;
        const layout = layouts[layoutId];

        Object.entries(theme[mode]).forEach(([name, value]) => preview.style.setProperty(`--${name.replace('_', '-')}`, value));
        preview.style.setProperty('--accent-soft', `color-mix(in srgb, ${theme[mode].accent} 14%, transparent)`);
        preview.querySelectorAll('[data-preview-layout]').forEach((el) => (el.hidden = el.dataset.previewLayout !== layoutId));
        const authId = form.querySelector('input[name="auth_layout_id"]:checked')?.value;
        preview.querySelectorAll('[data-preview-auth]').forEach((el) => (el.hidden = el.dataset.previewAuth !== authId));
        document.querySelectorAll('[data-current]').forEach((el) => {
            el.textContent = form.querySelector(`input[name="${el.dataset.current}"]:checked`)?.closest('label').querySelector('strong').textContent.trim() ?? '';
        });
        document.querySelectorAll('[data-preview-mode]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.previewMode === mode));

        document.querySelector('[data-preview-title]').textContent = `${theme.name} · ${layout?.name ?? ''}`;
        document.querySelector('[data-preview-subtitle]').textContent = `${layout?.group ?? ''} · ${mode === 'dark' ? 'Dark' : 'Light'} mode`;
        document.querySelector('[data-preview-description]').textContent = layout?.description ?? '';
    };

    form.addEventListener('change', render);
    document.querySelectorAll('[data-preview-mode]').forEach((button) => button.addEventListener('click', () => {
        mode = button.dataset.previewMode;
        render();
    }));
    render();

    // Shows the chosen SVG before saving; the browser renders it in an <img>, so scripts in it never run.
    const iconInput = form.querySelector('[data-icon-input]');
    iconInput?.addEventListener('change', () => {
        const file = iconInput.files[0];
        const mark = form.querySelector('[data-icon-preview]');

        if (! file) {
            return;
        }

        const img = document.createElement('img');
        img.className = 'tenant-icon';
        img.alt = '';
        img.src = URL.createObjectURL(file);
        mark.replaceChildren(img);
        form.querySelector('[data-icon-name]').textContent = `${file.name}, ${Math.ceil(file.size / 1024)} KB. Saved when you save the changes.`;
    });

    // Highlights the section in view in the jump bar.
    const jumps = document.querySelectorAll('[data-jump]');
    const spy = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
            jumps.forEach((link) => link.setAttribute('aria-current', link.dataset.jump === entry.target.id ? 'true' : 'false'));
        }
    }), { rootMargin: '-45% 0px -50% 0px' });
    jumps.forEach((link) => spy.observe(document.getElementById(link.dataset.jump)));
}
