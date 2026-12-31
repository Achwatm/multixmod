import { bindDialog } from './modal';

const modal = document.getElementById('delete-theme-modal');

if (modal) {
    const form = modal.querySelector('[data-delete-form]');
    const password = modal.querySelector('#delete-password');

    const open = (trigger) => {
        form.action = trigger.dataset.action;
        modal.querySelector('[data-delete-id]').value = trigger.dataset.id;
        modal.querySelector('[data-delete-name-input]').value = trigger.dataset.name;
        modal.querySelector('[data-delete-name]').textContent = trigger.dataset.name;
        modal.querySelector('.error')?.remove();
        password.value = '';
        trigger.closest('details')?.removeAttribute('open');
        modal.showModal();
        password.focus();
    };

    document.querySelectorAll('[data-delete-theme]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
    bindDialog(modal);

    if (modal.hasAttribute('data-open')) {
        modal.showModal();
        password.focus();
    }
}
