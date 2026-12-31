{{-- Styles for the staff and tenant app pages (forms, dashboards). Plain CSS, so no Vite build is needed. --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
<style>
    :root {
        color-scheme: light;
        --bg: #f8fafc;
        --surface: #ffffff;
        --surface-2: #f1f5f9;
        --text: #0f172a;
        --muted: #64748b;
        --border: #e2e8f0;
        --input-border: #cbd5e1;
        --accent: #6366f1;
        --accent-2: #06b6d4;
        --accent-soft: rgba(99, 102, 241, 0.12);
        --danger: #dc2626;
        --danger-soft: rgba(220, 38, 38, 0.1);
        --success: #059669;
        --success-soft: rgba(5, 150, 105, 0.1);
        --shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 12px 32px rgba(15, 23, 42, 0.08);
        --grid-line: rgba(15, 23, 42, 0.05);
    }

    /* Dark mode: set by <html data-theme="light|dark"> (dark by default); the system preference is only a fallback. */
    @media (prefers-color-scheme: dark) {
        :root:not([data-theme="light"]) {
            color-scheme: dark;
            --bg: #0b1120;
            --surface: #111827;
            --surface-2: #1e293b;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --border: #1f2a3c;
            --input-border: #334155;
            --accent: #818cf8;
            --accent-2: #22d3ee;
            --accent-soft: rgba(129, 140, 248, 0.16);
            --danger: #f87171;
            --danger-soft: rgba(248, 113, 113, 0.12);
            --success: #34d399;
            --success-soft: rgba(52, 211, 153, 0.12);
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 12px 32px rgba(0, 0, 0, 0.4);
            --grid-line: rgba(255, 255, 255, 0.04);
        }
    }

    :root[data-theme="dark"] {
        color-scheme: dark;
        --bg: #0b1120;
        --surface: #111827;
        --surface-2: #1e293b;
        --text: #f1f5f9;
        --muted: #94a3b8;
        --border: #1f2a3c;
        --input-border: #334155;
        --accent: #818cf8;
        --accent-2: #22d3ee;
        --accent-soft: rgba(129, 140, 248, 0.16);
        --danger: #f87171;
        --danger-soft: rgba(248, 113, 113, 0.12);
        --success: #34d399;
        --success-soft: rgba(52, 211, 153, 0.12);
        --shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 12px 32px rgba(0, 0, 0, 0.4);
        --grid-line: rgba(255, 255, 255, 0.04);
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        font-family: "Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        font-size: 15px;
        line-height: 1.6;
        color: var(--text);
        background: var(--bg);
        -webkit-font-smoothing: antialiased;
    }

    a { color: var(--accent); text-decoration: none; font-weight: 500; }
    a:hover { text-decoration: underline; text-underline-offset: 3px; }

    h1, h2 { margin: 0 0 8px; line-height: 1.25; letter-spacing: -0.02em; }
    h1 { font-size: 26px; font-weight: 700; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
    h2 { font-size: 17px; font-weight: 600; }
    p { margin: 0 0 20px; }
    .muted { color: var(--muted); }

    /* Logo */
    .logo-mark {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 15px;
        color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        box-shadow: 0 6px 16px -6px var(--accent);
    }
    .logo-mark svg { width: 18px; height: 18px; }

    /* Cards */
    .card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: var(--shadow);
        padding: 28px;
        margin-bottom: 24px;
    }
    .card > h2 + p, .card > h2 + .muted { margin-top: -2px; }

    /* Form fields */
    .field { margin-bottom: 18px; }
    .field label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; }
    .field input[type="email"],
    .field input[type="password"],
    .field input[type="tel"],
    .field input[type="text"] {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        font: inherit;
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--input-border);
        border-radius: 10px;
        transition: border-color .15s, box-shadow .15s, background .15s;
    }
    .field input::placeholder { color: var(--muted); }
    .field input:hover { border-color: color-mix(in srgb, var(--accent) 40%, var(--input-border)); }
    .field input:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 4px var(--accent-soft);
    }
    .field:has(.error) input { border-color: var(--danger); }
    .field:has(.error) input:focus { box-shadow: 0 0 0 4px var(--danger-soft); }

    .error { display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 13px; color: var(--danger); }
    .error::before {
        content: "!";
        display: grid;
        place-items: center;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        font-size: 11px;
        font-weight: 700;
        color: #fff;
        background: var(--danger);
        border-radius: 50%;
    }

    .checkbox { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 20px; font-size: 14px; color: var(--muted); cursor: pointer; }
    .checkbox input { width: 18px; height: 18px; margin: 0; accent-color: var(--accent); cursor: pointer; }

    .status {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding: 12px 14px;
        font-size: 14px;
        font-weight: 500;
        color: var(--success);
        background: var(--success-soft);
        border: 1px solid color-mix(in srgb, var(--success) 25%, transparent);
        border-radius: 10px;
    }
    .status::before {
        content: "✓";
        display: grid;
        place-items: center;
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        background: var(--success);
        border-radius: 50%;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 20px;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2)));
        border: 0;
        border-radius: 10px;
        box-shadow: 0 6px 20px -8px var(--accent);
        cursor: pointer;
        transition: transform .15s, box-shadow .15s, filter .15s;
    }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 10px 24px -8px var(--accent); filter: brightness(1.05); }
    .btn:active { transform: translateY(0); }
    .btn:focus-visible { outline: none; box-shadow: 0 0 0 4px var(--accent-soft); }

    .btn-link {
        padding: 0;
        font: inherit;
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        background: none;
        border: 0;
        cursor: pointer;
        transition: color .15s;
    }
    .btn-link:hover { color: var(--text); }

    .actions { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-top: 8px; }
    .actions a { font-size: 14px; }

    /* Tables */
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--border); }
    tbody tr:last-child td { border-bottom: 0; }
    tbody tr { transition: background .15s; }
    tbody tr:hover { background: var(--surface-2); }
    th { font-size: 12px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0;
        color: var(--accent);
        background: var(--accent-soft);
        border-radius: 999px;
    }

    /* Guest pages (login, password reset, ...) */
    .guest {
        position: relative;
        overflow: hidden;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
    }
    .guest::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(var(--grid-line) 1px, transparent 1px),
            linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 60% 55% at 50% 40%, #000 30%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 60% 55% at 50% 40%, #000 30%, transparent 100%);
    }
    .guest::after {
        content: "";
        position: absolute;
        top: -240px;
        left: 50%;
        width: 720px;
        height: 520px;
        transform: translateX(-50%);
        background: radial-gradient(closest-side, color-mix(in srgb, var(--accent) 30%, transparent), transparent);
        filter: blur(20px);
        pointer-events: none;
    }
    .guest-inner { position: relative; z-index: 1; width: 100%; max-width: 420px; }
    .guest-brand {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 28px;
        font-size: 17px;
        font-weight: 700;
        color: var(--text);
    }
    .guest-brand:hover { text-decoration: none; }
    .guest .card { padding: 36px 32px; margin-bottom: 0; }
    .guest h1 { font-size: 24px; }
    .guest .card > p.muted { margin-bottom: 24px; }
    .guest .actions { flex-direction: column-reverse; align-items: stretch; gap: 16px; }
    .guest .actions .btn { width: 100%; }
    .guest .actions a { text-align: center; }
    .guest-footer { margin-top: 24px; text-align: center; font-size: 13px; color: var(--muted); }
    .guest-footer a { color: var(--muted); }
    @media (max-width: 480px) { .guest .card { padding: 28px 20px; } }

    /* App pages (after log in) */
    .topbar {
        position: sticky;
        top: 0;
        z-index: 10;
        backdrop-filter: saturate(180%) blur(12px);
        -webkit-backdrop-filter: saturate(180%) blur(12px);
        background: color-mix(in srgb, var(--bg) 75%, transparent);
        border-bottom: 1px solid var(--border);
    }
    .topbar-inner, .content { max-width: 1040px; margin: 0 auto; padding: 0 20px; }
    .topbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 64px; flex-wrap: wrap; }
    .brand { display: flex; align-items: center; gap: 10px; font-weight: 700; color: var(--text); }
    .brand:hover { text-decoration: none; }
    .nav { display: flex; align-items: center; gap: 4px; }
    .nav a {
        padding: 7px 14px;
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        border-radius: 8px;
        transition: color .15s, background .15s;
    }
    .nav a:hover { color: var(--text); background: var(--surface-2); text-decoration: none; }
    .nav a.active { color: var(--accent); background: var(--accent-soft); }
    .user { display: flex; align-items: center; gap: 12px; font-size: 14px; }
    .avatar {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        font-size: 13px;
        font-weight: 600;
        color: var(--accent);
        background: var(--accent-soft);
        border-radius: 50%;
    }
    .theme-switch {
        display: inline-flex;
        gap: 2px;
        padding: 3px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: 10px;
    }
    .theme-switch button {
        display: grid;
        place-items: center;
        width: 30px;
        height: 28px;
        padding: 0;
        color: var(--muted);
        background: none;
        border: 0;
        border-radius: 7px;
        cursor: pointer;
        transition: color .15s, background .15s;
    }
    .theme-switch button:hover { color: var(--text); }
    .theme-switch button.active { color: var(--accent); background: var(--surface); box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12); }
    .theme-switch svg { width: 16px; height: 16px; }
    .content { padding-top: 40px; padding-bottom: 56px; }
    .content > h1 { margin-bottom: 28px; }
    .content .card { padding: 28px 32px; }
    .content .card form { max-width: 520px; }
    @media (max-width: 640px) { .user .name { display: none; } .content .card { padding: 24px 20px; } }
</style>
