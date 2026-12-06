<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $products = $request->user()
            ->wishlistProducts()
            ->with('images')
            ->latest('wishlist_items.created_at')
            ->get();

        return view('shop.wishlist', compact('products'));
    }

    // Saves the item if it isn't saved yet, removes it if it is.
    public function toggle(Request $request, Product $product)
    {
        $request->user()->wishlistProducts()->toggle($product->id);

        return back();
    }
}