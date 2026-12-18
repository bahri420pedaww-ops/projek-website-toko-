import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Mode gelap dikendalikan kelas "dark" pada <html> (tombol di header toko, disimpan di localStorage).
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        // Kelas warna status pesanan/pembayaran ada di kelas PHP, bukan di Blade.
        './app/Support/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Warna merek StyleShop (merah). 50, 100, 600, 700 dari desain asli; sisanya turunan.
                brand: {
                    50:  '#fdf2f4',
                    100: '#fbe4e8',
                    200: '#f7ccd4',
                    300: '#f0a3b1',
                    400: '#e56a82',
                    500: '#d13a56',
                    600: '#b3122d',
                    700: '#9a0f27',
                    800: '#7f0d20',
                    900: '#5f0a18',
                },

                // Nama warna lama dipertahankan supaya view yang memakainya tetap jalan,
                // tetapi nilainya sekarang mengikuti palet StyleShop.
                ink: '#111827',
                muted: '#6b7280',
                line: '#e5e7eb',
                wash: '#f3f4f6',
                accent: '#b3122d',
                danger: '#dc2626',
                ok: '#16a34a',
            },
            letterSpacing: {
                tightest: '-0.025em',
            },
        },
    },

    plugins: [forms],
};
