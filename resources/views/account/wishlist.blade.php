@extends('layouts.app')
@section('title', 'My Wishlist - ShopSphere')
@section('content')
<div class="ss-wrap">
    <h1 class="ss-h1">My Wishlist</h1>
    <p class="ss-sub">Products you've saved for later.</p>

    @if($items->isEmpty())
        <div class="ss-card ss-empty"><div class="ico">♡</div><h3>Your wishlist is empty</h3>
            <p style="margin:6px 0 18px">Tap “Save to wishlist” on any product page.</p>
            <a href="{{ route('products.index') }}" class="ss-btn">Browse products</a></div>
    @else
        <div class="ss-products">
            @foreach($items as $item)
                @include('partials.product-card', ['product' => $item->product])
            @endforeach
        </div>
    @endif
</div>
@endsection
