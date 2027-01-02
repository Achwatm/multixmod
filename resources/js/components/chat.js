// Chat window: starts at the newest message, grows the text box as you type and sends on Enter.
const thread = document.querySelector('[data-chat-thread][data-scroll-end]');

if (thread) {
    thread.scrollTop = thread.scrollHeight;
}

document.querySelectorAll('[data-chat-form]').forEach((form) => {
    const input = form.querySelector('[data-chat-input]');
    const button = form.querySelector('button[type="submit"]');

    const resize = () => {
        input.style.height = 'auto';
        input.style.height = `${input.scrollHeight + 2}px`;
    };

    input.addEventListener('input', resize);
    resize();

    // Only on devices with a keyboard; on phones Enter adds a line and the button sends.
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing && matchMedia('(pointer: fine)').matches) {
            event.preventDefault();
            if (input.value.trim()) {
                form.requestSubmit();
            }
        }
    });

    form.addEventListener('submit', (event) => {
        if (!input.value.trim()) {
            event.preventDefault();
            return;
        }
        button.disabled = true;
    });

    if (thread && !input.value) {
        input.focus({ preventScroll: true });
    }
});
