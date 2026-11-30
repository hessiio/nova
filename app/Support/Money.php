<?php

namespace App\Support;

final class Money
{

  /**
   * Format integer cents as US-dollar string, e.g. 14999 => "$149.99".
   */
  public static function format(int $cents): string
  {
    $sign = $cents < 0 ? '-' : '';

    return $sign . '$' . number_format(abs($cents) / 100, 2);
  }
}
