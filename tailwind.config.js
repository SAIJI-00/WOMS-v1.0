import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        'node_modules/preline/dist/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            backgroundColor: {
                "nav-normal": "#4FAB89",
                "nav-hovered": "#3A8B6A",
            },
            backgroundImage: {
                "custom-gradient": "linear-gradient(45deg, #4CAF50, #009688)",
            },
            keyframes: {
                slideFadeLeftIn: {
                    "0%": { transform: "translateX(10%)", opacity: "0" },
                    "100%": { transform: "translateX(0)", opacity: "1" },
                },
                slideFadeLeftOut: {
                    "0%": { transform: "translateX(0)", opacity: "1" },
                    "100%": { transform: "translateX(-50%)", opacity: "0" },
                },
            },
            animation: {
                slideFadeLeftIn: "slideFadeLeftIn 1s ease-in-out forwards",
                slideFadeLeftOut: "slideFadeLeftOut 1s ease-in-out forwards",
            },
        },
    },

    plugins: [
        forms,
        require('preline/plugin'),
    ],
};
