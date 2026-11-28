@extends('layouts.app')

@section('title', 'Admin Dashboard - ShopSphere')

@section('content')

<div class="container">

    <div style="margin-bottom: 30px;">
        <h1>Admin Dashboard</h1>

        <p style="
            color: #6b7280;
            margin-top: 8px;
        ">
            Manage your ShopSphere store.
        </p>
    </div>

    <div style="
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    ">

        <div style="
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
        ">
            <div style="color: #6b7280;">
                Total Users
            </div>

            <div style="
                font-size: 32px;
                font-weight: 800;
                margin-top: 10px;
            ">
                {{ $stats['users'] }}
            </div>
        </div>

        <div style="
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
        ">
            <div style="color: #6b7280;">
                Products
            </div>

            <div style="
                font-size: 32px;
                font-weight: 800;
                margin-top: 10px;
            ">
                {{ $stats['products'] }}
            </div>
        </div>

        <div style="
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
        ">
            <div style="color: #6b7280;">
                Categories
            </div>

            <div style="
                font-size: 32px;
                font-weight: 800;
                margin-top: 10px;
            ">
                {{ $stats['categories'] }}
            </div>
        </div>

    </div>

    <div style="
        margin-top: 35px;
        background: white;
        padding: 25px;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
    ">

        <h2>Admin Controls</h2>

        <p style="
            color: #6b7280;
            margin-top: 10px;
        ">
            Product, category and inventory management will be added next.
        </p>

    </div>

</div>

@endsection