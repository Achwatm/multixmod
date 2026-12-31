// The saved state is restored by an inline script at the top of <body>, so the sidebar doesn't animate on load.
const button = document.querySelector('[data-collapse]');

if (button) {
    const apply = (collapsed) => {
        document.body.classList.toggle('tl-collapsed', collapsed);
        button.setAttribute('aria-pressed', collapsed);
        button.title = collapsed ? 'Expand sidebar' : 'Collapse sidebar';
    };
    let collapsed = document.body.classList.contains('tl-collapsed');

    apply(collapsed);
    button.addEventListener('click', () => {
        collapsed = ! collapsed;
        apply(collapsed);
        try { localStorage.setItem('tl-brand-collapsed', collapsed ? '1' : '0'); } catch {}
    });
}
