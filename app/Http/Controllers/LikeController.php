<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Product $product)
    {
        $user = auth()->user();
        
        if ($user->likedProducts()->where('product_id', $product->id)->exists()) {
            $user->likedProducts()->detach($product->id);
            $status = 'unliked';
            $message = 'Product unliked';
        } else {
            $user->likedProducts()->attach($product->id);
            $status = 'liked';
            $message = 'Product liked';
        }

        if (request()->ajax()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'count' => $product->likedBy()->count()
            ]);
        }

        return back()->with('success', $message);
    }
}
