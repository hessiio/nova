<script setup lang="ts">
import { useToasts } from "@/composables/useToasts";

const { toasts } = useToasts();
</script>

<template>
  <div
    class="pointer-events-none fixed bottom-5 right-5 z-[100] flex max-w-[min(360px,calc(100vw-44px))] flex-col gap-2.5 max-sm:inset-x-3 max-sm:bottom-3 max-sm:max-w-none"
    aria-live="polite"
    aria-atomic="false"
  >
    <TransitionGroup
      enter-active-class="transition ease-out duration-300"
      enter-from-class="translate-y-3 scale-95 opacity-0"
      enter-to-class="translate-y-0 scale-100 opacity-100"
      leave-active-class="transition ease-in duration-200"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div v-for="toast in toasts" :key="toast.id" class="toast" role="status">
        <span
          class="grid h-5 w-5 flex-none place-items-center rounded-full text-[.72rem] text-white"
          :class="toast.type === 'error' ? 'bg-danger' : 'bg-success'"
          aria-hidden="true"
        >
          {{ toast.type === "error" ? "!" : "✓" }}
        </span>

        <span>{{ toast.message }}</span>
      </div>
    </TransitionGroup>
  </div>
</template>
