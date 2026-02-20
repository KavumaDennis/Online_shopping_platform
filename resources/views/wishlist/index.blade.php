@extends('layouts.app')

@section('title', 'My Wishlist - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <h1 class="text-xl font-extrabold text-gray-900 mb-4">My Wishlist</h1>


    @if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">



        @foreach($products as $product)
        <div class="relative overflow-hidden transition-all duration-300 group">
            <!-- Remove from Wishlist Toggle -->
            <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="absolute top-1 right-1 z-10">
                @csrf
                <button type="submit" class="bg-white/80 p-0.5 flex items-center justify-center shadow-md text-primary-600/80 border border-red-500/80 hover:text-red-500 transition-colors">
                    <span class="text-xs text-red-500/80 font-black">
                        Remove
                    </span>
                   <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </form>

            <a href="{{ route('products.show', $product->slug) }}">
                <div class="h-30 bg-black/60 flex items-center justify-center overflow-hidden">
                    <img src="{{ $product->image_url ? asset('storage/'.$product->image_url) : asset('default.png') }}" class="h-full w-full opacity-80 object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $product->name }}">
                </div>
            </a>
            <div class="p-0">
                <div class="flex justify-between items-start mb-2 mt-2">
                    <h3 class="font-medium text-gray-900 group-hover:text-primary-600 transition-colors line-clamp-1">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <span class="text-md font-bold text-gray-900">${{ $product->price }}</span>
                </div>
                <div class="flex justify-between items-center mb-3">
                    <p class="text-sm text-gray-500 line-clamp-1">{{ $product->category->name }}</p>
                    <div class="flex items-center text-gray-400 text-xs font-bold">
                        <span class="text-xs mr-1 {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }} font-bold">
                            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                        <svg class="h-4 w-4 mr-0.5 text-red-500 fill-current" viewBox="0 0 20 20">
                            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
                        </svg>
                        {{ $product->liked_by_count ?? $product->likedBy()->count() }}
                    </div>
                </div>
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button class="w-full bg-black/80 text-white px-5 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md active:scale-[0.98]">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-12">
        {{ $products->links() }}
    </div>
    @else
    <div class="text-center py-24 bg-black/5 p-8 border border-dashed border-black/30">
        <svg class="mx-auto h-20 w-20 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
        </svg>
        <h2 class="text-xl font-bold text-gray-900 mb-2">Your wishlist is empty</h2>
        <p class="text-gray-500 mb-8">Save items you love to your wishlist and they'll show up here.</p>
        <a href="{{ route('products.index') }}" class="inline-block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
            Shop Now
        </a>
    </div>
    @endif
</div>
@endsection
