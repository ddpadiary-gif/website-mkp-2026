/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        mkp: {
          pink: '#FFC0CB',
          blue: '#3B82F6',
          black: '#111827',
        }
      }
    },
  },
  plugins: [],
}
