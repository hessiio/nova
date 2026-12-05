<script setup lang="ts">
import FallbackImage from "@/Components/FallbackImage.vue";
import Price from "@/Components/Price.vue";
import Rating from "@/Components/Rating.vue";
import type { Product } from "@/types";
import { useCart } from "@/composables/useCart";
import { Link } from "@inertiajs/vue3";

defineProps<{
  product: Product;
}>();

const cart = useCart();
</script>

<template>
  <article class="card">
    <div class="card-media tint" :style="{ '--h': product.hue }">
      <Link
        class="absolute inset-0 z-[1]"
        :href="route('products.show', product.slug)"
        :aria-label="`View ${product.name}`"
      />
      <FallbackImage
        :images="product.images"
        :alt="product.name"
        class="absolute inset-0 h-full w-full object-cover"
      >
        <span class="card-emoji" aria-hidden="true">
          {{ product.emoji }}
        </span>
      </FallbackImage>

      <span v-if="product.discount_percent" class="badge badge-sale">
        −{{ product.discount_percent }}%
      </span>

      <span v-if="!product.in_stock" class="badge badge-out"> Sold out </span>
    </div>

    <div
      class="flex flex-1 flex-col gap-1.5 px-4 pb-[18px] pt-4 max-sm:px-[13px] max-sm:pb-[15px] max-sm:pt-[13px]"
    >
      <p class="text-[.72rem] font-bold uppercase tracking-[.08em] text-muted">
        {{ product.category.name }}
      </p>

      <h3 class="text-[.98rem] font-semibold leading-snug max-sm:text-[.88rem]">
        <Link
          :href="route('products.show', product.slug)"
          class="hover:text-brand"
          >{{ product.name }}</Link
        >
      </h3>

      <Rating :value="product.rating" :count="product.reviews_count" />

      <div class="mt-auto flex items-center justify-between gap-2.5 pt-2.5">
        <Price :product="product" />

        <button
          type="button"
          class="btn btn-primary btn-sm"
          :disabled="!product.in_stock"
          @click="cart.add(product)"
        >
          {{ product.in_stock ? "Add" : "Sold out" }}
        </button>
      </div>
    </div>
  </article>
</template>
