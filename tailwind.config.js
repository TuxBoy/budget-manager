/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./assets/**/*.{js,ts,vue}",   // pour ton code JS/Vue/TS
        "./templates/**/*.html.twig"   // pour scanner les templates Twig
    ],
    theme: {
        extend: {},
    },
    plugins: [
        require('daisyui'),
    ],
    daisyui: {
        themes: ["light", "dark", "cupcake"],
    },
}
