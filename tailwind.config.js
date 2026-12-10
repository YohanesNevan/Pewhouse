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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                serif: ['"Fraunces"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                cream: {
                    50: '#FCFBF8',
                    100: '#F7F4EE',
                    200: '#EFE9DE',
                    300: '#E2D8C7',
                },
                forest: {
                    50: '#F1F6F3',
                    100: '#DCE9E2',
                    200: '#BAD3C6',
                    500: '#356E56',
                    600: '#275944',
                    700: '#1E4636',
                    800: '#17372A',
                    900: '#122B21',
                    950: '#0C1E17',
                },
                clay: {
                    50: '#FDF5F1',
                    100: '#F9E6DC',
                    200: '#F2C9B6',
                    500: '#C8623B',
                    600: '#B04F2B',
                    700: '#923F21',
                },
            },
        },
    },

    plugins: [forms],
};
