@extends('layouts.app')

@section('title', 'Products - ShopSphere')

@section('content')

<div class="container">

    <div class="section-title">
        <h2>All Products</h2>

        <span style="color: #6b7280;">
            {{ $products->total() }} products
        </span>
    </div>

    <div class="products-grid">

        @forelse ($products as $product)

            <div class="product-card">

                <div class="product-image">
                    {{ strtoupper(substr($product->name, 0, 1)) }}
                </div>

                <div class="product-info">

                    <div class="category">
                        {{ $product->category->name }}
                    </div>

                    <div class="product-name">
                        {{ $product->name }}
                    </div>

                    <div class="product-description">
                        {{ Str::limit($product->description, 75) }}
                    </div>

                    <div class="product-bottom">

                        <div class="price">
                            Rs. {{ number_format($product->price, 2) }}
                        </div>

                        <div class="stock">
                            {{ $product->inventory->quantity }} in stock
                        </div>

                    </div>

                    <div style="margin-top: 15px;">
                        <a
                            href="{{ route('products.show', $product) }}"
                            class="btn"
                        >
                            View Product
                        </a>
                    </div>

                </div>

            </div>

        @empty

            <p>No products found.</p>

        @endforelse

    </div>

    <div style="margin-top: 30px;">
        {{ $products->links() }}
    </div>

</div>

@endsection