import { bindDialog } from './modal';

const modal = document.querySelector('[data-delete-modal]');

if (modal) {
    const form = modal.querySelector('[data-delete-form]');
    const password = modal.querySelector('[data-delete-password]');

    const fill = ({ action, id, name, text }) => {
        form.action = action;
        modal.querySelector('[data-delete-id]').value = id;
        modal.querySelector('[data-delete-name]').textContent = name;
        modal.querySelector('[data-delete-text-input]').value = text ?? '';
        modal.querySelector('[data-delete-text]').textContent = text || modal.dataset.text;
    };

    const open = (trigger) => {
        fill(trigger.dataset);
        modal.querySelector('.error')?.remove();
        password.value = '';
        trigger.closest('details')?.removeAttribute('open');
        modal.showModal();
        password.focus();
    };

    document.querySelectorAll('[data-delete-open]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
    bindDialog(modal);

    if (modal.dataset.reopen) {
        fill(JSON.parse(modal.dataset.reopen));
        modal.showModal();
        password.focus();
    }
}
