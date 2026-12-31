// The saved state is restored by an inline script at the top of <body>, so the rail doesn't animate on load.
const button = document.querySelector('[data-pin]');

if (button) {
    const apply = (pinned) => {
        document.body.classList.toggle('tl-pinned', pinned);
        button.setAttribute('aria-pressed', pinned);
        document.querySelector('[data-pin-label]').textContent = pinned ? 'Unpin sidebar' : 'Pin sidebar';
    };
    let pinned = document.body.classList.contains('tl-pinned');

    apply(pinned);
    button.addEventListener('click', () => {
        pinned = ! pinned;
        apply(pinned);
        try { localStorage.setItem('tl-rail-pinned', pinned ? '1' : '0'); } catch {}
    });
}
