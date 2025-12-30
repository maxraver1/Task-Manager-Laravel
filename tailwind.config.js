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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Mevolut Fintech Design System
                'electric-lime': {
                    DEFAULT: '#A8C71B',
                    50: '#F4F9E6',
                    100: '#E8F3CC',
                    200: '#D9FF2E',
                    300: '#C8E827',
                    400: '#B8D822',
                    500: '#A8C71B',
                    600: '#8AA316',
                    700: '#6C7F11',
                    800: '#4E5B0C',
                    900: '#303707',
                },
                'ultra-dark': {
                    DEFAULT: '#0A0A0A',
                    card: '#141414',
                    lighter: '#1A1A1A',
                },
                'charcoal': {
                    DEFAULT: '#2A2A2A',
                    light: '#3A3A3A',
                    lighter: '#4A4A4A',
                },
            },
            borderRadius: {
                'card': '16px',
            },
            backdropBlur: {
                'glass': '12px',
            },
        },
    },

    plugins: [forms],
};
