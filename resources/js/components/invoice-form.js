import { bindDialog } from './modal';

// The invoice form: lines that can be added and removed with live totals, and dialogs to pick a client or a product.
const form = document.querySelector('[data-invoice-form]');

// A dialog that loads results as you type and calls onPick with the chosen result.
const searchDialog = (modal, onPick) => {
    const input = modal.querySelector('[data-search-input]');
    const rows = modal.querySelector('[data-search-rows]');
    const template = modal.querySelector('[data-search-row]');
    let timer;
    let controller;

    const show = (state) => modal.querySelectorAll('[data-state]').forEach((el) => (el.hidden = el.dataset.state !== state));

    const search = async () => {
        controller?.abort();
        controller = new AbortController();
        show('loading');

        try {
            const response = await fetch(`${modal.dataset.searchUrl}?q=${encodeURIComponent(input.value.trim())}`, {
                headers: { Accept: 'application/json' },
                signal: controller.signal,
            });
            if (!response.ok) throw new Error(response.status);
            const items = (await response.json()).data;

            rows.replaceChildren(...items.map((item) => {
                const row = template.content.cloneNode(true);
                ['title', 'text', 'meta'].forEach((field) => (row.querySelector(`[data-field="${field}"]`).textContent = item[field] ?? ''));
                row.querySelector('[data-search-pick]').addEventListener('click', () => {
                    onPick(item);
                    modal.close();
                });
                return row;
            }));
            show(items.length ? 'results' : 'empty');
        } catch (error) {
            if (error.name !== 'AbortError') show('error');
        }
    };

    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(search, 250);
    });
    input.addEventListener('keydown', (event) => event.key === 'Enter' && event.preventDefault());
    bindDialog(modal);

    return () => {
        input.value = '';
        modal.showModal();
        input.focus();
        search();
    };
};

if (form) {
    const lines = form.querySelector('[data-lines]');
    const template = form.querySelector('[data-line-template]');
    const currency = form.querySelector('[data-currency]');
    // Line numbers only need to be unique; after a failed save they can have gaps.
    let next = Math.max(-1, ...[...lines.querySelectorAll('[data-f="name"]')].map((input) => parseInt(input.name.match(/\d+/)?.[0] ?? '-1', 10))) + 1;

    const round = (value) => Math.round((value + Number.EPSILON) * 100) / 100;
    const money = (value) => new Intl.NumberFormat('en', { style: 'currency', currency: currency.value }).format(value);
    const number = (line, field) => parseFloat(line.querySelector(`[data-f="${field}"]`).value) || 0;

    // The same sums as the server: net after discount, VAT on the net, both rounded to cents.
    const update = () => {
        const sum = { net: 0, tax: 0, gross: 0 };

        lines.querySelectorAll('[data-line]').forEach((line) => {
            const before = round(number(line, 'quantity') * number(line, 'unit_price'));
            const net = round(before - round(before * number(line, 'discount_percent') / 100));
            const tax = round(net * number(line, 'tax_rate') / 100);

            line.querySelector('[data-line-total]').textContent = money(net + tax);
            sum.net += net;
            sum.tax += tax;
            sum.gross += net + tax;
        });

        Object.entries(sum).forEach(([key, value]) => (form.querySelector(`[data-sum="${key}"]`).textContent = money(round(value))));

        const single = lines.children.length === 1;
        lines.querySelectorAll('[data-line-remove]').forEach((button) => (button.disabled = single));
    };

    const addLine = (values = {}) => {
        const html = template.innerHTML.replaceAll('__INDEX__', String(next++));
        lines.insertAdjacentHTML('beforeend', html);
        const line = lines.lastElementChild;

        Object.entries(values).forEach(([field, value]) => {
            const input = line.querySelector(`[data-f="${field}"]`);
            if (input) input.value = value ?? '';
        });
        update();

        return line;
    };

    // A product replaces a line that is still empty instead of adding one below it.
    const addProduct = (item) => {
        const empty = [...lines.querySelectorAll('[data-line]')].find((line) => !line.querySelector('[data-f="name"]').value && !line.querySelector('[data-f="unit_price"]').value);

        if (empty) {
            Object.entries({ quantity: 1, ...item }).forEach(([field, value]) => {
                const input = empty.querySelector(`[data-f="${field}"]`);
                if (input) input.value = value ?? '';
            });
            update();
            empty.querySelector('[data-f="quantity"]').focus();
        } else {
            addLine({ quantity: 1, ...item }).querySelector('[data-f="quantity"]').focus();
        }
    };

    lines.addEventListener('input', update);
    currency.addEventListener('change', update);
    lines.addEventListener('click', (event) => {
        const button = event.target.closest('[data-line-remove]');
        if (button && lines.children.length > 1) {
            button.closest('[data-line]').remove();
            update();
        }
    });
    form.querySelector('[data-line-add]').addEventListener('click', () => addLine().querySelector('[data-f="name"]').focus());

    const productDialog = document.getElementById('product-dialog');
    if (productDialog) {
        form.querySelector('[data-product-open]').addEventListener('click', searchDialog(productDialog, (result) => addProduct(result.item)));
    }

    const clientDialog = document.getElementById('client-dialog');
    const picker = form.querySelector('[data-client-picker]');
    if (clientDialog && picker) {
        const hidden = picker.querySelector('[data-client-input]');
        const chosen = picker.querySelector('[data-client-chosen]');
        const parts = ['name', 'company', 'tax_number', 'street', 'building_number', 'apartment_number', 'postal_code', 'city', 'country_code', 'phone', 'email'];

        const setClient = (client) => {
            hidden.value = client?.id ?? '';
            chosen.hidden = !client;
            picker.querySelector('[data-client-open-label]').textContent = client ? 'Choose another client' : 'Choose a client';

            if (client) {
                chosen.querySelector('[data-client-label]').textContent = client.title;
                parts.forEach((part) => {
                    const input = form.querySelector(`[name="buyer[${part}]"]`);
                    if (input) input.value = client.buyer[part] ?? '';
                });
            }
        };

        picker.querySelector('[data-client-open]').addEventListener('click', searchDialog(clientDialog, setClient));
        picker.querySelector('[data-client-clear]').addEventListener('click', () => setClient(null));
    }

    update();
}
