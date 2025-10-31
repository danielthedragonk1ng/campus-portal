/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // WAJIB ADA INI!
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        undip: '#0047AB',
      },
    },
  },
  plugins: [],
}
