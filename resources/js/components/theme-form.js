const hex = /^#[0-9a-fA-F]{6}$/;
const fields = document.querySelectorAll('[data-color-field]');

const render = () => fields.forEach((field) => {
    const text = field.querySelector('[data-color-text]');
    const picker = field.querySelector('[data-color-picker]');
    const value = text.value.trim();
    const valid = value === '' || hex.test(value);
    const color = value === '' ? field.dataset.default : (valid ? value.toLowerCase() : picker.value);

    field.classList.toggle('invalid', ! valid);
    field.classList.toggle('is-default', value === '');
    picker.value = color;

    const mock = document.querySelector(`[data-mock="${field.dataset.mode}"]`);
    mock.style.setProperty(`--${field.dataset.color.replace('_', '-')}`, color);
});

fields.forEach((field) => {
    const text = field.querySelector('[data-color-text]');
    field.querySelector('[data-color-picker]').addEventListener('input', (event) => {
        text.value = event.target.value;
        render();
    });
    text.addEventListener('input', render);
    field.querySelector('[data-color-reset]').addEventListener('click', () => {
        text.value = '';
        render();
    });
});

if (fields.length) render();
