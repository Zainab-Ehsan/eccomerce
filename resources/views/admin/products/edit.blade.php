@extends('layouts.app')

@section('content')

<div style="max-width:800px;margin:40px auto;padding:20px;">

    <h1>Edit Product</h1>

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:15px;border-radius:8px;margin:20px 0;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label for="category_id">Category</label>

            <select id="category_id" name="category_id" required style="width:100%;padding:10px;">

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>
        </div>

        <div style="margin-bottom:15px;">
            <label for="name">Product Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   required
                   style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="description">Description</label>

            <textarea id="description"
                      name="description"
                      rows="5"
                      style="width:100%;padding:10px;">{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="margin-bottom:15px;">
            <label for="price">Price</label>

            <input type="number"
                   id="price"
                   name="price"
                   value="{{ old('price', $product->price) }}"
                   min="0"
                   step="0.01"
                   required
                   style="width:100%;padding:10px;">
        </div>

        <div style="margin-bottom:15px;">
            <label for="image">Image URL</label>

            <input type="text"
                   id="image"
                   name="image"
                   value="{{ old('image', $product->image) }}"
                   style="width:100%;padding:10px;">
        </div>

        <div style="display:flex;gap:15px;">

            <div style="flex:1;">
                <label for="quantity">Quantity</label>

                <input type="number"
                       id="quantity"
                       name="quantity"
                       value="{{ old('quantity', $product->inventory?->quantity ?? 0) }}"
                       min="0"
                       required
                       style="width:100%;padding:10px;">
            </div>

            <div style="flex:1;">
                <label for="low_stock_threshold">Low Stock Threshold</label>

                <input type="number"
                       id="low_stock_threshold"
                       name="low_stock_threshold"
                       value="{{ old('low_stock_threshold', $product->inventory?->low_stock_threshold ?? 5) }}"
                       min="0"
                       required
                       style="width:100%;padding:10px;">
            </div>

        </div>

        <div style="margin:20px 0;">

            <label>
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}>

                Active Product
            </label>

        </div>

        <div style="margin:20px 0">
                <div class="form-group" style="margin-bottom:16px">
                    <label for="image_file">…or upload an image</label>
                    <input type="file" id="image_file" name="image_file" accept="image/png,image/jpeg,image/webp">
                    <span class="field-help">JPG, PNG or WebP, max 2 MB. An upload overrides the URL.</span>
                </div>

                <div class="form-group" style="margin-bottom:16px">
                    <label for="sku">SKU</label>
                    <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="e.g. HP-001">
                </div>

                <div class="form-group" style="margin-bottom:16px">
                    <label for="compare_at_price">Original price (for sale badge)</label>
                    <input type="number" step="0.01" min="0" id="compare_at_price" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price ?? '') }}">
                    <span class="field-help">Must be higher than the price. Leave empty if not on sale.</span>
                </div>

                <div class="form-group" style="margin-bottom:16px">
                    <label style="display:flex;gap:8px;align-items:center">
                        <input type="checkbox" name="is_featured" value="1" style="width:auto" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                        Featured on the home page
                    </label>
                </div>
        </div>

        <button type="submit"
                style="background:#111827;color:white;border:0;padding:12px 20px;border-radius:8px;cursor:pointer;">
            Update Product
        </button>

        <a href="{{ route('admin.products.index') }}"
           style="margin-left:10px;">
            Cancel
        </a>

    </form>

</div>

@endsection
