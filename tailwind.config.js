/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  content: [
    './public/**/*.php',
    './views/**/*.php',
    './src/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        crimson: '#df2531',
        brand: {
          50: '#fdf2f3',
          100: '#fbe5e7',
          200: '#f5c2c6',
          300: '#ee999f',
          400: '#e65f68',
          500: '#df2531',
          600: '#b81d27',
          700: '#911820',
          800: '#641116',
          900: '#3a0a0d',
          950: '#000000',
        },
        cream: '#ffffff',
        sand: '#e5e5e5',
        gold: {
          DEFAULT: '#df2531',
          dark: '#911820',
          light: '#df2531',
        },
        ink: '#000000',
      },
      fontFamily: {
        display: ['"Plus Jakarta Sans"', '"Open Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        serif: ['"Plus Jakarta Sans"', '"Open Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        sans: ['"Open Sans"', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 14px 40px -12px rgba(223, 37, 49, 0.45)',
        glow: '0 0 0 1px rgba(223, 37, 49, 0.35), 0 24px 60px -15px rgba(223, 37, 49, 0.35)',
        card: '0 18px 50px -20px rgba(0, 0, 0, 0.35)',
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
