import { ref } from "vue";

export type Theme = "light" | "dark";

const theme = ref<Theme>(
  typeof document !== "undefined" &&
    document.documentElement.dataset.theme === "dark"
    ? "dark"
    : "light",
);

export function useTheme() {
  function toggle() {
    theme.value = theme.value === "dark" ? "light" : "dark";
    document.documentElement.dataset.theme = theme.value;

    try {
      localStorage.setItem("nova.theme", theme.value);
    } catch {
      /* storage unavailable (private mode): the choice just won't persist */
    }
  }

  return { theme, toggle };
}
