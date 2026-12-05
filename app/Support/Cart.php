<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * The shopper's cart, stored in the session as [product id => quantity] so it
 * works for guests and survives login.
 */

class Cart
{
  private const ITEMS_KEY = 'cart.items';

  /** @var Collection<int, CartLine>|null */
  private ?Collection $lines = null;

  public function __construct(private readonly PricingCalculator $pricing) {}

  public function lines(): Collection
  {
    return $this->lines ??= $this->loadLines();
  }

  public function count(): int
  {
    return (int) $this->lines()->sum('quantity');
  }

  public function isEmpty(): bool
  {
    return $this->lines()->isEmpty();
  }

  /** Subtotal in cents, before discounts, shipping and tax. */
  public function subtotal(): int
  {
    return (int) $this->lines()->sum(fn(CartLine $line): int => $line->total());
  }

  public function totals(): Totals
  {
    return $this->pricing->calculate($this->subtotal());
  }

  public function quantityOf(Product $product): int
  {
    return $this->items()[$product->getKey()] ?? 0;
  }

  public function add(Product $product, int $quantity = 1): int
  {
    return $this->set($product, $this->quantityOf($product) + $quantity);
  }

  public function set(Product $product, int $quantity): int
  {
    $quantity = max(0, min($quantity, $product->stock, (int) config('store.max_line_quantity')));

    $items = $this->items();

    if ($quantity === 0) {
      unset($items[$product->getKey()]);
    } else {
      $items[$product->getKey()] = $quantity;
    }

    $this->persist($items);

    return $quantity;
  }

  public function remove(Product $product): void
  {
    $this->set($product, 0);
  }

  public function clear(): void
  {
    session()->forget(self::ITEMS_KEY);
    $this->lines = null;
  }

  /** 
   * @return array<int, int> 
   */
  private function items(): array
  {
    return session()->get(self::ITEMS_KEY, []);
  }

  /**
   * @param array<int, int>
   */
  private function persist(array $items): void
  {
    session()->put(self::ITEMS_KEY, $items);
    $this->lines = null;
  }

  /**
   * @return Collection<int, CartLine>
   */
  private function loadLines(): Collection
  {
    $items = $this->items();

    if ($items === []) {
      return collect();
    }

    $products = Product::query()
      ->with('category')
      ->whereIn('id', array_keys($items))
      ->get()
      ->keyBy('id');

    return collect($items)
      ->map(fn(int $quantity, int $id): ?CartLine => $products->has($id) ? new CartLine($products->get($id), $quantity) : null)
      ->filter()
      ->values();
  }

  /**
   * Everything the cart drawer and checkout need, as plain data for Vue
   * (all money in cents).
   *
   * @return array<string, mixed>
   */
  public function summary(): array
  {
    $totals = $this->totals();

    return [
      'count' => $this->count(),
      'lines' => $this->lines()->map(fn(CartLine $line): array => [
        'id' => $line->product->id,
        'slug' => $line->product->slug,
        'name' => $line->product->name,
        'emoji' => $line->product->emoji,
        'images' => $line->product->images,
        'hue' => $line->product->hue,
        'category' => $line->product->category->name,
        'unit_price_cents' => $line->product->price_cents,
        'quantity' => $line->quantity,
        'stock' => $line->product->stock,
        'total_cents' => $line->total(),
      ])->all(),
      'totals' => [
        'subtotal' => $totals->subtotal,
        'discount' => $totals->discount,
        'shipping' => $totals->shipping,
        'tax' => $totals->tax,
        'total' => $totals->total,
        'free_shipping' => $totals->hasFreeShipping(),
      ]
    ];
  }
}
