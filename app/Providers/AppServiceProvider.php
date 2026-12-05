<?php

namespace App\Providers;

use App\Support\Cart;
use App\Support\PricingCalculator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        app()->singleton(PricingCalculator::class, fn(): PricingCalculator => PricingCalculator::fromConfig());

        // One Cart per request
        app()->scoped(Cart::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        JsonResource::withoutWrapping();
    }
}
