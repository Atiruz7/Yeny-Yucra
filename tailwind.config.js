/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './public/**/*.php',
    './views/**/*.php',
    './src/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#faf5f7',
          100: '#f4e7ec',
          200: '#e9cfd9',
          300: '#d9a8bb',
          400: '#c27a95',
          500: '#ab5773',
          600: '#94425e',
          700: '#7a354c',
          800: '#662f41',
          900: '#572a39',
          950: '#321721',
        },
        cream: '#fbf7f1',
        sand: '#f1e7d8',
        gold: {
          DEFAULT: '#c9a25b',
          dark: '#b8904a',
          light: '#e3cd9a',
        },
        ink: '#2b2328',
      },
      fontFamily: {
        serif: ['"Playfair Display"', 'Georgia', 'serif'],
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 12px 40px -12px rgba(122, 53, 76, 0.25)',
        card: '0 18px 50px -20px rgba(43, 35, 40, 0.25)',
      },
      borderRadius: {
        '4xl': '2rem',
      },
      keyframes: {
        'fade-up': {
          '0%': { opacity: '0', transform: 'translateY(16px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
      animation: {
        'fade-up': 'fade-up 0.7s ease-out both',
      },
    },
  },
  plugins: [],
};
