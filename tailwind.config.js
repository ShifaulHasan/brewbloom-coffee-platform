import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/View/Components/**/*.php',
    ],
    theme: {
        // ডিজাইন নিয়ম: শুধু এই spacing গুলো
        spacing: {
            '0': '0px',
            '0.5': '2px',
            '1': '4px',
            '2': '8px',
            '3': '12px',
            '4': '16px',
            '6': '24px',
            '8': '32px',
            '10': '40px',
            '12': '48px',
            '16': '64px',
            '20': '80px',
            '24': '96px',
        },
        extend: {
            fontFamily: {
                sans: ['"Manrope Variable"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                ink: {
                    900: '#000000',
                    800: '#131209',
                    700: '#181818',
                    600: '#1F1F1F',
                    500: '#272727',
                    400: '#313131',
                },
                brand: {
                    400: '#D9A066',
                    500: '#C8884A',
                    600: '#A86E36',
                },
            },
            maxWidth: {
                hero: '680px',
            },
            transitionTimingFunction: {
                weighted: 'cubic-bezier(0.22, 1, 0.36, 1)',
            },
        },
    },
    plugins: [forms],
};