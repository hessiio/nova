<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
  public function test_it_formats_cents_as_dollars(): void
  {
    $this->assertSame('$0.00', Money::format(0));
    $this->assertSame('$0.99', Money::format(99));
    $this->assertSame('$149.99', Money::format(14999));
  }

  public function test_it_groups_thousands(): void
  {
    $this->assertSame('$1,234.50', Money::format(123450));
  }

  public function test_it_formats_negative_amounts(): void
  {
    $this->assertSame('-$5.00', Money::format(-500));
  }
}
