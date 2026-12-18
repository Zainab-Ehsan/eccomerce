@extends('layouts.app')

@section('title', 'Products - ShopSphere')

@section('content')
<div class="ss-wrap">

    <div class="ss-head">
        <div>
            <h1 class="ss-h1">{{ ! empty($filters['q']) ? 'Results for “' . $filters['q'] . '”' : 'All Products' }}</h1>
            <p class="ss-sub" style="margin:0">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
        </div>
    </div>

    <div class="ss-shop">

        <aside class="ss-card ss-filters">
            <form method="GET" action="{{ route('products.index') }}">
                <label class="ss-flabel" for="f-q">Search</label>
                <input id="f-q" class="ss-input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Keyword">

                <label class="ss-flabel" for="f-category">Category</label>
                <select id="f-category" class="ss-input" name="category">
                    <option value="">All categories</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->slug }}" @selected(($filters['category'] ?? '') === $c->slug)>{{ $c->name }}</option>
                    @endforeach
                </select>

                <span class="ss-flabel" id="f-price-label">Price (Rs.)</span>
                <div class="ss-row" style="gap:8px" role="group" aria-labelledby="f-price-label">
                    <label for="f-min" class="ss-sr">Minimum price</label>
                    <input id="f-min" class="ss-input" type="number" min="0" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min">
                    <label for="f-max" class="ss-sr">Maximum price</label>
                    <input id="f-max" class="ss-input" type="number" min="0" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max">
                </div>

                <label class="ss-flabel" for="f-sort">Sort by</label>
                <select id="f-sort" class="ss-input" name="sort">
                    @foreach(['newest' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name A–Z'] as $k => $label)
                        <option value="{{ $k }}" @selected(($filters['sort'] ?? 'newest') === $k)>{{ $label }}</option>
                    @endforeach
                </select>

                <label class="ss-check" style="margin-top:14px">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> In stock only
                </label>

                <button class="ss-btn ss-btn-block" type="submit">Apply filters</button>
                <a href="{{ route('products.index') }}" class="ss-link" style="display:block;text-align:center;margin-top:10px">Clear all</a>
            </form>
        </aside>

        <div>
            <div class="ss-products" style="grid-template-columns:repeat(3,minmax(0,1fr))">
                @forelse($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <div class="ss-card ss-empty" style="grid-column:1/-1">
                        <div class="ico">🔍</div>
                        <h3>No products found</h3>
                        <p>Try different keywords or clear the filters.</p>
                    </div>
                @endforelse
            </div>

            <div style="margin-top:30px">{{ $products->links() }}</div>
        </div>
    </div>
</div>
@endsection
