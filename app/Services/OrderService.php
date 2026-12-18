<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private CartService $cart) {}

    /**
     * Turn the current cart into an order. Stock is locked and re-checked
     * inside a transaction so two buyers can never oversell an item.
     *
     * @param  array<string, mixed>  $shipping
     */
    public function placeFromCart(User $user, array $shipping, string $paymentMethod): Order
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
        }

        return DB::transaction(function () use ($user, $shipping, $paymentMethod, $items) {
            foreach ($items as $line) {
                $inventory = Inventory::where('product_id', $line->product->id)
                    ->lockForUpdate()
                    ->first();

                if (! $inventory || $inventory->quantity < max($line->quantity, $line->requested)) {
                    throw ValidationException::withMessages([
                        'cart' => 'Sorry, only '.($inventory?->quantity ?? 0)." of \"{$line->product->name}\" left in stock.",
                    ]);
                }
            }

            $coupon = $this->cart->coupon();

            $order = Order::create($shipping + [
                'number' => Order::generateNumber(),
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_method' => $paymentMethod,
                'payment_status' => 'unpaid',
                'subtotal' => $this->cart->subtotal(),
                'discount' => $this->cart->discount(),
                'shipping' => $this->cart->shipping(),
                'total' => $this->cart->total(),
                'coupon_code' => $coupon?->code,
            ]);

            foreach ($items as $line) {
                $order->items()->create([
                    'product_id' => $line->product->id,
                    'name' => $line->product->name,
                    'price' => $line->product->price,
                    'quantity' => $line->quantity,
                ]);

                Inventory::where('product_id', $line->product->id)
                    ->decrement('quantity', $line->quantity);
            }

            $coupon?->increment('used_count');

            $this->cart->clear();

            return $order;
        });
    }

    /**
     * Cancel an order and return its items to stock.
     * Customers may cancel pending/processing orders; staff ($force) may also
     * cancel shipped ones. Delivered and already-cancelled orders never can be.
     */
    public function cancel(Order $order, bool $force = false): bool
    {
        $allowed = $force
            ? ! in_array($order->status, ['cancelled', 'delivered'], true)
            : $order->isCancellable();

        if (! $allowed) {
            return false;
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Inventory::where('product_id', $item->product_id)
                        ->increment('quantity', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return true;
    }
}
