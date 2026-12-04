<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public const MIN_PRICE = 20;

    public const MAX_PRICE = 250;

    /**
     * The shop: Filters live in query string.
     */
    public function index(Request $request): Response
    {
        $category = $request->string('category')->toString();
        $term = Str::limit($request->string('q')->trim()->toString(), 100, '');
        $max = min(self::MAX_PRICE, max(self::MIN_PRICE, $request->integer('max', self::MAX_PRICE)));
        $topRated = $request->boolean('rating');
        $sort = in_array($request->query('sort'), Product::SORTS, true) ? $request->query('sort') : Product::SORT_FEATURED;


        $products = Product::query()
            ->with('category')
            ->inCategory($category ?: null)
            ->search($term)
            ->maxPrice($max * 100)
            ->minRating($topRated ? 4.0 : null)
            ->sortedBy($sort)
            ->get();

        return Inertia::render('Products/Index', [
            'products' => ProductResource::collection($products),
            'total' => fn() => Product::count(),
            'categories' => fn()  => Category::query()->orderBy('position')->get(['slug', 'name']),
            'filters' => [
                'category' => $category,
                'q' => $term,
                'max' => $max,
                'rating' => $topRated,
                'sort' => $sort
            ],
            'priceRange' => [self::MIN_PRICE, self::MAX_PRICE]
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
