import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                ink: '#0E1116',
                panel: '#161B22',
                line: '#262C36',
                gold: '#F2C14E',
                teal: '#2A6F77',
                bone: '#E9E6DD',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['Space Mono', 'monospace'],
            },
        },
    },
    plugins: [],
};