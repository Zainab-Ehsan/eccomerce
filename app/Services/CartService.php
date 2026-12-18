<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. Stores only product ids and quantities;
 * prices and stock are always read fresh from the database.
 */
class CartService
{
    public const FREE_SHIPPING_THRESHOLD = 5000;

    public const SHIPPING_FEE = 250;

    public const MAX_PER_LINE = 20;

    private const CART_KEY = 'cart.items';

    private const COUPON_KEY = 'cart.coupon';

    /** @return Collection<int, object{product: Product, quantity: int, line_total: float}> */
    public function items(): Collection
    {
        $raw = session(self::CART_KEY, []);

        if (empty($raw)) {
            return collect();
        }

        $products = Product::with('inventory')
            ->active()
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(function ($qty, $id) use ($products) {
                $product = $products[$id];
                $requested = (int) $qty;
                $qty = max(1, min($requested, $product->stock() ?: 1, self::MAX_PER_LINE));

                return (object) [
                    'product' => $product,
                    'requested' => $requested,
                    'quantity' => $qty,
                    'line_total' => round((float) $product->price * $qty, 2),
                ];
            })
            ->values();
    }

    public function count(): int
    {
        return (int) array_sum(session(self::CART_KEY, []));
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = session(self::CART_KEY, []);
        $current = $cart[$product->id] ?? 0;
        $cart[$product->id] = min($current + $quantity, $product->stock(), self::MAX_PER_LINE);
        session([self::CART_KEY => $cart]);
    }

    public function update(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($product);

            return;
        }

        $cart = session(self::CART_KEY, []);
        $cart[$product->id] = min($quantity, $product->stock(), self::MAX_PER_LINE);
        session([self::CART_KEY => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = session(self::CART_KEY, []);
        unset($cart[$product->id]);
        session([self::CART_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget([self::CART_KEY, self::COUPON_KEY]);
    }

    public function subtotal(): float
    {
        return round($this->items()->sum('line_total'), 2);
    }

    public function applyCoupon(string $code): ?string
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();

        if (! $coupon) {
            return 'That coupon code is not valid.';
        }

        if ($error = $coupon->validationError($this->subtotal())) {
            return $error;
        }

        session([self::COUPON_KEY => $coupon->code]);

        return null;
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    /** The applied coupon, only if it is still valid for the current subtotal. */
    public function coupon(): ?Coupon
    {
        $code = session(self::COUPON_KEY);

        if (! $code) {
            return null;
        }

        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon || $coupon->validationError($this->subtotal())) {
            return null;
        }

        return $coupon;
    }

    public function discount(): float
    {
        $coupon = $this->coupon();

        return $coupon ? $coupon->discountFor($this->subtotal()) : 0.0;
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();

        if ($subtotal <= 0 || ($subtotal - $this->discount()) >= self::FREE_SHIPPING_THRESHOLD) {
            return 0.0;
        }

        return (float) self::SHIPPING_FEE;
    }

    public function total(): float
    {
        return round($this->subtotal() - $this->discount() + $this->shipping(), 2);
    }
}
