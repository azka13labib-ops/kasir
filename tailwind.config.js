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
            },
            colors: {
                neupurple: '#9FA1FF',
                neulavender: '#B5BAFF',
                neublue: '#AEE2FF',
                neugreen: '#D9F9DF',
                neuyellow: '#FFE382',
            },
            boxShadow: {
                brutal: '4px 4px 0px 0px rgba(0,0,0,1)',
                'brutal-lg': '8px 8px 0px 0px rgba(0,0,0,1)',
                'brutal-xl': '12px 12px 0px 0px rgba(0,0,0,1)',
            },
        },
    },

    plugins: [forms],
};
