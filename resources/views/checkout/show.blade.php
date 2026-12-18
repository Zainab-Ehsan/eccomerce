@extends('layouts.app')

@section('title', 'Checkout - ShopSphere')

@section('content')
<div class="ss-wrap">
    <h1 class="ss-h1">Checkout</h1>
    <p class="ss-sub">Enter your delivery details to place your order.</p>

    <form action="{{ route('checkout.store') }}" method="POST" class="ss-grid-3">
        @csrf

        <div>
            <div class="ss-card">
                <h2>Delivery details</h2>
                <div class="ss-row">
                    <div class="ss-field">
                        <label for="shipping_name">Full name *</label>
                        <input id="shipping_name" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required>
                    </div>
                    <div class="ss-field">
                        <label for="shipping_phone">Phone *</label>
                        <input id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone') }}" placeholder="03XX-XXXXXXX" required>
                    </div>
                </div>
                <div class="ss-field">
                    <label for="shipping_email">Email *</label>
                    <input id="shipping_email" type="email" name="shipping_email" value="{{ old('shipping_email', $user->email) }}" required>
                </div>
                <div class="ss-field">
                    <label for="shipping_address">Street address *</label>
                    <input id="shipping_address" name="shipping_address" value="{{ old('shipping_address') }}" required>
                </div>
                <div class="ss-row">
                    <div class="ss-field">
                        <label for="shipping_city">City *</label>
                        <input id="shipping_city" name="shipping_city" value="{{ old('shipping_city') }}" required>
                    </div>
                    <div class="ss-field">
                        <label for="shipping_postal_code">Postal code</label>
                        <input id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}">
                    </div>
                </div>
                <div class="ss-field">
                    <label for="notes">Order notes</label>
                    <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="ss-card">
                <h2>Payment method</h2>
                <label class="ss-check"><input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')> Cash on delivery</label>
                <label class="ss-check"><input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')> Bank transfer (details sent after you order)</label>
            </div>
        </div>

        <div class="ss-card ss-sum">
            <h2>Your order</h2>
            @foreach($cart->items() as $line)
                <div><span>{{ $line->product->name }} × {{ $line->quantity }}</span><span>Rs. {{ number_format($line->line_total, 2) }}</span></div>
            @endforeach
            <div style="border-top:1px solid var(--ss-line);margin-top:8px"><span>Subtotal</span><span>Rs. {{ number_format($cart->subtotal(), 2) }}</span></div>
            @if($cart->discount() > 0)
                <div class="disc"><span>Discount</span><span>− Rs. {{ number_format($cart->discount(), 2) }}</span></div>
            @endif
            <div><span>Shipping</span><span>{{ $cart->shipping() > 0 ? 'Rs. ' . number_format($cart->shipping(), 2) : 'Free' }}</span></div>
            <div class="total"><span>Total</span><span>Rs. {{ number_format($cart->total(), 2) }}</span></div>
            <button class="ss-btn ss-btn-block" type="submit" style="margin-top:14px">Place order</button>
            <a href="{{ route('cart.index') }}" class="ss-link" style="display:block;text-align:center;margin-top:10px">← Back to cart</a>
        </div>
    </form>
</div>
@endsection
