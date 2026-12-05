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
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Cormorant Garamond', 'Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                editorial: {
                    alabaster: '#FAF8F5',
                    stone: '#F7F6F3',
                    sand: '#E7E2DA',
                    ink: '#1F1B18',
                    slate: '#6B635B',
                    rose: '#9F4A54',
                    'rose-dark': '#853B44',
                    bronze: '#8C6D46',
                    sage: '#3F6A58',
                    ochre: '#B4762C',
                    crimson: '#A63D40',
                },
            },
        },
    },

    plugins: [forms],
};
