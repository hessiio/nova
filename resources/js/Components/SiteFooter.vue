<script setup lang="ts">
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import { Link, usePage } from "@inertiajs/vue3";

const { navCategories } = usePage().props;

const year = new Date().getFullYear();

const support = ["Shipping & returns", "Warranty", "Contact us", "FAQ"];
const company = ["About", "Sustainability", "Careers", "Privacy"];
</script>

<template>
  <footer class="mt-20 border-t border-line bg-soft pb-8 pt-14">
    <div class="wrap">
      <div
        class="grid grid-cols-2 gap-7 sm:gap-10 lg:grid-cols-[1.6fr_repeat(3,1fr)]"
      >
        <div class="col-span-2 max-w-[34ch] lg:col-span-1">
          <Link :href="route('home')" aria-label="Nova home"
            ><ApplicationLogo
          /></Link>
          <p class="mt-3 text-sm text-muted">
            Thoughtfully designed tech for people who care about the details.
            Built to last, priced fairly.
          </p>
        </div>

        <div>
          <h4
            class="mb-3.5 text-[.78rem] uppercase tracking-[.09em] text-muted"
          >
            Shop
          </h4>
          <ul class="space-y-2 text-sm text-muted">
            <li>
              <Link
                class="transition hover:text-ink"
                :href="route('products.index')"
                >All products</Link
              >
            </li>
            <li v-for="category in navCategories" :key="category.slug">
              <Link
                class="transition hover:text-ink"
                :href="route('products.index', { category: category.slug })"
                >{{ category.name }}</Link
              >
            </li>
          </ul>
        </div>

        <div>
          <h4
            class="mb-3.5 text-[.78rem] uppercase tracking-[.09em] text-muted"
          >
            Support
          </h4>
          <ul class="space-y-2 text-sm text-muted">
            <li v-for="label in support" :key="label">
              <Link class="transition hover:text-ink" :href="route('home')">{{
                label
              }}</Link>
            </li>
          </ul>
        </div>

        <div>
          <h4
            class="mb-3.5 text-[.78rem] uppercase tracking-[.09em] text-muted"
          >
            Company
          </h4>
          <ul class="space-y-2 text-sm text-muted">
            <li v-for="label in company" :key="label">
              <Link class="transition hover:text-ink" :href="route('home')">{{
                label
              }}</Link>
            </li>
          </ul>
        </div>
      </div>

      <div
        class="mt-11 flex flex-wrap justify-between gap-4 border-t border-line pt-6 text-[.82rem] text-muted"
      >
        <span>&copy; {{ year }} Nova Commerce. All rights reserved.</span>
        <span>Demo store — no real payments are processed.</span>
      </div>
    </div>
  </footer>
</template>
