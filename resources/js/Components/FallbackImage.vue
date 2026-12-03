<script setup lang="ts">
import { ref, computed, watch } from "vue";

defineOptions({ inheritAttrs: false });

const props = defineProps<{
  images: string[];
  alt: string;
}>();

const failed = ref(0);

watch(
  () => props.images.join("|"),
  () => (failed.value = 0),
);

const src = computed(() => props.images[failed.value]);
</script>

<template>
  <img
    v-if="src"
    :key="src"
    v-bind="$attrs"
    :src="src"
    :alt="alt"
    loading="lazy"
    decoding="async"
    @error="failed++"
  />
  <slot v-else />
</template>
