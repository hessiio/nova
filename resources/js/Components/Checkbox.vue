<script setup lang="ts">
import { computed } from "vue";

const props = withDefaults(
  defineProps<{
    checked: unknown[] | boolean;
    value?: string | number | null;
  }>(),
  { value: null },
);

const emit = defineEmits<{
  "update:checked": [value: unknown[] | boolean];
}>();

const proxyChecked = computed({
  get() {
    return props.checked;
  },

  set(val) {
    emit("update:checked", val);
  },
});
</script>

<template>
  <input
    type="checkbox"
    :value="value"
    v-model="proxyChecked"
    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
  />
</template>
