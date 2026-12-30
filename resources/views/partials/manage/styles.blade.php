<style>
    .i { width: 16px; height: 16px; flex-shrink: 0; }
    .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 28px; }
    .page-head h1 { margin-bottom: 4px; }
    .page-head p { margin: 0; }
    .back { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px; font-size: 14px; color: var(--muted); }
    .head-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .btn-secondary { color: var(--text); background: var(--surface); border: 1px solid var(--border); box-shadow: none; }
    .btn-secondary:hover { background: var(--surface-2); box-shadow: none; filter: none; }
    a.btn:hover { text-decoration: none; }
    .tenant-mark { display: grid; place-items: center; flex-shrink: 0; width: 40px; height: 40px; font-weight: 700; color: #fff; border-radius: 12px; background: linear-gradient(135deg, var(--m-a, var(--accent)), var(--m-b, var(--accent-2))); }
    .swatches { display: inline-flex; }
    .swatches i { width: 16px; height: 16px; margin-left: -4px; border: 2px solid var(--surface); border-radius: 50%; }
    .swatches i:first-child { margin-left: 0; }
    code.db { padding: 2px 8px; font-size: 13px; background: var(--surface-2); border-radius: 6px; }

    .t-list { overflow: visible; padding: 0 !important; }
    .t-row { display: grid; grid-template-columns: minmax(0, 2.2fr) minmax(0, 1fr) minmax(0, 1.3fr) minmax(0, 1.2fr) 48px; align-items: center; gap: 16px; padding: 16px 24px; border-bottom: 1px solid var(--border); }
    .t-row:last-child { border-bottom: 0; }
    .t-row.t-head { padding-top: 14px; padding-bottom: 14px; font-size: 12px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }
    .t-row:not(.t-head):hover { background: var(--surface-2); }
    .t-name { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .t-name a { font-weight: 600; color: var(--text); }
    .t-name small { display: block; overflow: hidden; font-size: 13px; color: var(--muted); text-overflow: ellipsis; white-space: nowrap; }
    .t-cell { display: flex; align-items: center; gap: 8px; min-width: 0; font-size: 14px; }
    .t-cell .muted { font-size: 13px; }
    .page-tabs { display: flex; gap: 4px; margin: -8px 0 24px; overflow-x: auto; border-bottom: 1px solid var(--border); }
    .page-tabs a { display: inline-flex; align-items: center; gap: 8px; margin-bottom: -1px; padding: 10px 14px; font-size: 14px; font-weight: 600; white-space: nowrap; color: var(--muted); border-bottom: 2px solid transparent; }
    .page-tabs a:hover { color: var(--text); text-decoration: none; }
    .page-tabs a.active { color: var(--accent); border-color: var(--accent); }
    .empty { padding: 40px 24px; text-align: center; color: var(--muted); }

    .dropdown { position: relative; justify-self: end; }
    .dropdown summary { display: grid; place-items: center; width: 36px; height: 36px; color: var(--muted); border-radius: 10px; list-style: none; cursor: pointer; }
    .dropdown summary::-webkit-details-marker { display: none; }
    .dropdown summary:hover, .dropdown[open] summary { color: var(--text); background: var(--surface-2); }
    .dropdown-menu { position: absolute; top: 42px; right: 0; z-index: 30; display: grid; min-width: 200px; padding: 6px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); }
    .dropdown-menu a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; font-size: 14px; font-weight: 500; color: var(--text); border-radius: 8px; }
    .dropdown-menu a:hover { background: var(--surface-2); text-decoration: none; }
    .dropdown-menu svg { width: 16px; height: 16px; color: var(--muted); }

    .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
    .detail-grid .card { margin-bottom: 0; }
    .detail-grid .wide { grid-column: 1 / -1; }
    dl.facts { display: grid; grid-template-columns: max-content 1fr; gap: 12px 24px; margin: 0; font-size: 14px; }
    dl.facts dt { color: var(--muted); }
    dl.facts dd { margin: 0; min-width: 0; overflow-wrap: anywhere; }
    .pick-meta { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; }
    .pick-meta strong { display: block; }
    .people { display: grid; gap: 12px; margin: 0; padding: 0; list-style: none; }
    .people li { display: flex; align-items: center; gap: 12px; }

    .section-title { display: flex; align-items: baseline; gap: 10px; margin: 32px 0 14px; font-size: 18px; }
    .section-title span { font-size: 14px; font-weight: 500; color: var(--muted); }
    .group-title { margin: 20px 0 12px; font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--muted); }
    .options { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 16px; }
    .option { position: relative; display: flex; flex-direction: column; overflow: hidden; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; box-shadow: var(--shadow); cursor: pointer; transition: transform .2s, border-color .2s, box-shadow .2s; }
    .option:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--accent) 45%, var(--border)); }
    .option input { position: absolute; opacity: 0; pointer-events: none; }
    .option:has(input:checked) { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft), var(--shadow); }
    .option:has(input:focus-visible) { outline: 2px solid var(--accent); outline-offset: 2px; }
    .option-body { display: flex; flex-direction: column; flex: 1; gap: 4px; padding: 14px 16px 16px; }
    .option-body strong { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 15px; }
    .option-body p { margin: 0; font-size: 13px; color: var(--muted); }
    .check { display: none; place-items: center; width: 22px; height: 22px; color: #fff; background: var(--accent); border-radius: 50%; }
    .check svg { width: 14px; height: 14px; }
    .option:has(input:checked) .check { display: grid; }
    .form-actions { display: flex; align-items: center; gap: 12px; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--border); }

    .tp { display: grid; grid-template-columns: 1fr 1fr; height: 120px; border-bottom: 1px solid var(--border); }
    .tp-half { display: flex; flex-direction: column; gap: 6px; padding: 10px; background: var(--p-bg); }
    .tp-bar { height: 12px; background: var(--p-surface); border: 1px solid var(--p-border); border-radius: 4px; }
    .tp-card { flex: 1; display: flex; flex-direction: column; justify-content: space-between; padding: 8px; background: var(--p-surface); border: 1px solid var(--p-border); border-radius: 6px; }
    .tp-line { height: 5px; border-radius: 3px; background: var(--p-text); opacity: .75; }
    .tp-line.short { width: 60%; background: var(--p-muted); }
    .tp-btn { width: 54%; height: 14px; border-radius: 4px; background: linear-gradient(135deg, var(--p-accent), var(--p-accent-2)); }
    .tp.tall { height: 150px; border-radius: 12px; overflow: hidden; border: 1px solid var(--border); }

    .lt { height: 120px; padding: 12px; background: var(--surface-2); border-bottom: 1px solid var(--border); }
    .lt.tall { height: 150px; border: 1px solid var(--border); border-radius: 12px; }
    .lt-frame { position: relative; display: flex; gap: 6px; height: 100%; overflow: hidden; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; }
    .lt-frame.col { flex-direction: column; gap: 0; }
    .lt-side { flex-shrink: 0; padding-top: 5px; background: var(--surface); border-right: 1px solid var(--border); }
    .lt-line { height: 5px; margin: 5px 7px; border-radius: 3px; background: var(--border); }
    .lt-line.on, .lt-dot.on, .lt-hdr i.on, .lt-pill i.on { background: var(--accent); }
    .lt-dot { width: 12px; height: 12px; margin: 5px auto; border-radius: 4px; background: var(--border); }
    .lt-main { flex: 1; padding: 7px; }
    .lt-bar { height: 11px; margin-bottom: 6px; border-radius: 4px; background: var(--surface); }
    .lt-tiles { display: grid; grid-template-columns: repeat(3, 1fr); gap: 5px; }
    .lt-tile { height: 24px; border-radius: 4px; background: var(--surface); }
    .lt-big { height: 30px; margin-top: 5px; border-radius: 4px; background: var(--surface); }
    .lt-hdr { display: flex; align-items: center; gap: 5px; height: 18px; padding: 0 7px; background: var(--surface); border-bottom: 1px solid var(--border); }
    .lt-hdr i { display: block; width: 18px; height: 4px; border-radius: 3px; background: var(--border); }
    .lt-hdr b { display: block; width: 9px; height: 9px; margin-right: 5px; border-radius: 3px; background: var(--accent); }
    .lt-hdr.sub { height: 13px; }
    .lt-pill { display: flex; gap: 3px; width: 50%; height: 14px; margin: 6px auto; padding: 3px; background: var(--surface); border: 1px solid var(--border); border-radius: 999px; }
    .lt-pill i { flex: 1; border-radius: 999px; background: var(--border); }
    .lt-menu { position: absolute; top: 22px; left: 26px; display: grid; grid-template-columns: 1fr 1fr; gap: 4px; width: 56%; height: 50px; padding: 5px; background: var(--surface); border: 1px solid var(--border); border-radius: 6px; box-shadow: var(--shadow); }
    .lt-menu span { border-radius: 3px; background: var(--surface-2); }
    .lt-menu span:last-child { background: linear-gradient(135deg, var(--accent), var(--accent-2)); }
    .lt-brand { background: linear-gradient(180deg, color-mix(in srgb, var(--accent) 78%, #000), color-mix(in srgb, var(--accent-2) 55%, #000)); border: 0; }
    .lt-brand .lt-line { background: rgba(255, 255, 255, .3); }
    .lt-brand .lt-line.on { background: #fff; }
    .lt-float { border: 1px solid var(--border); border-radius: 6px; }
    .lt-title { width: 45%; height: 9px; margin-bottom: 8px; border-radius: 4px; background: var(--text); opacity: .8; }
    .lt-cta { display: block; width: 34%; height: 12px; margin: 10px; border-radius: 4px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); }

    .edit-grid { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 28px; align-items: start; }
    .edit-grid .options { grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); }
    .edit-aside { position: sticky; top: 88px; }
    .live-card { margin-bottom: 0; padding: 20px !important; }
    .live-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .live-head h2 { margin: 0; }
    .live-mode { display: inline-flex; gap: 2px; padding: 3px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 10px; }
    .live-mode button { height: 28px; padding: 0 12px; font: inherit; font-size: 13px; font-weight: 600; color: var(--muted); background: none; border: 0; border-radius: 7px; cursor: pointer; }
    .live-mode button[aria-pressed="true"] { color: var(--accent); background: var(--surface); box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12); }
    .live { padding: 14px; background: var(--surface-2); border-radius: 14px; transition: background .2s; }
    .live .lt { height: 230px; padding: 0; background: none; border: 0; }
    .live .lt-frame { border-radius: 10px; box-shadow: var(--shadow); }
    .live .lt-side { padding-top: 8px; }
    .live .lt-line { height: 6px; margin: 7px 9px; }
    .live .lt-dot { width: 15px; height: 15px; margin: 7px auto; }
    .live .lt-main { padding: 10px; }
    .live .lt-bar { height: 14px; margin-bottom: 10px; }
    .live .lt-tile { height: 40px; }
    .live .lt-big { height: 70px; margin-top: 8px; }
    .live .lt-hdr { height: 24px; padding: 0 10px; }
    .live .lt-hdr.sub { height: 18px; }
    .live .lt-pill { height: 18px; margin: 9px auto; }
    .live .lt-menu { top: 28px; left: 34px; height: 70px; }
    .live-meta { margin-top: 14px; font-size: 14px; }
    .live-meta strong { display: block; }
    .live-meta p { margin: 6px 0 0; font-size: 13px; color: var(--muted); }

    .btn-danger { background: var(--danger); box-shadow: 0 6px 20px -8px var(--danger); }
    .btn-danger:disabled { opacity: .45; cursor: not-allowed; transform: none; box-shadow: none; }
    .modal { width: min(440px, calc(100vw - 32px)); padding: 28px; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 20px; box-shadow: var(--shadow-lg, 0 24px 64px -12px rgba(0, 0, 0, .5)); }
    .modal::backdrop { background: rgba(2, 6, 23, .6); backdrop-filter: blur(3px); }
    .modal[open] { animation: modal-in .18s ease-out; }
    @keyframes modal-in { from { opacity: 0; transform: translateY(8px) scale(.98); } }
    .modal-title { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; color: var(--danger); }
    .modal-title svg { width: 22px; height: 22px; flex-shrink: 0; }
    .modal-title [hidden] { display: none; }
    .modal-title h2 { margin: 0; font-size: 20px; color: var(--text); }
    .modal-title-accent { color: var(--accent); }
    .modal .field { margin: 18px 0 0; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }

    .modal-wide { width: min(640px, calc(100vw - 32px)); }
    .btn-sm { height: 34px; padding: 0 14px; font-size: 13px; }
    .card-head-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .card-head-row h2 { display: flex; align-items: center; gap: 8px; }
    .remove-btn { color: var(--danger); }
    .remove-btn:hover { color: var(--danger); text-decoration: underline; }
    .staff-search { display: flex; align-items: center; gap: 10px; height: 46px; margin-top: 18px; padding: 0 14px; color: var(--muted); background: var(--surface-2); border: 1px solid var(--input-border); border-radius: 12px; }
    .staff-search:focus-within { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
    .staff-search input { flex: 1; min-width: 0; height: 100%; font: inherit; color: var(--text); background: none; border: 0; outline: none; }
    .staff-results { min-height: 140px; max-height: 320px; margin-top: 14px; overflow-y: auto; }
    .staff-state { display: flex; align-items: center; justify-content: center; gap: 10px; min-height: 120px; margin: 0; font-size: 14px; color: var(--muted); text-align: center; }
    .staff-state[hidden], .staff-table[hidden] { display: none; }
    .spinner { width: 18px; height: 18px; border: 2px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .staff-table { width: 100%; margin: 0; font-size: 14px; }
    .staff-table th, .staff-table td { padding: 10px 8px; }
    .staff-table td:last-child { text-align: right; }
    @media (max-width: 560px) { .staff-table th:nth-child(2), .staff-table td:nth-child(2) { display: none; } }

    .dropdown-menu button { display: flex; align-items: center; gap: 10px; width: 100%; padding: 9px 12px; font: inherit; font-size: 14px; font-weight: 500; text-align: left; color: var(--text); background: none; border: 0; border-radius: 8px; cursor: pointer; }
    .dropdown-menu button:hover { background: var(--surface-2); }
    .dropdown-menu .danger, .dropdown-menu .danger svg { color: var(--danger); }

    .pager { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-top: 24px; }
    .pager-info { margin: 0; font-size: 14px; color: var(--muted); }
    .pager-info strong { color: var(--text); font-weight: 600; }
    .pager-links { display: flex; align-items: center; gap: 4px; }
    .pager-btn { display: inline-grid; place-items: center; min-width: 38px; height: 38px; padding: 0 10px; font-size: 14px; font-weight: 600; color: var(--text); background: var(--surface); border: 1px solid var(--border); border-radius: 10px; transition: background .15s, border-color .15s, color .15s; }
    a.pager-btn:hover { text-decoration: none; background: var(--surface-2); border-color: color-mix(in srgb, var(--accent) 40%, var(--border)); }
    .pager-btn.active { color: #fff; background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2))); border-color: transparent; }
    .pager-btn[aria-disabled="true"] { opacity: .4; }
    .pager-gap { background: none; border-color: transparent; color: var(--muted); }
    .pager-next { transform: rotate(180deg); }
    @media (max-width: 640px) {
        .pager { justify-content: center; }
        .pager-info { width: 100%; text-align: center; }
        .pager-page, .pager-gap { display: none; }
    }

    @media (max-width: 1000px) {
        .edit-grid { grid-template-columns: minmax(0, 1fr); }
        .edit-aside { position: static; order: -1; }
    }

    @media (max-width: 860px) {
        .detail-grid { grid-template-columns: minmax(0, 1fr); }
        .t-row { grid-template-columns: minmax(0, 1fr) 48px; gap: 10px 12px; }
        .t-row.t-head { display: none; }
        .t-row .t-cell { grid-column: 1; }
        .t-row .dropdown { grid-column: 2; grid-row: 1; }
        .t-row { padding: 16px; }
    }
</style>
