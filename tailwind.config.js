module.exports = {
  content: [
    './*.php',
    './**/*.php',
    './**/**/*.php',
    './**/*.html',
  ],
  theme: {
    extend: {},
  },
  plugins: [require('@tailwindcss/typography')],
};
