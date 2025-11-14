/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        // 1. Cubre TODAS las vistas dentro de 'resources/views' (incluyendo subcarpetas como 'auth', 'cart', 'products', 'layouts', etc.)
        "./resources/views/**/*.blade.php",

        // 2. Rutas para cualquier archivo JavaScript o Vue que use clases de Tailwind
        "./resources/js/**/*.js",
        "./resources/js/**/*.vue",

        // Si tienes clases en el archivo app.css o cualquier otro archivo fuera de views/js, no necesitan estar aquí.
        // Solo incluye archivos que contienen CLASES DE TAILWIND (e.g., bg-primary-600).
    ],
    theme: {
        extend: {
            colors: {
                // He corregido tus valores 50 y 100 de primary y secondary a tonos más sutiles,
                // ya que los que tenías eran un rojo y verde muy saturados que romperían el degradado.
                primary: {
                    // CAFÉ OSCURO
                    DEFAULT: "#4A2C2A",
                    50: "#EBE3E3", // Tono muy claro
                    100: "#DCD3D3", // Tono claro
                    200: "#B8AAAA",
                    300: "#94807C",
                    400: "#715852",
                    500: "#5B413C",
                    600: "#4A2C2A",
                    700: "#362120",
                    800: "#211616",
                    900: "#0D0808",
                    950: "#000000",
                },
                secondary: {
                    // VERDE HOJA
                    DEFAULT: "#58744F",
                    50: "#EAF0E8", // Tono muy claro
                    100: "#D8E2D6", // Tono claro
                    200: "#B0C5AE",
                    300: "#89A886",
                    400: "#698E65",
                    500: "#58744F",
                    600: "#4A6342",
                    700: "#33472F",
                    800: "#1C2C19",
                    900: "#051105",
                    950: "#000000",
                },
                // COBRE Y CREMA
                accent: "#B87333",
                "page-bg": "#F4EBD0",
            },
        },
    },
    plugins: [],
};
