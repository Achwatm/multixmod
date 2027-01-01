const source = document.querySelector('[data-slug-source]');
const slug = document.querySelector('[data-slug]');

if (source && slug) {
    let touched = slug.value !== '';

    slug.addEventListener('input', () => (touched = slug.value !== ''));
    source.addEventListener('input', () => {
        if (touched) return;
        slug.placeholder = source.value.normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/ł/g, 'l').replace(/Ł/g, 'L').toLowerCase()
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 255) || slug.dataset.placeholder;
    });
}
