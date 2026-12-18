<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $product->reviews()->updateOrCreate(['user_id' => $request->user()->id], $data);

        return back()->with('success', 'Thanks for your review!');
    }

    public function destroy(Request $request, Product $product)
    {
        $product->reviews()->where('user_id', $request->user()->id)->delete();

        return back()->with('success', 'Your review was removed.');
    }
}
