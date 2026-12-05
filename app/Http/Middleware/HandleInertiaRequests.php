<?php

namespace App\Http\Middleware;

use App\Support\Cart;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
  /**
   * The root template that is loaded on the first page visit.
   *
   * @var string
   */
  protected $rootView = 'app';

  /**
   * Determine the current asset version.
   */
  public function version(Request $request): ?string
  {
    return parent::version($request);
  }

  /**
   * Define the props that are shared by default.
   *
   * @return array<string, mixed>
   */
  public function share(Request $request): array
  {
    return [
      ...parent::share($request),
      'auth' => [
        'user' => $request->user(),
      ],
      // Categories for header navigation and footer links.
      'navCategories' => fn() => Category::query()
        ->orderBy('position')
        ->get(['slug', 'name']),
      'flash' => fn(): array => [
        'toast' => $request->session()->get('toast'),
        'toast_type' => $request->session()->get('toast_type', 'success')
      ],
      'store' => [
        'freeShippingThreshold' => (int) config('store.free_shipping_threshold'),
        'taxRate' => (float) config('store.tax_rate')
      ],
      'cart' => fn(): array => app(Cart::class)->summary()
    ];
  }
}
