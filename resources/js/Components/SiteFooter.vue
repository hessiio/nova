<script setup lang="ts">
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
import { Link } from "@inertiajs/vue3";

const year = new Date().getFullYear();
</script>

<template>
  <footer class="mt-20 border-t border-line bg-soft pb-8 pt-14">
    <div class="wrap">
      <div class="max-w-[34ch]">
        <Link :href="route('home')" aria-label="Nova home">
          <ApplicationLogo />
        </Link>

        <p class="mt-3 text-sm text-muted">
          Thoughtfully designed tech for people who care about the details.
          Built to last, priced fairly.
        </p>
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
