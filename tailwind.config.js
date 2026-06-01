import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    safelist: [
        // Admin Quick Actions button colors (ensure they are never purged)
        { pattern: /^(bg|hover:bg)-(slate|teal|indigo|violet|amber|emerald|red|sky|purple|cyan|blue|gray)-(500|600|700)$/ },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                'z2m-dark': '#0A1A25',
                'z2m-muted': '#6B7280',
                'z2m-border': '#E5E9F0',
                'z2m-navy': '#0B2B4A',
            },
        },
    },

    plugins: [forms],
};
