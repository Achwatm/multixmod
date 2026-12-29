{{-- Plain CSS so the staff area works without a Vite build. --}}
<style>
    :root {
        --bg: #f4f5f7;
        --surface: #ffffff;
        --text: #1f2328;
        --muted: #656d76;
        --border: #d0d7de;
        --primary: #2563eb;
        --primary-hover: #1d4ed8;
        --danger: #cf222e;
        --success-bg: #dafbe1;
        --success-text: #116329;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        font-size: 15px;
        line-height: 1.5;
        color: var(--text);
        background: var(--bg);
    }

    a { color: var(--primary); text-decoration: none; }
    a:hover { text-decoration: underline; }

    h1, h2 { margin: 0 0 16px; line-height: 1.25; }
    h1 { font-size: 22px; }
    h2 { font-size: 17px; }
    p { margin: 0 0 16px; }

    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .field { margin-bottom: 16px; }
    .field label { display: block; font-weight: 600; margin-bottom: 6px; }
    .field input[type="email"],
    .field input[type="password"],
    .field input[type="text"] {
        width: 100%;
        padding: 9px 12px;
        font: inherit;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: var(--surface);
    }
    .field input:focus { outline: 2px solid var(--primary); outline-offset: -1px; border-color: var(--primary); }

    .checkbox { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }

    .error { color: var(--danger); font-size: 13px; margin-top: 4px; }
    .status {
        background: var(--success-bg);
        color: var(--success-text);
        border-radius: 6px;
        padding: 10px 12px;
        margin-bottom: 16px;
    }

    .btn {
        display: inline-block;
        padding: 9px 16px;
        font: inherit;
        font-weight: 600;
        color: #fff;
        background: var(--primary);
        border: 0;
        border-radius: 6px;
        cursor: pointer;
    }
    .btn:hover { background: var(--primary-hover); }
    .btn-link { background: none; border: 0; padding: 0; font: inherit; color: var(--primary); cursor: pointer; }
    .btn-link:hover { text-decoration: underline; }

    .actions { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
    .muted { color: var(--muted); }

    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid var(--border); }
    th { font-size: 13px; color: var(--muted); font-weight: 600; }
    .badge {
        display: inline-block;
        padding: 2px 8px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
        background: #ddf4ff;
        color: #0969da;
    }
</style>
