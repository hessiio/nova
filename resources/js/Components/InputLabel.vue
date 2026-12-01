<script setup lang="ts">
defineProps<{
    value?: string;
}>();
</script>

<template>
    <label class="mb-1.5 block text-[.84rem] font-semibold text-ink">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
