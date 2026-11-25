import defaultTheme from "tailwindcss/defaultTheme";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                surface: {
                    primary: "#0B0B0D",
                    secondary: "#111114",
                    card: "#18181B",
                    elevated: "#202024",
                    border: "#303036",
                },
                content: {
                    primary: "#F5F5F5",
                    secondary: "#A1A1AA",
                },
                accent: {
                    DEFAULT: "#D4AF37",
                    hover: "#E5C158",
                },
                /* Backward-compatible alias: former purple main-* → gold accent scale */
                main: {
                    100: "#2A2618",
                    200: "#3D3820",
                    300: "#5C5230",
                    400: "#9A8538",
                    500: "#D4AF37",
                    600: "#D4AF37",
                    700: "#E5C158",
                    800: "#B8942F",
                    900: "#96781F",
                },
            },
            ringOffsetColor: {
                card: "#18181B",
            },
        },
        screens: {
            sm: "640px",
            md: "768px",
            lg: "1024px",
            xl: "1280px",
            "2xl": "1536px",
        },
    },
    plugins: [],
};