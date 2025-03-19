import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";
const usedColors = [
    "primary",
    "secondary",
    "dark",
    "black",
    "white",
    "success",
    "danger",
    "warning",
    "info",
];
const safelist = [
    ...usedColors.map((c) => `btn-${c}`),
    ...usedColors.map((c) => `bg-${c}`),
    ...usedColors.map((c) => `text-${c}`),
    ...usedColors.map((c) => `badge-outline-${c}`),
];
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
         './node_modules/select2-tailwindcss-theme/dist/*.css', // Include the package
        "./vendor/laravel/jetstream/**/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./src/**/*.blade.php",
        "./src/**/Livewire/**/*.php",
        "./resources/**/*.js",
        "./config/livewire-alert.php",
    ],
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: "#2895d2",
                    light: "#e7f7ff",
                    70: "#00A984",
                    50: "#76C4BD",
                    30: "#D2EAEC",
                    10: "#DBECE6",
                    "dark-light": "rgba(20,130,86,.15)",
                },
                secondary: {
                    DEFAULT: "#70C058",
                    light: "#A1A0A0",
                    70: "#9AD475",
                    50: "#B3D391",
                    30: "#D2E4B8",
                    10: "#E6F0DA",
                    light: "rgba(128, 93, 202, 0.15)",
                },
                complementary: {
                    DEFAULT: "#005682",
                    light: "#A1A0A0",
                    70: "#3683AB",
                    50: "#6FB1D3",
                    30: "#CEE4F5",
                    10: "#E8F6FA",
                    "dark-light": "rgba(0, 56, 130, 0.15)",
                },
                success: {
                    DEFAULT: "#80BD00",
                    light: "#B1D086",
                    "dark-light": "rgba(128, 187, 0, 0.15)",
                },
                danger: {
                    DEFAULT: "#e7515a",
                    light: "#fff5f5",
                    "dark-light": "rgba(255,87,87,.15)",
                },
                warning: {
                    DEFAULT: "#e2a03f",
                    light: "#fff9ed",
                    "dark-light": "rgba(226,160,63,.15)",
                },
                info: {
                    DEFAULT: "#2196f3",
                    light: "#e7f7ff",
                    "dark-light": "rgba(33,150,243,.15)",
                },
                dark: {
                    DEFAULT: "#231F20",
                    light: "#eaeaec",
                    "dark-light": "rgba(35,31,32,.15)",
                },
                black: {
                    DEFAULT: "#000000",
                    light: "#e3e4eb",
                    "dark-light": "rgba(0,0,0,.15)",
                },
                gray: {
                    DEFAULT: "#333333",
                    light: "#EAEAEA",
                    medium: "#535D59",
                    "dark-light": "rgba(59,63,92,.15)",
                },
                white: {
                    DEFAULT: "#ffffff",
                    light: "#e0e6ed",
                    dark: "#888ea8",
                },
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                nunito: ["Nunito", "sans-serif"],
            },
            spacing: {
                4.5: "18px",
            },
            boxShadow: {
                "3xl": "0 2px 2px rgb(224 230 237 / 46%), 1px 6px 7px rgb(224 230 237 / 46%)",
            },
            typography: {
                DEFAULT: {
                    css: {
                        h1: { fontSize: "40px" },
                        h2: { fontSize: "32px" },
                        h3: { fontSize: "28px" },
                        h4: { fontSize: "24px" },
                        h5: { fontSize: "20px" },
                        h6: { fontSize: "16px" },
                    },
                },
            },
        },
    },

    plugins: [forms, typography],
    safelist,
};
