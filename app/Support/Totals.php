<?php

namespace App\Support;

final readonly class Totals
{

  public function __construct(public int $subtotal, public int $discount, public int $shipping, public int $tax, public int $total) {}

  public function hasFreeShipping(): bool
  {
    return $this->shipping === 0;
  }
}
