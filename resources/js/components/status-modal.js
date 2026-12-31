import { bindDialog } from './modal';

const modal = document.getElementById('status-modal');

if (modal) {
    const form = modal.querySelector('[data-status-form]');
    const password = modal.querySelector('#status-password');
    const texts = JSON.parse(modal.dataset.texts);

    const fill = ({ action, id, name, active }) => {
        const deactivate = active === '1';
        form.action = action;
        modal.querySelector('[data-status-id]').value = id;
        modal.querySelector('[data-status-name]').textContent = name;
        modal.querySelector('[data-status-verb]').textContent = deactivate ? 'Deactivate' : 'Activate';
        modal.querySelector('[data-status-text]').textContent = deactivate ? texts.deactivate : texts.activate;
        const submit = modal.querySelector('[data-status-submit]');
        submit.textContent = deactivate ? 'Deactivate' : 'Activate';
        submit.classList.toggle('btn-danger', deactivate);
        modal.querySelector('[data-status-icon]').classList.toggle('modal-title-accent', ! deactivate);
        modal.querySelector('[data-icon-deactivate]').toggleAttribute('hidden', ! deactivate);
        modal.querySelector('[data-icon-activate]').toggleAttribute('hidden', deactivate);
    };

    const open = (trigger) => {
        fill(trigger.dataset);
        modal.querySelector('.error')?.remove();
        password.value = '';
        trigger.closest('details')?.removeAttribute('open');
        modal.showModal();
        password.focus();
    };

    document.querySelectorAll('[data-status-toggle]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
    bindDialog(modal);

    if (modal.dataset.reopen) {
        fill(JSON.parse(modal.dataset.reopen));
        modal.showModal();
        password.focus();
    }
}
