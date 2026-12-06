<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ShopController extends Controller
{
    public function home()
    {
        // Most loved = highest sold numbers. The numbers themselves are never shown.
        $popular = Product::with('images')
            ->where('initial_sold', '>', 0)
            ->orderByDesc('initial_sold')
            ->take(4)
            ->get();

        $handcrafts = Product::with('images')->where('category', 'handcraft')->latest()->get();
        $imported   = Product::with('images')->where('category', 'imported')->latest()->get();

        return view('welcome', compact('popular', 'handcrafts', 'imported'));
    }

    public function show(Product $product)
    {
        $product->load('images');

        $related = Product::with('images')
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}