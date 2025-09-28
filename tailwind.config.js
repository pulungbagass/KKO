/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./index.html", "./src/**/*.{js,ts,jsx,tsx,vue}"],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", "sans-serif"],
                heading: ["Poppins", "sans-serif"],
            },
            colors: {
                primary: "#6EC1E4",
                secondary: "#F7B267",
                accent: "#A3D9A5",
                text: "#2E2E2E",
                background: "#FDF6EC",
            },
            boxShadow: {
                soft: "0 2px 8px rgba(0,0,0,0.05)",
                medium: "0 4px 12px rgba(0,0,0,0.1)",
            },
        },
    },
    plugins: [],
};
