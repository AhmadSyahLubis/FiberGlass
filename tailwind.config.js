const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#1E88E5', // Blue
                    light: '#42A5F5',   // Lighter blue
                    dark: '#1565C0',    // Darker blue
                },
                secondary: {
                    DEFAULT: '#F5F5F5', // Light Gray
                    light: '#FAFAFA',   // Lighter gray
                    dark: '#E0E0E0',    // Darker gray
                },
                accent: {
                    DEFAULT: '#F57C00', // Orange
                    light: '#FF9800',   // Lighter orange
                    dark: '#E65100',    // Darker orange
                },
            },
            fontFamily: {
                sans: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};
