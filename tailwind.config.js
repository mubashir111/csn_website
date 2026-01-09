import { heroui } from "@heroui/theme"

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/@heroui/theme/dist/**/*.{js,ts,jsx,tsx}"
    ],
    theme: {
        extend: {
            fontFamily: {
                rink: ["var(--font-Rink)"],
                helvena: ["var(--font-helvena)"],
                mono: ["var(--font-mono)"],
            },
            transitionTimingFunction: {
                'out-smooth': 'cubic-bezier(0.25, 0.1, 0.25, 1)',
            },
        },
    },
    darkMode: "class",
    plugins: [heroui()],
}
