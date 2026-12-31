const close = document.querySelector('.tl-dual .tl-close');

document.querySelectorAll('[data-section]').forEach((button) => button.addEventListener('click', () => {
    document.querySelectorAll('[data-section]').forEach((b) => b.setAttribute('aria-selected', b === button));
    document.querySelectorAll('.tl-section').forEach((section) => {
        section.hidden = section.id !== button.getAttribute('aria-controls');
        if (! section.hidden) section.querySelector('.tl-panel-head').append(close);
    });
}));
