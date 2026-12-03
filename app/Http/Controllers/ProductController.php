<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * The shop: every product in the catalog.
     */
    public function index(): Response
    {
        $products = Product::query()->with('category')->sortedBy(Product::SORT_FEATURED)->get();

        return Inertia::render('Products/Index', [
            'products' => ProductResource::collection($products),
            'categories' => Category::query()->orderBy('position')->get(['slug', 'name'])
        ]);
    }

    /**
     * A single product page with related items from the same category.
     */
    public function show(Product $product): Response
    {
        $product->load('category');

        $related = Product::query()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->limit(4)
            ->get();

        return Inertia::render('Products/Show', [
            'product' => ProductResource::make($product),
            'related' => ProductResource::collection($related)
        ]);
    }
}
