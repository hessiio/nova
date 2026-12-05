<?php

namespace Tests\Unit;

use App\Support\PricingCalculator;
use PHPUnit\Framework\TestCase;

class PricingCalculatorTest extends TestCase
{
  private function calculator(): PricingCalculator
  {
    // $75 free-shipping threshold, $6.99 shipping, 8% tax.
    return new PricingCalculator(7500, 699, 0.08);
  }

  public function test_an_empty_cart_costs_nothing(): void
  {
    $totals = $this->calculator()->calculate(0);

    $this->assertSame(0, $totals->total);
    $this->assertSame(0, $totals->shipping);
    $this->assertTrue($totals->hasFreeShipping());
  }

  public function test_orders_below_the_threshold_pay_shipping_and_tax(): void
  {
    $totals = $this->calculator()->calculate(5000);

    $this->assertSame(5000, $totals->subtotal);
    $this->assertSame(0, $totals->discount);
    $this->assertSame(699, $totals->shipping);
    $this->assertSame(400, $totals->tax);
    $this->assertSame(6099, $totals->total);
  }

  public function test_shipping_is_free_exactly_at_the_threshold(): void
  {
    $this->assertSame(0, $this->calculator()->calculate(7500)->shipping);
    $this->assertSame(699, $this->calculator()->calculate(7499)->shipping);
  }

  public function test_a_percent_coupon_discounts_the_subtotal_before_tax(): void
  {
    $totals = $this->calculator()->calculate(14999, 'percent', 10);

    $this->assertSame(1500, $totals->discount);
    $this->assertSame(0, $totals->shipping);
    $this->assertSame(1080, $totals->tax);
    $this->assertSame(14579, $totals->total);
  }

  public function test_free_shipping_is_judged_after_the_discount(): void
  {
    // $80.00 qualifies for free shipping, but $72.00 after 10% off does not.
    $totals = $this->calculator()->calculate(8000, 'percent', 10);

    $this->assertSame(7200, 8000 - $totals->discount);
    $this->assertSame(699, $totals->shipping);
  }

  public function test_a_shipping_coupon_waives_shipping_only(): void
  {
    $totals = $this->calculator()->calculate(5000, 'shipping');

    $this->assertSame(0, $totals->discount);
    $this->assertSame(0, $totals->shipping);
    $this->assertSame(5400, $totals->total);
  }

  public function test_a_coupon_has_no_effect_on_an_empty_cart(): void
  {
    $totals = $this->calculator()->calculate(0, 'percent', 20);

    $this->assertSame(0, $totals->discount);
    $this->assertSame(0, $totals->total);
  }
}
