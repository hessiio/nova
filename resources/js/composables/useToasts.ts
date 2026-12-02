import type { ToastType } from "@/types";
import { ref } from "vue";

export interface Toast {
  id: number;
  message: string;
  type: ToastType;
}

/* Transient notifications, pushed from components or from flashed session data. */
const toasts = ref<Toast[]>([]);
let nextId = 1;

export function useToasts() {
  function dismiss(id: number) {
    toasts.value = toasts.value.filter((toast) => toast.id !== id);
  }

  function push(message: string, type: ToastType = "success") {
    const id = nextId++;
    toasts.value.push({ id, message, type });
    setTimeout(() => {
      dismiss(id);
    }, 2600);
  }

  return { toasts, push, dismiss };
}
