import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#2D7DF6',
                    50: '#EBF3FE',
                    100: '#D6E7FD',
                    200: '#ADCFFB',
                    300: '#85B7F9',
                    400: '#5C9FF7',
                    500: '#2D7DF6',
                    600: '#0A5FDB',
                    700: '#0849A8',
                    800: '#053374',
                    900: '#031D41',
                },
                secondary: {
                    DEFAULT: '#1E293B',
                    50: '#F8FAFC',
                    100: '#F1F5F9',
                    200: '#E2E8F0',
                    300: '#CBD5E1',
                    400: '#94A3B8',
                    500: '#64748B',
                    600: '#475569',
                    700: '#334155',
                    800: '#1E293B',
                    900: '#0F172A',
                },
                accent: '#38BDF8',
                success: '#10B981',
                error: '#EF4444',
                warning: '#F59E0B',
            },
        },
    },

    plugins: [forms],
};
