@php $stock = $product->stock(); @endphp
<article class="ss-pcard">
    @if($stock < 1)<span class="ss-tag out">Sold out</span>
    @elseif($product->isOnSale())<span class="ss-tag">-{{ $product->discountPercent() }}%</span>@endif

    <a href="{{ route('products.show', $product) }}" class="ss-pimg" aria-label="{{ $product->name }}">
        @if($product->image)
            <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="ph">🛍️</span>
        @endif
    </a>

    <div class="ss-pbody">
        <div class="ss-pcat">{{ $product->category->name }}</div>
        <a href="{{ route('products.show', $product) }}" class="ss-pname">{{ $product->name }}</a>

        @if(isset($product->reviews_avg_rating) && $product->reviews_avg_rating)
            <div class="ss-stars" title="{{ number_format($product->reviews_avg_rating, 1) }} / 5">
                {{ str_repeat('★', (int) round($product->reviews_avg_rating)) }}{{ str_repeat('☆', 5 - (int) round($product->reviews_avg_rating)) }}
            </div>
        @endif

        <div class="ss-pfoot">
            <div class="ss-price">
                Rs. {{ number_format($product->price) }}
                @if($product->isOnSale())<span class="ss-old">Rs. {{ number_format($product->compare_at_price) }}</span>@endif
            </div>

            @if($stock > 0)
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit" class="ss-btn ss-btn-dark ss-btn-sm">Add</button>
                </form>
            @endif
        </div>
    </div>
</article>
