<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#102a43">
    <meta name="description" content="ASAP — Aplikasi Siaga Api & Penyelamatan. Lapor Cepat, Tangani Tepat.">
    <link rel="icon" type="image/png" href="{{ asset('images/asap-mark.png') }}">
    <title>{{ $title ?? 'ASAP — Aplikasi Siaga Api & Penyelamatan' }}</title>
    <script>
        (() => {
            try {
                const savedTheme = localStorage.getItem('asap-theme');
                const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', savedTheme === 'dark' || (!savedTheme && prefersDark));
            } catch (_) {}
        })();
    </script>
    <style>
        :root { --ink:#102a43; --muted:#486581; --cream:#f7f9fc; --card:#fff; --line:#d9e2ec; --orange:#d9482b; --orange-dark:#a8321f; --teal:#087f76; --navy:#102a43; --soft:#fff0e9; --shadow:0 18px 50px rgba(16,42,67,.12); }
        *, *::before, *::after { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { margin:0; background:var(--cream); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif; font-size:16px; line-height:1.6; overflow-x:hidden; }
        a { color:inherit; }
        .shell { width:min(1160px,calc(100% - 40px)); margin:auto; }
        .nav { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 0; }
        .brand-lockup { display:flex; align-items:center; gap:12px; text-decoration:none; min-width:0; }
        .brand { display:flex; align-items:center; gap:9px; text-decoration:none; font-weight:900; letter-spacing:-.04em; font-size:1.35rem; }
        .brand img { width:2rem; height:2rem; object-fit:contain; }
        .brand-copy { display:block; line-height:1.05; }
        .brand-copy small { display:block; color:var(--muted); font-size:.68rem; letter-spacing:.01em; font-weight:700; margin-top:4px; }
        .unesa-mark { display:flex; align-items:center; gap:9px; padding-left:12px; border-left:1px solid var(--line); color:var(--navy); }
        .unesa-mark img { width:2rem; height:2rem; object-fit:contain; }
        .unesa-copy { display:block; line-height:1.05; font-weight:900; font-size:.8rem; }
        .unesa-copy small { display:block; max-width:135px; color:var(--muted); font-size:.68rem; letter-spacing:.01em; font-weight:700; line-height:1.15; margin-top:4px; }
        .unesa-label { font-size:.78rem; letter-spacing:.04em; }
        .login-identity { display:flex; align-items:center; gap:14px; margin-bottom:24px; }
        .login-identity img { width:auto; height:2.25rem; object-fit:contain; }
        .login-identity img:first-child { width:2.25rem; }
        .login-identity img + img { height:2.75rem; padding-left:14px; border-left:1px solid var(--line); }
        .footer-identity { display:flex; align-items:center; gap:14px; margin-bottom:12px; }
        .footer-identity img { width:auto; height:2.25rem; object-fit:contain; }
        .footer-identity img:first-child { width:2.25rem; }
        .footer-identity img + img { height:2.75rem; padding-left:14px; border-left:1px solid var(--line); }
        .nav-toggle { display:none; min-height:44px; padding:9px 13px; border:1px solid var(--line); border-radius:12px; background:#fff; color:var(--ink); font:inherit; font-weight:800; cursor:pointer; }
        .nav-toggle-icon { display:inline-block; margin-right:7px; font-size:1.2rem; line-height:1; }
        .theme-toggle { display:inline-flex; align-items:center; justify-content:center; flex:0 0 auto; width:40px; height:40px; padding:0; border:1px solid var(--line); border-radius:999px; background:#fff; color:var(--ink); font:inherit; font-weight:800; cursor:pointer; }
        .theme-toggle-icon { width:1.25rem; height:1.25rem; }
        .theme-toggle .moon-icon, html.dark .theme-toggle .sun-icon { display:none; }
        html.dark .theme-toggle .moon-icon { display:block; }
        .nav-links { display:flex; align-items:center; gap:8px; flex-wrap:nowrap; justify-content:flex-end; white-space:nowrap; }
        .nav-links a { padding:10px 14px; border-radius:12px; text-decoration:none; font-weight:700; white-space:nowrap; }
        .nav-links a:hover { background:#fff; }
        .button { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:12px 20px; border:0; border-radius:14px; background:var(--orange); color:#fff; font:inherit; font-weight:800; text-decoration:none; cursor:pointer; box-shadow:0 8px 18px rgba(217,72,43,.20); }
        .button:hover, .button:focus { background:var(--orange-dark); }
        .button.secondary { background:#fff; color:var(--ink); border:1px solid var(--line); box-shadow:none; }
        .button.teal { background:var(--teal); box-shadow:0 8px 18px rgba(8,127,118,.18); }
        .hero { padding:54px 0 64px; display:grid; grid-template-columns:1.2fr .8fr; gap:60px; align-items:center; }
        .eyebrow { color:var(--orange-dark); font-weight:850; letter-spacing:.08em; text-transform:uppercase; font-size:.82rem; }
        h1,h2,h3 { line-height:1.15; letter-spacing:-.04em; margin:0 0 18px; }
        h1 { font-size:clamp(2.3rem,6vw,4.5rem); max-width:700px; }
        h2 { font-size:clamp(1.8rem,4vw,2.7rem); }
        .lead { color:var(--muted); font-size:1.12rem; max-width:640px; }
        .actions { display:flex; gap:12px; flex-wrap:wrap; margin-top:28px; }
        .hero-card { background:var(--soft); border-radius:30px; padding:30px; box-shadow:var(--shadow); }
        .hero-card .icon { font-size:3.5rem; }
        .section { padding:58px 0; }
        .section-head { display:flex; align-items:end; justify-content:space-between; gap:20px; margin-bottom:25px; }
        .section-head p { color:var(--muted); margin:0; }
        .grid { display:grid; grid-template-columns:1fr; gap:18px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:22px; padding:25px; box-shadow:0 8px 25px rgba(28,43,54,.04); }
        .card h3 { font-size:1.25rem; }
        .card p { color:var(--muted); margin:0; }
        .form-wrap { max-width:800px; margin:40px auto 80px; }
        .form-grid { display:grid; grid-template-columns:1fr; gap:18px; }
        .check { display:flex; flex-direction:row; align-items:flex-start; gap:10px; font-weight:600; }
        .check input { width:20px; height:20px; margin-top:4px; accent-color:var(--orange); }
        .notice { border-radius:14px; padding:14px 16px; margin:18px 0; background:#edf8f6; color:#075e58; }
        .error { background:#fff0ed; color:#9e2e1d; }
        .footer { border-top:1px solid var(--line); padding:28px 0 42px; color:var(--muted); }
        :focus-visible { outline:3px solid #f6a08d; outline-offset:3px; }
        .skip-link { position:absolute; left:-9999px; top:8px; z-index:10; padding:10px 14px; background:#fff; color:var(--navy); border-radius:8px; }
        .skip-link:focus { left:8px; }
        .pill { display:inline-flex; border-radius:999px; padding:5px 11px; background:#fff0e9; color:var(--orange-dark); font-size:.85rem; font-weight:800; }
        .sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
        html.dark { color-scheme:dark; --ink:#e5edf5; --muted:#a9bbcc; --cream:#0b1724; --card:#132536; --line:#294158; --navy:#e5edf5; --soft:#1b2b3b; --shadow:0 18px 50px rgba(0,0,0,.28); }
        html.dark .nav-toggle, html.dark .theme-toggle, html.dark .button.secondary, html.dark .skip-link { background:#132536; color:var(--ink); }
        html.dark .theme-toggle { border-color:var(--line); }
        html.dark .card, html.dark .form-card { background:var(--card); border-color:var(--line); }
        html.dark .nav-links a:not(.button):hover { background:#1b2b3b; }
        html.dark input, html.dark select, html.dark textarea { background:#102131; color:var(--ink); border-color:var(--line); color-scheme:dark; }
        html.dark select option { background:#102131; color:#e5edf5; }
        html.dark input::placeholder, html.dark textarea::placeholder { color:#8fa6ba; opacity:1; }
        html.dark .notice { background:#062c2a; color:#ccfbf1; border:1px solid #115e59; }
        html.dark .notice.error { background:#450a0a; color:#fee2e2; border-color:#991b1b; }
        html.dark .pill { background:#431407; color:#fed7aa; }
        html.dark .leaflet-popup-content-wrapper, html.dark .leaflet-popup-tip { background:#132536; color:#e5edf5; }
        html.dark .leaflet-control-zoom a { background:#132536; color:#e5edf5; border-color:#294158; }
        html.dark .footer { border-color:var(--line); }
        @media (min-width:640px) { .form-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media (max-width:1100px) {
            .shell { width:min(100% - 28px,760px); }
            .nav { align-items:center; gap:16px; }
            .nav-toggle { display:block; }
            .nav-links { display:none; width:100%; align-items:stretch; flex-direction:column; gap:4px; padding:10px; border:1px solid var(--line); border-radius:16px; background:var(--card); box-shadow:var(--shadow); }
            .nav-links.is-open { display:flex; }
            .nav-links a { width:100%; }
            .nav-links .button { width:100%; }
            .nav-links .theme-toggle { align-self:flex-end; }
            .hero { grid-template-columns:1fr; padding-top:32px; gap:25px; }
            .section-head { align-items:flex-start; flex-direction:column; }
        }
        @media (max-width:639px) {
            .shell { width:calc(100% - 28px); }
            .brand-copy small,.unesa-copy small { display:none; }
            .brand-lockup { gap:8px; }
            .unesa-mark { padding-left:8px; }
            .actions { flex-direction:column; align-items:stretch; }
            .actions .button, .form-card form > .button, .field > .button { width:100%; }
            .hero-card { padding:22px; }
            .section { padding:40px 0; }
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <header class="shell">
        <nav class="nav flex items-center justify-between gap-4" aria-label="Navigasi utama">
            <div class="brand-lockup">
                <a class="brand" href="{{ url('/') }}"><img class="h-8 w-8" src="{{ asset('images/asap-mark.png') }}" alt="Logo ASAP — Lapor Cepat, Tangani Tepat"><span class="brand-copy">ASAP<small>Aplikasi Siaga Api &amp; Penyelamatan</small></span></a>
                <div class="unesa-mark"><img class="h-8 w-8" src="{{ asset('images/unesa.png') }}" alt="Logo Universitas Negeri Surabaya"><span class="unesa-copy">UNESA<small>Universitas Negeri Surabaya</small></span></div>
            </div>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation"><span class="nav-toggle-icon" aria-hidden="true">☰</span>Menu</button>
            <div id="primary-navigation" class="nav-links">
                <a href="{{ route('public.smoke-advisories') }}">Informasi dampak asap</a>
                <a href="{{ url('/') }}#cara-aman">Cara aman</a>
                <a href="{{ url('/lapor') }}">Lapor kejadian</a>
                <a href="{{ url('/cek-tiket') }}">Cek tiket</a>
                <a class="button secondary" href="{{ url('/internal/login') }}">Login internal</a>
                <button class="theme-toggle h-10 w-10" type="button" aria-label="Aktifkan mode gelap" title="Ganti mode gelap atau terang">
                    <svg class="theme-toggle-icon sun-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path></svg>
                    <svg class="theme-toggle-icon moon-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.5 6.5 0 0 0 21 12.8Z"></path></svg>
                </button>
            </div>
        </nav>
    </header>
    <main id="main-content">@yield('content')</main>
    <footer class="footer"><div class="shell"><div class="footer-identity"><img class="h-9 w-9" src="{{ asset('images/asap-mark.png') }}" alt="Logo ASAP — Lapor Cepat, Tangani Tepat"><img class="h-9 w-auto" src="{{ asset('images/unesa.png') }}" alt="Logo Universitas Negeri Surabaya"></div><strong>ASAP</strong> — Aplikasi Siaga Api &amp; Penyelamatan · <em>Lapor Cepat, Tangani Tepat.</em><br><span class="hint">Kolaborasi layanan publik dan perguruan tinggi untuk lingkungan yang lebih aman.</span></div></footer>
    @stack('scripts')
    <script>
        const themeToggle = document.querySelector('.theme-toggle');
        const updateThemeToggle = () => {
            const isDark = document.documentElement.classList.contains('dark');
            if (themeToggle) {
                themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                themeToggle.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            }
        };
        updateThemeToggle();
        themeToggle?.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            try { localStorage.setItem('asap-theme', isDark ? 'dark' : 'light'); } catch (_) {}
            updateThemeToggle();
        });

        const navToggle = document.querySelector('.nav-toggle');
        const navLinks = document.querySelector('#primary-navigation');
        if (navToggle && navLinks) {
            navToggle.addEventListener('click', () => {
                const isOpen = navLinks.classList.toggle('is-open');
                navToggle.setAttribute('aria-expanded', String(isOpen));
            });
        }
    </script>
</body>
</html>