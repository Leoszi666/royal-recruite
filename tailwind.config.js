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
            colors: {
                'brand': '#F96400',
                'on-brand': '#161616',
                'brand-soft': '#FFF3EB',
                'on-brand-soft': '#7C2E00',
                'primary': '#F96400',
                'on-primary': '#161616',
                'primary-container': '#FFF3EB',
                'on-primary-container': '#7C2E00',
                'secondary': '#161616',
                'on-secondary': '#FFFFFF',
                'surface': '#FFFFFF',
                'surface-container-low': '#F6F7F9',
                'surface-container': '#ECEEF2',
                'surface-container-high': '#E2E5EB',
                'on-surface': '#161616',
                'on-surface-variant': '#5A5E67',
                'outline': '#737780',
                'outline-variant': '#ECEEF2',
                'error': '#BA1A1A',
                'on-error': '#FFFFFF',
            },
            borderRadius: {
                'none': '0px',
                'sm': '0px',
                'DEFAULT': '0px',
                'md': '0px',
                'lg': '0px',
                'xl': '0px',
                '2xl': '0px',
                'full': '0px',
            },
            spacing: {
                'gutter-xs': '4px',
                'gutter-sm': '8px',
                'gutter-md': '16px',
                'gutter-lg': '24px',
                'gutter-xl': '32px',
                'section': '64px',
                'page-margin': '24px',
            },
            fontFamily: {
                'sans': ['Figtree', ...defaultTheme.fontFamily.sans],
                'display': ['"Montserrat"', 'sans-serif'],
                'headline': ['"Montserrat"', 'sans-serif'],
                'title': ['"Montserrat"', 'sans-serif'],
                'body': ['"Open Sans"', 'sans-serif'],
                'label': ['"Barlow"', 'sans-serif'],
                'mono': ['"Red Hat Mono"', 'monospace'],
            },
            fontSize: {
                'display-lg': ['48px', { lineHeight: '50px', letterSpacing: '-0.5px', fontWeight: '800' }],
                'display-lg-mobile': ['32px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '800' }],
                'headline-lg': ['32px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
                'headline-lg-mobile': ['24px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '700' }],
                'headline-md': ['22px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '700' }],
                'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '700' }],
                'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
                'body-lg': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
                'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '1.04px', fontWeight: '600' }],
                'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.96px', fontWeight: '600' }],
                'mono-md': ['12px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
            },
            transitionDuration: {
                'state-change': '150ms',
                'surface-enter': '220ms',
                'surface-exit': '150ms',
            },
            transitionDelay: {
                'state-change': '0ms',
                'surface-enter': '0ms',
                'surface-exit': '0ms',
            },
            transitionTimingFunction: {
                'state-change': 'ease-out',
                'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
            },
        },
    },

    plugins: [forms],
};
