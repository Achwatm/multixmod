// Chat window: starts at the newest message, grows the text box as you type and sends on Enter.
const thread = document.querySelector('[data-chat-thread][data-scroll-end]');

if (thread) {
    thread.scrollTop = thread.scrollHeight;
}

document.querySelectorAll('[data-chat-form]').forEach((form) => {
    const input = form.querySelector('[data-chat-input]');
    const button = form.querySelector('button[type="submit"]');
    let sending = false;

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
            if (input.value.trim() && !event.repeat) {
                form.requestSubmit();
            }
        }
    });

    // Sending reloads the page, which can take a moment; every later Enter or click until then is ignored.
    form.addEventListener('submit', (event) => {
        if (sending || !input.value.trim()) {
            event.preventDefault();
            return;
        }
        sending = true;
        input.readOnly = true;
        button.disabled = true;
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            sending = false;
            input.readOnly = false;
            button.disabled = false;
        }
    });

    if (thread && !input.value) {
        input.focus({ preventScroll: true });
    }
});
