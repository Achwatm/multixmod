export function bindDialog(modal) {
    modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.close());
    modal.addEventListener('click', (event) => event.target === modal && modal.close());
    document.addEventListener('keydown', (event) => event.key === 'Escape' && modal.open && modal.close());
}
