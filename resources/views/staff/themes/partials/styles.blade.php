<style>
    .theme-card { cursor: default; }
    .theme-card:hover { transform: none; }
    .theme-card .dropdown { position: absolute; top: 10px; right: 10px; }
    .theme-card .dropdown summary { background: color-mix(in srgb, var(--surface) 85%, transparent); backdrop-filter: blur(6px); }
    .theme-card .option-body a { color: var(--text); }

    .mock-wrap { margin: 0; }
    .mock-wrap figcaption { margin-bottom: 8px; font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--muted); }
    .mock { display: flex; overflow: hidden; min-height: 230px; font-size: 11px; color: var(--text); background: var(--bg); border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); transition: background .15s; }
    .mock-side-layout .mock-nav { display: flex; flex-direction: column; gap: 4px; width: 34%; padding: 10px 8px; background: var(--surface); border-right: 1px solid var(--border); }
    .mock-top-layout { flex-direction: column; }
    .mock-top-layout .mock-nav { display: flex; align-items: center; gap: 6px; padding: 8px 10px; background: var(--surface); border-bottom: 1px solid var(--border); }
    .mock-top-layout .mock-bar { display: none; }
    .mock-brand { display: flex; align-items: center; gap: 6px; margin-bottom: 6px; font-weight: 700; }
    .mock-top-layout .mock-brand { margin: 0 8px 0 0; }
    .mock-brand i { display: grid; place-items: center; width: 18px; height: 18px; font-size: 10px; font-style: normal; color: #fff; border-radius: 5px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); }
    .mock-link { padding: 5px 7px; color: var(--muted); border-radius: 6px; }
    .mock-link.active { color: var(--accent); background: color-mix(in srgb, var(--accent) 14%, transparent); }
    .mock-main { display: flex; flex: 1; flex-direction: column; min-width: 0; }
    .mock-bar { display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; font-weight: 600; border-bottom: 1px solid var(--border); }
    .mock-pill { padding: 1px 6px; font-size: 9px; font-weight: 600; color: var(--accent); background: color-mix(in srgb, var(--accent) 14%, transparent); border-radius: 999px; }
    .mock-body { display: flex; flex-direction: column; gap: 4px; padding: 12px 10px; }
    .mock-h { font-size: 14px; }
    .mock-muted { color: var(--muted); }
    .mock-card { display: flex; flex-direction: column; gap: 5px; margin-top: 6px; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; }
    .mock-label { font-weight: 600; }
    .mock-input { padding: 5px 7px; color: var(--text); background: var(--surface); border: 1px solid var(--input-border); border-radius: 6px; }
    .mock-row { display: flex; gap: 6px; margin-top: 3px; }
    .mock-btn { padding: 4px 10px; font-weight: 600; color: #fff; border-radius: 6px; background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2))); }
    .mock-chip { padding: 4px 10px; color: var(--muted); background: var(--surface-2); border-radius: 6px; }
    .mocks { display: grid; gap: 16px; }
    .mocks.side-by-side { grid-template-columns: 1fr 1fr; }
    .mocks .mock { min-height: 260px; }

    .colors { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .color-group h3 { margin: 0 0 12px; font-size: 15px; }
    .color-field { margin-bottom: 12px; }
    .color-field label { display: block; margin-bottom: 4px; font-size: 13px; font-weight: 600; }
    .color-input { display: flex; align-items: center; gap: 6px; }
    .color-input input[type="color"] { flex-shrink: 0; width: 40px; height: 40px; padding: 3px; background: var(--surface); border: 1px solid var(--input-border); border-radius: 10px; cursor: pointer; }
    .color-input input[type="color"]::-webkit-color-swatch-wrapper { padding: 0; }
    .color-input input[type="color"]::-webkit-color-swatch { border: 0; border-radius: 7px; }
    .color-input input[type="text"] { flex: 1; min-width: 0; height: 40px; padding: 0 10px; font: inherit; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; color: var(--text); background: var(--surface); border: 1px solid var(--input-border); border-radius: 10px; }
    .color-input input[type="text"]:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
    .color-input input[type="text"]::placeholder { color: var(--muted); opacity: .7; }
    .color-field.invalid input[type="text"], .color-field:has(.error) input[type="text"] { border-color: var(--danger); }
    .color-field.is-default input[type="color"] { opacity: .55; }
    .color-reset { display: grid; place-items: center; flex-shrink: 0; width: 34px; height: 34px; padding: 0; color: var(--muted); background: none; border: 0; border-radius: 8px; cursor: pointer; }
    .color-reset:hover { color: var(--text); background: var(--surface-2); }
    .color-hint { font-size: 12px; color: var(--muted); }
    .name-field { max-width: 420px; margin-bottom: 8px; }

    .btn-danger { background: var(--danger); box-shadow: 0 6px 20px -8px var(--danger); }
    .btn-danger:disabled { opacity: .45; cursor: not-allowed; transform: none; box-shadow: none; }
    .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 9px 12px; font: inherit; font-size: 14px; font-weight: 500; text-align: left; color: var(--text); background: none; border: 0; border-radius: 8px; cursor: pointer; }
    .dropdown-menu button:hover { background: var(--surface-2); }
    .dropdown-menu .danger, .dropdown-menu .danger svg { color: var(--danger); }

    .modal { width: min(440px, calc(100vw - 32px)); padding: 28px; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 20px; box-shadow: var(--shadow-lg, 0 24px 64px -12px rgba(0, 0, 0, .5)); }
    .modal::backdrop { background: rgba(2, 6, 23, .6); backdrop-filter: blur(3px); }
    .modal[open] { animation: modal-in .18s ease-out; }
    @keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(.98); } }
    .modal h2 { margin: 0 0 6px; font-size: 20px; }
    .modal-icon { display: grid; place-items: center; width: 44px; height: 44px; margin-bottom: 16px; color: var(--danger); background: var(--danger-soft); border-radius: 12px; }
    .modal-icon svg { width: 20px; height: 20px; }
    .modal .field { margin: 18px 0 0; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }

    .palette-table { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
    .palette-table ul { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; font-size: 14px; }
    .palette-table li { display: flex; align-items: center; gap: 10px; }
    .palette-table li i { flex-shrink: 0; width: 22px; height: 22px; border: 1px solid var(--border); border-radius: 6px; }
    .palette-table li code { margin-left: auto; font-size: 12px; color: var(--muted); }
    .palette-table li em { font-size: 12px; font-style: normal; color: var(--muted); }

    @media (max-width: 1100px) {
        .colors, .palette-table { grid-template-columns: minmax(0, 1fr); }
    }
    @media (max-width: 700px) {
        .mocks.side-by-side { grid-template-columns: minmax(0, 1fr); }
    }
</style>
