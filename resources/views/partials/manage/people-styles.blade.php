<style>
    .m-row { grid-template-columns: minmax(0, 2.4fr) minmax(0, .9fr) minmax(0, .9fr) minmax(0, .8fr) minmax(0, 1fr) 48px; }
    .m-row.u-row { grid-template-columns: minmax(0, 2.4fr) minmax(0, .9fr) minmax(0, .9fr) minmax(0, 1fr) 48px; }
    .m-row.inactive .t-name, .m-row.inactive .t-cell { opacity: .55; }
    .badge-success { color: var(--success); background: var(--success-soft); }
    .badge-muted { color: var(--muted); background: var(--surface-2); }
    .badge-role-admin { color: var(--danger); background: var(--danger-soft); }
    .member-avatar { width: 40px; height: 40px; font-size: 15px; }
    .member-head { display: flex; align-items: center; gap: 14px; }
    .member-head .avatar { width: 52px; height: 52px; font-size: 20px; }
    .form-card { max-width: 640px; }
    .form-card .field input[type="text"], .form-card .field input[type="email"], .form-card .field input[type="password"] { max-width: 100%; }
    .field select {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        font: inherit;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--input-border);
        border-radius: 10px;
    }
    .field select:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
    .field-hint { margin-top: 6px; font-size: 13px; color: var(--muted); }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .fixed-value { display: flex; align-items: center; gap: 8px; height: 44px; }
    .inline-form { display: contents; }
    .status-error { color: var(--danger); background: var(--danger-soft); border-color: color-mix(in srgb, var(--danger) 25%, transparent); }
    .status-error::before { content: "!"; background: var(--danger); }

    @media (max-width: 860px) {
        .m-row, .m-row.u-row { grid-template-columns: minmax(0, 1fr) 48px; }
        .m-row .t-cell:nth-child(4), .m-row .t-cell:nth-child(5) { display: none; }
        .m-row .t-cell:nth-child(2), .m-row .t-cell:nth-child(3) { display: inline-flex; }
    }
    @media (max-width: 560px) {
        .field-row { grid-template-columns: minmax(0, 1fr); }
    }
</style>
