@extends('layouts.app')

@section('title', 'Your Cart - ShopSphere')

@section('content')
@php
    $items = $cart->items();
    $subtotal = $cart->subtotal();
    $threshold = \App\Services\CartService::FREE_SHIPPING_THRESHOLD;
@endphp
<div class="ss-wrap">
    <h1 class="ss-h1">Shopping Cart</h1>
    <p class="ss-sub">{{ $cart->count() }} {{ Str::plural('item', $cart->count()) }}</p>

    @if($items->isEmpty())
        <div class="ss-card ss-empty">
            <div class="ico">🛒</div>
            <h3>Your cart is empty</h3>
            <p style="margin:6px 0 18px">Looks like you haven't added anything yet.</p>
            <a href="{{ route('products.index') }}" class="ss-btn">Start shopping</a>
        </div>
    @else
    <div class="ss-grid-3">

        <div class="ss-card">
            @foreach($items as $line)
                <div class="ss-line">
                    <a href="{{ route('products.show', $line->product) }}" class="ss-thumb">
                        @if($line->product->image)<img src="{{ $line->product->image }}" alt="">@else 🛍️ @endif
                    </a>
                    <div>
                        <a href="{{ route('products.show', $line->product) }}" class="ss-pname">{{ $line->product->name }}</a>
                        <div class="ss-sub" style="margin:2px 0 8px">Rs. {{ number_format($line->product->price, 2) }} each · {{ $line->product->stock() }} in stock</div>
                        <div class="ss-actions">
                            <form action="{{ route('cart.update', $line->product) }}" method="POST" class="ss-qty">
                                @csrf @method('PATCH')
                                <input class="ss-input" style="width:72px;padding:7px 9px" type="number" name="quantity" value="{{ $line->quantity }}" min="0" max="{{ min($line->product->stock(), \App\Services\CartService::MAX_PER_LINE) }}" aria-label="Quantity for {{ $line->product->name }}">
                                <button class="ss-btn ss-btn-ghost ss-btn-sm" type="submit">Update</button>
                            </form>
                            <form action="{{ route('cart.remove', $line->product) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="ss-btn ss-btn-danger ss-btn-sm" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                    <strong>Rs. {{ number_format($line->line_total, 2) }}</strong>
                </div>
            @endforeach
        </div>

        <div>
            <div class="ss-card ss-sum">
                <h2>Order summary</h2>

                <div><span>Subtotal</span><span>Rs. {{ number_format($subtotal, 2) }}</span></div>
                @if($cart->discount() > 0)
                    <div class="disc"><span>Discount ({{ $cart->coupon()->code }})</span><span>− Rs. {{ number_format($cart->discount(), 2) }}</span></div>
                @endif
                <div><span>Shipping</span><span>{{ $cart->shipping() > 0 ? 'Rs. ' . number_format($cart->shipping(), 2) : 'Free' }}</span></div>
                <div class="total"><span>Total</span><span>Rs. {{ number_format($cart->total(), 2) }}</span></div>

                @if($cart->shipping() > 0)
                    @php $remaining = $threshold - ($subtotal - $cart->discount()); @endphp
                    <div class="ss-progress"><i style="width:{{ min(100, max(0, ($subtotal - $cart->discount()) / $threshold * 100)) }}%"></i></div>
                    <small class="ss-sub">Add Rs. {{ number_format($remaining) }} more for free shipping.</small>
                @endif

                <a href="{{ route('checkout.show') }}" class="ss-btn ss-btn-block" style="margin-top:16px">Proceed to checkout</a>
            </div>

            <div class="ss-card">
                <h2>Have a coupon?</h2>
                @if($cart->coupon())
                    <form action="{{ route('cart.coupon.remove') }}" method="POST" class="ss-actions">
                        @csrf @method('DELETE')
                        <span class="ss-badge ss-b-paid">{{ $cart->coupon()->code }} applied</span>
                        <button class="ss-btn ss-btn-ghost ss-btn-sm" type="submit">Remove</button>
                    </form>
                @else
                    <form action="{{ route('cart.coupon.apply') }}" method="POST" class="ss-qty">
                        @csrf
                        <label for="coupon-code" class="ss-sr">Coupon code</label>
                        <input id="coupon-code" class="ss-input" type="text" name="code" placeholder="Enter code" style="width:auto;flex:1" required>
                        <button class="ss-btn ss-btn-dark" type="submit">Apply</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
