import './bootstrap';

const themeToggle = document.getElementById('theme-toggle');

if (themeToggle) {
    const themeLabel = document.getElementById('theme-toggle-label');
    const updateThemeToggle = () => {
        const isDark = document.documentElement.classList.contains('dark');
        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');

        if (themeLabel) {
            themeLabel.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
        }
    };

    updateThemeToggle();
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('styleshop-theme', isDark ? 'dark' : 'light');
        updateThemeToggle();
    });
}
