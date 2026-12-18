@extends('layouts.app')
@section('title', 'Admin Dashboard - ShopSphere')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div><h1 class="ss-h1">Admin Dashboard</h1><p class="ss-sub" style="margin:0">Store overview.</p></div>
        <div class="ss-actions">
            <a class="ss-btn ss-btn-ghost" href="{{ route('admin.orders.index') }}">Orders</a>
            <a class="ss-btn ss-btn-ghost" href="{{ route('admin.products.index') }}">Products</a>
            <a class="ss-btn ss-btn-ghost" href="{{ route('admin.categories.index') }}">Categories</a>
            <a class="ss-btn ss-btn-ghost" href="{{ route('admin.coupons.index') }}">Coupons</a>
            <a class="ss-btn ss-btn-ghost" href="{{ route('admin.users.index') }}">Customers</a>
        </div>
    </div>

    <div class="ss-stats">
        <div class="ss-stat"><span>Total revenue</span><strong>Rs. {{ number_format($stats['revenue']) }}</strong></div>
        <div class="ss-stat"><span>Today's revenue</span><strong>Rs. {{ number_format($stats['today_revenue']) }}</strong></div>
        <div class="ss-stat"><span>Orders ({{ $stats['pending'] }} pending)</span><strong>{{ $stats['orders'] }}</strong></div>
        <div class="ss-stat"><span>Customers</span><strong>{{ $stats['users'] }}</strong></div>
        <div class="ss-stat"><span>Products</span><strong>{{ $stats['products'] }}</strong></div>
        <div class="ss-stat"><span>Categories</span><strong>{{ $stats['categories'] }}</strong></div>
    </div>

    <div class="ss-grid-2">
        <div class="ss-card">
            <h2>Recent orders</h2>
            @forelse($recentOrders as $order)
                <div class="ss-actions" style="justify-content:space-between;padding:8px 0;border-bottom:1px solid #f1f5f9">
                    <a class="ss-link" href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a>
                    <span>{{ $order->user->name }}</span>
                    <span>Rs. {{ number_format($order->total) }}</span>
                    <span class="ss-badge ss-b-{{ $order->status }}">{{ $order->status }}</span>
                </div>
            @empty
                <p class="ss-sub" style="margin:0">No orders yet.</p>
            @endforelse
        </div>

        <div class="ss-card">
            <h2>Low stock</h2>
            @forelse($lowStock as $inv)
                <div class="ss-actions" style="justify-content:space-between;padding:8px 0;border-bottom:1px solid #f1f5f9">
                    <a class="ss-link" href="{{ route('admin.products.edit', $inv->product_id) }}">{{ $inv->product->name }}</a>
                    <span class="ss-badge {{ $inv->quantity === 0 ? 'ss-b-cancelled' : 'ss-b-pending' }}">{{ $inv->quantity }} left</span>
                </div>
            @empty
                <p class="ss-sub" style="margin:0">All products are well stocked.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
