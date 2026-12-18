<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->withCount('items')->latest()->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        $order->load('items.product');

        return view('account.orders.show', compact('order'));
    }

    public function cancel(Order $order, OrderService $orders)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        if (! $order->isCancellable()) {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        $orders->cancel($order);

        return back()->with('success', 'Your order has been cancelled.');
    }
}
