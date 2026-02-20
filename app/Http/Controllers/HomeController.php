<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_featured', true)->take(4)->get();
        $mostLikedProducts = Product::withCount('likedBy')
            ->orderBy('liked_by_count', 'desc')
            ->take(4)
            ->get();
            
        return view('home', compact('featuredProducts', 'mostLikedProducts'));
    }
}
