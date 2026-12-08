const THEME_KEY = 'lumina-theme';
const THEMES = ['system', 'light', 'dark'];
const THEME_LABELS = { system: 'Sistem', light: 'Terang', dark: 'Gelap' };
const root = document.documentElement;
const colorScheme = window.matchMedia('(prefers-color-scheme: dark)');

function storedTheme() {
    try {
        const value = localStorage.getItem(THEME_KEY);
        return THEMES.includes(value) ? value : 'system';
    } catch (error) {
        return 'system';
    }
}

function resolvedTheme(theme) {
    return theme === 'dark' || (theme === 'system' && colorScheme.matches) ? 'dark' : 'light';
}

function applyTheme(theme, { persist = false } = {}) {
    const resolved = resolvedTheme(theme);

    root.dataset.theme = theme;
    root.classList.toggle('dark', resolved === 'dark');
    root.style.colorScheme = resolved;

    if (persist) {
        try {
            localStorage.setItem(THEME_KEY, theme);
        } catch (error) {
            // Penyimpanan bisa diblokir; tema tetap berlaku untuk sesi ini.
        }
    }

    const themeColor = document.querySelector('meta[name="theme-color"]');
    if (themeColor) {
        themeColor.setAttribute('content', resolved === 'dark' ? '#131310' : '#f6f3ec');
    }

    const toggle = document.querySelector('[data-theme-toggle]');
    if (toggle) {
        toggle.setAttribute('aria-label', `Tema tampilan: ${THEME_LABELS[theme]}`);
        toggle.querySelectorAll('[data-theme-icon]').forEach((icon) => {
            icon.classList.toggle('hidden', icon.dataset.themeIcon !== theme);
        });
    }

    document.querySelectorAll('[data-theme-option]').forEach((option) => {
        const active = option.dataset.themeOption === theme;
        option.setAttribute('aria-checked', String(active));
        option.querySelector('[data-theme-check]')?.classList.toggle('invisible', !active);
    });
}

const switcher = document.querySelector('[data-theme-switcher]');

if (switcher) {
    const toggle = switcher.querySelector('[data-theme-toggle]');
    const menu = switcher.querySelector('[data-theme-menu]');
    const options = [...menu.querySelectorAll('[data-theme-option]')];

    const openMenu = () => {
        menu.hidden = false;
        toggle.setAttribute('aria-expanded', 'true');
        const selected = options.find((option) => option.getAttribute('aria-checked') === 'true');
        (selected ?? options[0]).focus();
    };

    const closeMenu = ({ restoreFocus = false } = {}) => {
        if (menu.hidden) {
            return;
        }

        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');

        if (restoreFocus) {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => {
        if (menu.hidden) {
            openMenu();
        } else {
            closeMenu({ restoreFocus: true });
        }
    });

    toggle.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            openMenu();
        }
    });

    options.forEach((option) => {
        option.addEventListener('click', () => {
            applyTheme(option.dataset.themeOption, { persist: true });
            closeMenu({ restoreFocus: true });
        });
    });

    menu.addEventListener('keydown', (event) => {
        const index = options.indexOf(document.activeElement);

        if (event.key === 'Escape') {
            event.preventDefault();
            closeMenu({ restoreFocus: true });
        } else if (event.key === 'ArrowDown') {
            event.preventDefault();
            options[(index + 1) % options.length].focus();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            options[(index - 1 + options.length) % options.length].focus();
        } else if (event.key === 'Home') {
            event.preventDefault();
            options[0].focus();
        } else if (event.key === 'End') {
            event.preventDefault();
            options[options.length - 1].focus();
        } else if (event.key === 'Tab') {
            closeMenu();
        }
    });

    document.addEventListener('click', (event) => {
        if (!switcher.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('focusin', (event) => {
        if (!switcher.contains(event.target)) {
            closeMenu();
        }
    });
}

colorScheme.addEventListener('change', () => {
    if (root.dataset.theme === 'system' || !root.dataset.theme) {
        applyTheme('system');
    }
});

window.addEventListener('storage', (event) => {
    if (event.key === THEME_KEY) {
        applyTheme(storedTheme());
    }
});

document.querySelectorAll('[data-video-player]').forEach((video) => {
    const shell = video.closest('[data-video-shell]');
    const fallback = shell?.querySelector('[data-video-error]');
    const retry = shell?.querySelector('[data-video-retry]');

    if (!fallback) {
        return;
    }

    const showError = () => {
        fallback.style.display = 'flex';
        video.classList.add('invisible');
    };

    const hideError = () => {
        fallback.style.display = 'none';
        video.classList.remove('invisible');
    };

    video.addEventListener('error', showError);
    video.addEventListener('loadeddata', hideError);
    video.querySelector('source')?.addEventListener('error', showError);

    retry?.addEventListener('click', () => {
        hideError();
        video.load();
        video.play().catch(() => {});
    });

    if (video.error) {
        showError();
    }
});

applyTheme(storedTheme());
