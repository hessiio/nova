import "../css/app.css";

import AppLayout from "@/Layouts/AppLayout.vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import { createApp, h, type Component, type DefineComponent } from "vue";
import { ZiggyVue } from "ziggy-js";

type PageModule = {
  default: DefineComponent & { layout?: Component };
};

const appName = import.meta.env.VITE_APP_NAME || "nova";

createInertiaApp({
  title: (title) =>
    title
      ? `${title} - ${appName}`
      : `${appName} - Everyday teck, beautifully made`,
  resolve: (name) =>
    resolvePageComponent<PageModule>(
      `./Pages/${name}.vue`,
      import.meta.glob<PageModule>("./Pages/**/*.vue"),
    ).then((module) => {
      module.default.layout ??= AppLayout;
      return module.default;
    }),
  setup({ el, App, props, plugin }) {
    return createApp({ render: () => h(App, props) })
      .use(plugin)
      .use(ZiggyVue)
      .mount(el);
  },
  progress: {
    color: "#4f46e5",
  },
});
