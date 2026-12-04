<script setup lang="ts">
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import { useTheme } from "@/composables/useTheme";
import { Link, router, usePage } from "@inertiajs/vue3";
import { computed, onMounted, onUnmounted, ref } from "vue";

const page = usePage();
const { theme, toggle } = useTheme();
const menu = ref(false);

const user = computed(() => page.props.auth.user);
const activeCategory = computed(() =>
  new URLSearchParams(page.url.split("?")[1] ?? "").get("category"),
);
const onShop = computed(
  () => page.url.split("?")[0] === new URL(route("products.index")).pathname,
);
const links = computed(() => [
  { label: "Home", href: route("home"), active: route().current("home") },
  {
    label: "Shop",
    href: route("products.index"),
    active: route().current("products.*") && !activeCategory.value,
  },
  ...page.props.navCategories.slice(0, 2).map((category) => ({
    label: category.name,
    href: route("products.index", { category: category.slug }),
    active: onShop.value && activeCategory.value === category.slug,
  })),
]);

const search = ref(
  new URLSearchParams(page.url.split("?")[1] ?? "").get("q") ?? "",
);

function submitSearch() {
  router.get(route("products.index"), search.value ? { q: search.value } : {});
}

const closeOnEscape = (event: KeyboardEvent) => {
  if (event.key === "Escape") menu.value = false;
};

onMounted(() => document.addEventListener("keydown", closeOnEscape));
onUnmounted(() => document.removeEventListener("keydown", closeOnEscape));
</script>

<template>
  <header class="site-header">
    <div class="mx-auto flex h-header max-w-container items-center gap-4 px-5">
      <Link :href="route('home')" aria-label="Nova home">
        <ApplicationLogo />
      </Link>

      <nav class="ml-3 hidden gap-1 min-[900px]:flex" aria-label="Primary">
        <Link
          v-for="link in links"
          :key="link.label"
          :href="link.href"
          class="nav-link"
          :class="{ active: link.active }"
          :aria-current="link.active ? 'page' : undefined"
        >
          {{ link.label }}
        </Link>
      </nav>

      <div class="ml-auto flex items-center gap-1">
        <form
          role="search"
          class="mr-1 hidden h-[42px] w-[250px] items-center gap-2 rounded-full border border-transparent bg-soft pl-3.5 pr-2 transition focus-within:border-brand focus-within:bg-surface min-[900px]:flex"
          @submit.prevent="submitSearch"
        >
          <svg
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            class="flex-none text-muted"
            aria-hidden="true"
          >
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-3.5-3.5" />
          </svg>
          <input
            v-model="search"
            type="search"
            placeholder="Search products…"
            aria-label="Search products"
            class="w-full border-0 bg-transparent p-0 text-[.9rem] placeholder:text-muted focus:outline-none focus:ring-0"
          />
        </form>
        <button
          type="button"
          class="icon-btn"
          aria-label="Toggle dark mode"
          title="Toggle theme"
          @click="toggle"
        >
          <svg
            v-if="theme === 'light'"
            width="19"
            height="19"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
          </svg>
          <svg
            v-else
            width="19"
            height="19"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            aria-hidden="true"
          >
            <circle cx="12" cy="12" r="4" />
            <path
              d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"
            />
          </svg>
        </button>

        <Dropdown v-if="user" align="right" width="48">
          <template #trigger>
            <button type="button" class="icon-btn" aria-label="Account menu">
              <span
                class="grid h-8 w-8 place-items-center rounded-full bg-brand-soft text-sm font-bold text-brand"
              >
                {{ user.name.charAt(0).toUpperCase() }}
              </span>
            </button>
          </template>

          <template #content>
            <div
              class="truncate border-b border-line px-4 py-2 text-xs text-muted"
            >
              {{ user.email }}
            </div>

            <DropdownLink :href="route('dashboard')"> Dashboard </DropdownLink>

            <DropdownLink :href="route('profile.edit')"> Profile </DropdownLink>

            <DropdownLink :href="route('logout')" method="post" as="button">
              Log out
            </DropdownLink>
          </template>
        </Dropdown>

        <template v-else>
          <Link :href="route('login')" class="btn btn-ghost btn-sm ml-1"
            >Log in
          </Link>
          <Link
            :href="route('register')"
            class="btn btn-primary btn-sm ml-1 hidden sm:inline-flex"
          >
            Sign up
          </Link>
        </template>

        <button
          type="button"
          class="icon-btn min-[900px]:hidden"
          :aria-expanded="menu"
          aria-label="Open menu"
          @click="menu = !menu"
        >
          <svg
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            aria-hidden="true"
          >
            <path d="M3 6h18M3 12h18M3 18h18" />
          </svg>
        </button>
      </div>
    </div>

    <nav
      v-show="menu"
      class="absolute inset-x-0 top-header flex flex-col gap-1 border-b border-line bg-surface px-5 py-3 shadow-nova-md min-[900px]:hidden"
    >
      <Link
        v-for="link in links"
        :key="link.label"
        :href="link.href"
        class="nav-link"
        :class="{ active: link.active }"
        @click="menu = false"
        >{{ link.label }}</Link
      >
    </nav>
  </header>
</template>
