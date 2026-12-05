/*
 * Shapes of the data the Laravel backend sends to Vue. They mirror the
 * Inertia shared props (HandleInertiaRequests), the API resources and the
 * Cart::summary() payload. Money is always integer cents.
 */
export type ToastType = "success" | "error";

export interface User {
  id: number;
  name: string;
  email: string;
  email_verified_at: string | null;
}

/** Props shared with every page by HandleInertiaRequests::share(). */
export interface SharedProps {
  auth: { user: User | null };
  navCategories: NavCategory[];
  store: {
    freeShippingThreshold: number;
    taxRate: number;
  };
  flash: {
    toast: string | null;
    toast_type: ToastType;
  };
}

export interface CategoryTile extends NavCategory {
  id: number;
  emoji: string;
  icons: string[];
  hue: number;
  products_count: number;
}

/** Category as shown in the header/footer navigation. */
export interface NavCategory {
  slug: string;
  name: string;
}

export interface Product {
  id: number;
  slug: string;
  name: string;
  description: string;
  features: string[];
  emoji: string;
  images: string[];
  hue: number;
  price_cents: number;
  compare_at_cents: number | null;
  rating: number;
  reviews_count: number;
  stock: number;
  in_stock: boolean;
  discount_percent: number | null;
  category: NavCategory;
}

export type ProductSort =
  | "featured"
  | "new"
  | "price-asc"
  | "price-desc"
  | "rating";

export interface ProductFilters {
  category: string;
  q: string;
  max: number;
  rating: boolean;
  sort: ProductSort;
}
