<script setup lang="ts">
import FallbackImage from "@/Components/FallbackImage.vue";
import ProductCard from "@/Components/ProductCard.vue";
import { CategoryTile, Product } from "@/types";
import { Head, Link, usePage } from "@inertiajs/vue3";

defineProps<{
  featured: Product[];
  categories: CategoryTile[];
  productCount: number;
}>();

const threshold = usePage().props.store.freeShippingThreshold / 100;
const year = new Date().getFullYear();

const trust = [
  { icon: "🚚", title: "Free shipping", text: `On orders over $${threshold}` },
  { icon: "🛡️", title: "2-year warranty", text: "On every product we sell" },
  { icon: "↩️", title: "30-day returns", text: "No questions asked" },
  { icon: "🔒", title: "Secure checkout", text: "256-bit encrypted" },
];
</script>

<template>
  <Head>
    <meta
      head-key="description"
      name="description"
      content="Nova is a modern store for thoughtfully designed audio, wearables, home and workspace gear."
    />
  </Head>

  <!-- Hero -->
  <section class="hero">
    <div
      class="mx-auto grid max-w-container items-center gap-12 px-5 pb-16 pt-14 lg:grid-cols-[1.05fr_.95fr] lg:pb-[84px] lg:pt-[72px]"
    >
      <div>
        <p
          class="mb-[22px] inline-flex m items-center gap-2 rounded-full bg-brand-soft px-3.5 py-1.5 text-[.78rem] font-bold uppercase tracking-[.1em] text-brand"
        >
          ● New season · {{ year }} collection
        </p>
        <h1
          class="font-extrabold tracking-[-.035em]"
          style="font-size: clamp(2.3rem, 5vw, 3.9rem)"
        >
          Everyday tech, <span class="grad">beautifully</span> made.
        </h1>
        <p class="mt-5 max-w-[52ch] text-[1.1rem] text-muted">
          Thoughtfully designed audio, wearables and workspace gear — built to
          last, priced fairly, and delivered free over ${{ threshold }}.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <Link :href="route('products.index')" class="btn btn-primary btn-lg">
            Shop all products
          </Link>

          <Link
            v-if="categories.length"
            :href="
              route('products.index', {
                category: categories[categories.length - 1].slug,
              })
            "
            class="btn btn-ghost btn-lg"
          >
            Explore {{ categories[categories.length - 1].name.toLowerCase() }}
          </Link>
          <ul class="mt-11 flex flex-wrap gap-9 max-sm:gap-6">
            <li>
              <div class="text-2xl font-extrabold tracking-[-.03em]">
                {{ productCount }}
              </div>
              <div class="text-[.82rem] text-muted">Products in stock</div>
            </li>

            <li>
              <div class="text-2xl font-extrabold tracking-[-.03em]">4.7★</div>
              <div class="text-[.82rem] text-muted">Average rating</div>
            </li>

            <li>
              <div class="text-2xl font-extrabold tracking-[-.03em]">
                30-day
              </div>
              <div class="text-[.82rem] text-muted">Free returns</div>
            </li>
          </ul>
        </div>
      </div>
      <div
        class="relative grid h-[300px] place-items-center max-lg:order-first lg:h-[420px]"
        aria-hidden="true"
      >
        <div class="orb"></div>

        <div class="float-card left-[10%] top-[8%] -rotate-[8deg]">
          <img
            class="h-[80%] w-[80%]"
            src="/images/icons/headphones.svg"
            alt="Headphone"
          />
        </div>

        <div
          class="float-card right-[6%] top-[38%] rotate-[7deg] [animation-delay:1.4s]"
        >
          <img
            class="h-[80%] w-[80%]"
            src="/images/icons/watch.svg"
            alt="Watch"
          />
        </div>

        <div
          class="float-card bottom-[6%] left-[32%] -rotate-3 [animation-delay:2.6s]"
        >
          <img
            class="h-[80%] w-[80%]"
            src="/images/icons/speaker.svg"
            alt="Speaker"
          />
        </div>
      </div>
    </div>
  </section>

  <!-- Categories -->
  <section class="py-[52px] sm:py-[72px]">
    <div class="wrap">
      <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
          <h2 style="font-size: clamp(1.5rem, 3vw, 2.1rem)">
            Shop by category
          </h2>
          <p class="mt-1.5 text-[.95rem] text-muted">
            {{ categories.length }} collections, one consistent standard of
            quality.
          </p>
        </div>
        <Link :href="route('products.index')" class="btn btn-ghost btn-sm"
          >View all →</Link
        >
      </div>

      <div
        class="grid gap-4 [grid-template-columns:repeat(auto-fit,minmax(180px,1fr))]"
      >
        <Link
          v-for="category in categories"
          :key="category.id"
          :href="route('products.index', { category: category.slug })"
          class="tint cat-tile"
          :style="{ '--h': category.hue }"
        >
          <FallbackImage
            :images="category.icons"
            alt=""
            class="absolute right-4 top-4 h-20 w-20 object-cover"
          >
            <span
              class="absolute right-4 top-4 text-3xl opacity-90"
              aria-hidden="true"
              >{{ category.emoji }}</span
            >
          </FallbackImage>

          <span class="text-[1.02rem] font-bold">{{ category.name }}</span>

          <span class="text-[.82rem] text-muted"
            >{{ category.products_count }}
            {{ category.products_count === 1 ? "product" : "products" }}</span
          >
        </Link>
      </div>
    </div>
  </section>

  <!-- Featured -->
  <section class="pb-[52px] sm:pb-[72px]">
    <div class="wrap">
      <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
        <div>
          <h2 style="font-size: clamp(1.5rem, 3vw, 2.1rem)">
            Featured products
          </h2>

          <p class="mt-1.5 text-[.95rem] text-muted">
            Our best-loved pieces this season.
          </p>
        </div>

        <Link :href="route('products.index')" class="btn btn-ghost btn-sm">
          Shop all →
        </Link>
      </div>
      <div class="grid-products">
        <ProductCard
          v-for="product in featured"
          :key="product.id"
          :product="product"
        />
      </div>
    </div>
  </section>

  <!-- Promo -->
  <section class="pb-[52px] sm:pb-[72px]">
    <div class="wrap">
      <div class="promo">
        <div>
          <h2
            class="max-w-[22ch]"
            style="font-size: clamp(1.5rem, 3vw, 2.1rem)"
          >
            Get 20% off your first order over $100.
          </h2>

          <p class="mt-2.5 max-w-[46ch] opacity-90">
            Use code <strong>WELCOME20</strong> at checkout. Free shipping on
            every order over ${{ threshold }}, always.
          </p>
        </div>

        <Link :href="route('products.index')" class="btn btn-lg">
          Start shopping
        </Link>
      </div>
    </div>
  </section>

  <!-- Trust -->
  <section class="pb-[52px] sm:pb-[72px]">
    <div class="wrap">
      <div
        class="grid gap-5 [grid-template-columns:repeat(auto-fit,minmax(200px,1fr))]"
      >
        <div
          v-for="item in trust"
          :key="item.title"
          class="flex items-start gap-3.5 rounded-nova bg-soft p-5"
        >
          <span class="text-[1.4rem] leading-none" aria-hidden="true">
            {{ item.icon }}
          </span>

          <div>
            <h4 class="mb-0.5 text-[.92rem]">
              {{ item.title }}
            </h4>

            <p class="text-[.82rem] text-muted">
              {{ item.text }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
