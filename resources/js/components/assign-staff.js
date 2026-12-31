import { bindDialog } from './modal';

const modal = document.getElementById('assign-staff-modal');

if (modal) {
    const input = modal.querySelector('[data-staff-search]');
    const rows = modal.querySelector('[data-staff-rows]');
    const template = modal.querySelector('[data-staff-row]');
    const url = modal.dataset.searchUrl;
    let timer;
    let controller;

    const show = (state) => modal.querySelectorAll('[data-state]').forEach((el) => (el.hidden = el.dataset.state !== state));

    const render = (staff) => {
        rows.replaceChildren(...staff.map((member) => {
            const row = template.content.cloneNode(true);
            row.querySelector('[data-field="name"]').textContent = member.name;
            row.querySelector('[data-field="email"]').textContent = member.email;
            row.querySelector('[data-field="role"]').textContent = member.role;
            row.querySelector('[data-field="id"]').value = member.id;
            return row;
        }));
        show(staff.length ? 'results' : 'empty');
    };

    const search = async () => {
        const term = input.value.trim();
        controller?.abort();

        if (term.length < 2) {
            rows.replaceChildren();
            show('idle');
            return;
        }

        controller = new AbortController();
        show('loading');

        try {
            const response = await fetch(`${url}?q=${encodeURIComponent(term)}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (! response.ok) throw new Error(response.status);
            render((await response.json()).data);
        } catch (error) {
            if (error.name !== 'AbortError') show('error');
        }
    };

    const open = () => {
        input.value = '';
        rows.replaceChildren();
        show('idle');
        modal.showModal();
        input.focus();
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(search, 300);
    });
    document.querySelectorAll('[data-open-assign]').forEach((button) => button.addEventListener('click', open));
    bindDialog(modal);

    if (modal.hasAttribute('data-open')) {
        modal.showModal();
        input.focus();
    }
}
