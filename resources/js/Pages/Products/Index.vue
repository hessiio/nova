<script setup lang="ts">
import ProductCard from "@/Components/ProductCard.vue";
import { formatMoney } from "@/lib/format";
import type {
  Product,
  NavCategory,
  ProductFilters,
  ProductSort,
} from "@/types";
import { Head, router } from "@inertiajs/vue3";
import { reactive, ref, watch } from "vue";

const props = defineProps<{
  products: Product[];
  total: number;
  categories: NavCategory[];
  filters: ProductFilters;
  priceRange: [min: number, max: number];
}>();

const sorts: { value: ProductSort; label: string }[] = [
  { value: "featured", label: "Featured" },
  { value: "new", label: "Newest" },
  { value: "price-asc", label: "Price: low to high" },
  { value: "price-desc", label: "Price: high to low" },
  { value: "rating", label: "Top rated" },
];

const form = reactive<ProductFilters>({ ...props.filters });
const maxDraft = ref(props.filters.max); // follows the slider live; `form.max` commits on release
const filtersOpen = ref(false);

/** Only non-default filters go into the URL, keeping links short. */
function toQuery(filters: ProductFilters) {
  const params: Record<string, string | number> = {};

  if (filters.q) params.q = filters.q;
  if (filters.category) params.category = filters.category;
  if (filters.max < props.priceRange[1]) params.max = filters.max;
  if (filters.rating) params.rating = 1;
  if (filters.sort !== "featured") params.sort = filters.sort;

  return params;
}

let lastSent = JSON.stringify(toQuery(props.filters));

function apply() {
  const params = toQuery(form);

  lastSent = JSON.stringify(params);

  router.get(route("products.index"), params, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
    only: ["products", "filters"],
  });
}

let searchTimer: ReturnType<typeof setTimeout>;

watch(
  () => form.q,
  () => {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(apply, 350);
  },
);

watch(() => [form.category, form.max, form.rating, form.sort], apply);

// Handles cases where the filters change outside the current form interaction.
watch(
  () => props.filters,
  (filters) => {
    if (JSON.stringify(toQuery(filters)) === lastSent) return;

    lastSent = JSON.stringify(toQuery(filters));

    Object.assign(form, filters);

    maxDraft.value = filters.max;
  },
);

function clearFilters() {
  Object.assign(form, {
    q: "",
    category: "",
    max: props.priceRange[1],
    rating: false,
    sort: "featured",
  });

  maxDraft.value = props.priceRange[1];
}
</script>

<template>
  <Head title="Shop all products" />

  <div class="wrap">
    <div class="page-head">
      <h1>Shop all products</h1>
      <p>{{ total }} products across {{ categories.length }} collections.</p>
    </div>

    <div
      class="grid items-start gap-5 pb-20 pt-8 min-[900px]:grid-cols-[264px_1fr] min-[900px]:gap-9"
    >
      <aside
        class="filters"
        :class="{ 'max-[900px]:hidden': !filtersOpen }"
        aria-label="Product filters"
      >
        <div>
          <h3 class="filter-title">Search</h3>
          <input
            v-model="form.q"
            class="input"
            type="search"
            placeholder="Search products…"
            aria-label="Search products"
          />
        </div>

        <div>
          <h3 class="filter-title">Category</h3>
          <div class="flex flex-wrap gap-2">
            <button
              type="button"
              class="pill"
              :class="{ active: !form.category }"
              @click="form.category = ''"
            >
              All
            </button>
            <button
              v-for="category in categories"
              :key="category.slug"
              type="button"
              class="pill"
              :class="{ active: form.category === category.slug }"
              @click="form.category = category.slug"
            >
              {{ category.name }}
            </button>
          </div>
        </div>

        <div>
          <h3 class="filter-title">Max price</h3>
          <div class="mb-2 flex justify-between text-[.82rem] text-muted">
            <span>$0</span>
            <output>{{
              formatMoney(maxDraft * 100).replace(".00", "")
            }}</output>
          </div>
          <input
            v-model.number="maxDraft"
            type="range"
            :min="priceRange[0]"
            :max="priceRange[1]"
            step="10"
            class="h-[22px] w-full cursor-pointer accent-brand"
            aria-label="Maximum price"
            @change="form.max = maxDraft"
          />
        </div>

        <div>
          <h3 class="filter-title">Rating</h3>
          <label
            class="flex cursor-pointer select-none items-center gap-2.5 text-[.9rem]"
          >
            <input
              v-model="form.rating"
              type="checkbox"
              class="h-[17px] w-[17px] cursor-pointer rounded accent-brand"
            />
            <span>4★ &amp; up</span>
          </label>
        </div>

        <button
          type="button"
          class="btn btn-ghost btn-block"
          @click="clearFilters"
        >
          Clear all filters
        </button>
      </aside>

      <div>
        <div
          class="mb-[22px] flex flex-wrap items-center justify-between gap-3.5"
        >
          <button
            type="button"
            class="btn btn-ghost btn-sm min-[900px]:hidden"
            :aria-expanded="filtersOpen"
            @click="filtersOpen = !filtersOpen"
          >
            Filters
          </button>

          <p class="text-[.9rem] text-muted">
            <strong class="text-ink">{{ products.length }}</strong>
            {{ products.length === 1 ? "product" : "products" }}
          </p>

          <label class="sr-only" for="sort">Sort products</label>
          <select id="sort" v-model="form.sort" class="select">
            <option v-for="sort in sorts" :key="sort.value" :value="sort.value">
              {{ sort.label }}
            </option>
          </select>
        </div>

        <div v-if="!products.length" class="empty-state">
          <span class="ico" aria-hidden="true">🔍</span>
          <h3>No products match your filters</h3>
          <p>Try widening your price range or clearing the search.</p>
          <button type="button" class="btn btn-ghost" @click="clearFilters">
            Clear filters
          </button>
        </div>

        <div v-else class="grid-products">
          <ProductCard
            v-for="product in products"
            :key="product.id"
            :product="product"
          />
        </div>
      </div>
    </div>
  </div>
</template>
