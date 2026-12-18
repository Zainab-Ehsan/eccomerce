@extends('layouts.app')
@section('title', 'Orders - Admin')
@section('content')
<div class="ss-wrap">
    <div class="ss-head">
        <div><h1 class="ss-h1">Orders</h1><p class="ss-sub" style="margin:0">{{ $orders->total() }} orders</p></div>
        <a class="ss-btn ss-btn-ghost" href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </div>

    <form method="GET" class="ss-actions" style="margin-bottom:16px">
        <label for="order-q" class="ss-sr">Order number or customer</label>
        <input id="order-q" class="ss-input" style="width:240px" type="search" name="q" value="{{ request('q') }}" placeholder="Order # or customer">
        <label for="order-status" class="ss-sr">Status</label>
        <select id="order-status" class="ss-input" style="width:180px" name="status">
            <option value="">All statuses</option>
            @foreach(\App\Models\Order::STATUSES as $s)<option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
        <button class="ss-btn ss-btn-dark" type="submit">Filter</button>
    </form>

    <div class="ss-card ss-table-wrap">
        <table class="ss-table">
            <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>{{ $order->number }}</strong></td>
                    <td>{{ $order->shipping_name }}<br><small class="ss-sub">{{ $order->user->email }}</small></td>
                    <td>{{ $order->created_at->format('M j, Y') }}</td>
                    <td>Rs. {{ number_format($order->total, 2) }}</td>
                    <td><span class="ss-badge ss-b-{{ $order->payment_status }}">{{ $order->payment_status }}</span></td>
                    <td><span class="ss-badge ss-b-{{ $order->status }}">{{ $order->status }}</span></td>
                    <td class="ss-right"><a class="ss-link" href="{{ route('admin.orders.show', $order) }}">Manage</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="ss-empty">No orders found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px">{{ $orders->links() }}</div>
</div>
@endsection
