<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $products = auth()->user()->wishlistProducts()->latest()->paginate(12);
        return view('wishlist.index', compact('products'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();
        
        if ($user->wishlistProducts()->where('product_id', $product->id)->exists()) {
            $user->wishlistProducts()->detach($product->id);
            $status = 'removed';
            $message = 'Product removed from wishlist';
        } else {
            $user->wishlistProducts()->attach($product->id);
            $status = 'added';
            $message = 'Product added to wishlist';
        }

        if (request()->ajax()) {
            return response()->json([
                'status' => $status,
                'message' => $message
            ]);
        }

        return back()->with('success', $message);
    }
}
