@extends('layouts.app')
@section('title', 'My Orders - ShopSphere')
@section('content')
<div class="ss-wrap">
    <h1 class="ss-h1">My Orders</h1>
    <p class="ss-sub">Track and manage your purchases.</p>

    @if($orders->isEmpty())
        <div class="ss-card ss-empty"><div class="ico">📦</div><h3>No orders yet</h3>
            <p style="margin:6px 0 18px">When you place an order it will show up here.</p>
            <a href="{{ route('products.index') }}" class="ss-btn">Browse products</a></div>
    @else
    <div class="ss-card ss-table-wrap">
        <table class="ss-table">
            <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td><strong>{{ $order->number }}</strong></td>
                    <td>{{ $order->created_at->format('M j, Y') }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td>Rs. {{ number_format($order->total, 2) }}</td>
                    <td><span class="ss-badge ss-b-{{ $order->status }}">{{ $order->status }}</span></td>
                    <td class="ss-right"><a class="ss-link" href="{{ route('orders.show', $order) }}">View</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
