// Changing a quantity in the cart saves it right away; the Update button is only needed without JavaScript.
document.querySelectorAll('[data-auto-submit]').forEach((form) => {
    form.querySelector('button[type="submit"]').hidden = true;
    form.querySelector('input[name="quantity"]').addEventListener('change', () => form.requestSubmit());
});
