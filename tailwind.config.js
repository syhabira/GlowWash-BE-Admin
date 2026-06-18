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
                guava: {
                    dominant: '#DFCAB5',
                    red: '#AC342C',
                    gold: '#C6A676',
                    leaf: '#7C5F45',
                    textDark: '#3E2F2E',
                    dark: '#3E2F2E',

                    // Aliases mapped to the new palette
                    pinklight: '#DFCAB5',
                    pinkdark: '#AC342C',
                    green: '#7C5F45',
                },
            },
        },
    },

    plugins: [forms],
};
