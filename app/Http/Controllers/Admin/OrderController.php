<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = Order::with('user')->withCount('items')
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($request->query('q'), function ($q, $term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn ($w) => $w->where('number', 'like', $like)->orWhere('shipping_name', 'like', $like));
            })
            ->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, OrderService $orders)
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', Order::STATUSES)],
            'payment_status' => ['required', 'in:unpaid,paid'],
        ]);

        if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
            if (! $orders->cancel($order, force: true)) {
                return back()->with('error', 'A delivered order cannot be cancelled.');
            }
        } elseif ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            return back()->with('error', 'A cancelled order cannot be reopened. Ask the customer to place a new order.');
        } else {
            $order->status = $data['status'];
        }

        $order->payment_status = $data['payment_status'];
        $order->save();

        return back()->with('success', 'Order updated.');
    }
}
