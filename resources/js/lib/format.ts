const usd = new Intl.NumberFormat("en-US", {
  style: "currency",
  currency: "USD",
});

/** Format integer cents as US dollars, e.g. 14999 => "$149.99". */
export function formatMoney(cents: number): string {
  return usd.format(cents / 100);
}
