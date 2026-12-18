import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Tombol mode terang/gelap (ada di header toko). Pilihan disimpan di localStorage
// dan dipasang lebih awal oleh skrip kecil di <head> supaya halaman tidak berkedip.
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

        try {
            localStorage.setItem('styleshop-theme', isDark ? 'dark' : 'light');
        } catch (e) { /* penyimpanan diblokir; tema tetap berlaku untuk halaman ini */ }

        updateThemeToggle();
    });
}
