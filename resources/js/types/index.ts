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
  auth: { user: User };
  flash: {
    toast: string | null;
    toast_type: ToastType;
  };
}
