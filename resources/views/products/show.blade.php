@extends('layouts.app')

@section('title', $product->name . ' - ShopSphere')

@section('content')

<div class="container">

    <div style="
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        background: white;
        border-radius: 16px;
        padding: 45px;
        border: 1px solid #e5e7eb;
    ">

        <div class="product-image" style="height: 420px; border-radius: 12px;">
            {{ strtoupper(substr($product->name, 0, 1)) }}
        </div>

        <div>

            <div class="category">
                {{ $product->category->name }}
            </div>

            <h1 style="font-size: 38px; margin: 10px 0 15px;">
                {{ $product->name }}
            </h1>

            <p style="
                color: #6b7280;
                line-height: 1.8;
                margin-bottom: 25px;
            ">
                {{ $product->description }}
            </p>

            <div style="
                font-size: 30px;
                font-weight: 800;
                margin-bottom: 15px;
            ">
                Rs. {{ number_format($product->price, 2) }}
            </div>

            @if ($product->inventory->quantity > 0)

                <div style="
                    color: #16a34a;
                    font-weight: 600;
                    margin-bottom: 25px;
                ">
                    ✓ {{ $product->inventory->quantity }} items available
                </div>

                <button class="btn">
                    Add to Cart
                </button>

            @else

                <div style="
                    color: #dc2626;
                    font-weight: 600;
                ">
                    Out of stock
                </div>

            @endif

        </div>

    </div>

</div>

@endsection