<script setup lang="ts">
import { computed } from "vue";

const props = withDefaults(
  defineProps<{
    value: number;
    count?: number | null;
    long?: boolean;
  }>(),
  { count: null, long: false },
);

const full = computed(() => Math.round(props.value));
const stars = computed(
  () => "★".repeat(full.value) + "☆".repeat(5 - full.value),
);
</script>

<template>
  <div class="flex items-center gap-1 5 text-[.8rem] text-muted">
    <span
      class="text-[.85rem] tracking-[1px] text-[#f59e0b]"
      aria-hidden="true"
    >
      {{ stars }}
    </span>
    <span>
      <span class="sr-only">Rated</span>
      {{ value.toFixed(1) }}
      <template v-if="count !== null">
        {{ long ? `. ${count.toLocaleString("en-US")} reviews` : `(${count})` }}
      </template>
    </span>
  </div>
</template>
