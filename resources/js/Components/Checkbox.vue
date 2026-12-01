<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        checked: unknown[] | boolean;
        value?: string | number | null;
    }>(),
    { value: null },
);

const emit = defineEmits<{
    'update:checked': [value: unknown[] | boolean];
}>();

const proxyChecked = computed({
    get() {
        return props.checked;
    },

    set(val) {
        emit('update:checked', val);
    },
});
</script>

<template>
    <input
        type="checkbox"
        :value="value"
        v-model="proxyChecked"
        class="rounded border-line text-brand focus:ring-brand"
    />
</template>
