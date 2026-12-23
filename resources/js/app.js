// Entry point Vite. Interaksi layout internal dan halaman publik dikelola di sini.

const storageSet = (key, value) => {
    try { localStorage.setItem(key, value); } catch { /* Storage may be unavailable. */ }
};

const initThemeToggle = () => {
    const themeToggles = document.querySelectorAll('.theme-toggle');
    const updateThemeIcons = (themeToggle, isDark) => {
        themeToggle.querySelectorAll('[data-theme-icon]').forEach((icon) => {
            icon.style.display = icon.dataset.themeIcon === (isDark ? 'moon' : 'sun') ? 'block' : 'none';
        });
    };
    const updateThemeToggle = () => {
        const isDark = document.documentElement.classList.contains('dark');
        themeToggles.forEach((themeToggle) => {
            themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            themeToggle.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            themeToggle.setAttribute('aria-pressed', String(isDark));
            updateThemeIcons(themeToggle, isDark);
        });
    };

    if (!themeToggles.length) return;

    updateThemeToggle();
    themeToggles.forEach((themeToggle) => {
        themeToggle.addEventListener('click', () => {
            const dark = document.documentElement.classList.toggle('dark');
            storageSet('asap-theme', dark ? 'dark' : 'light');
            updateThemeToggle();
        });
    });
};

const initInternalLayout = () => {
    const shell = document.querySelector('#internal-shell');
    const sidebar = document.querySelector('#internal-sidebar');
    const backdrop = document.querySelector('#internal-backdrop');
    const toggle = document.querySelector('#sidebar-toggle-mobile');
    const close = document.querySelector('.sidebar-close');
    if (!shell || !sidebar || !backdrop || !toggle) return;

    const setAria = (expanded) => {
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.setAttribute('aria-label', expanded ? 'Tutup sidebar' : 'Buka sidebar');
        toggle.setAttribute('title', expanded ? 'Tutup sidebar' : 'Buka sidebar');
    };
    const setBackdrop = (open) => {
        backdrop.classList.toggle('hidden', !open);
        backdrop.classList.toggle('pointer-events-none', !open);
        backdrop.classList.toggle('pointer-events-auto', open);
        backdrop.classList.toggle('is-visible', open);
        backdrop.setAttribute('aria-hidden', String(!open));
    };
    const closeMobile = () => {
        sidebar.classList.remove('is-open');
        setBackdrop(false);
        document.body.classList.remove('overflow-hidden');
        setAria(false);
    };
    const toggleSidebar = () => {
        const open = !sidebar.classList.contains('is-open');
        if (open) {
            sidebar.classList.add('is-open');
            setBackdrop(true);
            document.body.classList.add('overflow-hidden');
            setAria(true);
            return;
        }

        closeMobile();
    };

    toggle.addEventListener('click', toggleSidebar);
    close?.addEventListener('click', closeMobile);
    backdrop.addEventListener('click', closeMobile);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('is-open')) closeMobile();
    });
    // Always start closed, including after a browser restores a previous page state.
    closeMobile();
};

const initApp = () => {
    initThemeToggle();
    initInternalLayout();
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initApp);
else initApp();