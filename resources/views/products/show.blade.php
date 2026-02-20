@extends('layouts.app')

@section('title', $product->name . ' - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <div class="flex h-fit flex-col lg:flex-row gap-16">
        <!-- Product Image Gallery -->
        <div class="w-full flex-1 flex flex-col lg:w-1/2" x-data="{ activeImage: '{{ $product->image_url ? asset('storage/'.$product->image_url) : asset('default.png') }}' }">
            <div class="h-70 w-full flex-1 bg-black/60 flex items-center justify-center overflow-hidden border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-lg">
                <img :src="activeImage" class="h-full w-full object-cover opacity-90 transition-all duration-500" alt="{{ $product->name }}">
            </div>
            @if($product->images->count() > 0)
            <div class="grid grid-cols-5 gap-4 mt-6">
                <!-- Main Image Thumbnail -->
                <div @click="activeImage = '{{ asset('storage/'.$product->image_url) }}'" 
                     :class="activeImage === '{{ asset('storage/'.$product->image_url) }}' ? 'border-primary-600 ring-2 ring-primary-600/20' : 'border-gray-100'"
                     class="aspect-square bg-gray-100 border cursor-pointer hover:border-primary-500 transition-all flex items-center justify-center overflow-hidden shadow-sm">
                    <img src="{{ asset('storage/'.$product->image_url) }}" class="w-full h-full object-cover">
                </div>
                
                @foreach($product->images as $image)
                    @if($image->image_url !== $product->image_url)
                    <div @click="activeImage = '{{ asset('storage/'.$image->image_url) }}'" 
                         :class="activeImage === '{{ asset('storage/'.$image->image_url) }}' ? 'border-primary-600 ring-2 ring-primary-600/20' : 'border-gray-100'"
                         class="aspect-square bg-gray-100 border cursor-pointer hover:border-primary-500 transition-all flex items-center justify-center overflow-hidden shadow-sm">
                        <img src="{{ asset('storage/'.$image->image_url) }}" class="w-full h-full object-cover">
                    </div>
                    @endif
                @endforeach
            </div>
            @endif
        </div>

    <!-- Product Content -->
    <div class="w-full h-fit lg:w-1/2" x-data="{ qty: 1 }">
        <nav class="flex mb-4 text-sm font-medium text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-primary-600">{{ $product->category->name }}</a>
        </nav>

        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $product->name }}</h1>

        <div class="flex items-center mb-6">
            <div class="flex text-yellow-400">
                @php $rating = (int)$product->averageRating(); @endphp
                @for($i = 0; $i < 5; $i++) <svg class="h-5 w-5 {{ $i < $rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
            </div>
            <span class="ml-2 text-sm text-gray-500 font-medium">({{ $product->reviews->count() }} reviews)</span>
        </div>

        <!-- Seller Information -->
        <div class="flex items-center gap-3 mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
            @if($product->user)
                <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex-shrink-0">
                    <img src="{{ $product->user->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($product->user->name) }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider">Sold by</div>
                    <div class="text-sm font-bold text-gray-900">{{ $product->user->name }}</div>
                </div>
            @else
                <div class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                    SE
                </div>
                <div>
                    <div class="text-xs text-gray-500 font-bold uppercase tracking-wider">Sold by</div>
                    <div class="text-sm font-bold text-gray-900">{{ config('app.name', 'ShopModern') }}</div>
                </div>
            @endif
        </div>

        <div class="text-3xl font-bold text-gray-900 mb-8">UGX {{ number_format($product->price, 0) }}</div>

        <div class="prose prose-sm text-gray-600 mb-10 max-w-none" x-data="{ expanded: false }">
            <p :class="expanded ? '' : 'line-clamp-3'">{{ $product->description }}</p>
            @if(strlen($product->description) > 200)
                <button @click="expanded = !expanded" class="text-primary-600 font-bold mt-2 hover:underline" x-text="expanded ? 'Read Less' : 'Read More'"></button>
            @endif
        </div>

        <div class="space-y-6">
            <div class="flex items-center space-x-4">
                <div class="flex items-center bg-black/80 px-4 py-2">
                    <button @click="if(qty > 1) qty--" class="text-white/80 hover:text-primary-600 font-bold px-2">-</button>
                    <input type="number" name="quantity" x-model="qty" min="1" :max="{{ $product->stock }}" class="px-2 w-12 flex justify-center items-center text-center border-none focus:ring-0 font-bold bg-transparent text-white">
                    <button @click="if(qty < {{ $product->stock }}) qty++" class="text-white/80 hover:text-primary-600 font-bold px-2">+</button>
                </div>
                <span class="text-sm text-black/80 font-semibold">{{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}</span>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <form action="{{ route('checkout.direct', $product) }}" class="flex-1 w-full" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" :value="qty">
                    <button type="submit" class="flex-1 block w-full h-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        Proceed to Payment
                    </button>
                </form>


                <div class="flex gap-2">
                    <!-- Like Button -->
                    <form action="{{ route('products.like', $product) }}" method="POST" id="like-form">
                        @csrf

                        <button type="submit" class="px-6 py-2 flex items-center gap-1 border {{ auth()->user() && auth()->user()->likedProducts()->where('product_id', $product->id)->exists() ? 'bg-black/80 text-white/80  fill-current border-black/90' : 'border-black/80 text-black/90' }} transition-colors">
                            <span>
                                {{ $product->liked_by_count ?? $product->likedBy()->count() }}
                            </span>
                            <svg class="h-6 w-6 {{ auth()->user() && auth()->user()->likedProducts()->where('product_id', $product->id)->exists() ? 'text-red-500' : 'text-black/90' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </form>

                    <!-- Wishlist Button -->
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST" id="wishlist-form">
                        @csrf
                        <button type="submit" class="px-6 py-2 border {{ auth()->user() && auth()->user()->wishlistProducts()->where('product_id', $product->id)->exists() ? 'bg-primary-600/80 border border-black/20 text-white' : 'border-black/80' }} transition-colors">
                            <svg class="h-6 w-6 {{ auth()->user() && auth()->user()->wishlistProducts()->where('product_id', $product->id)->exists() ? ' ' : 'text-black/90' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Review Section -->
<div class="mt-24">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Customer Reviews</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
        <!-- Review Summary -->
        <div class="lg:sticky lg:top-24 h-fit">
            <div class="bg-black/5 p-8 border border-dashed border-black/30">
                <div class="text-5xl font-extrabold text-gray-900 mb-2">{{ number_format($product->averageRating(), 1) }}</div>
                <div class="flex text-yellow-400 mb-4 scale-110 origin-left">
                    @for($i = 0; $i < 5; $i++) <svg class="h-5 w-5 {{ $i < $rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        @endfor
                </div>
                <p class="text-gray-500 font-medium whitespace-nowrap">Average rating based on {{ $product->reviews->count() }} reviews</p>
            </div>
        </div>

        <!-- Review List -->
        <div class="lg:col-span-2 space-y-12">
            @auth
            <div class="bg-black/5 p-8 border border-dashed border-black/30 mb-12">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Write a Review</h3>
                <form action="{{ route('reviews.store', $product) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                        <div class="flex gap-2">
                            @for($i = 1; $i <= 5; $i++) <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $i }}" class="hidden peer" required>
                                <svg class="h-8 w-8 text-gray-300 peer-checked:text-yellow-400 fill-current hover:text-yellow-400 transition-colors" viewBox="0 0 20 20">
                                    <path d="M10 15.27L16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19z" />
                                </svg>
                                </label>
                                @endfor
                        </div>
                    </div>
                    <div>
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Comment</label>
                        <textarea name="comment" id="comment" rows="4" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:ring-2 focus:ring-black outline-none transition-all" placeholder="Share your thoughts..."></textarea>
                    </div>
                    <button type="submit" class="bg-black text-white px-8 py-3 font-bold hover:bg-black/80 transition-all">Submit Review</button>
                </form>
            </div>
            @else
            <div class="bg-black/5 p-8 border border-dashed border-black/30 mb-12 text-center">
                <p class="text-gray-600">Please <a href="{{ route('login') }}" class="font-bold underline">login</a> to write a review.</p>
            </div>
            @endauth

            @forelse($product->reviews as $review)
            <div class="border-b border-gray-100 pb-12 last:border-0 last:pb-0">
                <div class="flex items-center mb-4">
                    <div class="h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-700 uppercase">
                        {{ substr($review->user->name, 0, 1) }}
                    </div>
                    <div class="ml-4">
                        <h4 class="text-sm font-bold text-gray-900">{{ $review->user->name }}</h4>
                        <div class="flex text-yellow-400 scale-75 origin-left">
                            @for($i = 0; $i < 5; $i++) <svg class="h-5 w-5 {{ $i < $review->rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                @endfor
                        </div>
                    </div>
                    <span class="ml-auto text-xs text-gray-400 font-medium">{{ $review->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-600 leading-relaxed">{{ $review->comment }}</p>
            </div>
            @empty
            <div class="text-center py-10 bg-black/5 p-8 border border-dashed border-black/30">
                <p class="text-gray-500 font-medium">No reviews yet for this product.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>





<!-- Recommendations Section -->
@if($recommendations->count() > 0)
<div class="mt-12">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Recommended For You</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($recommendations as $rec)
        <div class="relative overflow-hidden transition-all duration-300 group">
    <a href="{{ route('products.show', $rec->slug) }}">
        <div class="h-30 bg-black/60 flex items-center justify-center overflow-hidden">
            <img src="{{ $rec->image_url ? asset('storage/'.$rec->image_url) : asset('default.png') }}" class="h-full w-full opacity-80 object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $rec->name }}">
        </div>
    </a>
    <div class="p-0">
        <div class="flex justify-between items-start mb-2 mt-2">
            <h3 class="font-medium text-gray-900 group-hover:text-primary-600 transition-colors">
                <a href="{{ route('products.show', $rec->slug) }}">{{ $rec->name }}</a>
            </h3>
            <span class="text-md font-bold text-gray-900">${{ $rec->price }}</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <p class="text-sm text-gray-500 line-clamp-1">{{ $rec->category->name }}</p>
            <div class="flex text-yellow-400 scale-75 origin-right">
                @php $rec_rating = (int)$rec->averageRating(); @endphp
                @for($i = 0; $i < 5; $i++) <svg class="h-4 w-4 {{ $i < $rec_rating ? 'fill-current' : 'text-gray-300' }}" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
            </div>
        </div>
        <form action="{{ route('cart.add', $rec) }}" method="POST">
            @csrf
            <button class="w-full bg-black/80 text-white px-5 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md active:scale-[0.98]">
                Add to Cart
            </button>
        </form>
    </div>
</div>
        @endforeach
    </div>
</div>
@endif
</div>
@endsection
