const themeToggle = document.querySelector('[data-theme-toggle]');

if (themeToggle) {
    const themeStorageKey = 'qc-manager-theme';
    const systemThemePreference = window.matchMedia('(prefers-color-scheme: dark)');
    const savedTheme = localStorage.getItem(themeStorageKey);
    let hasUserThemePreference = savedTheme === 'light' || savedTheme === 'dark';
    const initialTheme = hasUserThemePreference
        ? savedTheme
        : systemThemePreference.matches
            ? 'dark'
            : 'light';

    function setTheme(theme, persist = false) {
        document.documentElement.dataset.theme = theme;
        themeToggle.textContent = theme === 'dark' ? 'Use light theme' : 'Use dark theme';

        if (persist) {
            localStorage.setItem(themeStorageKey, theme);
            hasUserThemePreference = true;
        }
    }

    setTheme(initialTheme);

    themeToggle.addEventListener('click', () => {
        const currentTheme = document.documentElement.dataset.theme;
        setTheme(currentTheme === 'dark' ? 'light' : 'dark', true);
    });

    systemThemePreference.addEventListener('change', (event) => {
        if (!hasUserThemePreference) {
            setTheme(event.matches ? 'dark' : 'light');
        }
    });
}
