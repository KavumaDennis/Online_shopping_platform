<div class="relative overflow-hidden transition-all duration-300 group">
    @if($isMostLiked ?? false)
    <div class="absolute top-1 right-1 z-10 h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg uppercase tracking-wider">
        Most Liked
    </div>
    @endif
    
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
            <span class="text-md font-bold text-gray-900">UGX {{ number_format($product->price) }}</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <p class="text-sm text-gray-500 line-clamp-1">{{ $product->category->name }}</p>
            <div class="flex items-center text-gray-400 text-xs font-bold">
                <svg class="h-4 w-4 mr-1 text-red-500 fill-current" viewBox="0 0 20 20">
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
