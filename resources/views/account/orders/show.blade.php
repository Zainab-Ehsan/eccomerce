@extends('layouts.app')
@section('title', 'Order ' . $order->number . ' - ShopSphere')
@section('content')
<div class="ss-wrap ss-narrow">
    <div class="ss-head">
        <div>
            <h1 class="ss-h1">Order {{ $order->number }}</h1>
            <p class="ss-sub" style="margin:0">Placed {{ $order->created_at->format('M j, Y \a\t g:i A') }}</p>
        </div>
        <div class="ss-actions">
            <span class="ss-badge ss-b-{{ $order->status }}">{{ $order->status }}</span>
            <span class="ss-badge ss-b-{{ $order->payment_status }}">{{ $order->payment_status }}</span>
        </div>
    </div>

    @include('partials.order-details', ['order' => $order])

    <div class="ss-actions" style="margin-top:20px">
        <a href="{{ route('orders.index') }}" class="ss-btn ss-btn-ghost">← All orders</a>
        @if($order->isCancellable())
            <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                @csrf
                <button class="ss-btn ss-btn-danger" type="submit">Cancel order</button>
            </form>
        @endif
    </div>
</div>
@endsection
