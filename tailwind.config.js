import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
      },
      colors: {
        // Colores existentes (si los usas en otros lados)
        pjBlue: '#1F5582',
        pjBlueDark: '#164566',
        guindo: '#7B1E3B',
        guindoDark: '#5E162C',
        // Verdes
        pjGreen: '#13322e',
        pjGreenDark: '#0e2623', // para hover (opcional)
      },
    },
  },
  plugins: [forms],
};
