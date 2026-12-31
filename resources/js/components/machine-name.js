const display = document.querySelector('[data-display-name]');
const machine = document.querySelector('[data-machine-name]');

if (display && machine) {
    let touched = machine.value !== '';

    machine.addEventListener('input', () => (touched = machine.value !== ''));
    display.addEventListener('input', () => {
        if (touched) return;
        machine.value = display.value.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase()
            .replace(/[^a-z0-9]+/g, '_').replace(/^[^a-z]+|_+$/g, '').slice(0, 64);
    });
}
