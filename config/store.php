<?php

return [
  /*
  |--------------------------------------------------------------------------
  | Pricing rules
  |--------------------------------------------------------------------------
  |
  | All amounts are integer cents. Orders whose discounted subtotal reaches
  | the free-shipping threshold ship for free; everything else pays the flat
  | shipping fee. The tax rate is applied to the discounted subtotal.
  |
  */

  'free_shipping_threshold' => 7500,

  'shipping_fee' => 699,

  'tax_rate' => 0.08,

  /*
  |--------------------------------------------------------------------------
  | Cart
  |--------------------------------------------------------------------------
  */

  'max_line_quantity' => 99,

  /*
  |--------------------------------------------------------------------------
  | Countries we ship to
  |--------------------------------------------------------------------------
  */

  'countries' => [
    'United States',
    'Canada',
    'United Kingdom',
    'Germany',
    'Australia',
    'Japan'
  ]
];
