<style>
    :root { --shadow-lg: 0 24px 64px -12px rgba(15, 23, 42, 0.25); }
    :root[data-theme="dark"] { --shadow-lg: 0 24px 64px -12px rgba(0, 0, 0, 0.7); }

    .tl-chrome a { color: inherit; font-weight: inherit; }
    .tl-chrome a:hover { text-decoration: none; }
    .tl-chrome p { margin: 0; }

    .tl-icon { width: 20px; height: 20px; flex-shrink: 0; }
    .tl-icon-sm { width: 16px; height: 16px; flex-shrink: 0; }

    .tl-icon-btn {
        display: inline-grid;
        place-items: center;
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        padding: 0;
        color: var(--muted);
        background: none;
        border: 1px solid transparent;
        border-radius: 10px;
        cursor: pointer;
        transition: color .15s, background .15s;
    }
    .tl-icon-btn:hover { color: var(--text); background: var(--surface-2); }
    .tl-icon-btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

    .tl-badge {
        display: inline-grid;
        place-items: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        background: var(--accent);
        border-radius: 999px;
    }

    .tl-backdrop {
        position: fixed;
        inset: 0;
        z-index: 40;
        background: rgba(2, 6, 23, 0.55);
        backdrop-filter: blur(2px);
        opacity: 0;
        pointer-events: none;
        transition: opacity .25s;
    }
    .nav-open .tl-backdrop { opacity: 1; pointer-events: auto; }

    .tl-user { flex: 1; min-width: 0; }
    .tl-user strong { display: block; overflow: hidden; font-size: 14px; text-overflow: ellipsis; white-space: nowrap; }
    .tl-user span { display: block; font-size: 12px; color: var(--muted); }
    .tl-inline-form { display: contents; }
</style>
