<script setup lang="ts">
import SiteFooter from "@/Components/SiteFooter.vue";
import SiteHeader from "@/Components/SiteHeader.vue";
import ToastStack from "@/Components/ToastStack.vue";

import { useToasts } from "@/composables/useToasts";
import type { SharedProps } from "@/types";
import { router, usePage } from "@inertiajs/vue3";
import { onMounted, onUnmounted } from "vue";

const page = usePage();

const { push } = useToasts();

function handleFlash(flash: SharedProps["flash"] | undefined) {
  if (flash?.toast) push(flash.toast, flash.toast_type || "success");
}

let stopSuccess: (() => void) | undefined;
let stopError: (() => void) | undefined;

onMounted(() => {
  handleFlash(page.props.flash);

  stopSuccess = router.on("success", (event) => {
    handleFlash(event.detail.page.props.flash);
  });

  stopError = router.on("error", (event) => {
    if (event.detail.errors.cart) push(event.detail.errors.cart, "error");
  });
});

onUnmounted(() => {
  stopSuccess?.();
  stopError?.();
});
</script>

<template>
  <div>
    <a class="skip-link" href="#main">Skip to content</a>

    <SiteHeader />

    <main id="main" tabindex="-1">
      <slot />
    </main>

    <SiteFooter />

    <ToastStack />
  </div>
</template>
