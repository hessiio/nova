<script setup lang="ts">
import ProductCard from "@/Components/ProductCard.vue";
import type { Product, NavCategory } from "@/types";
import { Head } from "@inertiajs/vue3";

defineProps<{
  products: Product[];
  categories: NavCategory[];
}>();
</script>

<template>
  <Head title="Shop all products" />

  <div class="wrap">
    <div class="page-head">
      <h1>Shop all products</h1>
      <p>
        {{ products.length }} products across
        {{ categories.length }} collections.
      </p>
    </div>

    <div class="pb-20 pt-8">
      <div class="grid-products">
        <ProductCard
          v-for="product in products"
          :key="product.id"
          :product="product"
        />
      </div>
    </div>
  </div>
</template>
