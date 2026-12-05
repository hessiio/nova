<script setup lang="ts">
import FallbackImage from "@/Components/FallbackImage.vue";
import Price from "@/Components/Price.vue";
import ProductCard from "@/Components/ProductCard.vue";
import Rating from "@/Components/Rating.vue";
import { formatMoney } from "@/lib/format";
import { useCart } from "@/composables/useCart";
import type { Product } from "@/types";
import { Head, Link, usePage } from "@inertiajs/vue3";
import { ref } from "vue";

defineProps<{
  product: Product;
  related: Product[];
}>();

const { store } = usePage().props;

const cart = useCart();

const quantity = ref(1);
</script>

<template>
  <Head :title="product.name">
    <meta
      head-key="description"
      name="description"
      :content="product.description"
    />
  </Head>

  <div class="wrap pb-20 pt-8">
    <nav
      class="mb-[26px] flex flex-wrap gap-2 text-[.84rem] text-muted"
      aria-label="Breadcrumb"
    >
      <Link :href="route('home')" class="hover:text-brand">Home</Link
      ><span aria-hidden="true">/</span>
      <Link :href="route('products.index')" class="hover:text-brand">Shop</Link
      ><span aria-hidden="true">/</span>
      <Link
        :href="route('products.index', { category: product.category.slug })"
        class="hover:text-brand"
      >
        {{ product.category.name }}
      </Link>
      <span aria-hidden="true">/</span>
      <span>{{ product.name }}</span>
    </nav>

    <div class="grid items-start gap-8 lg:grid-cols-[1.05fr_1fr] lg:gap-[52px]">
      <div
        class="tint relative grid aspect-square place-items-center overflow-hidden rounded-nova-lg border border-line"
        :style="{ '--h': product.hue }"
      >
        <span v-if="product.discount_percent" class="badge badge-sale"
          >−{{ product.discount_percent }}%</span
        >
        <FallbackImage
          :images="product.images"
          :alt="product.name"
          class="h-full w-full object-cover"
        >
          <span
            class="animate-float text-[6rem] drop-shadow-2xl sm:text-[9rem]"
            aria-hidden="true"
          >
            {{ product.emoji }}
          </span>
        </FallbackImage>
      </div>

      <div>
        <p
          class="text-[.72rem] font-bold uppercase tracking-[.08em] text-muted"
        >
          {{ product.category.name }}
        </p>
        <h1
          class="mb-2.5 mt-1.5"
          style="font-size: clamp(1.6rem, 3.2vw, 2.3rem)"
        >
          {{ product.name }}
        </h1>

        <Rating :value="product.rating" :count="product.reviews_count" long />

        <div class="my-[18px] flex flex-wrap items-center gap-3">
          <Price :product="product" size="lg" />
          <span
            v-if="product.compare_at_cents"
            class="rounded-full bg-danger px-2.5 py-1 text-[.72rem] font-bold text-white"
          >
            Save
            {{ formatMoney(product.compare_at_cents - product.price_cents) }}
          </span>
        </div>

        <p class="my-[18px] mb-6 text-[.98rem] text-muted">
          {{ product.description }}
        </p>

        <ul class="my-6 flex flex-col gap-2.5">
          <li
            v-for="feature in product.features"
            :key="feature"
            class="flex items-start gap-2.5 text-[.92rem]"
          >
            <span
              class="mt-0.5 grid h-5 w-5 flex-none place-items-center rounded-full bg-brand-soft text-[.7rem] font-extrabold text-brand"
              aria-hidden="true"
              >✓</span
            >
            <span>{{ feature }}</span>
          </li>
        </ul>

        <form
          class="mt-[26px] flex flex-wrap items-center gap-3"
          @submit.prevent="cart.add(product, quantity, { openDrawer: true })"
        >
          <div
            class="inline-flex h-12 items-center overflow-hidden rounded-full border border-line bg-surface"
          >
            <button
              type="button"
              class="grid h-full w-[42px] place-items-center text-[1.1rem] font-semibold text-muted transition hover:bg-soft hover:text-ink disabled:opacity-35"
              :disabled="quantity <= 1"
              aria-label="Decrease quantity"
              @click="quantity = Math.max(1, quantity - 1)"
            >
              −
            </button>
            <input
              v-model.number="quantity"
              type="number"
              min="1"
              :max="Math.max(product.stock, 1)"
              class="h-full w-11 border-0 bg-transparent p-0 text-center font-bold [appearance:textfield] focus:outline-none focus:ring-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
              aria-label="Quantity"
            />
            <button
              type="button"
              class="grid h-full w-[42px] place-items-center text-[1.1rem] font-semibold text-muted transition hover:bg-soft hover:text-ink disabled:opacity-35"
              :disabled="quantity >= product.stock"
              aria-label="Increase quantity"
              @click="quantity = Math.min(product.stock, quantity + 1)"
            >
              +
            </button>
          </div>

          <button
            type="submit"
            class="btn btn-primary btn-lg max-sm:flex-1"
            :disabled="!product.in_stock"
          >
            {{
              product.in_stock
                ? `Add to cart · ${formatMoney(product.price_cents)}`
                : "Sold out"
            }}
          </button>
        </form>

        <div
          class="mt-7 flex flex-wrap gap-6 border-t border-line pt-6 text-[.82rem] text-muted"
        >
          <div>
            <strong class="mb-0.5 block text-[.92rem] text-ink">
              {{
                product.in_stock ? `${product.stock} in stock` : "Out of stock"
              }}
            </strong>
            Ready to ship
          </div>
          <div>
            <strong class="mb-0.5 block text-[.92rem] text-ink"
              >Free shipping</strong
            >
            On orders over {{ formatMoney(store.freeShippingThreshold) }}
          </div>
          <div>
            <strong class="mb-0.5 block text-[.92rem] text-ink"
              >2-year warranty</strong
            >
            30-day free returns
          </div>
        </div>
      </div>
    </div>

    <section v-if="related.length" class="pt-16">
      <div class="mb-8">
        <h2 style="font-size: clamp(1.5rem, 3vw, 2.1rem)">
          You might also like
        </h2>
        <p class="mt-1.5 text-[.95rem] text-muted">
          More from the {{ product.category.name }} collection.
        </p>
      </div>

      <div class="grid-products">
        <ProductCard v-for="item in related" :key="item.id" :product="item" />
      </div>
    </section>
  </div>
</template>
