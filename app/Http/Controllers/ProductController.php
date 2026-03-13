<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('query');
        $products = Product::where('name', 'like', "%{$query}%")
                         ->take(5)
                         ->get(['id', 'name', 'slug', 'price', 'image_url'])
                         ->map(function ($product) {
                             return [
                                 'id' => $product->id,
                                 'name' => $product->name,
                                 'slug' => $product->slug,
                                 'price' => $product->price,
                                 'image_url' => $product->image_url ? Storage::url($product->image_url) : null,
                             ];
                         });
        return response()->json($products);
    }

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with('category')->withCount('likedBy')->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('reviews.user', 'category', 'user', 'images');
        
        $recommendations = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'recommendations'));
    }

    public function sell()
    {
        $categories = Category::all();
        return view('products.sell', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name) . '-' . time(),
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        if ($request->hasFile('images')) {
            $firstImage = null;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image_url' => $path]);
                
                if ($index === 0) {
                    $firstImage = $path;
                }
            }
            $product->update(['image_url' => $firstImage]);
        }

        return redirect()->route('products.my')->with('success', 'Product listed successfully!');
    }

    public function myProducts()
    {
        $products = auth()->user()->products()->with('category')->paginate(10);
        return view('profile.my-products', compact('products'));
    }
}
