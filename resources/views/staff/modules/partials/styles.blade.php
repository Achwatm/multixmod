<style>
    .mod-row { grid-template-columns: minmax(0, 2.6fr) minmax(0, 1.3fr) minmax(0, .7fr) minmax(0, .9fr) 48px; }
    .mod-row.tenant-mod { grid-template-columns: minmax(0, 2.6fr) minmax(0, 1.3fr) minmax(0, 1fr) 128px; }
    .mod-row.tenant-mod.off .t-name { opacity: .7; }
    .mod-row .t-name small { white-space: normal; }
    .module-mark { display: grid; place-items: center; flex-shrink: 0; width: 40px; height: 40px; color: var(--accent); background: var(--accent-soft); border-radius: 12px; }
    .module-mark svg { width: 20px; height: 20px; }
    .module-head .module-mark { width: 52px; height: 52px; border-radius: 14px; }
    .module-head .module-mark svg { width: 24px; height: 24px; }
    .mod-row .tl-inline-form { justify-self: end; }
    .mod-row .tl-inline-form .btn { width: 112px; justify-content: center; }
    .field textarea {
        width: 100%;
        min-height: 110px;
        padding: 12px 14px;
        font: inherit;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--input-border);
        border-radius: 10px;
        resize: vertical;
    }
    .field textarea:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
    .readonly-value { display: flex; align-items: center; gap: 10px; min-height: 44px; flex-wrap: wrap; }

    @media (max-width: 860px) {
        .mod-row, .mod-row.tenant-mod { grid-template-columns: minmax(0, 1fr) auto; }
        .mod-row .t-cell { display: none; }
        .mod-row .t-cell.keep { display: inline-flex; grid-column: 1; }
        .mod-row .tl-inline-form, .mod-row .dropdown { grid-column: 2; grid-row: 1; }
    }
</style>
