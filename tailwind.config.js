/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Services/**/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                canvas: '#F6F5EF',
                surface: '#FFFFFF',
                soft: '#EAECE4',
                'border-base': '#D4DCE6',
                ink: {
                    DEFAULT: '#162231',
                    primary: '#162231',
                    muted: '#4C5B6E',
                },
                brand: {
                    indigo: '#1E3A5F',
                    'indigo-dark': '#132742',
                },
                accent: {
                    crimson: '#C22A2A',
                    'crimson-dark': '#921D1D',
                    gold: '#D99B16',
                    'gold-dark': '#A67308',
                },
                state: {
                    emerald: '#15803D',
                    'emerald-dark': '#0F5E2C',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            borderRadius: {
                keycap: '8px',
                action: '12px',
                card: '14px',
                stage: '20px',
            },
            boxShadow: {
                'tactile-indigo': '0 4px 0 #132742',
                'tactile-crimson': '0 4px 0 #921D1D',
                'tactile-gold': '0 4px 0 #A67308',
                'tactile-emerald': '0 4px 0 #0F5E2C',
                'tactile-base': '0 4px 0 #D4DCE6',
            },
        },
    },
    plugins: [],
};
