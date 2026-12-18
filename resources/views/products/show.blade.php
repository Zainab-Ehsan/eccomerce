@extends('layouts.app')

@section('title', $product->name . ' - ShopSphere')

@section('content')
@php $stock = $product->stock(); @endphp
<div class="ss-wrap">

    <p class="ss-sub" style="margin-bottom:16px">
        <a class="ss-link" href="{{ route('products.index') }}">Products</a> /
        <a class="ss-link" href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    </p>

    <div class="ss-card ss-detail" style="padding:36px">

        <div class="ss-pimg">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            @else
                <span class="ph" style="font-size:90px">🛍️</span>
            @endif
        </div>

        <div>
            <div class="ss-pcat">{{ $product->category->name }}</div>
            <h1 style="font-size:34px;margin:8px 0 10px;letter-spacing:-1px">{{ $product->name }}</h1>

            @if($average)
                <div class="ss-stars">
                    {{ str_repeat('★', (int) round($average)) }}{{ str_repeat('☆', 5 - (int) round($average)) }}
                    <span class="ss-sub" style="margin:0 0 0 6px">{{ number_format($average, 1) }} · {{ $reviews->count() }} {{ Str::plural('review', $reviews->count()) }}</span>
                </div>
            @endif

            <div style="font-size:30px;font-weight:800;margin:14px 0">
                Rs. {{ number_format($product->price, 2) }}
                @if($product->isOnSale())
                    <span class="ss-old" style="font-size:18px">Rs. {{ number_format($product->compare_at_price, 2) }}</span>
                    <span class="ss-badge ss-b-cancelled" style="vertical-align:middle">Save {{ $product->discountPercent() }}%</span>
                @endif
            </div>

            <p style="color:var(--ss-muted);line-height:1.8;margin-bottom:20px">{{ $product->description }}</p>

            @if($product->sku)<p class="ss-sub">SKU: {{ $product->sku }}</p>@endif

            @if($stock > 0)
                <p style="color:var(--ss-ok);font-weight:600;margin-bottom:18px">
                    ✓ {{ $stock <= 5 ? 'Only ' . $stock . ' left' : 'In stock' }}
                </p>

                <form action="{{ route('cart.add', $product) }}" method="POST" class="ss-qty">
                    @csrf
                    <input class="ss-input" type="number" name="quantity" value="1" min="1" max="{{ min($stock, \App\Services\CartService::MAX_PER_LINE) }}" aria-label="Quantity">
                    <button class="ss-btn" type="submit">Add to Cart</button>
                </form>
            @else
                <p style="color:var(--ss-bad);font-weight:600">Out of stock</p>
            @endif

            @auth
                <form action="{{ route('wishlist.toggle', $product) }}" method="POST" style="margin-top:14px">
                    @csrf
                    <button class="ss-btn ss-btn-ghost ss-btn-sm" type="submit">{{ $inWishlist ? '♥ Remove from wishlist' : '♡ Save to wishlist' }}</button>
                </form>
            @endauth
        </div>
    </div>

    {{-- Reviews --}}
    <div class="ss-grid-3" style="margin-top:28px">
        <div class="ss-card">
            <h2>Customer reviews ({{ $reviews->count() }})</h2>
            @forelse($reviews as $review)
                <div class="ss-review">
                    <div class="ss-stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                    <strong>{{ $review->user->name }}</strong> <small>· {{ $review->created_at->format('M j, Y') }}</small>
                    @if($review->comment)<p style="margin-top:4px">{{ $review->comment }}</p>@endif
                </div>
            @empty
                <p class="ss-sub" style="margin:0">No reviews yet. Be the first to review this product.</p>
            @endforelse
        </div>

        <div class="ss-card">
            <h2>{{ $myReview ? 'Update your review' : 'Write a review' }}</h2>
            @auth
                <form action="{{ route('reviews.store', $product) }}" method="POST">
                    @csrf
                    <div class="ss-field">
                        <label for="rating">Rating</label>
                        <select id="rating" name="rating" required>
                            @foreach([5 => 'Excellent', 4 => 'Good', 3 => 'Okay', 2 => 'Poor', 1 => 'Terrible'] as $n => $label)
                                <option value="{{ $n }}" @selected(old('rating', $myReview->rating ?? 5) == $n)>{{ $n }} – {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="ss-field">
                        <label for="comment">Comment (optional)</label>
                        <textarea id="comment" name="comment" maxlength="2000">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                    </div>
                    <button class="ss-btn" type="submit">Submit review</button>
                </form>
                @if($myReview)
                    <form action="{{ route('reviews.destroy', $product) }}" method="POST" style="margin-top:10px">
                        @csrf @method('DELETE')
                        <button class="ss-btn ss-btn-danger ss-btn-sm" type="submit">Delete my review</button>
                    </form>
                @endif
            @else
                <p class="ss-sub" style="margin:0"><a class="ss-link" href="{{ route('login') }}">Log in</a> to write a review.</p>
            @endauth
        </div>
    </div>

    @if($related->isNotEmpty())
        <h2 style="margin:36px 0 16px;font-size:24px">You may also like</h2>
        <div class="ss-products">
            @foreach($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @endif
</div>
@endsection
