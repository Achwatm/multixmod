import { bindDialog } from './modal';

const modal = document.getElementById('delete-field-modal');

if (modal) {
    const form = modal.querySelector('[data-delete-form]');
    const password = modal.querySelector('#delete-password');
    const { owner, noun } = modal.dataset;

    const fill = ({ action, id, name, count }) => {
        form.action = action;
        modal.querySelector('[data-delete-id]').value = id;
        modal.querySelector('[data-delete-name]').textContent = name;
        modal.querySelector('[data-delete-text]').textContent = count === '0'
            ? `No ${owner} has a value for this ${noun} yet. Confirm with your password.`
            : `This also deletes the values stored for ${count} ${count === '1' ? owner : `${owner}s`}. It cannot be undone. Confirm with your password.`;
    };

    const open = (trigger) => {
        fill(trigger.dataset);
        modal.querySelector('.error')?.remove();
        password.value = '';
        trigger.closest('details')?.removeAttribute('open');
        modal.showModal();
        password.focus();
    };

    document.querySelectorAll('[data-delete-field]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
    bindDialog(modal);

    if (modal.dataset.reopen) {
        fill(JSON.parse(modal.dataset.reopen));
        modal.showModal();
        password.focus();
    }
}
