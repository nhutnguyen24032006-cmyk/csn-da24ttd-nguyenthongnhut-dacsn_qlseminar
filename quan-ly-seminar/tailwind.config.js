import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    blue: {
                        DEFAULT: '#1d4ed8',
                        light: '#3b82f6',
                        dark: '#1e40af',
                    },
                    orange: {
                        DEFAULT: '#ea580c',
                        light: '#f97316',
                        dark: '#c2410c',
                    },
                    yellow: {
                        DEFAULT: '#f59e0b',
                        light: '#facc15',
                        dark: '#d97706',
                    },
                },
            },
        },
    },

    plugins: [forms],
};
