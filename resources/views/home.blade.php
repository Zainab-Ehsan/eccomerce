@extends('layouts.app')

@section('title', 'ShopSphere - Everything You Need')

@section('content')

{{-- ================================
     HERO SECTION
================================ --}}

<section class="hero">

    <div class="hero-inner">

        <div class="hero-content">

            <div class="hero-badge">
                ✦ Welcome to ShopSphere
            </div>

            <h1>
                Everything you need,
                <span>all in one sphere.</span>
            </h1>

            <p>
                Discover quality products across electronics, fashion,
                home and lifestyle. Shop smarter, faster and easier
                with ShopSphere.
            </p>

            <div class="hero-actions">

                <a href="{{ route('products.index') }}"
                   class="primary-button">
                    Shop Now →
                </a>

                <a href="#featured"
                   class="secondary-button">
                    Explore Products
                </a>

            </div>

        </div>

    </div>

</section>


{{-- ================================
     CATEGORIES
================================ --}}

<section class="section">

    <div class="section-header">

        <div>
            <h2 class="section-title">
                Shop by Category
            </h2>

            <p class="section-subtitle">
                Explore our collection by category.
            </p>
        </div>

    </div>


    <div class="categories">
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                <div class="category-icon">{{ ['electronics' => '🎧', 'fashion' => '👕', 'home-living' => '🏠'][$category->slug] ?? '🛍️' }}</div>
                <div>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</p>
                </div>
            </a>
        @endforeach
    </div>

</section>


{{-- ================================
     FEATURED PRODUCTS
================================ --}}

<section class="section" id="featured">

    <div class="section-header">

        <div>

            <h2 class="section-title">
                Featured Products
            </h2>

            <p class="section-subtitle">
                Discover some of our latest products.
            </p>

        </div>


        <a href="{{ route('products.index') }}"
           class="view-all">
            View All Products →
        </a>

    </div>


    <div class="ss-products">
        @forelse ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <div class="ss-card ss-empty" style="grid-column:1/-1">
                <div class="ico">🛍️</div>
                <h3>No products available</h3>
                <p>Products will appear here once they are added.</p>
            </div>
        @endforelse
    </div>

</section>

@endsection