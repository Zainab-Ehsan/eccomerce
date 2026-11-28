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

        {{-- Electronics --}}
        <a href="{{ route('products.index') }}"
           class="category-card">

            <div class="category-icon">
                💻
            </div>

            <div>
                <h3>
                    Electronics
                </h3>

                <p>
                    Gadgets, accessories and smart devices.
                </p>
            </div>

        </a>


        {{-- Fashion --}}
        <a href="{{ route('products.index') }}"
           class="category-card">

            <div class="category-icon">
                👕
            </div>

            <div>
                <h3>
                    Fashion
                </h3>

                <p>
                    Modern styles for every occasion.
                </p>
            </div>

        </a>


        {{-- Home --}}
        <a href="{{ route('products.index') }}"
           class="category-card">

            <div class="category-icon">
                🏠
            </div>

            <div>
                <h3>
                    Home & Living
                </h3>

                <p>
                    Products that make your space better.
                </p>
            </div>

        </a>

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


    <div class="products-grid">

        @forelse ($products as $product)

            <article class="product-card">

                {{-- Product Image --}}
                <div class="product-image">

                    @if($product->image)

                        <img
                            src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >

                    @else

                        <div class="product-placeholder">
                            <span style="font-size:42px;">🛍️</span>

                            <span>
                                No image available
                            </span>
                        </div>

                    @endif

                </div>


                {{-- Product Information --}}
                <div class="product-info">

                    <div class="product-category">
                        {{ $product->category->name }}
                    </div>


                    <h3 class="product-name">
                        {{ $product->name }}
                    </h3>


                    <p class="product-description">
                        {{ \Illuminate\Support\Str::limit($product->description, 75) }}
                    </p>


                    <div class="product-bottom">

                        <div>

                            <div class="product-price">
                                Rs. {{ number_format($product->price, 2) }}
                            </div>


                            @if($product->inventory)

                                @if($product->inventory->quantity > 0)

                                    <div class="stock">
                                        {{ $product->inventory->quantity }}
                                        in stock
                                    </div>

                                @else

                                    <div class="stock"
                                         style="color:#dc2626;">
                                        Out of stock
                                    </div>

                                @endif

                            @endif

                        </div>


                        <a
                            href="{{ route('products.show', $product->slug) }}"
                            class="product-button"
                        >
                            View Product
                        </a>

                    </div>

                </div>

            </article>

        @empty

            <div style="
                grid-column: 1 / -1;
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                padding: 60px 20px;
                text-align: center;
            ">

                <div style="font-size:45px;">
                    🛍️
                </div>

                <h3 style="margin-top:15px;">
                    No products available
                </h3>

                <p style="
                    color:#64748b;
                    margin-top:8px;
                ">
                    Products will appear here once they are added.
                </p>

            </div>

        @endforelse

    </div>

</section>

@endsection