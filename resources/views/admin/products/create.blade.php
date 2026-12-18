@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

<div class="admin-form-page">

    <div class="admin-form-header">
        <div>
            <span class="admin-eyebrow">PRODUCT MANAGEMENT</span>
            <h1>Add New Product</h1>
            <p>Create a new product for your ShopSphere store.</p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="back-btn">
            ← Back to Products
        </a>
    </div>

    @if($errors->any())
        <div class="validation-alert">
            <strong>Please fix the following errors:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="product-form">

        @csrf

        <div class="form-grid">

            <div class="form-card">

                <div class="card-heading">
                    <div class="card-icon">📦</div>
                    <div>
                        <h2>Product Information</h2>
                        <p>Basic information about the product.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="name">Product Name *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. Wireless Headphones"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="category_id">Category *</label>

                    <select id="category_id"
                            name="category_id"
                            required>

                        <option value="">Select a category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Describe the product..."
                    >{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Image URL</label>

                    <input
                        type="url"
                        id="image"
                        name="image"
                        value="{{ old('image') }}"
                        placeholder="https://example.com/product.jpg"
                    >

                    <span class="field-help">
                        Enter a publicly accessible image URL.
                    </span>
                </div>

                <div class="form-group">
                    <label for="image_file">…or upload an image</label>
                    <input type="file" id="image_file" name="image_file" accept="image/png,image/jpeg,image/webp">
                    <span class="field-help">JPG, PNG or WebP, max 2 MB. An upload overrides the URL.</span>
                </div>

                <div class="form-group">
                    <label for="sku">SKU</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. HP-001">
                </div>

                <div class="form-group">
                    <label for="compare_at_price">Original price (for sale badge)</label>
                    <input type="number" step="0.01" min="0" id="compare_at_price" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price ?? '') }}">
                    <span class="field-help">Must be higher than the price. Leave empty if not on sale.</span>
                </div>

                <div class="form-group">
                    <label style="display:flex;gap:8px;align-items:center">
                        <input type="checkbox" name="is_featured" value="1" style="width:auto" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                        Featured on the home page
                    </label>
                </div>

            </div>


            <div>

                <div class="form-card">

                    <div class="card-heading">
                        <div class="card-icon">💰</div>

                        <div>
                            <h2>Pricing</h2>
                            <p>Set the product selling price.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="price">Price (PKR) *</label>

                        <div class="input-prefix">
                            <span>Rs.</span>

                            <input
                                type="number"
                                id="price"
                                name="price"
                                value="{{ old('price') }}"
                                min="0"
                                step="0.01"
                                placeholder="0.00"
                                required
                            >
                        </div>
                    </div>

                </div>


                <div class="form-card">

                    <div class="card-heading">
                        <div class="card-icon">📊</div>

                        <div>
                            <h2>Inventory</h2>
                            <p>Manage product stock.</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Quantity *</label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity', 0) }}"
                            min="0"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="low_stock_threshold">
                            Low Stock Alert At
                        </label>

                        <input
                            type="number"
                            id="low_stock_threshold"
                            name="low_stock_threshold"
                            value="{{ old('low_stock_threshold', 5) }}"
                            min="0"
                            required
                        >

                        <span class="field-help">
                            Admin will consider this product low stock
                            when quantity reaches this number.
                        </span>
                    </div>

                </div>


                <div class="form-card">

                    <div class="card-heading">
                        <div class="card-icon">⚡</div>

                        <div>
                            <h2>Status</h2>
                            <p>Control product visibility.</p>
                        </div>
                    </div>

                    <label class="checkbox-label">

                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', true) ? 'checked' : '' }}
                        >

                        <span>
                            <strong>Product is active</strong>
                            <small>
                                Active products are visible to customers.
                            </small>
                        </span>

                    </label>

                </div>

            </div>

        </div>

        <div class="form-actions">

            <a href="{{ route('admin.products.index') }}"
               class="cancel-btn">
                Cancel
            </a>

            <button type="submit" class="save-btn">
                Create Product →
            </button>

        </div>

    </form>

</div>

@endsection


@push('styles')

<style>

.admin-form-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 45px 25px 80px;
}

.admin-form-header {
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

.admin-form-header h1 {
    margin: 7px 0;
    font-size: 34px;
    color: #111827;
}

.admin-form-header p {
    margin: 0;
    color: #6b7280;
}

.back-btn {
    text-decoration: none;
    color: #374151;
    background: white;
    border: 1px solid #e5e7eb;
    padding: 11px 17px;
    border-radius: 9px;
    font-weight: 700;
}

.back-btn:hover {
    background: #f9fafb;
}

.validation-alert {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.validation-alert ul {
    margin: 8px 0 0 20px;
}

.product-form {
    width: 100%;
}

.form-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(300px, .9fr);
    gap: 25px;
}

.form-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 8px 30px rgba(15, 23, 42, .05);
}

.card-heading {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 25px;
}

.card-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.card-heading h2 {
    margin: 0;
    color: #111827;
    font-size: 17px;
}

.card-heading p {
    margin: 4px 0 0;
    color: #9ca3af;
    font-size: 13px;
}

.form-group {
    margin-bottom: 21px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #374151;
    font-size: 13px;
    font-weight: 700;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 13px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
    color: #111827;
    background: white;
}

.form-group textarea {
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #6d5dfc;
    box-shadow: 0 0 0 3px rgba(109, 93, 252, .1);
}

.field-help {
    display: block;
    margin-top: 6px;
    color: #9ca3af;
    font-size: 12px;
    line-height: 1.5;
}

.input-prefix {
    display: flex;
    align-items: stretch;
}

.input-prefix span {
    display: flex;
    align-items: center;
    padding: 0 13px;
    background: #f3f4f6;
    border: 1px solid #d1d5db;
    border-right: 0;
    border-radius: 9px 0 0 9px;
    color: #6b7280;
    font-weight: 700;
    font-size: 13px;
}

.input-prefix input {
    border-radius: 0 9px 9px 0 !important;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    cursor: pointer;
}

.checkbox-label input {
    width: 17px;
    height: 17px;
    margin-top: 2px;
    accent-color: #6d5dfc;
}

.checkbox-label strong {
    display: block;
    color: #374151;
    font-size: 14px;
}

.checkbox-label small {
    display: block;
    margin-top: 4px;
    color: #9ca3af;
    font-size: 12px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 10px;
}

.cancel-btn,
.save-btn {
    padding: 12px 20px;
    border-radius: 9px;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    text-decoration: none;
}

.cancel-btn {
    color: #374151;
    background: white;
    border: 1px solid #d1d5db;
}

.save-btn {
    color: white;
    background: #111827;
    border: none;
}

.save-btn:hover {
    background: #374151;
}

@media (max-width: 850px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

    .admin-form-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .back-btn {
        width: 100%;
        text-align: center;
    }

}

@media (max-width: 500px) {

    .admin-form-page {
        padding: 30px 15px 60px;
    }

    .admin-form-header h1 {
        font-size: 27px;
    }

    .form-card {
        padding: 19px;
    }

    .form-actions {
        flex-direction: column;
    }

    .cancel-btn,
    .save-btn {
        width: 100%;
        text-align: center;
    }

}

</style>

@endpush