import { bindDialog } from './modal';

// Links a message to an order or ticket: a dialog that loads the latest ones and searches as you type.
const modal = document.getElementById('related-modal');
const picker = document.querySelector('[data-related-picker]');

if (modal && picker) {
    const input = modal.querySelector('[data-related-search]');
    const rows = modal.querySelector('[data-related-rows]');
    const template = modal.querySelector('[data-related-row]');
    const tabs = modal.querySelectorAll('[data-related-type]');
    const url = modal.dataset.searchUrl;
    const hidden = picker.querySelector('[data-related-input]');
    const chosen = picker.querySelector('[data-related-chosen]');
    const openButton = picker.querySelector('[data-related-open]');
    let type = input.dataset.type;
    let timer;
    let controller;

    const show = (state) => modal.querySelectorAll('[data-state]').forEach((el) => (el.hidden = el.dataset.state !== state));

    const choose = (item) => {
        hidden.value = item?.key ?? '';
        chosen.hidden = !item;
        openButton.hidden = !!item;

        if (item) {
            chosen.querySelector('[data-related-label]').textContent = item.label.length > 48 ? `${item.label.slice(0, 48)}...` : item.label;
            chosen.querySelectorAll('[data-related-icon]').forEach((icon) => icon.toggleAttribute('hidden', icon.dataset.relatedIcon !== item.key.split(':')[0]));
        }
    };

    const render = (items) => {
        const icon = modal.querySelector(`[data-related-icon-${type}]`);
        rows.replaceChildren(...items.map((item) => {
            const row = template.content.cloneNode(true);
            row.querySelector('[data-field="icon"]').append(icon.content.cloneNode(true));
            row.querySelector('[data-field="title"]').textContent = item.title;
            row.querySelector('[data-field="text"]').textContent = item.text;
            row.querySelector('[data-field="status"]').textContent = item.status;
            row.querySelector('[data-field="date"]').textContent = item.date ?? '';
            row.querySelector('[data-related-pick]').addEventListener('click', () => {
                choose(item);
                modal.close();
            });
            return row;
        }));
        show(items.length ? 'results' : 'empty');
    };

    const search = async () => {
        controller?.abort();
        controller = new AbortController();
        show('loading');

        try {
            const response = await fetch(`${url}?type=${type}&q=${encodeURIComponent(input.value.trim())}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error(response.status);
            render((await response.json()).data);
        } catch (error) {
            if (error.name !== 'AbortError') show('error');
        }
    };

    const setType = (next) => {
        type = next;
        input.placeholder = input.dataset[`placeholder${type[0].toUpperCase()}${type.slice(1)}`];
        tabs.forEach((tab) => tab.setAttribute('aria-selected', String(tab.dataset.relatedType === type)));
    };

    tabs.forEach((tab) => tab.addEventListener('click', () => {
        setType(tab.dataset.relatedType);
        search();
        input.focus();
    }));

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(search, 250);
    });

    // Enter in the search box must not send the message behind the dialog.
    input.addEventListener('keydown', (event) => event.key === 'Enter' && event.preventDefault());

    openButton.addEventListener('click', () => {
        input.value = '';
        setType(type);
        modal.showModal();
        input.focus();
        search();
    });

    picker.querySelector('[data-related-clear]').addEventListener('click', () => {
        choose(null);
        openButton.focus();
    });

    bindDialog(modal);
}
