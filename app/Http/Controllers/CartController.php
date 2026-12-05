<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add a product to the cart
     */
    public function store(Request $request, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:' . config('store.max_line_quantity')]
        ]);

        $product = Product::findOrFail($data['product_id']);

        if (! $product->in_stock) {
            return back()->with([
                'toast' => "{$product->name} is sold out",
                'toast_type' => 'error'
            ]);
        }

        $cart->add($product, (int) ($data['quantity'] ?? 1));

        return back()->with('toast', "{$product->name} added to cart");
    }

    /**
     * Set the quantity of a product already in the cart (0 removes it).
     */
    public function update(Request $request, Product $product, Cart $cart): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['integer', 'min:0', 'max:' . config('store.max_line_quantity')]
        ]);

        $cart->set($product, (int) $data['quantity']);

        return back();
    }

    /**
     * Remove a product from the cart.
     */
    public function destroy(Product $product, Cart $cart): RedirectResponse
    {
        $cart->remove($product);

        return back();
    }
}
