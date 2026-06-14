/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: "#BFE7FF",   // Baby Blue (60%)
        secondary: "#DCC6FF", // Soft Lavender (30%)
        accent: "#F5E6CC",    // Beige (10%)
        'text-dark': "#2c3e50",
      },
      backdropBlur: {
        xs: '2px',
      }
    },
  },
  plugins: [],
}
