{{-- Styles for the invoice document, shared by the preview and the PDF. Dompdf reads only simple CSS: tables, no flex, grid or variables. --}}
@php($accent = \App\Models\Theme::palette(\App\Models\Tenant::current()?->theme, 'light')['accent'])
<style>
    .inv-doc { color: #1e293b; font-family: "DejaVu Sans", "Inter", Arial, sans-serif; font-size: 9.5pt; line-height: 1.45; }
    .inv-doc table { width: 100%; margin: 0; border-collapse: collapse; }
    /* The preview sits inside the app, whose table styles (row hover, padding, borders, caps) must not reach the paper. */
    .inv-doc tr, .inv-doc tbody tr:hover { background: none; transition: none; }
    .inv-doc td, .inv-doc th { padding: 0; font-size: inherit; font-weight: normal; letter-spacing: normal; text-align: left; text-transform: none; color: inherit; vertical-align: top; border: 0; }
    .inv-doc .inv-top { border-bottom: 2.5pt solid {{ $accent }}; }
    .inv-doc .inv-top td { padding: 0 0 18pt; }
    .inv-doc .inv-seller-name { font-size: 15pt; font-weight: bold; color: #0f172a; }
    .inv-doc .inv-kind { font-size: 9pt; font-weight: bold; letter-spacing: 1.5pt; text-transform: uppercase; color: {{ $accent }}; }
    .inv-doc .inv-number { margin-top: 2pt; font-size: 17pt; font-weight: bold; color: #0f172a; }
    .inv-doc .inv-flag { display: inline-block; margin-top: 4pt; padding: 2pt 7pt; font-size: 8pt; font-weight: bold; color: #ffffff; background: #64748b; border-radius: 3pt; }
    .inv-doc .inv-flag-paid { background: #059669; }
    .inv-doc .inv-flag-cancelled { background: #dc2626; }
    .inv-doc .right { text-align: right; }
    .inv-doc .muted { color: #64748b; }
    .inv-doc .inv-parties td { width: 50%; padding: 18pt 16pt 0 0; }
    .inv-doc .inv-label { margin: 0 0 4pt; font-size: 7.5pt; font-weight: bold; letter-spacing: 1pt; text-transform: uppercase; color: #64748b; }
    .inv-doc .inv-party-name { font-size: 10.5pt; font-weight: bold; color: #0f172a; }
    .inv-doc .inv-dates { margin-top: 18pt; background: #f1f5f9; }
    .inv-doc .inv-dates td { width: 25%; padding: 8pt 10pt; }
    .inv-doc .inv-dates strong { display: block; margin-top: 1pt; font-size: 10pt; color: #0f172a; }
    .inv-doc .inv-lines { margin-top: 18pt; }
    .inv-doc .inv-lines th { padding: 6pt 6pt; font-size: 7.5pt; font-weight: bold; text-align: left; text-transform: uppercase; letter-spacing: .5pt; color: #64748b; border-bottom: 1pt solid #cbd5e1; }
    .inv-doc .inv-lines td { padding: 7pt 6pt; border-bottom: .75pt solid #e2e8f0; }
    .inv-doc .inv-lines .num { text-align: right; white-space: nowrap; }
    .inv-doc .inv-lines .pos { width: 14pt; color: #94a3b8; }
    .inv-doc .inv-lines small { display: block; color: #94a3b8; font-size: 8pt; }
    .inv-doc .inv-bottom { margin-top: 14pt; }
    .inv-doc .inv-bottom > tbody > tr > td { width: 50%; }
    .inv-doc .inv-vat th, .inv-doc .inv-vat td { padding: 4pt 6pt; font-size: 8.5pt; text-align: right; }
    .inv-doc .inv-vat th { color: #64748b; font-weight: bold; border-bottom: .75pt solid #cbd5e1; }
    .inv-doc .inv-vat th:first-child, .inv-doc .inv-vat td:first-child { text-align: left; }
    .inv-doc .inv-totals td { padding: 4pt 0 4pt 12pt; text-align: right; }
    .inv-doc .inv-totals .inv-due td { padding-top: 8pt; font-size: 13pt; font-weight: bold; color: #0f172a; border-top: 1.5pt solid {{ $accent }}; }
    .inv-doc .inv-pay { margin-top: 20pt; padding: 10pt 12pt; border: .75pt solid #e2e8f0; border-left: 3pt solid {{ $accent }}; }
    .inv-doc .inv-pay td { padding: 1pt 16pt 1pt 0; width: auto; }
    .inv-doc .inv-notes { margin-top: 16pt; white-space: pre-wrap; }
    .inv-doc .inv-footer { margin-top: 24pt; padding-top: 8pt; font-size: 8pt; color: #64748b; border-top: .75pt solid #e2e8f0; white-space: pre-wrap; }
</style>
