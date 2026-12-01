import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    "./storage/framework/views/*.php",
    "./resources/views/**/*.blade.php",
    "./resources/js/**/*.vue",
    "./resources/js/**/*.ts",
  ],

  darkMode: ["selector", '[data-theme="dark"]'],

  theme: {
    extend: {
      fontFamily: {
        sans: [
          "ui-sans-serif",
          "system-ui",
          "-apple-system",
          '"Segoe UI"',
          "Roboto",
          '"Helvetica Neue"',
          "Arial",
          ...defaultTheme.fontFamily.sans,
        ],
      },

      colors: {
        page: "var(--bg)",
        soft: "var(--bg-soft)",
        surface: "var(--surface)",
        "surface-2": "var(--surface-2)",
        ink: "var(--text)",
        muted: "var(--muted)",
        line: "var(--line)",
        brand: {
          DEFAULT: "var(--brand)",
          strong: "var(--brand-strong)",
          soft: "var(--brand-soft)",
        },
        success: "var(--success)",
        danger: "var(--danger)",
      },

      borderRadius: {
        "nova-sm": "10px",
        nova: "16px",
        "nova-lg": "24px",
      },

      boxShadow: {
        "nova-xs": "var(--shadow-xs)",
        "nova-sm": "var(--shadow-sm)",
        "nova-md": "var(--shadow-md)",
        "nova-lg": "var(--shadow-lg)",
      },

      maxWidth: {
        container: "1200px",
      },

      height: {
        header: "var(--header-h)",
      },

      keyframes: {
        float: {
          "0%, 100%": { translate: "0 0" },
          "50%": { translate: "0 -16px" },
        },
        orbit: { to: { rotate: "360deg" } },
        pop: {
          from: { transform: "scale(.4)", opacity: "0" },
          to: { transform: "scale(1)", opacity: "1" },
        },
      },

      animation: {
        float: "float 6s ease-in-out infinite",
        orbit: "orbit 22s linear infinite",
        pop: "pop .5s cubic-bezier(.34,1.56,.64,1)",
      },
    },
  },

  plugins: [forms],
};
