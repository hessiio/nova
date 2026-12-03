<script setup lang="ts">
import { formatMoney } from "@/lib/format";
import type { Product } from "@/types";

withDefaults(
  defineProps<{
    product: Pick<Product, "price_cents" | "compare_at_cents">;
    size?: "md" | "lg";
  }>(),
  { size: "md" },
);
</script>

<template>
  <div class="flex items-baseline gap-2">
    <span
      class="font-bold tracking-[-.02em]"
      :class="size === 'lg' ? 'text-[1.9rem]' : 'text-[1.05rem]'"
    >
      {{ formatMoney(product.price_cents) }}
    </span>
    <s
      v-if="product.compare_at_cents"
      class="text-muted"
      :class="size === 'lg' ? 'text-base' : 'text-[.82rem]'"
    >
      {{ formatMoney(product.compare_at_cents) }}
    </s>
  </div>
</template>
