/*
 * Sidebar layout previews: demo content, mobile navigation and a theme picker.
 * The palettes match the ready-made themes in the themes table (plus the default colors).
 */
(() => {
    const PALETTES = {
        default: { name: 'Default', light: {}, dark: {} },
        emerald: {
            name: 'Emerald',
            light: { bg: '#f6faf8', surface: '#ffffff', 'surface-2': '#ecf5f0', text: '#0b1f17', muted: '#5a6e65', border: '#dceae3', 'input-border': '#c3d6cc', accent: '#059669', 'accent-2': '#0d9488' },
            dark: { bg: '#06110d', surface: '#0c1a14', 'surface-2': '#13261e', text: '#e8f5ee', muted: '#8ba89a', border: '#1a2e26', 'input-border': '#2a4639', accent: '#34d399', 'accent-2': '#2dd4bf' },
        },
        rose: {
            name: 'Rose',
            light: { bg: '#fdf7f8', surface: '#ffffff', 'surface-2': '#fbeef1', text: '#2a0f17', muted: '#7a5c65', border: '#f1dde3', 'input-border': '#e3c3cd', accent: '#e11d48', 'accent-2': '#db2777' },
            dark: { bg: '#14080c', surface: '#1d0e14', 'surface-2': '#2a141d', text: '#fbeef2', muted: '#b08c98', border: '#331a24', 'input-border': '#4d2836', accent: '#fb7185', 'accent-2': '#f472b6' },
        },
        amber: {
            name: 'Amber',
            light: { bg: '#fdfaf3', surface: '#ffffff', 'surface-2': '#f8f1e2', text: '#24190a', muted: '#75684f', border: '#efe5cf', 'input-border': '#e0d2b3', accent: '#b45309', 'accent-2': '#c2410c' },
            dark: { bg: '#120d05', surface: '#1b140a', 'surface-2': '#271d0f', text: '#fbf3e4', muted: '#b3a07e', border: '#30240f', 'input-border': '#4a3818', accent: '#fbbf24', 'accent-2': '#fb923c' },
        },
        ocean: {
            name: 'Ocean',
            light: { bg: '#f5f9fc', surface: '#ffffff', 'surface-2': '#e9f2f9', text: '#0a1a2b', muted: '#56697d', border: '#d8e6f1', 'input-border': '#bfd3e4', accent: '#0284c7', 'accent-2': '#0891b2' },
            dark: { bg: '#060e18', surface: '#0b1724', 'surface-2': '#112233', text: '#e8f2fb', muted: '#8aa3ba', border: '#172a3d', 'input-border': '#24405a', accent: '#38bdf8', 'accent-2': '#22d3ee' },
        },
    };

    const LAYOUTS = [
        ['sidebar-classic.html', '1 · Classic sidebar'],
        ['sidebar-rail.html', '2 · Rail'],
        ['sidebar-floating.html', '3 · Floating sidebar'],
        ['sidebar-brand.html', '4 · Brand sidebar'],
        ['sidebar-dual.html', '5 · Dual sidebar'],
        ['topbar-simple.html', '6 · Top bar'],
        ['topbar-tabs.html', '7 · Two-tier header'],
        ['topbar-mega.html', '8 · Mega menu'],
        ['topbar-pill.html', '9 · Floating pill'],
    ];

    const root = document.documentElement;
    const store = {
        get: (key, fallback) => { try { return localStorage.getItem(key) ?? fallback; } catch { return fallback; } },
        set: (key, value) => { try { localStorage.setItem(key, value); } catch {} },
    };

    // ----- Theme -----
    const applyTheme = () => {
        const mode = store.get('preview-mode', 'dark');
        const palette = PALETTES[store.get('preview-palette', 'default')] ?? PALETTES.default;

        root.dataset.theme = mode;
        Object.keys(PALETTES.emerald.light).forEach((name) => root.style.removeProperty(`--${name}`));
        Object.entries(palette[mode]).forEach(([name, value]) => root.style.setProperty(`--${name}`, value));

        document.querySelectorAll('[data-palette]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.palette === store.get('preview-palette', 'default')));
        document.querySelectorAll('[data-mode]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.mode === mode));
    };
    applyTheme();

    // ----- Demo content -----
    const clients = [
        ['Anna Kowalska', 'anna@example.com', 'Active', 'success', '€ 4,200'],
        ['Marek Nowak', 'marek@example.com', 'Pending', 'warning', '€ 1,850'],
        ['Julia Wiśniewska', 'julia@example.com', 'Active', 'success', '€ 7,320'],
        ['Tomasz Zieliński', 'tomasz@example.com', 'New', 'accent', '€ 960'],
        ['Ewa Lewandowska', 'ewa@example.com', 'Active', 'success', '€ 3,105'],
    ];
    const initials = (name) => name.split(' ').map((p) => p[0]).join('');

    document.querySelectorAll('[data-demo-content]').forEach((el) => {
        el.innerHTML = `
            <div class="page-head">
                <div>
                    <h1>Dashboard</h1>
                    <p>Welcome back, Anna. Here is what is happening at Tenant 1 today.</p>
                </div>
                <button class="btn" type="button">${icon('plus', 'icon-sm')} New client</button>
            </div>
            <div class="stats">
                ${[['Clients', '1,284', '+12% this month'], ['Open projects', '38', '+4 this week'], ['Revenue', '€ 48,920', '+8.1% vs last month'], ['Open tickets', '7', '−3 since yesterday']]
                    .map(([label, value, trend], i) => `<div class="card stat"><div class="stat-label">${label}</div><div class="stat-value">${value}</div><div class="stat-trend${i === 3 ? ' down' : ''}">${trend}</div></div>`).join('')}
            </div>
            <div class="grid-2">
                <section class="card">
                    <div class="card-head"><h2>Recent clients</h2><a href="#">View all</a></div>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Client</th><th>Status</th><th>Value</th></tr></thead>
                            <tbody>
                                ${clients.map(([name, email, status, tone, value]) => `
                                    <tr>
                                        <td><div class="person"><span class="avatar">${initials(name)}</span><div><div>${name}</div><div style="font-size:12px;color:var(--muted)">${email}</div></div></div></td>
                                        <td><span class="pill pill-${tone}">${status}</span></td>
                                        <td>${value}</td>
                                    </tr>`).join('')}
                            </tbody>
                        </table>
                    </div>
                </section>
                <section class="card">
                    <div class="card-head"><h2>Activity</h2></div>
                    <ul class="activity">
                        ${[['Marek signed the contract', '10 min ago'], ['New invoice #1042 sent', '1 h ago'], ['Julia uploaded 3 documents', '3 h ago'], ['Weekly report is ready', 'Yesterday']]
                            .map(([text, time]) => `<li><span class="dot"></span><div>${text}<time>${time}</time></div></li>`).join('')}
                    </ul>
                </section>
            </div>`;
    });

    // ----- Mobile navigation (drawer / sheet) -----
    const setNav = (open) => {
        document.body.classList.toggle('nav-open', open);
        document.querySelectorAll('[data-nav-toggle]').forEach((b) => b.setAttribute('aria-expanded', open));
    };
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-nav-toggle]')) setNav(! document.body.classList.contains('nav-open'));
        else if (event.target.closest('[data-nav-close]')) setNav(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setNav(false);
    });
    matchMedia('(min-width: 1024px)').addEventListener('change', (e) => e.matches && setNav(false));

    // ----- Theme picker -----
    const current = location.pathname.split('/').pop();
    const picker = document.createElement('div');
    picker.className = 'picker';
    picker.innerHTML = `
        <div class="picker-panel" id="picker-panel" hidden>
            <h3>Layout</h3>
            <ul class="picker-layouts">${LAYOUTS.map(([file, label]) => `<li><a href="${file}"${file === current ? ' aria-current="page"' : ''}>${label}</a></li>`).join('')}<li><a href="index.html">All layouts</a></li></ul>
            <h3>Palette</h3>
            <div class="swatches">${Object.entries(PALETTES).map(([key, p]) => `<button type="button" class="swatch" data-palette="${key}" title="${p.name}" aria-label="${p.name}" style="--a:${p.light.accent ?? '#6366f1'};--b:${p.light['accent-2'] ?? '#06b6d4'}"></button>`).join('')}</div>
            <h3>Mode</h3>
            <div class="segmented"><button type="button" data-mode="light">Light</button><button type="button" data-mode="dark">Dark</button></div>
        </div>
        <button type="button" class="picker-toggle" aria-expanded="false" aria-controls="picker-panel">${icon('palette', 'icon-sm')} Theme</button>`;
    document.body.append(picker);

    const panel = picker.querySelector('.picker-panel');
    const toggle = picker.querySelector('.picker-toggle');
    toggle.addEventListener('click', () => { panel.hidden = ! panel.hidden; toggle.setAttribute('aria-expanded', ! panel.hidden); });
    picker.addEventListener('click', (event) => {
        const palette = event.target.closest('[data-palette]')?.dataset.palette;
        const mode = event.target.closest('[data-mode]')?.dataset.mode;
        if (palette) store.set('preview-palette', palette);
        if (mode) store.set('preview-mode', mode);
        if (palette || mode) applyTheme();
    });
    applyTheme();

    // ----- Icons (Lucide-style outlines): <i data-icon="home"></i> becomes an inline SVG -----
    function icon(name, cls = 'icon') {
        const paths = {
            home: '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1Z"/>',
            users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
            folder: '<path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.7-.9l-.8-1.2A2 2 0 0 0 7.9 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/>',
            calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            message: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>',
            file: '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5Z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>',
            chart: '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
            settings: '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2Z"/><circle cx="12" cy="12" r="3"/>',
            help: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3M12 17h.01"/>',
            search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
            bell: '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>',
            menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
            x: '<path d="M18 6 6 18M6 6l12 12"/>',
            logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            updown: '<path d="m7 15 5 5 5-5M7 9l5-5 5 5"/>',
            chevron: '<path d="m6 9 6 6 6-6"/>',
            pin: '<path d="M12 17v5M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1Z"/>',
            more: '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
            plus: '<path d="M12 5v14M5 12h14"/>',
            inbox: '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11Z"/>',
            star: '<path d="M11.5 2.3a.6.6 0 0 1 1 0l2.7 5.5 6 .9a.6.6 0 0 1 .3 1l-4.3 4.2 1 6a.6.6 0 0 1-.8.6L12 17.6l-5.4 2.9a.6.6 0 0 1-.8-.6l1-6L2.5 9.7a.6.6 0 0 1 .3-1l6-.9Z"/>',
            briefcase: '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
            book: '<path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>',
            collapse: '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M16 15l-3-3 3-3"/>',
            palette: '<circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2a10 10 0 0 0 0 20c.9 0 1.6-.7 1.6-1.6 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1 0-.9.7-1.6 1.6-1.6H16a6 6 0 0 0 6-6c0-4.9-4.5-8.6-10-8.6Z"/>',
        };
        return `<svg class="${cls}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name] ?? ''}</svg>`;
    }

    document.querySelectorAll('i[data-icon]').forEach((el) => { el.outerHTML = icon(el.dataset.icon, el.className || 'icon'); });
})();
