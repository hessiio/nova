import "@inertiajs/core";
import type { route as ziggyRoute } from "ziggy-js";
import type { SharedProps } from "./index";

declare global {
  /** Defined by the `@routes` Blade directive in the root view. */
  var route: typeof ziggyRoute;
}

declare module "vue" {
  interface ComponentCustomProperties {
    route: typeof ziggyRoute;
  }
}

declare module "@inertiajs/core" {
  interface InertiaConfig {
    sharedPageProps: SharedProps;
  }
}
