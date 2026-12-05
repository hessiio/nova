import type { CartLine, Product } from "@/types";
import { router } from "@inertiajs/vue3";
import { ref } from "vue";

const open = ref(false);

const visit = {
  preserveScroll: true,
  preserveState: true,
};

export function useCart() {
  return {
    open,
    show: () => (open.value = true),
    hide: () => (open.value = false),

    add: (
      product: Pick<Product, "id">,
      quantity?: number,
      { openDrawer = false }: { openDrawer?: boolean } = {},
    ) => {
      router.post(
        route("cart.store"),
        { product_id: product.id, quantity },
        {
          ...visit,
          onSuccess: () => {
            if (openDrawer) open.value = true;
          },
        },
      );
    },

    setQuantity: (line: Pick<CartLine, "slug">, quantity: number) => {
      router.patch(route("cart.update", line.slug), { quantity }, visit);
    },

    remove: (line: Pick<CartLine, "slug">) => {
      router.delete(route("cart.destroy", line.slug), visit);
    },
  };
}
