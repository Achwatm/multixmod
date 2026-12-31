const closeAll = (except) => document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => {
    if (! dropdown.contains(except)) dropdown.open = false;
});

document.addEventListener('click', (event) => closeAll(event.target));
document.addEventListener('keydown', (event) => event.key === 'Escape' && closeAll(null));
