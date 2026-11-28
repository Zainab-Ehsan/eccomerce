@extends('layouts.app')

@section('title', 'Manage Products')

@section('content')

<div class="admin-page">

    <div class="admin-header">
        <div>
            <span class="admin-eyebrow">ADMIN PANEL</span>
            <h1>Products</h1>
            <p>Manage your ShopSphere product catalog.</p>
        </div>

        <a href="{{ route('admin.products.create') }}" class="admin-primary-btn">
            + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card">

        <div class="table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td>
                                <div class="product-cell">

                                    <div class="product-thumb">
                                        @if($product->image)
                                            <img src="{{ $product->image }}"
                                                 alt="{{ $product->name }}">
                                        @else
                                            🛍️
                                        @endif
                                    </div>

                                    <div>
                                        <strong>{{ $product->name }}</strong>

                                        <small>
                                            {{ $product->slug }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="category-badge">
                                    {{ $product->category->name }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    Rs. {{ number_format($product->price, 2) }}
                                </strong>
                            </td>

                            <td>

                                @if($product->inventory)

                                    @if($product->inventory->quantity <= $product->inventory->low_stock_threshold)

                                        <span class="stock-warning">
                                            {{ $product->inventory->quantity }} left
                                        </span>

                                    @else

                                        <span class="stock-good">
                                            {{ $product->inventory->quantity }}
                                        </span>

                                    @endif

                                @else

                                    <span class="stock-warning">
                                        0
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($product->is_active)

                                    <span class="status-active">
                                        Active
                                    </span>

                                @else

                                    <span class="status-inactive">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this product?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <div>🛍️</div>
                                <h3>No products found</h3>
                                <p>Create your first ShopSphere product.</p>

                                <a href="{{ route('admin.products.create') }}"
                                   class="admin-primary-btn">
                                    Add Product
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>

.admin-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 45px 25px 80px;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 30px;
}

.admin-eyebrow {
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #6d5dfc;
}

.admin-header h1 {
    margin: 7px 0;
    font-size: 36px;
    color: #111827;
}

.admin-header p {
    margin: 0;
    color: #6b7280;
}

.admin-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 20px;
    border-radius: 10px;
    background: #111827;
    color: white;
    text-decoration: none;
    font-weight: 700;
    border: none;
    cursor: pointer;
}

.admin-primary-btn:hover {
    background: #374151;
}

.alert-success {
    margin-bottom: 25px;
    padding: 14px 18px;
    border-radius: 10px;
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.admin-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
}

.table-wrapper {
    overflow-x: auto;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.admin-table th {
    text-align: left;
    padding: 17px 20px;
    background: #f9fafb;
    color: #6b7280;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.admin-table td {
    padding: 18px 20px;
    border-top: 1px solid #eef0f3;
    color: #374151;
}

.product-cell {
    display: flex;
    align-items: center;
    gap: 13px;
}

.product-cell strong {
    display: block;
    color: #111827;
}

.product-cell small {
    display: block;
    margin-top: 4px;
    color: #9ca3af;
    font-size: 12px;
}

.product-thumb {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-size: 22px;
    flex-shrink: 0;
}

.product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.category-badge {
    display: inline-block;
    padding: 6px 10px;
    background: #f3f4f6;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

.stock-good,
.stock-warning,
.status-active,
.status-inactive {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.stock-good {
    background: #ecfdf5;
    color: #047857;
}

.stock-warning {
    background: #fff7ed;
    color: #c2410c;
}

.status-active {
    background: #ecfdf5;
    color: #047857;
}

.status-inactive {
    background: #f3f4f6;
    color: #6b7280;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
}

.edit-btn,
.delete-btn {
    border: none;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.edit-btn {
    background: #eef2ff;
    color: #4338ca;
}

.delete-btn {
    background: #fef2f2;
    color: #dc2626;
}

.empty-state {
    text-align: center;
    padding: 70px 20px !important;
}

.empty-state > div {
    font-size: 42px;
}

.empty-state h3 {
    margin: 10px 0 5px;
    color: #111827;
}

.empty-state p {
    color: #6b7280;
    margin-bottom: 20px;
}

.pagination-wrapper {
    padding: 20px;
    border-top: 1px solid #eef0f3;
}

@media (max-width: 700px) {

    .admin-page {
        padding: 30px 15px 60px;
    }

    .admin-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .admin-header h1 {
        font-size: 28px;
    }

    .admin-primary-btn {
        width: 100%;
    }
}

</style>
@endpush