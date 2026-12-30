{{-- Shared styles for the public landing pages (main domain and tenant domains). --}}
<style>
    :root {
        color-scheme: light;
        --bg: #f8fafc;
        --surface: #ffffff;
        --surface-2: #f1f5f9;
        --text: #0f172a;
        --muted: #64748b;
        --border: #e2e8f0;
        --accent: #6366f1;
        --accent-2: #06b6d4;
        --accent-soft: rgba(99, 102, 241, 0.1);
        --success: #059669;
        --success-soft: rgba(5, 150, 105, 0.1);
        --warning: #b45309;
        --warning-soft: rgba(217, 119, 6, 0.12);
        --shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.06);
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
            --accent: #818cf8;
            --accent-2: #22d3ee;
            --accent-soft: rgba(129, 140, 248, 0.14);
            --success: #34d399;
            --success-soft: rgba(52, 211, 153, 0.12);
            --warning: #fbbf24;
            --warning-soft: rgba(251, 191, 36, 0.12);
            --shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 8px 24px rgba(0, 0, 0, 0.35);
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
        --accent: #818cf8;
        --accent-2: #22d3ee;
        --accent-soft: rgba(129, 140, 248, 0.14);
        --success: #34d399;
        --success-soft: rgba(52, 211, 153, 0.12);
        --warning: #fbbf24;
        --warning-soft: rgba(251, 191, 36, 0.12);
        --shadow: 0 1px 2px rgba(0, 0, 0, 0.3), 0 8px 24px rgba(0, 0, 0, 0.35);
        --grid-line: rgba(255, 255, 255, 0.04);
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        font-family: "Inter", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        font-size: 16px;
        line-height: 1.6;
        color: var(--text);
        background: var(--bg);
        -webkit-font-smoothing: antialiased;
    }

    a { color: inherit; text-decoration: none; }

    .wrap { max-width: 1120px; margin: 0 auto; padding: 0 20px; }

    /* Navigation */
    .nav {
        position: sticky;
        top: 0;
        z-index: 10;
        backdrop-filter: saturate(180%) blur(12px);
        -webkit-backdrop-filter: saturate(180%) blur(12px);
        background: color-mix(in srgb, var(--bg) 75%, transparent);
        border-bottom: 1px solid var(--border);
    }
    .nav .wrap { display: flex; align-items: center; justify-content: space-between; height: 64px; }
    .logo { display: flex; align-items: center; gap: 10px; font-weight: 700; letter-spacing: -0.01em; }
    .logo-mark {
        display: grid;
        place-items: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
    }
    .nav-links { display: flex; align-items: center; gap: 28px; font-size: 14px; font-weight: 500; }
    .nav-links a:not(.btn) { color: var(--muted); transition: color .15s; }
    .nav-links a:not(.btn):hover { color: var(--text); }
    @media (max-width: 640px) { .nav-links a:not(.btn) { display: none; } }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 10px;
        transition: transform .15s, box-shadow .15s, background .15s;
    }
    .btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2)));
        box-shadow: 0 6px 20px -6px var(--accent);
    }
    .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 10px 24px -6px var(--accent); }
    .btn-ghost { border: 1px solid var(--border); background: var(--surface); }
    .btn-ghost:hover { background: var(--surface-2); }
    .btn-lg { padding: 13px 22px; font-size: 15px; }

    /* Hero */
    .hero { position: relative; overflow: hidden; padding: 96px 0 88px; text-align: center; }
    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(var(--grid-line) 1px, transparent 1px),
            linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 40%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 40%, transparent 100%);
    }
    .hero::after {
        content: "";
        position: absolute;
        top: -220px;
        left: 50%;
        width: 760px;
        height: 520px;
        transform: translateX(-50%);
        background: radial-gradient(closest-side, color-mix(in srgb, var(--accent) 35%, transparent), transparent);
        filter: blur(20px);
        pointer-events: none;
    }
    .hero .wrap { position: relative; z-index: 1; }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        margin-bottom: 28px;
        font-size: 13px;
        font-weight: 500;
        color: var(--accent);
        background: var(--accent-soft);
        border: 1px solid color-mix(in srgb, var(--accent) 25%, transparent);
        border-radius: 999px;
    }
    .pill-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

    .hero h1 {
        max-width: 820px;
        margin: 0 auto 20px;
        font-size: clamp(36px, 6vw, 64px);
        font-weight: 800;
        line-height: 1.08;
        letter-spacing: -0.035em;
    }
    .gradient-text {
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .hero p {
        max-width: 620px;
        margin: 0 auto 36px;
        font-size: 18px;
        color: var(--muted);
    }
    .hero-actions { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }

    /* Sections */
    section { padding: 72px 0; }
    .section-head { max-width: 640px; margin: 0 auto 48px; text-align: center; }
    .eyebrow {
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: var(--accent);
    }
    .section-head h2 { margin: 0 0 12px; font-size: clamp(26px, 3.5vw, 36px); font-weight: 700; letter-spacing: -0.025em; line-height: 1.2; }
    .section-head p { margin: 0; color: var(--muted); }

    /* Cards */
    .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
    .cards-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 1000px) { .cards-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 560px) { .cards-4 { grid-template-columns: minmax(0, 1fr); } }
    .card {
        padding: 28px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: var(--shadow);
        transition: transform .2s, border-color .2s;
    }
    .card:hover { transform: translateY(-3px); border-color: color-mix(in srgb, var(--accent) 40%, var(--border)); }
    .card h3 { margin: 0 0 8px; font-size: 18px; font-weight: 600; letter-spacing: -0.01em; }
    .card p { margin: 0; color: var(--muted); font-size: 15px; }
    .icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        margin-bottom: 20px;
        border-radius: 12px;
        color: var(--accent);
        background: var(--accent-soft);
    }
    .icon svg { width: 22px; height: 22px; }

    /* Architecture diagram */
    .diagram {
        display: grid;
        gap: 20px;
        justify-items: center;
        padding: 40px 24px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: var(--shadow);
    }
    .node {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        min-width: 220px;
        background: var(--surface-2);
        border: 1px solid var(--border);
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
    }
    .node small { display: block; font-weight: 400; font-size: 13px; color: var(--muted); }
    .node .icon { width: 36px; height: 36px; margin: 0; border-radius: 10px; flex-shrink: 0; }
    .node .icon svg { width: 18px; height: 18px; }
    .node-main { border-color: color-mix(in srgb, var(--accent) 45%, var(--border)); background: var(--accent-soft); }
    .connector { width: 2px; height: 28px; background: linear-gradient(var(--accent), transparent); }
    .tenants { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; width: 100%; max-width: 760px; }
    .tenants .node { min-width: 0; }

    /* Feature list */
    .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 12px; }
    .feature {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        font-weight: 500;
        font-size: 15px;
    }
    .status {
        flex-shrink: 0;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 999px;
    }
    .status-available { color: var(--success); background: var(--success-soft); }
    .status-planned { color: var(--warning); background: var(--warning-soft); }

    /* Stack */
    .stack { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
    .stack span {
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 500;
        color: var(--muted);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 999px;
    }

    /* CTA */
    .cta {
        position: relative;
        overflow: hidden;
        padding: 56px 32px;
        text-align: center;
        color: #fff;
        border-radius: 24px;
        background: linear-gradient(135deg, #4f46e5, #0891b2);
    }
    .cta::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 20% 0%, rgba(255, 255, 255, .25), transparent 45%);
    }
    .cta > * { position: relative; }
    .cta h2 { margin: 0 0 10px; font-size: clamp(24px, 3vw, 32px); letter-spacing: -0.02em; }
    .cta p { margin: 0 0 28px; opacity: .85; }
    .cta .btn { color: #312e81; background: #fff; }
    .cta .btn:hover { transform: translateY(-1px); }

    footer { padding: 40px 0 56px; color: var(--muted); font-size: 14px; }
    /* Example tenant links */
    .tenant-links { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; max-width: 840px; margin: 0 auto; }
    .tenant-link { display: flex; align-items: center; gap: 16px; color: inherit; }
    .tenant-link h3 { margin: 0; }
    .tenant-mark {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        font-size: 20px;
        font-weight: 700;
        color: #fff;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--accent), var(--accent-2));
        box-shadow: 0 8px 20px -8px var(--accent);
    }
    .tenant-info { display: flex; flex-direction: column; min-width: 0; flex: 1; }
    .tenant-domain { font-size: 14px; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .tenant-open { display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0; font-size: 14px; font-weight: 600; color: var(--accent); }
    .tenant-open svg { transition: transform .2s; }
    .tenant-link:hover .tenant-open svg { transform: translateX(3px); }
    .node-link { color: inherit; transition: border-color .2s, transform .2s; }
    .node-link:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--accent) 45%, var(--border)); }
    .empty { text-align: center; color: var(--muted); }

    footer .wrap { display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap; border-top: 1px solid var(--border); padding-top: 28px; }
</style>
