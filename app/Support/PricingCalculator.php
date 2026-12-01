<?php

namespace App\Support;

/**
 * Pure pricing rules for the cart and checkout. It knows nothing about
 * Eloquent or the session, which keeps it trivial to unit test.
 *
 *  1. A percent coupon discounts the subtotal; a shipping coupon waives shipping.
 *  2. Shipping is free for an empty cart, when a shipping coupon is applied,
 *     or when the *discounted* subtotal reaches the free-shipping threshold.
 *  3. Tax is charged on the discounted subtotal.
 */
final class PricingCalculator
{
  public const COUPON_PERCENT = 'percent';

  public const COUPON_SHIPPING = 'shipping';

  public function __construct(
    private readonly int $freeShippingThreshold,
    private readonly int $shippingFee,
    private readonly float $taxRate,
  ) {}

  public static function fromConfig(): self
  {
    return new self(
      (int) config('store.free_shipping_threshold'),
      (int) config('store.shipping_fee'),
      (float) config('store.tax_rate'),
    );
  }

  public function calculate(int $subtotal, ?string $couponType = null, ?int $couponValue = null): Totals
  {
    $discount = 0;
    $freeShipping = false;

    if ($subtotal > 0) {
      if ($couponType === self::COUPON_PERCENT && $couponValue) {
        $discount = (int) round($subtotal * $couponValue / 100);
      } elseif ($couponType === self::COUPON_SHIPPING) {
        $freeShipping = true;
      }
    }

    $discounted = max(0, $subtotal - $discount);

    $shipping = ($subtotal === 0 || $freeShipping || $discounted >= $this->freeShippingThreshold)
      ? 0
      : $this->shippingFee;

    $tax = (int) round($discounted * $this->taxRate);

    return new Totals($subtotal, $discount, $shipping, $tax, $discounted + $shipping + $tax);
  }
}
