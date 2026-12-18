<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        return view('cart.index', ['cart' => $this->cart]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:'.CartService::MAX_PER_LINE]]);

        if ($product->stock() < 1) {
            return back()->with('error', 'Sorry, this product is out of stock.');
        }

        $this->cart->add($product, $data['quantity'] ?? 1);

        return back()->with('success', "\"{$product->name}\" added to your cart.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:'.CartService::MAX_PER_LINE]]);

        $this->cart->update($product, $data['quantity']);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        $this->cart->remove($product);

        return redirect()->route('cart.index')->with('success', 'Item removed from your cart.');
    }

    public function applyCoupon(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);

        $error = $this->cart->applyCoupon($data['code']);

        return redirect()->route('cart.index')->with($error ? 'error' : 'success', $error ?? 'Coupon applied.');
    }

    public function removeCoupon()
    {
        $this->cart->removeCoupon();

        return redirect()->route('cart.index')->with('success', 'Coupon removed.');
    }
}
