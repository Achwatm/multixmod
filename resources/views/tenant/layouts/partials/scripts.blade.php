<script>
    (() => {
        const setOpen = (open) => {
            document.body.classList.toggle('nav-open', open);
            document.querySelectorAll('[data-nav-toggle]').forEach((button) => button.setAttribute('aria-expanded', open));
        };

        document.addEventListener('click', (event) => {
            if (event.target.closest('[data-nav-toggle]')) {
                setOpen(! document.body.classList.contains('nav-open'));
            } else if (event.target.closest('[data-nav-close]')) {
                setOpen(false);
            }
        });
        document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
        matchMedia('(min-width: 1024px)').addEventListener('change', (event) => event.matches && setOpen(false));
    })();
</script>
