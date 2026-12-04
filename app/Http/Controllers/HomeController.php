<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $featured = Product::query()
            ->with('category')
            ->featured()
            ->sortedBy(Product::SORT_FEATURED)
            ->limit(8)
            ->get();

        return Inertia::render('Home', [
            'categories' => Category::query()
                ->withCount('products')
                ->orderBy('position')
                ->get(['id', 'name', 'slug', 'emoji', 'icon_url', 'hue'])
                ->map(fn(Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'emoji' => $category->emoji,
                    'icons' => $category->icons,
                    'hue' => $category->hue,
                    'products_count' => $category->products_count
                ]),
            'featured' => ProductResource::collection($featured),
            'productCount' => Product::where('stock', '>', 0)->count()
        ]);
    }
}
