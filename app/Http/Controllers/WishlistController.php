<?php

namespace App\Http\Controllers;

use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $items = auth()->user()->wishlistItems()
            ->with('product.category', 'product.inventory')
            ->whereHas('product', fn ($q) => $q->active())
            ->latest()->get();

        return view('account.wishlist', compact('items'));
    }

    public function toggle(Product $product)
    {
        $existing = auth()->user()->wishlistItems()->where('product_id', $product->id);

        if ($existing->exists()) {
            $existing->delete();

            return back()->with('success', 'Removed from your wishlist.');
        }

        auth()->user()->wishlistItems()->create(['product_id' => $product->id]);

        return back()->with('success', 'Saved to your wishlist.');
    }
}
