<?php

namespace App\Support;

use App\Models\Product;

final readonly class CartLine
{

  public function __construct(
    public Product $product,
    public int $quantity
  ) {}

  public function total(): int
  {
    return $this->product->price_cents * $this->quantity;
  }
}
