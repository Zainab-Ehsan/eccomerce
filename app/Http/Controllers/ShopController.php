<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $featured = Product::with('category', 'inventory')->active()
            ->orderByDesc('is_featured')->latest()->take(8)->get();

        $categories = Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('name')->get();

        return view('home', ['products' => $featured, 'categories' => $categories]);
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name'],
        ]);

        $query = Product::with('category', 'inventory')->withAvg('reviews', 'rating')->active();

        if (! empty($filters['q'])) {
            $term = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('description', 'like', $term));
        }

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $filters['category']));
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('inventory', fn ($q) => $q->where('quantity', '>', 0));
        }

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('category', 'inventory');

        $reviews = $product->reviews()->with('user')->latest()->get();

        $related = Product::with('category', 'inventory')->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)->take(4)->get();

        $user = auth()->user();

        return view('products.show', [
            'product' => $product,
            'reviews' => $reviews,
            'average' => $reviews->avg('rating'),
            'related' => $related,
            'myReview' => $user ? $reviews->firstWhere('user_id', $user->id) : null,
            'inWishlist' => $user ? $user->wishlistItems()->where('product_id', $product->id)->exists() : false,
        ]);
    }
}
