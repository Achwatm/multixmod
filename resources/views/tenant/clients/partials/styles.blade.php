<style>
    .m-row.c-row { grid-template-columns: minmax(0, 2.2fr) minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, .8fr) minmax(0, .8fr) 48px; }
    .client-form { max-width: 760px; }
    .client-form h2 { margin: 8px 0 14px; font-size: 15px; }
    .client-form h2:first-of-type { margin-top: 0; }
    .client-form .field-row.thirds { grid-template-columns: 2fr 1fr 1fr; }
    .client-form .field-row.city { grid-template-columns: 1fr 2fr 1fr; }
    .client-form .section { padding-top: 18px; border-top: 1px solid var(--border); }
    .facts a { color: var(--accent); }

    @media (max-width: 860px) {
        .m-row.c-row { grid-template-columns: minmax(0, 1fr) 48px; }
        .m-row.c-row .t-cell { display: none; }
    }
    @media (max-width: 560px) {
        .client-form .field-row.thirds, .client-form .field-row.city { grid-template-columns: minmax(0, 1fr); }
    }
</style>
