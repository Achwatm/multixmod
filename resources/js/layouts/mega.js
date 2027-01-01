const triggers = document.querySelectorAll('[data-mega]');

if (triggers.length) {
    const panelOf = (trigger) => document.getElementById(trigger.getAttribute('aria-controls'));
    const close = () => triggers.forEach((t) => { t.setAttribute('aria-expanded', 'false'); panelOf(t).classList.remove('open'); });
    const open = (trigger) => {
        close();
        const panel = panelOf(trigger);
        const room = panel.offsetParent.clientWidth - panel.offsetWidth - 24;
        panel.style.left = `${Math.max(24, Math.min(trigger.offsetLeft - 10, room))}px`;
        trigger.setAttribute('aria-expanded', 'true');
        panel.classList.add('open');
    };

    triggers.forEach((t) => {
        t.addEventListener('click', () => (t.getAttribute('aria-expanded') === 'true' ? close() : open(t)));
        t.addEventListener('mouseenter', () => matchMedia('(hover: hover)').matches && open(t));
    });
    document.querySelector('.tl-header').addEventListener('mouseleave', close);
    document.addEventListener('click', (e) => { if (! e.target.closest('[data-mega], .tl-mega')) close(); });
    document.addEventListener('keydown', (e) => e.key === 'Escape' && close());
}
