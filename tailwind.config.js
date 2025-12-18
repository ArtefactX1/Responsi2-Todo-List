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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                mono: ['monospace'],
            },
            colors: {
                'neo-bg': '#f0f0f0',
                'neo-main': '#a3e635',
                'black': '#000000',
                'white': '#ffffff',
            },
            boxShadow: {
                'neo': '4px 4px 0px 0px rgba(0,0,0,1)',
            },
        },
    },

    plugins: [forms],
};
